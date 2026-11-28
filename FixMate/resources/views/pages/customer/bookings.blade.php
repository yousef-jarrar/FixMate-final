@extends('layouts.app')
@section('title', __('حجوزاتي'))

@section('content')

@include('pages.catalog.partials.market-assets')

@php
    $statusMap = [
        'pending'   => ['بانتظار موافقة الفني', 'warning'],
        'approved'  => ['بانتظار الدفع',        'info'],
        'awaiting_payment' => ['بانتظار الدفع', 'info'],
        'confirmed' => ['مؤكّد',                'info'],
        'paid' => ['مدفوع', 'info'],
        'in_progress' => ['قيد التنفيذ', 'info'],
        'objection_pending' => ['اعتراض قيد المراجعة', 'warning'],
        'completed' => ['مكتمل',                'success'],
        'rejected'  => ['مرفوض',                'danger'],
        'cancelled' => ['ملغي',                 'muted'],
        'expired'   => ['منتهي — لم يُدفع',     'muted'],
        'closed'    => ['مغلق',                 'muted'],
        'refunded'  => ['مسترد',                'muted'],
    ];
@endphp

@include('components.navigation.navbar')
<div class="profile-layout">
    @include('components.navigation.sidebars.customer')

    <section class="stack">
        @if (session('success'))
            <div class="alert alert-success" role="status">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
        @endif

        <div class="row between">
            <h2>{{ __('حجوزاتي') }}</h2>
            <a href="{{ route('market.index') }}" class="btn btn-primary btn-sm">{{ __('احجز خدمة') }}</a>
        </div>

        @php
            $needsAction = fn ($booking) => in_array($booking->status, ['approved', 'awaiting_payment'], true)
                || ($booking->acceptsCompletionConfirmation() && ! $booking->customer_completed_at);
        @endphp
        @foreach (['تحتاج إجراء' => $current->filter($needsAction), 'القادمة والجارية' => $current->reject($needsAction), 'السابقة' => $past] as $title => $list)
            <h3>{{ $title }}</h3>

            @forelse ($list as $booking)
                @php [$label, $tone] = $statusMap[$booking->status]; @endphp

                <article class="card booking fixmate-booking-card">
                    <div>
                        <div class="row">
                            <strong>{{ __($booking->service_name) }}</strong>
                            <span class="badge badge-{{ $tone }}">{{ $label }}</span>
                        </div>
                        <p class="muted">{{ $booking->vendorService->vendor->first_name }} {{ $booking->vendorService->vendor->last_name }} · #{{ $booking->id }}</p>
                        <p>
                            {{ $booking->booking_date->format('Y-m-d') }} ·
                            <span dir="ltr">{{ substr($booking->start_time, 0, 5) }} – {{ substr($booking->end_time, 0, 5) }}</span> ·
                            <strong>{{ number_format($booking->original_price, 2) }} {{ __('د.أ') }}</strong>
                        </p>
                        @if (in_array($booking->status, ['approved', 'awaiting_payment'], true))
                            <p class="note">ادفع قبل {{ $booking->payment_deadline?->format('Y-m-d H:i') }}</p>
                        @endif
                    </div>

                    <div class="row">
                        @if (in_array($booking->status, ['approved', 'awaiting_payment'], true))
                            <a href="{{ route('payment.checkout', $booking) }}" class="btn btn-primary btn-sm">{{ __('إتمام الدفع') }}</a>
                        @endif

                        @if ($booking->payment)
                            <a href="{{ route('payment.invoice', $booking) }}" class="btn btn-outline btn-sm">{{ __('الفاتورة') }}</a>
                        @endif
                        @if ($booking->canPayBalance())
                            <a href="{{ route('payment.checkout', [$booking, 'stage' => 'balance']) }}" class="btn btn-yellow btn-sm">{{ __('ادفع المتبقي') }}</a>
                        @endif
                    </div>
                    @include('components.booking.booking-cancellation-action', ['booking' => $booking])
                    @include('components.booking.booking-completion-actions', ['booking' => $booking])
                    <a href="{{ route('contact', ['booking' => $booking->id]) }}">{{ __('أبلغ عن مشكلة تتعلق بالسلامة') }}</a>
                </article>
                @include('components.booking.booking-follow-up-dialogs', ['booking' => $booking])

            @empty
                <div class="card empty"><p class="muted">ما في حجوزات {{ $title }}.</p></div>
            @endforelse
        @endforeach
    </section>
</div>
@endsection

