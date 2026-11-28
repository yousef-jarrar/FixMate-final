@extends('layouts.app')
@section('title', __('الأسئلة الشائعة'))
@section('page_id', 'faq')
@section('content')
@include('components.navigation.navbar')
<main class="container page-head">
    <h1>{{ __('الأسئلة الأكثر تكرارًا') }}</h1>
    @include('components.site.home-faq')
</main>
@include('components.navigation.footer')
@include('components.navigation.mobile-nav', ['mobileNavRole' => 'public'])
@endsection
