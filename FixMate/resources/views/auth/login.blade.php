@extends('layouts.auth')
@section('title', __('تسجيل الدخول'))
@section('page_id', 'login')
@section('auth-content')
<main id="main-content">
    <div class="container page-head login-layout">
        <div class="panel">
            <h1>{{ __('تسجيل الدخول') }}</h1>
            @if ($errors->any())
                <ul class="notice" role="alert">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            @endif
            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="field"><label for="email">{{ __('البريد الإلكتروني') }}</label><input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required></div>
                <div class="field"><label for="password">{{ __('كلمة المرور') }}</label><input id="password" name="password" type="password" autocomplete="current-password" required></div>
                <label><input type="checkbox" name="remember" value="1" @checked(old('remember'))> {{ __('تذكرني') }}</label>
                <button class="btn btn-yellow">{{ __('دخول') }}</button>
            </form>
            <p><a href="{{ route('register') }}">{{ __('إنشاء حساب') }}</a> · <a href="{{ route('password.request') }}">{{ __('نسيت كلمة المرور؟') }}</a></p>
        </div>
        <figure class="login-photo">
            <img src="{{ asset('assets/demo/directory/hero-repair-mobile.jpg') }}"
                 width="720" height="480" alt="فني صيانة يصلح تمديدات المياه أسفل حوض المطبخ">
        </figure>
    </div>
</main>
@endsection
