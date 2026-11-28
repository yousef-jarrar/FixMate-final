@extends('layouts.app')

@section('title', __('الملف الشخصي'))

@section('content')
    @include('components.navigation.navbar')

    <main class="container page-head">
        <header class="technician-hero">
            <x-account.account-picture :account="$user" class="account-profile-avatar" />
            <div class="technician-heading">
                <h1>{{ $user->first_name }} {{ $user->last_name }}</h1>
                <p>{{ $user->location }}</p>
            </div>
        </header>

        <section class="section">
            <div class="panel">
                <h2>{{ __('معلومات الحساب') }}</h2>
                <dl class="booking-details">
                    <dt>{{ __('نوع الحساب') }}</dt>
                    <dd>{{ match ($user->role) { 'admin' => 'أدمن', 'vendor' => __('فني'), 'customer' => __('عميل'), default => $user->role } }}</dd>
                    <dt>{{ __('الحالة') }}</dt>
                    <dd>{{ $user->status === 'active' ? 'فعال' : 'غير فعال' }}</dd>
                    <dt>{{ __('الموقع') }}</dt>
                    <dd>{{ $user->location ?: __('غير محدد') }}</dd>
                    @if (auth()->user()->role === 'admin')
                        <dt>{{ __('البريد الإلكتروني') }}</dt>
                        <dd><bdi>{{ $user->email }}</bdi></dd>
                        <dt>{{ __('رقم الهاتف') }}</dt>
                        <dd><bdi>{{ $user->phone ?: __('غير محدد') }}</bdi></dd>
                    @endif
                </dl>
                @if ($user->role === 'vendor' && $user->status === 'active' && $user->vendorProfile?->application_status === 'approved')
                    <a class="btn btn-outline" href="{{ route('provider.show', $user) }}">عرض ملف الفني وخدماته</a>
                @endif
            </div>
        </section>
    </main>

    @include('components.navigation.footer')
    @include('components.navigation.mobile-nav', ['mobileNavRole' => 'public'])
@endsection
