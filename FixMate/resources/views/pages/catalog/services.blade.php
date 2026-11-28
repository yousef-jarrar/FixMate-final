@extends('layouts.app')
@section('title', isset($selectedCategory) && $selectedCategory ? __($selectedCategory->name).' | '.__('الخدمات') : __('الخدمات'))
@section('page_id', 'services')

@section('content')
@include('components.navigation.navbar')

@include('pages.catalog.services-parts.styles')

<main class="services-page">
    @include('pages.catalog.services-parts.search')

    <div class="services-wrap services-layout">
        @include('pages.catalog.services-parts.filters')

        @include('pages.catalog.services-parts.results')
    </div>
</main>

@include('components.navigation.footer')
@include('components.navigation.mobile-nav', ['mobileNavRole' => 'public'])
@endsection
