@if ((int) auth()->id() === (int) $booking->customer_id && $booking->status === 'completed' && $booking->completed_at)
    <dialog class="hub-dialog booking-follow-up-dialog" id="booking-rating-{{ $booking->id }}" aria-labelledby="booking-rating-title-{{ $booking->id }}">
        <div class="dialog-head">
            <h2 id="booking-rating-title-{{ $booking->id }}">{{ __('تقييم الفني') }}</h2>
            <button class="btn btn-outline btn-sm" type="button" data-close-dialog>{{ __('إغلاق') }}</button>
        </div>
        <p class="muted">{{ __($booking->service_name) }}</p>
        <form method="POST" action="{{ route('booking.review', $booking) }}">
            @csrf
            <fieldset class="rating-stars">
                <legend>{{ __('اختر عدد النجوم') }}</legend>
                <div>
                    @for ($star = 5; $star >= 1; $star--)
                        <label>
                            <input class="sr-only" type="radio" name="rating" value="{{ $star }}" required aria-label="{{ $star }} من 5">
                            <span aria-hidden="true">★</span>
                        </label>
                    @endfor
                </div>
            </fieldset>
            <div class="field">
                <label for="rating-comment-{{ $booking->id }}">{{ __('تعليق (اختياري)') }}</label>
                <textarea id="rating-comment-{{ $booking->id }}" name="comment" rows="3" maxlength="2000"></textarea>
            </div>
            <button class="btn btn-yellow" type="submit">{{ __('حفظ التقييم') }}</button>
        </form>
    </dialog>
@endif
@php($noShow = $booking->acceptsNoShowReport())
@if ((int) auth()->id() === (int) $booking->customer_id && ! $booking->refundRequest && ($booking->acceptsObjection() || $noShow))
        <dialog class="hub-dialog booking-follow-up-dialog" id="booking-objection-{{ $booking->id }}" aria-labelledby="booking-objection-title-{{ $booking->id }}">
            <div class="dialog-head">
                <h2 id="booking-objection-title-{{ $booking->id }}">{{ $noShow ? 'الإبلاغ عن عدم حضور الفني' : 'إرسال اعتراض' }}</h2>
                <button class="btn btn-outline btn-sm" type="button" data-close-dialog>{{ __('إغلاق') }}</button>
            </div>
            <p class="muted">{{ __($booking->service_name) }}</p>
            <form method="POST" action="{{ route('booking.objection', $booking) }}" enctype="multipart/form-data">
                @csrf
                @if ($noShow) <input type="hidden" name="is_no_show" value="1"> @endif
                <div class="field">
                    <label for="objection-reason-{{ $booking->id }}">{{ __('سبب الاعتراض') }}</label>
                    <textarea id="objection-reason-{{ $booking->id }}" name="reason" rows="4" maxlength="2000" required></textarea>
                </div>
                <div class="field">
                    <label for="objection-evidence-{{ $booking->id }}">{{ __('صورة توضح المشكلة (اختيارية)') }}</label>
                    <input id="objection-evidence-{{ $booking->id }}" name="evidence" type="file" accept="image/jpeg,image/png,image/webp">
                    <small>حتى 5 ميغابايت. تراجع الإدارة المرفق مع تفاصيل الحجز.</small>
                </div>
                <button class="btn btn-yellow" type="submit">{{ __('إرسال للإدارة') }}</button>
            </form>
        </dialog>
@endif
