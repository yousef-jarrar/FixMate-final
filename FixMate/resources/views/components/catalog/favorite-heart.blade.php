@props(['offer', 'saved' => false])

@php
    $label = 'المفضلة: '.$offer->service->name;
@endphp

@if (auth()->guest())
    <a class="fm-favorite-heart" href="{{ route('login') }}" title="سجّل الدخول لحفظ الخدمة" aria-label="سجّل الدخول لحفظ {{ __($offer->service->name) }}">
        <x-catalog.heart-icon />
    </a>
@elseif (auth()->user()->role === 'customer')
    <form class="fm-favorite-form" method="POST" action="{{ route('favorites.toggle', $offer) }}" data-favorite-form="{{ $offer->id }}">
        @csrf
        <input type="hidden" name="saved" value="{{ $saved ? '0' : '1' }}">
        <button class="fm-favorite-heart" type="submit" aria-label="{{ $label }}" aria-pressed="{{ $saved ? 'true' : 'false' }}"
                title="{{ $saved ? 'إزالة من المفضلة' : 'حفظ في المفضلة' }}">
            <x-catalog.heart-icon />
        </button>
    </form>
@endif
