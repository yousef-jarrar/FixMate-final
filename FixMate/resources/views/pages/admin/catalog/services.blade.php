@extends('layouts.app')
@section('title', __('كتالوج الخدمات'))
@section('page_id', 'admin-services')
@push('styles')
    <meta name="turbo-visit-control" content="reload">
@endpush
@section('content')
    @include('components.navigation.navbar')

    <div class="container layout">
        @include('components.navigation.sidebars.admin')

        <main class="admin-services-page" id="admin-services"
              data-service-actions="{{ json_encode([
                'create' => Route::has('api.admin.services.store') ? route('api.admin.services.store') : null,
                'edit' => Route::has('api.admin.services.update') ? route('api.admin.services.update', '__SERVICE_ID__') : null,
                'toggle' => Route::has('api.admin.services.status') ? route('api.admin.services.status', '__SERVICE_ID__') : null,
                'delete' => Route::has('api.admin.services.destroy') ? route('api.admin.services.destroy', '__SERVICE_ID__') : null,
            ]) }}"
              @if (Route::has('api.admin.services.index')) data-service-api="{{ route('api.admin.services.index') }}" @endif>
            <div class="dash-title services-heading">
                <div>
                    <span class="small muted">{{ __('لوحة الإدارة') }}</span>
                    <h1>{{ __('كتالوج الخدمات') }}</h1>
                    <p class="muted">إدارة الخدمات وصورها وأقسامها وحالة ظهورها على الموقع.</p>
                </div>
                <button type="button" class="admin-action-button services-btn services-btn-primary" data-service-open="create" title="{{ __('إضافة خدمة جديدة') }}">
                    <x-admin.action-icon name="add" />
                    <span class="sr-only" data-admin-action-label>{{ __('إضافة خدمة جديدة') }}</span>
                </button>
            </div>

            @if (session('success'))
                <div class="services-alert services-alert-success" role="status">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="services-alert services-alert-error" role="alert">{{ session('error') }}</div>
            @endif
            @if ($errors->any())
                <ul class="services-alert services-alert-error" role="alert">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            @endif

            <form id="service-filter-form" class="panel hub-filters" method="GET" action="{{ route('admin.admin-services') }}">
                <div class="field">
                    <label for="service-search">{{ __('بحث') }}</label>
                    <input id="service-search" name="search" type="search" value="{{ request('search') }}"
                           placeholder="{{ __('اسم الخدمة أو القسم') }}">
                </div>
                <div class="field">
                    <label for="service-filter-category">{{ __('القسم') }}</label>
                    <select id="service-filter-category" name="category_id">
                        <option value="">{{ __('كل الأقسام') }}</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected(request('category_id') == $category->id)>{{ __($category->name) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label for="service-filter-status">{{ __('الحالة') }}</label>
                    <select id="service-filter-status" name="status">
                        <option value="">{{ __('كل الحالات') }}</option>
                        <option value="active" @selected(request('status') === 'active')>{{ __('نشط') }}</option>
                        <option value="inactive" @selected(request('status') === 'inactive')>{{ __('غير نشط') }}</option>
                    </select>
                </div>
                <button class="admin-action-button btn btn-yellow" type="submit" title="{{ __('بحث') }}">
                    <x-admin.action-icon name="search" />
                    <span class="sr-only" data-admin-action-label>{{ __('بحث') }}</span>
                </button>
            </form>
            <p class="muted" data-service-api-status role="status" hidden></p>
            <section class="panel services-panel" aria-label="الخدمات الموجودة">
                <div class="services-panel-heading">
                    <div>
                        <h2>الخدمات الموجودة</h2>
                        <p class="muted">استعرض الخدمات وتحكّم بحالة كل خدمة.</p>
                    </div>
                    <span class="services-count">{{ isset($services) ? $services->total() : 0 }} خدمة</span>
                </div>

                <div data-service-results>
                    @include('pages.admin.catalog.services-parts.results')
                </div>
            </section>
        </main>
    </div>

    @include('pages.admin.catalog.services-parts.dialogs')
    @include('components.navigation.footer')
    @include('components.navigation.mobile-nav', ['mobileNavRole' => 'admin'])
@endsection
