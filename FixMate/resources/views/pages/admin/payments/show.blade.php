@extends('layouts.app')

@section('title', 'تفاصيل الدفعة')
@section('page_id', 'admin-payments')

@push('styles')
    <x-shared.public-stylesheet file="admin-management.css" />
@endpush

@section('content')
    @include('components.navigation.navbar')

    <div class="container layout">
        @include('components.navigation.sidebars.admin')

        <main class="dashboard-content admin-manage">
            <div class="dash-title">
                <div>
                    <span class="small muted">لوحة الإدارة / المدفوعات</span>
                    <h1>الدفعة #{{ $payment->id }}</h1>
                    <p class="page-intro">{{ $booking?->service_name }}</p>
                </div>
                <a class="admin-action-button btn btn-outline" href="{{ route('admin.payments.index') }}" title="{{ __('رجوع للمدفوعات') }}">
                    <x-admin.action-icon name="previous" />
                    <span class="sr-only" data-admin-action-label>{{ __('رجوع للمدفوعات') }}</span>
                </a>
            </div>

            <div class="details-grid">
                <section class="panel">
                    <h3>بيانات الدفعة</h3>
                    <dl class="details-list">
                        <dt>{{ __('الحالة') }}</dt>
                        <dd><span class="pill {{ $statusColor }}">{{ __($statusLabel) }}</span></dd>
                        <dt>{{ __('المبلغ المدفوع') }}</dt>
                        <dd>{{ number_format($payment->amount, 2) }} {{ __('د.أ') }}</dd>
                        <dt>{{ __('طريقة الدفع') }}</dt>
                        <dd>{{ $methodLabel }}</dd>
                        <dt>{{ __('تاريخ الدفع') }}</dt>
                        <dd>{{ $payment->paid_at?->format('Y-m-d H:i') ?? '—' }}</dd>
                        @if ($payment->balance_paid_at)
                            <dt>{{ __('دفعة المتبقي') }}</dt>
                            <dd>{{ number_format((float) $payment->balance_paid_amount, 2) }} {{ __('د.أ') }} · <bdi>{{ $payment->balance_paid_at->format('Y-m-d H:i') }}</bdi></dd>
                        @endif
                        @if ($booking)
                            <dt>سعر الحجز الكامل</dt>
                            <dd>{{ number_format($booking->original_price, 2) }} {{ __('د.أ') }}</dd>
                            <dt>المتبقي عند الوصول</dt>
                            <dd>{{ number_format($remainingAmount, 2) }} {{ __('د.أ') }}</dd>
                        @endif
                    </dl>
                </section>

                <section class="panel">
                    <h3>الحجز المرتبط</h3>
                    @if ($booking)
                        <dl class="details-list">
                            <dt>{{ __('رقم الحجز') }}</dt>
                            <dd>
                                <a href="{{ route('admin.bookings.show', $booking) }}">#{{ $booking->id }}</a>
                                @if ($booking->trashed())
                                    <span class="pill">مؤرشف</span>
                                @endif
                            </dd>
                            <dt>{{ __('موعد الخدمة') }}</dt>
                            <dd>{{ $booking->booking_date->format('Y-m-d') }} · {{ substr($booking->start_time, 0, 5) }}</dd>
                            <dt>{{ __('العميل') }}</dt>
                            <dd>{{ trim($booking->customer?->first_name . ' ' . $booking->customer?->last_name) ?: '—' }}</dd>
                            <dt>{{ __('المزوّد') }}</dt>
                            <dd>{{ trim($booking->vendorService?->vendor?->first_name . ' ' . $booking->vendorService?->vendor?->last_name) ?: '—' }}</dd>
                            <dt>طلب استرداد</dt>
                            <dd>{{ $booking->refundRequest ? 'يوجد طلب استرداد' : 'لا يوجد' }}</dd>
                        </dl>
                    @else
                        <p class="page-intro">الحجز المرتبط غير موجود.</p>
                    @endif
                </section>
            </div>

            <div class="panel">
                <div class="panel-head">
                    <h3>حركات محفظة المزوّد لهذا الحجز</h3>
                    <span class="results-count">{{ $booking?->walletTransactions->count() ?? 0 }} حركة</span>
                </div>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>{{ __('الرقم') }}</th>
                                <th>النوع</th>
                                <th>{{ __('المبلغ') }}</th>
                                <th>{{ __('الوصف') }}</th>
                                <th>{{ __('التاريخ') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($booking?->walletTransactions ?? [] as $transaction)
                                <tr>
                                    <td>#{{ $transaction->id }}</td>
                                    <td>{{ $transactionTypes[$transaction->transaction_type] ?? $transaction->transaction_type }}</td>
                                    <td>{{ number_format($transaction->amount, 2) }} {{ __('د.أ') }}</td>
                                    <td>{{ $transaction->description ?? '—' }}</td>
                                    <td>{{ $transaction->created_at?->format('Y-m-d H:i') ?? '—' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5">
                                        <div class="empty-state">
                                            <strong>لا توجد حركات بعد</strong>
                                            يُضاف المبلغ لمحفظة المزوّد بعد اكتمال الخدمة وانتهاء مهلة الاعتراض.
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    @include('components.navigation.footer')
    @include('components.navigation.mobile-nav', ['mobileNavRole' => 'admin'])
@endsection
