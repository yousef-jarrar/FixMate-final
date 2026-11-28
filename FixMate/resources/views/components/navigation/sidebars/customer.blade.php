<aside class="sidebar">
    <div class="brand">
        <x-navigation.brand-mark />{{ config('app.site_name') }}</div>
        <a class="" href="/customer-dashboard">{{ __('نظرة عامة') }}</a>
        <a class="" href="/customer-bookings">{{ __('حجوزاتي') }}</a>
        <a class="" href="{{ route('customer.favorites') }}">{{ __('المفضلة') }}</a>
        <a class="" href="/customer-notifications">{{ __('الإشعارات') }}</a>
        <a class="" href="/customer-settings">{{ __('الملف الشخصي') }}</a>
</aside>
