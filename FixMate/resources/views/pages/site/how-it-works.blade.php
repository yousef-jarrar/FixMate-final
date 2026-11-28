@extends('layouts.app')
@section('title', __('كيف تعمل المنصة'))
@section('page_id', 'how-it-works')
@section('content')
    @include('components.navigation.navbar')
    <main>
        <section class="section">
            <div class="container">
                <div class="section-head">
                    <div>
                        <h2>{{ __('من وصف المشكلة لمتابعة الطلب') }}</h2>
                        <p class="muted"></p>
                    </div>
                </div>
                <div class="grid"><a class="feature" href="/services">
                        <div class="feature-icon">✓</div>
                        <h3>{{ __('١ · اوصف المشكلة أو اختار الخدمة') }}</h3>
                        <p>{{ __('ابحث عن نوع الصيانة المناسب.') }}</p>
                    </a><a class="feature" href="/vendors">
                        <div class="feature-icon">✓</div>
                        <h3>{{ __('٢ · قارن الفنيين والخدمات') }}</h3>
                        <p>{{ __('شوف الأسعار والتقييمات والأعمال السابقة.') }}</p>
                    </a><a class="feature" href="{{ route('market.index') }}">
                        <div class="feature-icon">✓</div>
                        <h3>{{ __('٣ · احجز الموعد المناسب') }}</h3>
                        <p>{{ __('اختار نافذة من جدول الفني الأسبوعي.') }}</p>
                    </a><div class="feature">
                        <div class="feature-icon">✓</div>
                        <h3>{{ __('٤ · استلم الخدمة واطبع فاتورتك') }}</h3>
                        <p>{{ __('بعد الدفع ستظهر فاتورتك لتطبعها أو تحفظها PDF.') }}</p>
                    </div></div>
            </div>
        </section>
    </main>@include('components.navigation.footer')@include('components.navigation.mobile-nav', ['mobileNavRole' => 'public'])
@endsection
