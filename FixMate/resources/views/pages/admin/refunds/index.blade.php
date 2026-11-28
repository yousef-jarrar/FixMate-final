
@extends('layouts.app')

@section('title', __('طلبات الاسترداد'))
@section('page_id', 'admin-refunds')

@section('content')
    @include('components.navigation.navbar')

    @php
        $statusLabels = [
            'pending' => 'قيد المراجعة',
            'accepted' => 'مقبول',
            'rejected' => 'مرفوض',
        ];
    @endphp


    <div class="container layout admin-refunds">
        @include('components.navigation.sidebars.admin')

        <div class="refunds-page">
            @if (session('status'))
                <p class="notice" role="status">{{ session('status') }}</p>
            @endif

            @if ($errors->any())
                <div class="notice" role="alert">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif
            
            <div class="dash-title">
                <div>
                    <span class="small muted">{{ __('لوحة الإدارة') }}</span>
                    <h1>{{ __('طلبات الاسترداد') }}</h1>
                    <p class="muted">
                        مراجعة اعتراضات العملاء المقدمة خلال
                        24 ساعة من إكمال الخدمة.
                    </p>
                </div>
            </div>

            
            @include('pages.admin.refunds.partials.summary')

            
            @include('pages.admin.refunds.partials.filters')

            
            @include('pages.admin.refunds.partials.table')

            
            @include('pages.admin.refunds.partials.details-and-decision-dialogs')
        </div>
    </div>

    @include('components.navigation.footer')
    @include('components.navigation.mobile-nav', ['mobileNavRole' => 'admin'])

    



@endsection
