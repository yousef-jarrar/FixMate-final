@php
    $profileTab = request()->query('tab', 'overview');
    $onProfile = request()->routeIs('vendor.profile') && !request()->filled('vendor');
    $groups = [
        'العمل' => [
            [route('vendor.vendor-bookings.index'), 'طلبات الحجز', request()->routeIs('vendor.vendor-bookings.*')],
            [route('vendor.availability.index'), 'الجدول الأسبوعي', request()->routeIs('vendor.availability.*')],
        ],
        'الخدمات والأعمال' => [
            [route('vendor.profile', ['tab' => 'services']).'#services', 'خدماتي', $onProfile && $profileTab === 'services'],
            [route('vendor.profile', ['tab' => 'portfolio']).'#portfolio', 'أعمالي', request()->routeIs('vendor.portfolio.show') || ($onProfile && $profileTab === 'portfolio')],
        ],
        'الحساب' => [
            [route('vendor.wallet'), 'السجل المالي', request()->routeIs('vendor.wallet')],
            [route('vendor.reviews'), 'التقييمات', request()->routeIs('vendor.reviews')],
            [route('vendor.profile'), 'الملف الشخصي', $onProfile && !in_array($profileTab, ['services', 'portfolio'], true)],
        ],
    ];
@endphp
<aside class="sidebar vendor-sidebar" data-sidebar-current aria-label="أقسام لوحة الفني">
    <div class="vendor-sidebar-menu">
        <div class="brand">{{ __('مساحة الفني') }}</div>
        @unless ($hideOverview ?? false)
            <a href="{{ route('vendor.dashboard') }}" @if (request()->routeIs('vendor.dashboard')) aria-current="page" @endif>{{ __('نظرة عامة') }}</a>
        @endunless
        @foreach ($groups as $label => $links)
            <p class="sidebar-group">{{ __($label) }}</p>
            @foreach ($links as [$url, $text, $current])
                <a href="{{ $url }}" @if ($current) aria-current="page" @endif>{{ __($text) }}</a>
            @endforeach
        @endforeach
    </div>
</aside>
