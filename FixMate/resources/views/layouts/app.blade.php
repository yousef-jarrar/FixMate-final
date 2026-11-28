@if (\App\Http\Middleware\AdminPageResponse::rendersFragment(request()))
    @yield('content')
@else
@php($adminApiPage = \App\Http\Middleware\AdminPageResponse::hasPage(request()))
<!doctype html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->isLocale('en') ? 'ltr' : 'rtl' }}" data-turbo="false" data-theme="light">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/png" href="{{ asset('assets/fixmate/brand-icon.png') }}">
    <meta name="description" content="{{ config('app.site_name') }} منصة لحجز خدمات الصيانة">
    <title>@hasSection('title')@yield('title') | @endif{{ config('app.site_name') }}</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="{{ asset('js/fixmate-color-mode.js') }}?v={{ filemtime(public_path('js/fixmate-color-mode.js')) }}"></script>
    @foreach (['app.js', 'servicehub-pages.js'] as $script)
        <script type="module" src="{{ asset('js/'.$script) }}?v={{ filemtime(public_path('js/'.$script)) }}"></script>
    @endforeach
    @if (request()->routeIs('admin.*') || request()->is('AdminDashboard'))
        <script type="module" src="{{ asset('js/admin/index.js') }}?v={{ filemtime(public_path('js/admin/index.js')) }}"></script>
    @endif
    <script src="{{ asset('js/theme.js') }}?v={{ filemtime(public_path('js/theme.js')) }}" defer></script>

    @stack('styles')

    @foreach (['style.css', 'servicehub-pages.css', 'theme.css', 'fixmate-design.css'] as $stylesheet)
        <x-shared.public-stylesheet :file="$stylesheet" />
    @endforeach
    @if (request()->routeIs('admin.*') || request()->is('AdminDashboard') || $__env->hasSection('vendor-workspace'))
        <x-shared.public-stylesheet file="fixmate-admin.css" />
    @endif
    <x-shared.public-stylesheet file="fixmate-theme.css" />
</head>

<body data-page="@yield('page_id')" @hasSection('vendor-workspace') data-workspace="vendor" @endif>
    <a class="skip-content" href="#main-content" data-skip-content hidden>{{ __('تجاوز إلى المحتوى') }}</a>
    @if ($adminApiPage)
        <div data-admin-api-content data-admin-api-routes="{{ json_encode(\App\Http\Middleware\AdminPageResponse::browserRoutes(), JSON_THROW_ON_ERROR) }}" style="display: contents">@yield('content')</div>
        <script src="{{ asset('js/admin/api.js') }}?v={{ filemtime(public_path('js/admin/api.js')) }}" defer></script>
    @else
        @yield('content')
    @endif
    <p class="fm-favorite-status sr-only" data-favorite-status role="status"></p>

    @auth
        @include('components.shared.archive-dialog')
    @endauth

</body>

</html>
@endif
