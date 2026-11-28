@extends('layouts.app')
@section('title', __('طلبات الحجز'))
@section('page_id', 'vendor-bookings')
@section('vendor-workspace', 'true')
@section('content')
    @include('components.navigation.navbar')
    <div class="container layout vendor-workspace">
        @include('components.navigation.sidebars.vendor')
        <main class="vendor-workspace-content">
            <div class="dash-title vendor-page-header">
                <div>
                    <span class="small muted">{{ __('لوحة الفني') }}</span>
                    <h1>{{ __('طلبات الحجز') }}</h1>
                </div>
            </div>

            @if (session('success'))
                <div class="notice" role="status">{{ session('success') }}</div>
            @endif
            @if ($errors->any())
                <div class="notice" role="alert">{{ $errors->first() }}</div>
            @endif

            <section class="panel">
                <h2>{{ __('بانتظار ردك') }}</h2>
                <p>{{ __('عند الموافقة، سيكون لدى العميل 30 دقيقة لإتمام الدفع.') }}</p>

                @forelse ($pendingBookings as $booking)
                    <article class="item-row">
                        <div>
                            <strong>{{ __($booking->service_name) }}</strong>
                            <p class="muted">
                                <a href="{{ route('users.profile.show', $booking->customer) }}">{{ $booking->customer->first_name }} {{ $booking->customer->last_name }}</a>
                                · {{ \Illuminate\Support\Carbon::parse($booking->booking_date)->format('Y-m-d') }}
                                · <span dir="ltr">{{ substr($booking->start_time, 0, 5) }}–{{ substr($booking->end_time, 0, 5) }}</span>
                            </p>
                            <p>{{ number_format((float) $booking->original_price, 2) }} {{ __('د.أ') }}</p>
                            @if ($booking->visit_area)<p class="muted">منطقة الزيارة: {{ $booking->visit_area }}</p>@endif
                        </div>
                        <div class="vendor-booking-actions">
                            <form method="POST" action="{{ route('vendor.vendor-bookings.update', $booking) }}">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="approved">
                                <button class="btn btn-yellow btn-sm" type="submit">{{ __('قبول') }}</button>
                            </form>
                            
                            <form method="POST" action="{{ route('vendor.vendor-bookings.update', $booking) }}">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="rejected">
                                <button class="btn btn-outline btn-sm" type="submit">{{ __('رفض') }}</button>
                            </form>
                        </div>
                    </article>
                @empty
                    <p class="vendor-empty">{{ __('ما عندك طلبات جديدة بانتظار الرد.') }}</p>
                @endforelse
            </section>
            <section class="panel">
                <h2>{{ __('حجوزات أخرى') }}</h2>
                @forelse ($otherBookings as $booking)
                    @php
                        [$statusLabel, $statusTone] = match ($booking->status) {
                            'approved' => ['بانتظار الدفع', 'info'],
                            'confirmed' => ['مؤكد', 'info'],
                            'in_progress' => ['قيد التنفيذ', 'warning'],
                            'completed' => ['مكتمل', 'success'],
                            'rejected' => ['مرفوض', 'danger'],
                            'cancelled' => ['ملغي', 'muted'],
                            'expired' => ['منتهي', 'muted'],
                            'refunded' => ['مسترد', 'muted'],
                            'objection_pending' => ['اعتراض قيد المراجعة', 'warning'],
                            'closed' => ['مغلق', 'muted'],
                            'paid' => ['مدفوع', 'info'],
                            'awaiting_payment' => ['بانتظار الدفع', 'info'],
                            default => [$booking->status, 'muted'],
                        };
                    @endphp
                    <article class="item-row">
                        <div>
                            <strong>{{ __($booking->service_name) }}</strong>
                            <p class="muted">
                                <a href="{{ route('users.profile.show', $booking->customer) }}">{{ $booking->customer->first_name }} {{ $booking->customer->last_name }}</a>
                                · {{ \Illuminate\Support\Carbon::parse($booking->booking_date)->format('Y-m-d') }}
                                · <span dir="ltr">{{ substr($booking->start_time, 0, 5) }}–{{ substr($booking->end_time, 0, 5) }}</span>
                            </p>
                            @if ($booking->status === 'approved' && $booking->payment_deadline)
                                <p class="muted">آخر موعد للدفع: {{ \Illuminate\Support\Carbon::parse($booking->payment_deadline)->format('Y-m-d H:i') }}</p>
                            @endif
                            @if ($booking->visit_area)<p class="muted">منطقة الزيارة: {{ $booking->visit_area }}</p>@endif
                            @if (in_array($booking->status, ['confirmed', 'paid', 'in_progress'], true))
                                @if ($booking->visit_notes)<p>{{ $booking->visit_notes }}</p>@endif
                                @if ($booking->visit_latitude !== null && $booking->visit_longitude !== null)
                                    <a class="btn btn-outline btn-sm" target="_blank" rel="noopener noreferrer"
                                       href="https://www.google.com/maps/dir/?{{ http_build_query(['api' => 1, 'destination' => $booking->visit_latitude.','.$booking->visit_longitude]) }}">{{ __('افتح الاتجاهات') }}</a>
                                @endif
                            @endif
                            @include('components.booking.booking-completion-actions', ['booking' => $booking])
                            @include('components.booking.booking-cancellation-action', ['booking' => $booking])
                            @if ($booking->status === 'completed' && $booking->completed_at)
                                @if ($booking->payment?->status === 'paid')
                                    <p class="muted">{{ $booking->remainingAmount() > 0 ? __('بانتظار تسديد المتبقي') : __('مدفوعة بالكامل') }}</p>
                                @endif
                                <a href="{{ route('vendor.reviews') }}" class="btn btn-outline btn-sm">{{ __('تقييم العميل') }}</a>
                            @endif
                        </div>
                        <span class="badge badge-{{ $statusTone }}">{{ __($statusLabel) }}</span>
                    </article>
                @empty
                    <p class="vendor-empty">{{ __('ما في حجوزات أخرى لعرضها.') }}</p>
                @endforelse
            </section>
        </main>
    </div>
    @include('components.navigation.footer')
    @include('components.navigation.mobile-nav', ['mobileNavRole' => 'vendor'])
@endsection



