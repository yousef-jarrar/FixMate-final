@php
     
    $footerCategories = \App\Models\Category::where('is_deleted', false)->orderBy('id')->take(3)->get();
@endphp
<footer class="footer">
    <div class="container">
        <div class="footer-grid">
            <div>
                <div class="brand"><x-navigation.brand-mark />{{ config('app.site_name') }}</div>
                <p class="muted">{{ __('منصة لحجز خدمات الصيانة والإصلاح ومتابعة الطلبات بكل وضوح.') }}</p>
            </div>
            <div>
                <b>{{ __('الأقسام') }}</b>
                @foreach ($footerCategories as $footerCategory)
                    <a href="{{ route('categories.show', $footerCategory) }}">{{ __($footerCategory->name) }}</a>
                @endforeach
                <a href="{{ route('categories.index') }}">{{ __('كل الأقسام') }}</a>
            </div>
            <div>
                <b>{{ __('المنصة') }}</b>
                <a href="{{ route('about') }}">{{ __('من نحن') }}</a>
                <a href="{{ route('home') }}#how-it-works">{{ __('كيف تعمل المنصة') }}</a>
                <a href="{{ route('vendor.apply') }}">{{ __('انضم كفني') }}</a>
            </div>
            <div>
                <b>{{ __('المساعدة') }}</b>
                <a href="{{ route('faq') }}">{{ __('الأسئلة الشائعة') }}</a>
                <a href="{{ route('contact') }}">{{ __('تواصل معنا') }}</a>
                <a href="{{ route('account.profile') }}">{{ __('حسابي') }}</a>
            </div>
        </div>
    </div>
</footer>
