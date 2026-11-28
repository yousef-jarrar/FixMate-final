@php
    [$label, $links] = match ($mobileNavRole ?? 'public') {
        'admin' => ['لوحة الإدارة', [
            ['admin.dashboard', 'نظرة عامة'],
            ['admin.bookings.index', 'الحجوزات'],
            ['admin.wallet.index', 'حركات المحفظة'],
            ['account.profile', 'حسابي'],
        ]],
        'customer' => ['روابط العميل', [
            ['market.index', 'اكتشف الخدمات'],
            ['customer.favorites', 'المفضلة'],
            ['account.profile', 'طلباتي', ['tab' => 'bookings']],
            ['account.profile', 'حسابي'],
        ]],
        'vendor' => ['لوحة الفني', [
            ['vendor.dashboard', 'نظرة عامة'],
            ['vendor.vendor-bookings.index', 'الحجوزات'],
            ['vendor.availability.index', 'الجدول'],
            ['vendor.wallet', 'السجل المالي'],
            ['vendor.profile', 'ملفي'],
        ]],
        default => ['روابط المنصة', [
            ['home', 'الرئيسية'],
            ['categories.index', 'أقسام الصيانة'],
            ['vendors.index', 'الفنيون'],
            ...(!auth()->check() ? [['login', 'تسجيل الدخول']] : []),
            ...(auth()->user()?->role === 'customer' && auth()->user()->status === 'active' ? [['vendor.apply', 'انضم كفني']] : []),
        ]],
    };
@endphp
<nav class="mobile-nav" aria-label="{{ __($label) }}">
    @foreach ($links as $link)
        <a href="{{ route($link[0], $link[2] ?? []) }}" @if ($link[0] === 'vendor.dashboard' && request()->routeIs($link[0])) aria-current="page" @endif>{{ __($link[1]) }}</a>
    @endforeach
</nav>
