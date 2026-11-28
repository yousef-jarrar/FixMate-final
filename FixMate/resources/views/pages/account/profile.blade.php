@extends('layouts.app')
@section('title', __('ملفي الشخصي'))
@section('content')
@include('components.navigation.navbar')
<main class="container page-head">
    <header class="technician-hero">
        <x-account.account-picture :account="$account" class="account-profile-avatar" />
        <div class="technician-heading">
            <h1>{{ $account->first_name }} {{ $account->last_name }}</h1>
            <p>{{ $account->location }}</p>
            @include('components.account.account-picture-editor')
            @include('components.account.account-details-editor')
        </div>
    </header>
    <x-account.account-tabs :tab="$tab" :tabs="['overview' => 'معلوماتي', 'bookings' => 'طلباتي']" route-name="account.profile" />
    @if ($entries)
        <x-account.account-history :tab="$tab" :entries="$entries" :filters="$filters" :categories="$historyCategories" route-name="account.profile" />
    @else
    <section class="section">
        <div class="panel">
            <h2>{{ __('معلومات الحساب') }}</h2>
            <dl class="booking-details">
                <dt>{{ __('البريد الإلكتروني') }}</dt><dd><bdi>{{ $account->email }}</bdi></dd>
                <dt>{{ __('رقم الهاتف') }}</dt><dd><bdi>{{ $account->phone }}</bdi></dd>
            </dl>
        </div>
    </section>
    @endif
</main>
@include('components.navigation.footer')
@include('components.navigation.mobile-nav', ['mobileNavRole' => 'public'])
@endsection

