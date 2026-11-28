<?php

namespace App\Http\Controllers\Booking;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Notification;
use App\Models\Payment;
use App\Models\WalletTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    


    public function store(Request $request, Booking $booking)
    {
        $payBalance = $request->input('payment_stage') === 'balance';
        abort_unless(
            $booking->customer_id === $request->user()->id
            && ($payBalance ? $booking->canPayBalance() : (
                in_array($booking->status, ['approved', 'awaiting_payment'], true)
                && $booking->scheduledStart()?->isFuture() && ! $booking->payment()->exists()
            )),
            403
        );

         
        $request->merge([
            'card_number' => preg_replace(
                '/\s+/',
                '',
                (string) $request->input('card_number')
            ),
        ]);

        $data = $request->validate([
            'payment_stage' => ['sometimes', 'in:initial,balance'],
            'payment_method' => ['required', 'in:card'],
            'card_name' => ['required', 'string', 'max:100'],
            'card_number' => ['required', 'digits:16'],
        ], [
            'card_name.required' => 'أدخل اسم حامل البطاقة التجريبية.',
            'card_name.string' => 'أدخل اسمًا صالحًا للبطاقة التجريبية.',
            'card_name.max' => 'اسم حامل البطاقة يجب ألّا يتجاوز 100 حرف.',
            'card_number.required' => 'أدخل رقم البطاقة التجريبية.',
            'card_number.digits' => 'رقم البطاقة التجريبية يجب أن يتكوّن من 16 رقمًا.',
        ]);

        if ($payBalance) {
            return $this->storeBalance($booking, (int) $request->user()->id);
        }

        $result = DB::transaction(function () use ($booking, $data) {
            $lockedBooking = Booking::query()
                ->lockForUpdate()
                ->findOrFail($booking->id);

            abort_unless(
                $lockedBooking->customer_id === auth()->id()
                && in_array($lockedBooking->status, ['approved', 'awaiting_payment'], true)
                && $lockedBooking->scheduledStart()?->isFuture(),
                403
            );

            if ($lockedBooking->payment()->exists()) {
                return 'already_paid';
            }

            if (
                $lockedBooking->payment_deadline
                && $lockedBooking->payment_deadline->lte(now())
            ) {
                $lockedBooking->update(['status' => 'expired']);

                return 'expired';
            }

            Payment::create([
                'booking_id' => $lockedBooking->id,
                'amount' => $lockedBooking->deposit_amount ?? $lockedBooking->original_price,
                'payment_method' => $data['payment_method'],
                'status' => 'paid',
                'paid_at' => now(),
            ]);

            $lockedBooking->update(['status' => 'confirmed']);

            Notification::create([
                'user_id' => $lockedBooking->vendorService->vendor_id,
                'title' => 'تم تأكيد الحجز',
                'message' => "تم تسجيل دفعة تأكيد حجز {$lockedBooking->service_name}.",
                'type' => 'payment',
            ]);

            Notification::create([
                'user_id' => $lockedBooking->customer_id,
                'title' => 'تم تأكيد الحجز',
                'message' => "تم تسجيل دفعة تأكيد حجز {$lockedBooking->service_name}.",
                'type' => 'payment',
            ]);

            return 'paid';
        });

        if ($result === 'expired') {
            return redirect()
                ->route('market.index')
                ->with('error', 'انتهت مهلة الدفع وأصبح الموعد متاحًا للحجز.');
        }

        return redirect()
            ->route('payment.invoice', $booking)
            ->with('success', 'تم تأكيد الحجز وتسجيل الدفعة.');
    }

    private function storeBalance(Booking $booking, int $customerId)
    {
        DB::transaction(function () use ($booking, $customerId) {
            $current = Booking::query()->lockForUpdate()->findOrFail($booking->id);
            $current->setRelation('payment', $current->payment()->lockForUpdate()->first());
            abort_unless((int) $current->customer_id === $customerId && $current->canPayBalance()
                && ! $current->refundRequest()->where('status', '!=', 'rejected')->exists(), 403);

            $amount = $current->remainingAmount();
            $current->payment->update([
                'amount' => $current->original_price,
                'balance_paid_amount' => $amount,
                'balance_paid_at' => now(),
            ]);

            $vendorId = $current->vendorService->vendor_id;
            if ($current->walletTransactions()->whereIn('transaction_type', ['credit', 'payout'])->exists()) {
                WalletTransaction::create([
                    'vendor_id' => $vendorId,
                    'booking_id' => $current->id,
                    'transaction_type' => 'credit',
                    'amount' => $amount,
                    'description' => 'تحرير المتبقي بعد تسديد كامل الحجز',
                ]);
            }
            Notification::create([
                'user_id' => $vendorId,
                'title' => 'تم تسديد كامل الحجز',
                'message' => "سجّل FixMate دفعة المتبقي لحجز {$current->service_name}.",
                'type' => 'payment',
            ]);
        }, 3);

        return redirect()->route('payment.invoice', $booking)->with('success', __('تم تسديد كامل قيمة الحجز.'));
    }

    


    public function checkout(Request $request, Booking $booking)
    {
        abort_unless($booking->customer_id === $request->user()->id, 403);
        $payBalance = $request->query('stage') === 'balance';
        if ($payBalance) {
            abort_unless($booking->canPayBalance()
                && ! $booking->refundRequest()->where('status', '!=', 'rejected')->exists(), 403);
            $booking->load('vendorService.vendor');

            return view('pages.booking.checkout', compact('booking', 'payBalance'));
        }

        if (
            $booking->payment_deadline
            && $booking->payment_deadline->lte(now())
            && in_array($booking->status, ['approved', 'awaiting_payment'], true)
            && ! $booking->payment()->exists()
        ) {
            return redirect()
                ->route('market.index')
                ->with('error', 'انتهت مهلة الدفع وأصبح الموعد متاحًا للحجز.');
        }

        abort_unless(
            in_array($booking->status, ['approved', 'awaiting_payment'], true)
            && $booking->scheduledStart()?->isFuture()
            && ! $booking->payment()->exists(),
            403
        );

        $booking->load('vendorService.vendor');

        return view('pages.booking.checkout', compact('booking', 'payBalance'));
    }

    


    public function invoice(Request $request, Booking $booking)
    {
        abort_unless(
            $booking->customer_id === $request->user()->id
            && $booking->payment()->exists(),
            403
        );

        $booking->load([
            'customer',
            'vendorService.vendor',
            'payment',
        ]);

        return view('pages.booking.invoice', compact('booking'));
    }
}
