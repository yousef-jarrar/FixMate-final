@extends('layouts.app')
@section('title', __('الرئيسية'))
@section('page_id', 'index')
@section('content')
@include('components.navigation.navbar')

<main class="fixmate-home" id="main-content">
    @include('pages.site.home-parts.hero')

    <nav class="fm-service-nav fm-shell" aria-label="الوصول السريع">
        <a href="#categories">{{ __('أقسام الصيانة') }} <span aria-hidden="true">←</span></a>
        <a href="{{ route('vendors.index') }}">{{ __('دليل الفنيين') }} <span aria-hidden="true">←</span></a>
        <a href="#how-it-works">{{ __('خطوات الحجز') }} <span aria-hidden="true">←</span></a>
    </nav>

    @include('pages.site.home-parts.categories')

    @include('pages.site.home-parts.diagnosis')

    @include('pages.site.home-parts.technician-carousel')

    @include('pages.site.home-parts.booking-and-help')
</main>

@include('components.navigation.footer')
@include('components.navigation.mobile-nav', ['mobileNavRole' => 'public'])
@endsection
