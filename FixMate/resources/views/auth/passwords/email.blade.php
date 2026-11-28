@extends('layouts.auth')
@section('title', __('استعادة كلمة المرور'))
@section('page_id', 'password-request')
@section('auth-content')
<main class="container password-page">
    <section class="panel">
        <h1>{{ __('استعادة كلمة المرور') }}</h1>
        <p class="muted">{{ __('أدخل البريد الإلكتروني لحسابك لإرسال رابط إعادة تعيين كلمة المرور.') }}</p>
        @if (session('status'))
            <p class="notice" role="status">{{ session('status') }}</p>
        @endif
        <form method="POST" action="{{ route('password.email') }}">
            @csrf
            <div class="field">
                <label for="email">{{ __('البريد الإلكتروني') }}</label>
                <input id="email" type="email" name="email" value="{{ is_string(old('email')) ? old('email') : '' }}" required autocomplete="email">
                @error('email')<p class="notice" role="alert">{{ $message }}</p>@enderror
            </div>
            <button type="submit" class="btn btn-yellow">{{ __('إرسال رابط الاستعادة') }}</button>
        </form>
        <p><a href="{{ route('login') }}">{{ __('العودة لتسجيل الدخول') }}</a></p>
    </section>
</main>
@endsection
