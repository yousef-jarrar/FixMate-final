@extends('layouts.app')
@section('title', __('فاتورة الحجز'))
@section('page_id', 'invoice')
@section('content')
@include('components.navigation.navbar')
@php
    $total = round((float) $booking->original_price, 2);
    $paid = round((float) ($booking->payment->amount ?? 0), 2);
    $remaining = max(0, round($total - $paid, 2));
    $invoiceNumber = $booking->invoice_number ?? ('SH-' . str_pad((string) $booking->id, 6, '0', STR_PAD_LEFT));
@endphp
<main class="invoice-page" id="main-content">
<div class="invoice-actions"><a class="invoice-back" href="{{ route('market.index') }}">{{ __('← العودة إلى الخدمات') }}</a><button class="btn btn-outline" type="button" data-print-invoice>{{ __('طباعة / حفظ PDF') }}</button></div>
<article class="invoice-paper"><header class="invoice-head"><div><h1>{{ config('app.site_name') }}</h1><p>{{ __('فاتورة حجز خدمة') }}</p></div><div class="invoice-meta"><h2>{{ __('فاتورة') }}</h2><p>رقم الفاتورة: {{ $invoiceNumber }}</p><p>تاريخ الدفع: {{ $booking->payment->paid_at?->format('Y-m-d H:i') ?? '—' }}</p>@if ($booking->cancellation_refund_amount !== null)<strong>{{ __('الحجز ملغى') }}</strong>@elseif ($booking->payment->status === 'paid')<strong>{{ $remaining > 0 ? __('مدفوعة جزئيًا') : __('مدفوعة بالكامل') }}</strong>@endif</div></header>
<div class="invoice-content"><section class="invoice-parties"><div class="invoice-party"><span>{{ __('العميل') }}</span><strong>{{ $booking->customer->first_name }} {{ $booking->customer->last_name }}</strong><p>{{ $booking->customer->email }}</p><p dir="ltr">{{ $booking->customer->phone ?? '—' }}</p></div><div class="invoice-party"><span>{{ __('مقدّم الخدمة') }}</span><strong>{{ $booking->vendorService->vendor->first_name }} {{ $booking->vendorService->vendor->last_name }}</strong><p>{{ $booking->vendorService->vendor->location ?? '—' }}</p><p dir="ltr">{{ $booking->vendorService->vendor->phone ?? '—' }}</p></div></section>
<div class="table-wrap"><table><thead><tr><th>{{ __('الخدمة') }}</th><th>{{ __('التاريخ') }}</th><th>{{ __('الوقت') }}</th><th>{{ __('قيمة الخدمة') }}</th></tr></thead><tbody><tr><td><strong>{{ __($booking->service_name) }}</strong>@if($booking->service_description)<p>{{ \Illuminate\Support\Str::limit($booking->service_description,160) }}</p>@endif</td><td>{{ $booking->booking_date->format('Y-m-d') }}</td><td dir="ltr">{{ substr($booking->start_time,0,5) }} – {{ substr($booking->end_time,0,5) }}</td><td>{{ number_format($total,2) }} {{ __('د.أ') }}</td></tr></tbody></table></div>
<section class="invoice-sum">
    <div><span>{{ __('إجمالي الفاتورة') }}</span><strong>{{ number_format($total, 2) }} {{ __('د.أ') }}</strong></div>
    @if ($booking->payment->balance_paid_at)
        <div><span>{{ __('العربون') }}</span><strong>{{ number_format($paid - (float) $booking->payment->balance_paid_amount, 2) }} {{ __('د.أ') }}</strong></div>
        <div><span>{{ __('دفعة المتبقي') }} <bdi>{{ $booking->payment->balance_paid_at->format('Y-m-d H:i') }}</bdi></span><strong>{{ number_format((float) $booking->payment->balance_paid_amount, 2) }} {{ __('د.أ') }}</strong></div>
    @endif
    <div class="paid"><span>{{ __('المبلغ المدفوع') }}</span><strong>{{ number_format($paid, 2) }} {{ __('د.أ') }}</strong></div>
    @if ($booking->cancellation_refund_amount !== null)
        <div><span>{{ __('المبلغ المسترد بعد الإلغاء') }}</span><strong>{{ number_format($booking->cancellation_refund_amount, 2) }} {{ __('د.أ') }}</strong></div>
    @elseif ($remaining > 0)
        <div class="left"><span>{{ __('المبلغ المتبقي') }}</span><strong>{{ number_format($remaining, 2) }} {{ __('د.أ') }}</strong></div>
    @endif
</section>
@if ($booking->canPayBalance())
    <a class="btn btn-yellow" href="{{ route('payment.checkout', [$booking, 'stage' => 'balance']) }}">{{ __('ادفع المتبقي') }}</a>
@endif
</div></article></main>
@include('components.navigation.footer')
@endsection
