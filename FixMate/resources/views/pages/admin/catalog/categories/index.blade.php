@extends('layouts.app')

@section('title', __('الأقسام'))
@section('page_id', 'admin-categories')

@push('styles')
    <x-shared.public-stylesheet file="admin-management.css" />
@endpush

@section('content')
    @include('components.navigation.navbar')

    <div class="container layout">
        @include('components.navigation.sidebars.admin')

        <main class="dashboard-content admin-manage"
              id="category-dashboard"
              @if (Route::has('api.admin.categories.destroy')) data-delete-url="{{ route('api.admin.categories.destroy', '__category__') }}" @endif
              @if (Route::has('api.admin.categories.index')) data-api-url="{{ route('api.admin.categories.index') }}" @endif>
            <div class="dash-title">
                <div>
                    <span class="small muted">{{ __('لوحة الإدارة') }}</span>
                    <h1>{{ __('الأقسام') }}</h1>
                    <p class="page-intro">إدارة أقسام الخدمات التي تظهر للعملاء في الموقع.</p>
                </div>
                <a href="{{ route('admin.categories.create') }}" class="admin-action-button btn btn-yellow" title="{{ __('إضافة قسم جديد') }}">
                    <x-admin.action-icon name="add" />
                    <span class="sr-only" data-admin-action-label>{{ __('إضافة قسم جديد') }}</span>
                </a>
            </div>

            @include('pages.admin.partials.flash-messages')

            <form id="category-search-form" method="GET" action="{{ route('admin.categories') }}" class="panel hub-filters">
                <div class="field">
                    <label for="category-search">بحث باسم القسم</label>
                    <input id="category-search" name="q" value="{{ $search }}" maxlength="100" placeholder="مثال: سباكة">
                </div>
                <div class="filter-actions">
                    <button class="admin-action-button btn btn-yellow" type="submit" title="{{ __('بحث') }}">
                        <x-admin.action-icon name="search" />
                        <span class="sr-only" data-admin-action-label>{{ __('بحث') }}</span>
                    </button>
                    <a class="admin-action-button btn btn-outline" href="{{ route('admin.categories') }}" data-clear-category-search title="{{ __('مسح') }}">
                        <x-admin.action-icon name="reset" />
                        <span class="sr-only" data-admin-action-label>{{ __('مسح') }}</span>
                    </a>
                </div>
            </form>

            <p class="muted" id="category-load-status" role="status" hidden></p>
            <div data-category-results>
                @include('pages.admin.catalog.categories.partials.results')
            </div>
        </main>
    </div>

    @include('components.navigation.footer')
    @include('components.navigation.mobile-nav', ['mobileNavRole' => 'admin'])
@endsection
