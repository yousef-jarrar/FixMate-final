@extends('layouts.app')
@section('title', __('تقييماتي'))
@section('page_id', 'customer-reviews')
@section('content')
@include('components.navigation.navbar')
<main class="container layout">
    @include('components.navigation.sidebars.customer')
    <div class="dashboard-content">
        <h1>{{ __('تقييماتي') }}</h1>
        <section class="panel">
            @forelse ($reviews as $review)
                <article class="item-row"><div><h2>{{ $review->booking?->service_name ?? 'تقييم خدمة' }}</h2><p>{{ $review->comment }}</p></div><bdi aria-label="{{ $review->rating }} من 5">{{ str_repeat('★', min(5, max(0, (int) $review->rating))) }}</bdi></article>
            @empty
                <p>{{ __('ما عندك تقييمات سابقة.') }}</p>
            @endforelse
            {{ $reviews->onEachSide(1)->links('components.shared.pager') }}
        </section>
    </div>
</main>
@include('components.navigation.footer')
@include('components.navigation.mobile-nav', ['mobileNavRole' => 'customer'])
@endsection
