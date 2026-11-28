@extends('layouts.app')
@section('title', __('رسائل الدعم'))
@section('page_id', 'customer-messages')
@section('content')
@include('components.navigation.navbar')
<main class="container layout">
    @include('components.navigation.sidebars.customer')
    <div class="dashboard-content">
        <h1>{{ __('رسائل الدعم') }}</h1>
        <p><a class="btn btn-yellow" href="{{ route('contact') }}">{{ __('رسالة جديدة') }}</a></p>
        <section class="panel">
            @forelse ($messages as $message)
                <article class="item-row"><div><h2>{{ $message->subject }}</h2><p>{{ $message->message }}</p></div><span class="pill">{{ $message->status === 'reviewed' ? 'تمت المراجعة' : __('قيد المراجعة') }}</span></article>
            @empty
                <p>{{ __('ما عندك رسائل دعم.') }}</p>
            @endforelse
            {{ $messages->onEachSide(1)->links('components.shared.pager') }}
        </section>
    </div>
</main>
@include('components.navigation.footer')
@include('components.navigation.mobile-nav', ['mobileNavRole' => 'customer'])
@endsection
