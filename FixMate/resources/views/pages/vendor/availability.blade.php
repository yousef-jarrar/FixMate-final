@extends('layouts.app')
@section('title', __('الجدول الأسبوعي'))
@section('page_id', 'vendor-availability')
@push('styles')
@include('pages.vendor.availability-parts.styles')
@endpush
@section('vendor-workspace', 'true')
@section('content')
    @include('components.navigation.navbar')
    <div class="container layout vendor-workspace">
        @include('components.navigation.sidebars.vendor')
        <main class="vendor-workspace-content">
            <div class="dash-title vendor-page-header">
                <div>
                    <span class="small muted">{{ __('لوحة الفني') }}</span>
                    <h1>{{ __('الجدول الأسبوعي') }}</h1>
                    <p class="muted">{{ __('الفترات الفعّالة تتكرر أسبوعيًا. أوقات العمل بتوقيت عمّان.') }}</p>
                </div>
            </div>

            @if (session('success'))
                <div class="notice" role="status">{{ session('success') }}</div>
            @endif
            @if ($errors->any())
                <ul class="notice" role="alert">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            @endif

            @include('pages.vendor.availability-parts.create-window')
             <br>
            @include('pages.vendor.availability-parts.weekly-windows')
        </main>
    </div>
    @include('components.navigation.footer')
    @include('components.navigation.mobile-nav', ['mobileNavRole' => 'vendor'])
@endsection
