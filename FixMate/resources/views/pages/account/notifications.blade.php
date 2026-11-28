@extends('layouts.app')
@section('title', __('الإشعارات'))
@section('page_id', 'notifications')
@section('content')
@include('components.navigation.navbar')
<main class="container page-head">
    <h1>{{ __('الإشعارات') }}</h1>
    <section class="panel">
        @forelse ($notifications as $notification)
            <article class="item-row notification-item">
                <div>
                    <h2>{{ $notification->title }}</h2>
                    <p>{{ $notification->message }}</p>
                    <time>{{ $notification->created_at?->format('Y-m-d H:i') }}</time>
                </div>
                @if (! $notification->is_read)
                    <form action="{{ route('notifications.read', $notification) }}" method="POST">
                        @csrf
                        <button class="btn btn-outline btn-sm" type="submit">{{ __('تحديد كمقروء') }}</button>
                    </form>
                @endif
            </article>
        @empty
            <p>{{ __('لا توجد إشعارات.') }}</p>
        @endforelse
        {{ $notifications->onEachSide(1)->links('components.shared.pager') }}
    </section>
</main>
@include('components.navigation.footer')
@include('components.navigation.mobile-nav', ['mobileNavRole' => 'public'])
@endsection
