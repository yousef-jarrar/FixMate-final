@extends('layouts.app')

@php
    $editing = $category !== null;
    $formAction = $editing ? route('admin.categories.update', $category) : route('admin.categories.store');
    $apiRoute = $editing ? 'api.admin.categories.update' : 'api.admin.categories.store';
    $submitLabel = $editing ? __('حفظ التعديلات') : __('إضافة القسم');
@endphp

@section('title', $editing ? __('تعديل قسم') : __('إضافة قسم'))
@section('page_id', 'admin-categories')

@push('styles')
    <x-shared.public-stylesheet file="admin-management.css" />
@endpush

@section('content')
    @include('components.navigation.navbar')

    <div class="container layout">
        @include('components.navigation.sidebars.admin')

        <main class="dashboard-content admin-manage">
            <div class="dash-title">
                <div>
                    <span class="small muted">لوحة الإدارة / الأقسام</span>
                    <h1>{{ $editing ? __('تعديل قسم').': '.__($category->name) : __('إضافة قسم جديد') }}</h1>
                    <p class="page-intro">{{ $editing ? __('اترك حقل الصورة فارغاً إذا لا تريد تغيير الصورة الحالية.') : __('سيظهر القسم للعملاء مباشرة بعد الحفظ.') }}</p>
                </div>
                <a href="{{ route('admin.categories') }}" class="admin-action-button btn btn-outline" title="{{ __('رجوع للأقسام') }}">
                    <x-admin.action-icon name="previous" />
                    <span class="sr-only" data-admin-action-label>{{ __('رجوع للأقسام') }}</span>
                </a>
            </div>

            <div class="panel form-panel">
                <form data-category-api-form action="{{ $formAction }}"
                      method="POST" enctype="multipart/form-data"
                      data-index-url="{{ route('admin.categories') }}"
                      @if (Route::has($apiRoute)) data-api-url="{{ route($apiRoute, $editing ? [$category] : []) }}" @endif>
                    @csrf
                    @if ($editing) @method('PUT') @endif
                    <p class="notice" data-category-form-error role="alert" hidden></p>

                    @include('pages.admin.catalog.categories.partials.form-fields')

                    <div class="form-actions">
                        <button type="submit" class="admin-action-button btn btn-yellow" title="{{ $submitLabel }}">
                            <x-admin.action-icon :name="$editing ? 'save' : 'add'" />
                            <span class="sr-only" data-admin-action-label>{{ $submitLabel }}</span>
                        </button>
                        <a href="{{ route('admin.categories') }}" class="admin-action-button btn btn-outline" title="{{ __('إلغاء') }}">
                            <x-admin.action-icon name="close" />
                            <span class="sr-only" data-admin-action-label>{{ __('إلغاء') }}</span>
                        </a>
                    </div>
                </form>
            </div>
        </main>
    </div>

    @include('components.navigation.footer')
    @include('components.navigation.mobile-nav', ['mobileNavRole' => 'admin'])
@endsection
