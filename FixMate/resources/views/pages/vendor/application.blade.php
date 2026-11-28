@extends('layouts.app')
@section('title', __('انضم كفني'))
@section('page_id', 'become-vendor')
@section('content')
@include('components.navigation.navbar')

<main class="container vendor-join">
    <header class="vendor-join-heading">
        <h1>{{ __('انضم كفني') }}</h1>
        <p class="muted">{{ __('قدّم طلبك واعرض خدمات الصيانة بعد موافقة الإدارة.') }}</p>
    </header>

    <div class="vendor-join-layout">
        <section class="panel vendor-join-panel">
            @if ($application)
                @php
                    $status = match ($application->application_status) {
                        'pending' => 'قيد المراجعة',
                        'approved' => 'تمت الموافقة',
                        'rejected' => 'لم تتم الموافقة',
                        default => $application->application_status,
                    };
                @endphp
                <h2>{{ __('حالة طلبك') }}</h2>
                <p><span class="pill yellow">{{ $status }}</span></p>
                @if ($application->applied_at)
                    <p class="muted">{{ __('تاريخ التقديم') }} <time datetime="{{ substr($application->applied_at, 0, 10) }}">{{ substr($application->applied_at, 0, 10) }}</time></p>
                @endif
                @if ($application->application_status === 'rejected' && $application->rejection_reason)
                    <div class="notice">{{ $application->rejection_reason }}</div>
                @endif
            @elseif ($canApply)
                <h2>{{ __('طلب الانضمام') }}</h2>
                <button class="btn btn-yellow" type="button" data-open-dialog="vendor-join-wizard">{{ __('ابدأ الطلب') }}</button>
                <dialog class="hub-dialog" id="vendor-join-wizard" data-step-dialog @if ($errors->any()) data-auto-open @endif aria-labelledby="vendor-join-title">
                    <div class="dialog-head"><h2 id="vendor-join-title">{{ __('طلب الانضمام') }}</h2><button class="btn btn-outline btn-sm" type="button" data-close-dialog>{{ __('إغلاق') }}</button></div>
                <form data-step-form class="vendor-join-form" method="POST" action="{{ route('vendor.apply') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="vendor-join-wide registration-progress" data-step-progress>
                        <label for="vendor-join-progress">{{ __('اكتمال الطلب') }}</label>
                        <strong data-step-percent dir="ltr">0%</strong>
                        <progress id="vendor-join-progress" max="100" value="0"></progress>
                    </div>
                    <fieldset class="vendor-join-wide fixmate-step" data-step><legend>{{ __('التخصص والخبرة') }}</legend>
                    <div class="field">
                        <label for="work_type">{{ __('التخصص') }}</label>
                        <select id="work_type" name="work_type" required>
                            <option value="">{{ __('اختر تخصصك') }}</option>
                            @foreach ($specialties as $specialty)
                                <option value="{{ $specialty }}" @selected(old('work_type') === $specialty)>{{ $specialty }}</option>
                            @endforeach
                        </select>
                        @error('work_type') <p class="notice" role="alert">{{ $message }}</p> @enderror
                    </div>
                    <div class="field">
                        <label for="experience_years">{{ __('سنوات الخبرة') }}</label>
                        <input id="experience_years" name="experience_years" type="number" value="{{ is_scalar(old('experience_years')) ? old('experience_years') : '' }}" min="0" max="80" required>
                        @error('experience_years') <p class="notice" role="alert">{{ $message }}</p> @enderror
                    </div>
                    <div class="field vendor-join-wide">
                        <label for="bio">{{ __('نبذة عن خبرتك') }}</label>
                        <textarea id="bio" name="bio" rows="3" maxlength="5000" required>{{ is_string(old('bio')) ? old('bio') : '' }}</textarea>
                        @error('bio') <p class="notice" role="alert">{{ $message }}</p> @enderror
                    </div>
                    </fieldset>
                    <fieldset class="vendor-join-wide fixmate-step" data-step hidden disabled><legend>{{ __('التواصل والتحقق') }}</legend>
                    <div class="field">
                        <label for="vendor-join-phone">{{ __('رقم الهاتف للتواصل') }}</label>
                        <input id="vendor-join-phone" name="phone" type="tel" dir="ltr" autocomplete="tel" maxlength="32" value="{{ is_string(old('phone')) ? old('phone') : auth()->user()->phone }}" aria-describedby="vendor-join-phone-help" required>
                        <small id="vendor-join-phone-help" class="muted">{{ __('يُحدّث هذا الرقم في حسابك عند إرسال الطلب.') }}</small>
                        @error('phone') <p class="notice" role="alert">{{ $message }}</p> @enderror
                    </div>
                    <div class="field">
                        <label for="vendor-join-nationality">{{ __('الجنسية') }}</label>
                        <select id="vendor-join-nationality" name="nationality" data-step-nationality required>
                            <option value="">{{ __('اختر') }}</option>
                            <option value="jordanian" @selected(old('nationality') === 'jordanian')>{{ __('أردني') }}</option>
                            <option value="non_jordanian" @selected(old('nationality') === 'non_jordanian')>{{ __('غير أردني') }}</option>
                        </select>
                        @error('nationality') <p class="notice" role="alert">{{ $message }}</p> @enderror
                    </div>
                    <fieldset class="fixmate-step" data-step-identity="jordanian" hidden disabled>
                        <div class="field">
                            <label for="vendor-join-national-number">{{ __('الرقم الوطني للأردني') }}</label>
                            <input id="vendor-join-national-number" name="national_number" inputmode="numeric" pattern="[0-9]{10}" maxlength="10" dir="ltr" autocomplete="off" required>
                            @error('national_number') <p class="notice" role="alert">{{ $message }}</p> @enderror
                        </div>
                    </fieldset>
                    <fieldset class="fixmate-step" data-step-identity="non_jordanian" hidden disabled>
                    <div class="field">
                        <label for="permit_expiry_date">{{ __('تاريخ انتهاء تصريح العمل') }}</label>
                        <input id="permit_expiry_date" name="permit_expiry_date" type="date" value="{{ is_string(old('permit_expiry_date')) ? old('permit_expiry_date') : '' }}" min="{{ now()->toDateString() }}" max="9999-12-31" required>
                        @error('permit_expiry_date') <p class="notice" role="alert">{{ $message }}</p> @enderror
                    </div>
                    <div class="field">
                        <label for="work_permit">{{ __('تصريح العمل (لغير الأردني)') }}</label>
                        <x-forms.file-picker :document="true"><input id="work_permit" name="work_permit" type="file" accept=".pdf,.jpg,.jpeg,.png" aria-describedby="permit-formats" required></x-forms.file-picker>
                        <small id="permit-formats" class="muted">{{ __('PDF أو JPG أو PNG، حتى 5 ميغابايت.') }}</small>
                        @error('work_permit') <p class="notice" role="alert">{{ $message }}</p> @enderror
                    </div>
                    </fieldset>
                    </fieldset>
                    <div class="vendor-join-wide vendor-join-actions">
                        <button class="btn btn-outline" type="button" data-step-back hidden>{{ __('السابق') }}</button>
                        <button class="btn btn-yellow" type="button" data-step-next>{{ __('التالي') }}</button>
                        <button class="btn btn-yellow" type="submit" data-step-submit hidden>{{ __('إرسال الطلب') }}</button>
                    </div>
                </form>
                </dialog>
            @elseif (auth()->guest())
                <h2>{{ __('ابدأ طلب الانضمام') }}</h2>
                <p>{{ __('سجّل الدخول أو أنشئ حسابًا لتقديم طلبك ومتابعته.') }}</p>
                <a class="btn btn-yellow" href="{{ route('vendor.apply', ['start' => 1]) }}">{{ __('متابعة إلى تسجيل الدخول') }}</a>
            @else
                <h2>{{ __('طلب الانضمام') }}</h2>
                <p>{{ __('يمكن تقديم الطلب من حساب عميل نشط.') }}</p>
            @endif
        </section>

        <aside class="panel vendor-join-panel vendor-join-steps">
            <h2>{{ __('خطوات الانضمام') }}</h2>
            <ol>
                <li>{{ __('اختر تخصصك وأدخل خبرتك وبيانات التواصل والتحقق.') }}</li>
                <li>{{ __('تابع حالة الطلب من هذه الصفحة أثناء مراجعته.') }}</li>
                <li>{{ __('بعد الموافقة، يمكنك عرض خدماتك وأسعارك ومواعيدك.') }}</li>
            </ol>
        </aside>
    </div>
</main>

@include('components.navigation.footer')
@include('components.navigation.mobile-nav', ['mobileNavRole' => 'public'])
@endsection
