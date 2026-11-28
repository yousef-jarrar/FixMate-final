@extends('layouts.app')
@section('title', __('من نحن'))
@section('page_id', 'about')
@section('content')
    @include('components.navigation.navbar')
    <main>
        <section class="section">
            <div class="container">
                <div class="section-head">
                    <div>
                        <h2>{{ config('app.site_name') }} — خدمات صيانة بطريقة أوضح</h2>
                        <p class="muted"></p>
                    </div>
                </div>
                <div class="panel">
                    <p>{{ __('منصة تجمع العملاء والفنيين لعرض الخدمات، مقارنة الأسعار والتقييمات، وتنظيم الحجوزات والمدفوعات التجريبية والمتابعة بعد الإنجاز.') }}</p><a class="btn btn-yellow" href="/services">{{ __('اكتشف الخدمات') }}</a>
                </div>
            </div>
        </section>
    </main>@include('components.navigation.footer')@include('components.navigation.mobile-nav', ['mobileNavRole' => 'public'])
@endsection