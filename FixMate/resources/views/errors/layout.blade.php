<!doctype html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->isLocale('en') ? 'ltr' : 'rtl' }}" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <link rel="icon" type="image/png" href="{{ asset('assets/fixmate/brand-icon.png') }}">
    <title>{{ $code }} · {{ __($heading) }} | {{ config('app.site_name') }}</title>
    <script src="{{ asset('js/fixmate-color-mode.js') }}?v={{ filemtime(public_path('js/fixmate-color-mode.js')) }}"></script>
    <link rel="stylesheet" href="{{ asset('assets/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/servicehub-pages.css') }}">
    <x-shared.public-stylesheet file="fixmate-design.css" />
    <x-shared.public-stylesheet file="fixmate-theme.css" />
</head>
<body>
    <main class="container hub-error-page">
        <section class="panel hub-error-panel" aria-labelledby="error-title">
            <x-navigation.theme-toggle />
            <a class="brand" href="{{ route('home') }}"><x-navigation.brand-mark />{{ config('app.site_name') }}</a>
            <p class="hub-error-code"><bdi>{{ $code }}</bdi></p>
            <h1 id="error-title">{{ __($heading) }}</h1>
            <p class="muted">{{ $description }}</p>
            <div class="hero-actions">
                <a class="btn btn-yellow" href="{{ route('home') }}">العودة للرئيسية</a>
                <a class="btn btn-outline" href="{{ route('market.index') }}">تصفّح الخدمات</a>
            </div>
        </section>
    </main>
</body>
</html>
