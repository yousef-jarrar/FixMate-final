
@extends('layouts.app')

@section('title', 'طلبات إضافة الخدمات')
@section('page_id', 'admin-service-requests')

@push('styles')
<meta name="turbo-visit-control" content="reload">

@include('pages.admin.catalog.vendor-requests-parts.styles')
@endpush

@section('content')

@include('components.navigation.navbar')

<div class="container layout">

    @include('components.navigation.sidebars.admin')

    <main id="admin-service-requests" class="admin-request-review">

        <div class="requests-heading">
            <div>
                <span class="small muted">{{ __('لوحة الإدارة') }}</span>
                <h1>طلبات إضافة الخدمات</h1>
                <p class="muted">
                    مراجعة خدمات مقدمي الخدمات والموافقة عليها أو رفضها.
                </p>
            </div>
        </div>

        @if (session('success'))
            <div class="admin-alert admin-alert-success" role="status">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="admin-alert admin-alert-error" role="alert">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="admin-alert admin-alert-error" role="alert">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        
        @include('pages.admin.catalog.vendor-requests-parts.filters')

        
        @include('pages.admin.catalog.vendor-requests-parts.request-list')

        
        @if ($requests->hasPages())

            <div class="requests-pagination" data-turbo="false">
                {{ $requests->onEachSide(1)->links('components.shared.pager') }}
            </div>

        @endif

    </main>

</div>


@include('pages.admin.catalog.vendor-requests-parts.decision-dialog')

@include('components.navigation.footer')

@endsection
