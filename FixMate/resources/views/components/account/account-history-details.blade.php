<dialog class="hub-dialog" id="history-{{ $booking->id }}" aria-labelledby="history-title-{{ $booking->id }}">
    <div class="dialog-head">
        <h2 id="history-title-{{ $booking->id }}">{{ $tab === 'payments' ? 'تفاصيل الدفعة' : __('تفاصيل الطلب') }} <bdi>#{{ $booking->id }}</bdi></h2>
        <button class="btn btn-outline btn-sm" type="button" data-close-dialog>{{ __('إغلاق') }}</button>
    </div>
    <h3>{{ __($booking->service_name) }}</h3>
    <p>{{ $booking->service_description }}</p>
    <dl class="booking-details">
        <dt>{{ __('الفني') }}</dt><dd>{{ $booking->vendorService->vendor->first_name }} {{ $booking->vendorService->vendor->last_name }}</dd>
        <dt>{{ __('القسم') }}</dt><dd>{{ __($booking->vendorService->service->category->name) }}</dd>
        <dt>{{ __('تاريخ الحجز') }}</dt><dd><bdi>{{ \Illuminate\Support\Carbon::parse($booking->booking_date)->format('d/m/Y') }}</bdi></dd>
        <dt>{{ __('وقت الخدمة') }}</dt><dd><bdi>{{ substr($booking->start_time, 0, 5) }} – {{ substr($booking->end_time, 0, 5) }}</bdi></dd>
        <dt>{{ __('قيمة الطلب') }}</dt><dd><bdi>{{ number_format((float) $booking->original_price, 2) }}</bdi> د.أ</dd>
        <dt>{{ __('حالة الطلب') }}</dt><dd>{{ $statusLabel($booking->status) }}</dd>
        @if ($payment = $booking->payment)
            <dt>{{ __('حالة الدفع') }}</dt><dd>{{ $statusLabel($payment->status) }}</dd>
            <dt>{{ __('المبلغ') }}</dt><dd><bdi>{{ number_format((float) $payment->amount, 2) }}</bdi> د.أ</dd>
            <dt>{{ __('طريقة الدفع') }}</dt><dd>{{ match ($payment->payment_method) { 'card' => 'بطاقة', 'cash' => 'نقدًا', 'simulated' => 'دفع تجريبي', default => $payment->payment_method ?? '—' } }}</dd>
            <dt>{{ __('تاريخ ووقت الدفع') }}</dt><dd><x-booking.dialog-date-time :value="$payment->paid_at" /></dd>
        @endif
    </dl>
    @if ($tab === 'bookings' && ! $payment && in_array($booking->status, ['approved', 'awaiting_payment'], true))
        <a class="btn btn-yellow" href="{{ route('payment.checkout', $booking) }}">{{ __('الدفع') }}</a>
    @endif
    @if ($tab === 'bookings' && $payment)
        <a class="btn btn-outline btn-sm" href="{{ route('payment.invoice', $booking) }}">{{ __('عرض الفاتورة') }}</a>
    @endif
    @if ($tab === 'bookings' && $booking->canPayBalance())
        <a class="btn btn-yellow btn-sm" href="{{ route('payment.checkout', [$booking, 'stage' => 'balance']) }}">{{ __('ادفع المتبقي') }}</a>
    @endif
    @unless ($booking->trashed())
        @include('components.booking.booking-cancellation-action', ['booking' => $booking])
        @include('components.booking.booking-completion-actions', ['booking' => $booking])
    @endunless
</dialog>
@unless ($booking->trashed())
    @include('components.booking.booking-follow-up-dialogs', ['booking' => $booking])
@endunless
