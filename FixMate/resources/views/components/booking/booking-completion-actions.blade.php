@php
    $isRequester = (int) auth()->id() === (int) $booking->customer_id;
    $confirmedByViewer = $isRequester ? $booking->customer_completed_at : $booking->vendor_completed_at;
    $confirmLabel = $isRequester ? __('أؤكد أن الخدمة أُنجزت') : __('أنهيت الخدمة');
@endphp

@if ($booking->acceptsCompletionConfirmation())
    @if ($confirmedByViewer)
        <p class="muted">{{ __('تم تأكيد الاكتمال من طرفك. بانتظار الطرف الآخر.') }}</p>
    @else
        <form method="POST" action="{{ route('booking.completion', $booking) }}">
            @csrf
            <button class="btn btn-yellow btn-sm" type="submit">{{ $confirmLabel }}</button>
        </form>
    @endif
@elseif ($booking->isAwaitingCompletion() && $booking->scheduledEnd())
    <div class="booking-follow-up-actions">
        <button class="btn btn-outline btn-sm" type="button" disabled>{{ $confirmLabel }}</button>
        <p class="muted">{{ __('يتاح تأكيد الإنجاز بعد نهاية الموعد بتوقيت الأردن.') }}
            <bdi>{{ $booking->scheduledEnd()->format('Y-m-d H:i') }}</bdi>
        </p>
    </div>
@endif

@if ($isRequester && $booking->status === 'completed' && $booking->completed_at)
    <div class="booking-follow-up-actions">
        <button class="btn btn-yellow btn-sm" type="button" data-open-dialog="booking-rating-{{ $booking->id }}">{{ __('تقييم الفني') }}</button>
    </div>
    @if ($booking->refundRequest)
        <p class="muted">{{ $booking->refundRequest->status === 'pending' ? 'الاعتراض قيد المراجعة.' : 'تمت مراجعة الاعتراض.' }}</p>
    @endif
@endif

@if ($isRequester && ! $booking->refundRequest && $booking->acceptsObjection())
    <button class="btn btn-outline btn-sm" type="button" data-open-dialog="booking-objection-{{ $booking->id }}">{{ __('الخدمة لم تُنجز') }}</button>
@endif

@if ($isRequester && ! $booking->refundRequest && $booking->acceptsNoShowReport())
    <button class="btn btn-outline btn-sm" type="button" data-open-dialog="booking-objection-{{ $booking->id }}">{{ __('الفني لم يحضر') }}</button>
@endif
