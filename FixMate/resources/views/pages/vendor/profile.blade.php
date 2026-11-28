@extends('layouts.app')
@section('title', __('ملف الفني'))
@section('page_id', 'vendor-profile')
@if ($ownProfile)@section('vendor-workspace', 'true')@endif
@section('content')
@include('components.navigation.navbar')
<main @class(['container', 'layout vendor-profile-layout vendor-workspace' => $ownProfile, 'page-head' => ! $ownProfile])>
    @if ($ownProfile)
        @include('components.navigation.sidebars.vendor')
    @endif
    <div @class(['technician-profile dashboard-content', 'vendor-workspace-content' => $ownProfile])>
    @include('pages.vendor.profile-parts.profile-header')
    <x-account.account-tabs :tab="$tab" :tabs="$tabs" route-name="vendor.profile" :route-params="$ownProfile ? [] : ['vendor' => $profile->id]" />

    @include('pages.vendor.profile-parts.services-tab')

    @include('pages.vendor.profile-parts.portfolio-tab')
    @if ($entries)
        <x-account.account-history :tab="$tab" :entries="$entries" :filters="$filters" :categories="$historyCategories" route-name="vendor.profile" />
    @endif
    </div>
</main>

@include('pages.vendor.profile-parts.dialogs')
@include('components.navigation.footer')
@include('components.navigation.mobile-nav', ['mobileNavRole' => $ownProfile ? 'vendor' : 'public'])
@endsection
