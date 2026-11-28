@extends('layouts.app')
@section('title', __('معلوماتي'))

@section('content')
@include('pages.catalog.partials.market-assets')

@php $user = auth()->user(); @endphp

@include('components.navigation.navbar')
<div class="profile-layout">
    @include('components.navigation.sidebars.customer')

    <section class="stack">
        <h2>{{ __('معلوماتي') }}</h2>

        @if ($errors->any())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('customer.settings.update') }}" enctype="multipart/form-data" class="card">
            @csrf
            @method('PUT')

            <div class="grid two">
                <div class="field">
                    <label for="first_name">{{ __('الاسم الأول') }}</label>
                    <input class="input" id="first_name" name="first_name" value="{{ old('first_name', $user->first_name) }}" required>
                </div>
                <div class="field">
                    <label for="last_name">{{ __('اسم العائلة') }}</label>
                    <input class="input" id="last_name" name="last_name" value="{{ old('last_name', $user->last_name) }}" required>
                </div>
                <div class="field">
                    <label>{{ __('البريد الإلكتروني') }}</label>
                    <input class="input" dir="ltr" value="{{ $user->email }}" disabled>
                </div>
                <div class="field">
                    <label for="phone">{{ __('رقم الهاتف') }}</label>
                    <input class="input" id="phone" name="phone" dir="ltr" value="{{ old('phone', $user->phone) }}" placeholder="0791234567">
                </div>
                <div class="field">
                    <label for="location">{{ __('المحافظة') }}</label>
                    <select class="input" id="location" name="location">
                        <option value="">{{ __('اختر المحافظة') }}</option>
                        @foreach ($governorates as $governorate)
                            <option value="{{ $governorate }}" @selected(old('location', $user->location) === $governorate)>{{ $governorate }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label for="gender">{{ __('الجنس') }}</label>
                    <select class="input" id="gender" name="gender">
                        <option value="">{{ __('غير محدد') }}</option>
                        <option value="male"   @selected(old('gender', $user->gender) === 'male')>{{ __('ذكر') }}</option>
                        <option value="female" @selected(old('gender', $user->gender) === 'female')>{{ __('أنثى') }}</option>
                    </select>
                </div>
            </div>

            <div class="field">
                <label for="profile_image">{{ __('الصورة الشخصية') }}</label>
                <x-forms.file-picker><input id="profile_image" type="file" name="profile_image" accept="image/*"></x-forms.file-picker>
            </div>

            <button type="submit" class="btn btn-primary">{{ __('حفظ التغييرات') }}</button>
        </form>
    </section>
</div>


@endsection
