@extends('layouts.app')
@section('title', __('دفع قيمة الحجز'))
@section('page_id', 'checkout')
@section('content')
@include('components.navigation.navbar')
@php
    $total = round((float) $booking->original_price, 2);
    $due = $payBalance ? $booking->remainingAmount() : (float) ($booking->deposit_amount ?? $booking->original_price);
    $deadlineIso = $payBalance ? null : $booking->payment_deadline?->toIso8601String();
@endphp

<main class="container payment-page" id="main-content">
    <a class="payment-back" href="{{ route('market.index') }}">{{ __('← العودة إلى الخدمات') }}</a>
    <header class="payment-heading">
        <h1>{{ $payBalance ? __('ادفع المتبقي') : __('تأكيد الحجز والدفع') }}</h1>
        <p>{{ $payBalance ? __('سدّد المبلغ المتبقي بعد إنجاز الخدمة.') : ($booking->deposit_amount === null ? __('ادفع كامل قيمة الخدمة لتأكيد الحجز.') : __('ادفع العربون لتأكيد الحجز.')) }}</p>
    </header>

    @if ($errors->any())
        <div class="notice payment-error" role="alert">{{ $errors->first() }}</div>
    @endif

    <div class="payment-grid">
        <section class="panel payment-panel" aria-labelledby="booking-summary">
            <h2 id="booking-summary">{{ __('ملخص الحجز') }}</h2>
            <dl class="payment-summary">
                <div><dt>{{ __('الخدمة') }}</dt><dd>{{ __($booking->service_name) }}</dd></div>
                <div><dt>{{ __('مقدّم الخدمة') }}</dt><dd>{{ $booking->vendorService->vendor->first_name }} {{ $booking->vendorService->vendor->last_name }}</dd></div>
                <div><dt>{{ __('الموعد') }}</dt><dd><bdi>{{ $booking->booking_date->format('Y-m-d') }}</bdi> · <bdi>{{ substr($booking->start_time, 0, 5) }}</bdi></dd></div>
                <div><dt>{{ __('قيمة الخدمة كاملة') }}</dt><dd><bdi>{{ number_format($total, 2) }}</bdi> د.أ</dd></div>
                @if ($payBalance)
                    <div><dt>{{ __('المبلغ المدفوع') }}</dt><dd><bdi>{{ number_format((float) $booking->payment->amount, 2) }}</bdi> {{ __('د.أ') }}</dd></div>
                @elseif ($booking->deposit_amount !== null)
                    <div><dt>{{ __('المتبقي بعد دفع العربون') }}</dt><dd><bdi>{{ number_format($total - $due, 2) }}</bdi> د.أ</dd></div>
                @endif
            </dl>
            @if (! $payBalance && $booking->deposit_amount !== null)
                <p class="payment-help">{{ __('يُردّ العربون عند إلغاء الفني، أو إذا ألغيتَ حتى مرور ساعة على موعد الزيارة. بعد المهلة يُحتسب العربون تكلفة الإلغاء.') }}</p>
            @endif
        </section>

        <section class="panel payment-panel" aria-labelledby="payment-confirmation">
            <h2 id="payment-confirmation">{{ __('تأكيد الدفع') }}</h2>
            <div class="payment-amount">
                <span>{{ $payBalance ? __('المبلغ المتبقي') : ($booking->deposit_amount === null ? __('المبلغ المطلوب') : __('العربون المطلوب')) }}</span>
                <strong><bdi>{{ number_format($due, 2) }}</bdi> د.أ</strong>
            </div>
            <div class="notice payment-error" id="expired-message" role="status" hidden>{{ __('انتهت مهلة الدفع. ارجع للحجوزات واختر موعدًا آخر.') }}</div>
            <form id="checkout-form" @if ($deadlineIso) data-deadline="{{ $deadlineIso }}" @endif method="POST" action="{{ route('payment.store', $booking) }}" autocomplete="off">
                @csrf
                <input type="hidden" name="payment_method" value="card">
                @if ($payBalance)
                    <input type="hidden" name="payment_stage" value="balance">
                @endif
                <p class="payment-help">{{ __('الدفع تجريبي والبطاقة معبّأة ببيانات اختبار. لا يُخصم أي مبلغ.') }}</p>
                <div class="field">
                    <label for="card_name">{{ __('الاسم على البطاقة التجريبية') }}</label>
                    <input id="card_name" name="card_name" value="بطاقة اختبار FixMate" maxlength="100" required>
                </div>
                <div class="field">
                    <label for="card_number">{{ __('رقم البطاقة التجريبية') }}</label>
                    <input id="card_number" name="card_number" dir="ltr" inputmode="numeric" maxlength="19" value="4242 4242 4242 4242" required>
                </div>
                <button class="btn btn-yellow payment-submit" type="submit">{{ __('ادفع') }} <bdi>{{ number_format($due, 2) }}</bdi> {{ app()->isLocale('en') ? 'JOD' : 'د.أ' }}</button>
                @if ($deadlineIso)
                    <p class="payment-deadline">{{ __('الوقت المتبقي للدفع') }} <bdi id="countdown" role="timer"></bdi></p>
                @endif
            </form>
        </section>
    </div>
</main>


@include('components.navigation.footer')
@include('components.navigation.mobile-nav', ['mobileNavRole' => 'public'])
@endsection
