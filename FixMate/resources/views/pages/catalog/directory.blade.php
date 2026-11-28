@extends('layouts.app')
@section('title', $title.'')
@section('content')
@include('components.navigation.navbar')
<main class="container page-head directory-page">
    <h1>{{ $title }}</h1>
    <div class="grid">
        @isset($categories)
            @forelse ($categories as $category)
                <x-catalog.category-card :category="$category" />
            @empty
                <p>{{ __('لا توجد أقسام متاحة حاليًا.') }}</p>
            @endforelse
        @else
            @forelse ($vendors as $vendor)
                <x-catalog.vendor-card :vendor="$vendor" />
            @empty
                <p>{{ __('لا يوجد فنيون متاحون حاليًا.') }}</p>
            @endforelse
        @endisset
    </div>
    {{ ($categories ?? $vendors)->onEachSide(1)->links('components.shared.pager') }}
</main>
@include('components.navigation.footer')
@include('components.navigation.mobile-nav', ['mobileNavRole' => 'public'])
@endsection
