@extends('layouts.app')
@section('title', __('نظرة عامة'))

@section('content')

@include('pages.catalog.partials.market-assets')

@include('components.navigation.navbar')
<div class="profile-layout">
    @include('components.navigation.sidebars.customer')

    <section class="stack">
        <h2>أهلاً {{ auth()->user()->first_name }}</h2>
        <div class="grid stats">
            @foreach ($stats as $label => $value)
                <div class="card stat"><span class="muted">{{ $label }}</span><strong>{{ $value }}</strong></div>
            @endforeach
        </div>
    </section>
</div>

@endsection
