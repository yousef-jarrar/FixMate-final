
@php
    $adminWorkspace = request()->routeIs('admin.*') || request()->is('AdminDashboard') || request()->attributes->has('admin.page_url');
    $vendorWorkspace = $__env->hasSection('vendor-workspace');
@endphp
@if (request()->routeIs('home'))
    <div class="fm-utility">
        <div class="fm-shell">
            <span><span aria-hidden="true">◈</span> {{ __('صيانة منزلية في الأردن') }}</span>
            <a href="{{ route('contact') }}">{{ __('مساعدة وتواصل') }} <span aria-hidden="true">←</span></a>
        </div>
    </div>
@endif
<header class="topbar">
    <div class="container nav">
        <a class="brand" href="{{ route('home') }}">
            <x-navigation.brand-mark />
            <span class="word">{{ config('app.site_name') }}</span>
        </a>

        <nav class="navlinks" id="navlinks">
            @if ($adminWorkspace || $vendorWorkspace)
                <div class="admin-top-context">
                    <a href="{{ route($adminWorkspace ? 'admin.dashboard' : 'vendor.dashboard') }}">{{ $adminWorkspace ? __('الإدارة') : __('لوحة الفني') }}</a>
                    <span aria-hidden="true">›</span>
                    <span>@yield('title')</span>
                </div>
            @else
            <a href="{{ route('home') }}">{{ __('الرئيسية') }}</a>
            @if (request()->routeIs('home'))
                <a href="{{ route('about') }}">{{ __('من نحن') }}</a>
            @endif
            <a href="{{ route('categories.index') }}">{{ __('أقسام الصيانة') }}</a>
            <a href="{{ route('market.index') }}">{{ __('خدمات') }}</a>
            <a href="{{ route('home') }}#how-it-works">{{ __('كيف تعمل المنصة') }}</a>
            @if (request()->routeIs('home'))
                <a href="{{ route('contact') }}">{{ __('تواصل معنا') }}</a>
            @endif
            @endif
            @auth
                @if (auth()->user()->role === 'customer' && auth()->user()->status === 'active')
                    <a class="nav-join-menu" href="{{ route('vendor.apply') }}">{{ __('انضم كفني') }}</a>
                @endif
                @if (auth()->user()->status === 'active' && auth()->user()->role === 'admin')
                    @include('components.navigation.sidebars.admin')
                @elseif (auth()->user()->status === 'active' && auth()->user()->role === 'vendor')
                    @include('components.navigation.sidebars.vendor', ['hideOverview' => true])
                @elseif (auth()->user()->role === 'customer')
                    @include('components.navigation.sidebars.customer')
                @endif
            @endauth
        </nav>

        <div class="nav-actions account-actions">
            @auth
                @php
                    $account = auth()->user();
                    $dashboard = match ($account->role) {
                        'vendor' => 'vendor.dashboard',
                        'admin' => 'admin.dashboard',
                        default => null,
                    };

                    $favoriteCount = $account->role === 'customer'
                        ? $account->favorites()->count()
                        : 0;

                    $unread = $account->notifications()
                        ->where('is_read', false)
                        ->count();

                    $recentNotifications = $account->notifications()
                        ->latest('id')
                        ->limit(5)
                        ->get();
                @endphp

                @if ($adminWorkspace)
                    <a class="btn btn-outline btn-sm admin-view-site admin-action-button" href="{{ route('home') }}" title="{{ __('عرض الموقع') }}">
                        <x-admin.action-icon name="site" />
                        <span class="sr-only">{{ __('عرض الموقع') }}</span>
                    </a>
                @elseif ($vendorWorkspace)
                    <a class="btn btn-outline btn-sm admin-view-site" href="{{ route('home') }}">{{ __('عرض الموقع') }}</a>
                @elseif ($dashboard && $account->status === 'active')
                    <a class="btn btn-yellow btn-sm nav-dashboard-link" href="{{ route($dashboard) }}">{{ $account->role === 'vendor' ? __('لوحة الفني') : __('لوحة التحكم') }}</a>
                @endif
                <details class="account-dropdown">
                    <summary class="account-picture-link" aria-label="{{ __('قائمة الحساب') }}"><x-account.account-picture :account="$account" /></summary>
                    <div class="account-menu">
                        <a href="{{ route('account.profile') }}">{{ __('ملفي الشخصي') }}</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            @if ($adminWorkspace)
                                <button type="submit" class="admin-action-button" title="{{ __('تسجيل الخروج') }}">
                                    <x-admin.action-icon name="logout" />
                                    <span class="sr-only">{{ __('تسجيل الخروج') }}</span>
                                </button>
                            @else
                                <button type="submit">{{ __('تسجيل الخروج') }}</button>
                            @endif
                        </form>
                    </div>
                </details>

                <details class="notification-dropdown">
                    <summary
                        class="notification-link"
                        aria-label="الإشعارات، {{ $unread }} غير مقروءة"
                    >
                        <svg
                            viewBox="0 0 24 24"
                            width="23"
                            height="23"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            aria-hidden="true"
                        >
                            <path
                                d="M18 8a6 6 0 0 0-12 0c0 6-3 7-3 9h18c0-2-3-3-3-9M10 21h4"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            />
                        </svg>

                        @if ($unread > 0)
                            <span class="notification-count">
                                {{ min($unread, 99) }}{{ $unread > 99 ? '+' : '' }}
                            </span>
                        @endif
                    </summary>

                    <div class="notification-menu">
                        <h2>{{ __('الإشعارات') }}</h2>

                        <ul>
                            @forelse ($recentNotifications as $alert)
                                <li @class(['unread' => ! $alert->is_read])>
                                    <strong>{{ $alert->title }}</strong>
                                    <p>{{ \Illuminate\Support\Str::limit($alert->message, 120) }}</p>
                                    <x-booking.dialog-date-time :value="$alert->created_at" />
                                </li>
                            @empty
                                <li>{{ __('لا توجد إشعارات.') }}</li>
                            @endforelse
                        </ul>

                        <a
                            @class(['btn btn-outline btn-sm', 'admin-action-button' => $adminWorkspace])
                            href="{{ route('notifications.index') }}"
                            title="{{ __('عرض المزيد') }}"
                        >
                            @if ($adminWorkspace)
                                <x-admin.action-icon name="more" />
                                <span class="sr-only">{{ __('عرض المزيد') }}</span>
                            @else
                                {{ __('عرض المزيد') }}
                            @endif
                        </a>
                    </div>
                </details>

                @if ($account->role === 'customer')
                    <a
                        class="btn btn-outline btn-sm favorite-nav-link"
                        style="position: relative; display: inline-grid; place-items: center; width: 42px; min-width: 42px; padding: 8px;"
                        href="{{ route('customer.favorites') }}"
                        title="{{ __('المفضلة') }}"
                        aria-label="المفضلة، {{ $favoriteCount }} خدمة محفوظة"
                        data-favorite-nav
                    >
                        <svg
                            aria-hidden="true"
                            viewBox="0 0 24 24"
                            width="22"
                            height="22"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                        >
                            <path
                                d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8l1.1 1.1L12 21l7.8-7.5 1.1-1.1a5.5 5.5 0 0 0-.1-7.8Z"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            />
                        </svg>

                        <span class="notification-count" data-favorite-count @if ($favoriteCount === 0) hidden @endif>
                            {{ min($favoriteCount, 99) }}{{ $favoriteCount > 99 ? '+' : '' }}
                        </span>
                    </a>
                @endif

                @if ($account->role === 'customer' && $account->status === 'active')
                    <a class="btn btn-yellow btn-sm nav-join-action" href="{{ route('vendor.apply') }}">
                        {{ __('انضم كفني') }}
                    </a>
                @endif

            @else
                <a class="btn btn-outline btn-sm nav-auth-link" href="{{ route('login') }}">
                    {{ __('تسجيل الدخول') }}
                </a>

                <a class="btn btn-yellow btn-sm nav-auth-link" href="{{ route('register') }}">
                    {{ __('إنشاء حساب') }}
                </a>
            @endauth

            <x-navigation.language-toggle />
            <x-navigation.theme-toggle />
            <button
                aria-label="{{ __('القائمة') }}"
                aria-controls="navlinks"
                aria-expanded="false"
                class="btn btn-outline btn-sm menu-toggle"
                id="menu-toggle"
                type="button"
            >
                ☰
            </button>
        </div>
    </div>
</header>
