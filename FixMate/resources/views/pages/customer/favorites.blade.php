@extends('layouts.app')
@section('title', __('المفضلة'))
@section('page_id', 'customer-favorites')

@section('content')
@include('components.navigation.navbar')

@include('pages.customer.favorites-parts.styles')

<main class="container favorites-page">
    <section class="favorites-content">
        <header class="favorites-heading">
            <div>
                <h1>{{ __('خدماتك المحفوظة') }}</h1>
                <p>{{ __('كل الخدمات التي أضفتها إلى المفضلة في مكان واحد.') }}</p>
            </div>
            <a class="btn btn-outline" href="{{ route('market.index') }}">{{ __('تصفح الخدمات') }}</a>
        </header>

        <div class="favorites-grid" data-favorites-grid>
            @foreach ($favorites as $favorite)
                @php
                    $item = $favorite->vendorService;
                    $categoryName = $item->service->category->name ?? $item->service->name;
                    $available = in_array($item->id, $availableOffers, true);
                @endphp

                <article class="favorite-product fm-offer-card" data-saved-offer>
                    <x-catalog.favorite-heart :offer="$item" :saved="true" />
                    @if ($available)<a href="{{ route('market.show', $item) }}" aria-label="تفاصيل {{ __($item->service->name) }}">@endif
                        <x-catalog.directory-photo
                            :resolved-picture="$available ? $item->imageUrl() : null"
                            :trade="$categoryName"
                            kind="category"
                        />
                    @if ($available)</a>@endif

                    <div class="favorite-product-body">
                        <span class="favorite-product-category">{{ $categoryName }}</span>
                        <h2>{{ __($item->service->name) }}</h2>
                        <p class="favorite-product-vendor">
                            مقدّم الخدمة: {{ $item->vendor->first_name }} {{ $item->vendor->last_name }}
                        </p>
                        @if ($item->vendor->location)
                            <p class="favorite-product-location">الموقع: {{ $item->vendor->location }}</p>
                        @endif

                        <div class="favorite-product-footer">
                            <strong class="favorite-product-price">{{ number_format($item->price, 2) }} {{ __('د.أ') }}</strong>
                            <div class="favorite-product-actions">
                                @if ($available)
                                    <a class="btn btn-primary btn-sm" href="{{ route('market.show', $item) }}">{{ __('التفاصيل') }}</a>
                                @else
                                    <span class="muted">{{ __('الخدمة غير متاحة') }}</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </article>
            @endforeach
                <div class="favorites-empty" data-favorites-empty @if($favorites->isNotEmpty()) hidden @endif>
                    <h2>{{ __('ما أضفت خدمات للمفضلة بعد') }}</h2>
                    <p class="muted">{{ __('اضغط على أيقونة القلب في بطاقة الخدمة لحفظها هنا.') }}</p>
                    <a class="btn btn-primary" href="{{ route('market.index') }}">{{ __('اكتشف الخدمات') }}</a>
                </div>
        </div>
    </section>
</main>

@include('components.navigation.footer')
@include('components.navigation.mobile-nav', ['mobileNavRole' => 'customer'])
@endsection
