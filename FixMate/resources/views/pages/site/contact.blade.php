@extends('layouts.app')
@section('title', __('تواصل معنا'))
@section('page_id', 'contact')
@section('content')
@include('components.navigation.navbar')
<main class="container page-head" style="max-width:620px">
    <section class="panel">
        <h1>{{ __('تواصل معنا') }}</h1>
        @if (session('status'))<p class="notice" role="status">{{ session('status') }}</p>@endif
        @auth
            <form method="POST" action="{{ route('contact.store') }}">
                @csrf
                <div class="field"><label for="contact-subject">{{ __('الموضوع') }}</label><input id="contact-subject" name="subject" maxlength="255" value="{{ is_string(old('subject')) ? old('subject') : (request()->integer('booking') > 0 ? 'بلاغ سلامة عن الحجز #'.request()->integer('booking') : '') }}" required>@error('subject')<p class="notice" role="alert">{{ $message }}</p>@enderror</div>
                <div class="field"><label for="contact-message">{{ __('الرسالة') }}</label><textarea id="contact-message" name="message" rows="5" maxlength="5000" required>{{ is_string(old('message')) ? old('message') : '' }}</textarea>@error('message')<p class="notice" role="alert">{{ $message }}</p>@enderror</div>
                <button class="btn btn-yellow" type="submit">{{ __('إرسال الرسالة') }}</button>
            </form>
        @else
            <p>{{ __('سجّل الدخول أولًا حتى تقدر تبعث رسالة للإدارة.') }}</p>
            <a class="btn btn-yellow" href="{{ route('login') }}">{{ __('تسجيل الدخول') }}</a>
        @endauth
    </section>
</main>
@include('components.navigation.footer')
@include('components.navigation.mobile-nav', ['mobileNavRole' => 'public'])
@endsection
