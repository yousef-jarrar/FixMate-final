@extends('layouts.app')

@section('title', __($vendorService->service->name))
@section('page_id', 'service-details')

@section('content')
@include('components.navigation.navbar')

@php

    $categoryName = $vendorService->service->category->name ?? '';
    $cover = $vendorService->imageUrl() ?? \App\Services\VendorOfferImage::fallback($categoryName);

    $isCustomer = auth()->check()
        && auth()->user()->role === 'customer';
    $canBook = auth()->check() && auth()->user()->status === 'active' && (int) auth()->id() !== (int) $vendor->id;

     
    $bookableDays = collect($days)
        ->filter(fn ($day) => $day['ranges'] !== [])
        ->keyBy(fn ($day) => $day['date']->day);
    $hasSlots = $bookableDays->isNotEmpty();
    $visitArea = request()->query('area');
    $visitArea = is_string($visitArea) ? mb_substr($visitArea, 0, 100) : '';
    $selectedArea = is_string(old('visit_area')) ? old('visit_area') : $visitArea;
    $legacyAreas = array_diff($vendor->vendorProfile?->service_areas ?? [], array_keys(\App\Services\JordanAreas::names()));
    $calendarLink = fn ($month) => route('market.show', [$vendorService, 'month' => $month->format('Y-m')] + ($visitArea !== '' ? ['area' => $visitArea] : [])).'#booking';

@endphp

@include('pages.catalog.service-details-parts.styles')

<main class="service-details-page">
    <div class="sd-container">
        <p class="sd-breadcrumb">
            <a href="{{ route('home') }}">{{ __('الرئيسية') }}</a>
            ‹
            <a href="{{ route('market.index') }}">{{ __('الخدمات') }}</a>
            {{ __('‹ تفاصيل الخدمة') }}
        </p>

        @if ($errors->any())
            <div class="sd-error">{{ $errors->first() }}</div>
        @endif

        <div class="sd-layout">
            <div class="sd-main">
                @include('pages.catalog.service-details-parts.description')


            </div>

            @include('pages.catalog.service-details-parts.offer-sidebar')
        </div>

        @if ($canBook)
            @include('pages.catalog.service-details-parts.booking')
        @endif

        @include('pages.catalog.service-details-parts.reviews')
    </div>
</main>

@include('components.navigation.footer')
@include('components.navigation.mobile-nav', ['mobileNavRole' => 'public'])
@if ($canBook && $hasSlots)
    @push('styles')
        <x-shared.public-stylesheet file="leaflet/leaflet.css" />
    @endpush
    <script defer src="{{ asset('assets/leaflet/leaflet.js') }}"></script>
@endif
@endsection
