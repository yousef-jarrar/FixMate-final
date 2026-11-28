<?php

namespace App\Http\Controllers\Booking;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Notification;
use App\Models\VendorService;
use App\Services\BookingSchedule;
use App\Services\JordanAreas;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class BookingProfileController extends Controller
{
     
    public function store(Request $request, VendorService $vendorService, BookingSchedule $schedule)
    {
        $customer = $request->user();

        $vendorService->loadMissing([
            'service.category',
            'vendor.vendorProfile',
        ]);

        abort_unless(
            $customer
            && $customer->status === 'active'
            && $vendorService->status === 'active'
            && $vendorService->vendor?->status === 'active'
            && $vendorService->vendor->vendorProfile?->application_status === 'approved'
            && $vendorService->service?->approval_status === 'approved'
            && $vendorService->service->is_active
            && ! $vendorService->service->is_deleted
            && ! $vendorService->service->category?->is_deleted
            && (int) $vendorService->vendor_id !== (int) $customer->id,
            403
        );

        $data = $request->validate(
            [
                'slot' => [
                    'required',
                    'string',
                    'regex:/^\d{4}-\d{2}-\d{2}\|\d{2}:\d{2}\|\d+$/D',
                ],
                'visit_area' => ['nullable', 'string', 'max:100', Rule::in([
                    ...array_keys(JordanAreas::names()), ...($vendorService->vendor->vendorProfile->service_areas ?? []),
                ])],
                'visit_latitude' => ['required_with:visit_longitude', 'nullable', 'numeric', 'between:-90,90'],
                'visit_longitude' => ['required_with:visit_latitude', 'nullable', 'numeric', 'between:-180,180'],
                'visit_notes' => ['nullable', 'string', 'max:255'],
            ],
            [
                'slot.required' => 'يرجى اختيار موعد.',
                'slot.string' => 'الموعد المختار غير صالح.',
                'slot.regex' => 'الموعد المختار غير صالح.',
                'visit_area.in' => __('اختر منطقة الزيارة من القائمة.'),
            ]
        );

         
        [$date, $start, $availabilityId] = explode('|', $request->input('slot'));

        try {
            $startAt = Carbon::createFromFormat('!Y-m-d H:i', "$date $start", Booking::SCHEDULE_TIMEZONE);
        } catch (\Throwable $exception) {
            $startAt = null;
        }

        if (! $startAt || $startAt->format('Y-m-d H:i') !== "$date $start") {
            return back()
                ->withErrors(['slot' => 'الموعد المختار غير صالح.'])
                ->withInput();
        }

        $slotError = DB::transaction(function () use (
            $vendorService,
            $customer,
            $date,
            $startAt,
            $availabilityId,
            $data,
            $schedule
        ): ?string {
            $participantIds = [$customer->id, $vendorService->vendor_id];
            $schedule->lockParticipants($participantIds);
            $endAt = $startAt->copy()->addMinutes($schedule->durationMinutes($vendorService));
            $window = $schedule->findWindow($vendorService, $availabilityId, $startAt, $endAt);
            if (! $window) {
                return 'هذا الموعد غير متاح. اختر موعدًا آخر.';
            }

            $depositPercentage = DB::table('booking_settings')->where('id', 1)->value('deposit_percentage');
            if ($depositPercentage === null) {
                return 'الحجز متاح بعد ما تحدد الإدارة نسبة العربون.';
            }
            if ($schedule->hasConflict($participantIds, $date, $startAt->format('H:i:s'), $endAt->format('H:i:s'))) {
                return __('هذا الوقت يتداخل مع حجز لك أو للفني. اختر موعدًا آخر.');
            }

            $booking = Booking::create([
                'customer_id' => $customer->id,
                'vendor_service_id' => $vendorService->id,
                'availability_id' => $window->id,
                'booking_date' => $date,
                'start_time' => $startAt->format('H:i:s'),
                'end_time' => $endAt->format('H:i:s'),
                'service_name' => $vendorService->service->name,
                'service_description' => $vendorService->description
                    ?? $vendorService->service->description,
                'original_price' => $vendorService->price,
                'visit_area' => $data['visit_area'] ?? null,
                'visit_latitude' => $data['visit_latitude'] ?? null,
                'visit_longitude' => $data['visit_longitude'] ?? null,
                'visit_notes' => $data['visit_notes'] ?? null,
                'deposit_amount' => round((float) $vendorService->price * $depositPercentage / 100, 2),
                'status' => 'pending',
            ]);

            Notification::create([
                'user_id' => $vendorService->vendor_id,
                'title' => 'طلب حجز جديد بانتظار ردك',
                'message' => "اختار {$customer->first_name} {$customer->last_name} خدمة {$booking->service_name} بتاريخ {$startAt->format('Y-m-d H:i')}.",
                'type' => 'booking',
            ]);

            return null;
        });

        if ($slotError !== null) {
            return back()->withErrors(['slot' => $slotError])->withInput();
        }

        $historyPage = $customer->role === 'customer'
            ? route('customer.bookings')
            : route('account.profile', ['tab' => 'bookings']);

        return redirect($historyPage)
            ->with('success', 'تم إرسال طلب الحجز. يمكنك دفع العربون بعد موافقة الفني.');
    }

    public function cancel(Request $request, Booking $booking)
    {
        $actor = $request->user();
        DB::transaction(function () use ($actor, $booking) {
            $booking = Booking::query()->with(['vendorService', 'payment'])->lockForUpdate()->findOrFail($booking->id);
            $vendorId = (int) $booking->vendorService->vendor_id;
            $customerId = (int) $booking->customer_id;
            $actorId = (int) $actor->id;
            $byCustomer = $actorId === $customerId;
            abort_unless($actor->status === 'active' && ($byCustomer || $actorId === $vendorId) && $booking->canBeCancelled(), 403);
            abort_if(! $byCustomer && $booking->status === 'pending', 403);

            $now = now();
            $paid = $booking->payment?->status === 'paid' ? (int) round($booking->payment->amount * 100) : 0;
            $price = (int) round($booking->original_price * 100);
            $penalty = $paid > 0 ? ($byCustomer ? min($paid, (int) round($price * 0.30)) : (int) round($price * 0.15)) : 0;
            $vendorAmount = $byCustomer ? intdiv($penalty, 2) : -$penalty;
            $platformAmount = $byCustomer ? $penalty - $vendorAmount : 0;
            $refund = $paid - ($byCustomer ? $penalty : 0);
            if ($booking->deposit_amount !== null) {
                $penalty = $byCustomer && $booking->isLateCancellation() ? $paid : 0;
                $vendorAmount = $penalty;
                $platformAmount = 0;
                $refund = $paid - $penalty;
            }

            $booking->update([
                'status' => 'cancelled',
                'cancelled_at' => $now,
                'cancelled_by' => $actorId,
                'cancellation_penalty' => $penalty / 100,
                'cancellation_refund_amount' => $refund / 100,
                'cancellation_platform_share' => $platformAmount / 100,
            ]);

            if ($paid > 0 && $refund === $paid) {
                $booking->payment->update(['status' => 'refunded']);
            }
            if ($vendorAmount !== 0) {
                $booking->walletTransactions()->create([
                    'vendor_id' => $vendorId,
                    'transaction_type' => $byCustomer ? 'refund_share' : 'penalty',
                    'amount' => $vendorAmount / 100,
                    'description' => $byCustomer ? 'حصة الفني من غرامة إلغاء العميل' : 'غرامة إلغاء الحجز من الفني',
                ]);
            }

            Notification::create([
                'user_id' => $byCustomer ? $vendorId : $customerId,
                'title' => 'تم إلغاء الحجز',
                'message' => "ألغى {$actor->first_name} حجز خدمة {$booking->service_name}.",
                'type' => 'booking',
            ]);
        }, 3);

        return back()->with('success', 'تم إلغاء الحجز وتسجيل التسوية المالية.');
    }
}
