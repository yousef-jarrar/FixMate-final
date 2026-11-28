<?php

namespace App\Http\Controllers\Booking;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Notification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Throwable;

class BookingCompletionController extends Controller
{
    public function confirm(Request $request, Booking $booking): RedirectResponse
    {
        $message = DB::transaction(function () use ($request, $booking) {
            $current = Booking::query()->lockForUpdate()->findOrFail($booking->id);
            $actor = (int) $request->user()->id;
            $customer = (int) $current->customer_id;
            $vendor = (int) $current->vendorService->vendor_id;
            abort_unless(in_array($actor, [$customer, $vendor], true), 403);

            $own = $actor === $customer ? 'customer_completed_at' : 'vendor_completed_at';
            $other = $actor === $customer ? 'vendor_completed_at' : 'customer_completed_at';
            if ($current->{$own}) {
                return 'تم تسجيل تأكيدك مسبقًا.';
            }

            abort_unless($current->acceptsCompletionConfirmation(), 403);
            $confirmedAt = now();
            $current->{$own} = $confirmedAt;
            $complete = $current->{$other} !== null;
            if ($complete) {
                $current->status = 'completed';
                $current->completed_at = $confirmedAt;
                $current->objection_deadline = $confirmedAt->copy()->addHours(24);
            }
            $current->save();

            $message = $complete
                ? 'اكتمل الحجز ويمكن للطرفين التقييم. بدأت مهلة الاعتراض لمدة 24 ساعة.'
                : 'تم تسجيل تأكيد الاكتمال. بانتظار تأكيد الطرف الآخر.';

            Notification::create([
                'user_id' => $actor === $customer ? $vendor : $customer,
                'title' => 'تحديث اكتمال الحجز',
                'message' => $message,
                'type' => 'booking',
            ]);

            return $message;
        });

        return back()->with('success', $message);
    }

    public function review(Request $request, Booking $booking): RedirectResponse
    {
        abort_unless((int) $booking->customer_id === (int) $request->user()->id, 403);
        $data = $request->validate([
            'rating' => ['required', 'integer', 'between:1,5'],
            'comment' => ['nullable', 'string', 'max:2000'],
        ]);

        DB::transaction(function () use ($booking, $data) {
            $current = Booking::query()->lockForUpdate()->findOrFail($booking->id);
            abort_unless($current->status === 'completed' && $current->completed_at, 403);
            $current->reviews()->updateOrCreate(
                ['reviewer_id' => $current->customer_id],
                $data + ['reviewed_user_id' => $current->vendorService->vendor_id, 'comment' => null, 'is_active' => true],
            );
        });

        return back()->with('success', 'تم حفظ تقييم الفني.');
    }

    public function object(Request $request, Booking $booking): RedirectResponse
    {
        abort_unless((int) $booking->customer_id === (int) $request->user()->id, 403);
        $data = $request->validate([
            'reason' => ['required', 'string', 'max:2000'],
            'evidence' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'is_no_show' => ['sometimes', 'boolean'],
        ]);
        $evidence = null;
        try {
            DB::transaction(function () use ($booking, $request, $data, &$evidence) {
                $current = Booking::query()->lockForUpdate()->findOrFail($booking->id);
                $noShow = (bool) ($data['is_no_show'] ?? false);
                abort_unless($noShow ? $current->acceptsNoShowReport() : $current->acceptsObjection(), 403);
                abort_if($current->refundRequest()->exists() || $current->walletTransactions()
                    ->whereIn('transaction_type', ['credit', 'payout'])->exists(), 409);

                if ($request->hasFile('evidence')) {
                    $evidence = $request->file('evidence')->store('booking-evidence', 'local');
                    abort_unless($evidence, 503, 'تعذّر حفظ الصورة. حاول مرة ثانية.');
                }
                $current->refundRequest()->create([
                    'reason' => $data['reason'],
                    'customer_id' => $current->customer_id,
                    'status' => 'pending',
                    'evidence_path' => $evidence,
                    'is_no_show' => $noShow,
                ]);
                if ($current->status !== 'completed') {
                    $current->update(['status' => 'objection_pending']);
                }
                Notification::create([
                    'user_id' => $current->vendorService->vendor_id,
                    'title' => 'اعتراض على إتمام الخدمة',
                    'message' => 'أرسل العميل اعتراضًا على الحجز رقم '.$current->id.' وهو قيد مراجعة الإدارة.',
                    'type' => 'refund',
                ]);
            });
        } catch (Throwable $error) {
            if ($evidence) {
                Storage::disk('local')->delete($evidence);
            }
            throw $error;
        }

        return back()->with('success', 'تم إرسال الاعتراض للإدارة وإيقاف تحرير المبلغ لحين المراجعة.');
    }
}
