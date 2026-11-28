@extends('layouts.auth')
@section('title', __('إنشاء حساب'))
@section('page_id', 'register')
@section('hide-auth-footer', 'true')
@section('auth-content')
<main class="container registration-page">
    <div class="registration-card">
        <header class="registration-intro">
            <h1>{{ __('إنشاء حساب') }}</h1>
            <p>{{ __('عندك حساب؟') }} <a href="{{ route('login') }}">{{ __('تسجيل الدخول') }}</a></p>
        </header>
        <div class="registration-body">
            @if ($errors->any())
                <ul class="notice" role="alert">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            @endif
            <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data" data-registration>
                @csrf
                <div class="registration-progress" data-registration-progress hidden>
                    <label for="registration-completion">{{ __('اكتمال الحقول المطلوبة') }}</label>
                    <strong data-registration-percent dir="ltr">0%</strong>
                    <progress id="registration-completion" max="100" value="0"></progress>
                </div>
                <div class="registration-fields">
                <h2>{{ __('بيانات الحساب') }}</h2>
                <div class="field">
                    <label for="account-type">{{ __('نوع الحساب') }}</label>
                    <select id="account-type" name="account_type" required>
                        <option value="customer" @selected(old('account_type', 'customer') === 'customer')>{{ __('عميل') }}</option>
                        <option value="vendor" @selected(old('account_type') === 'vendor')>{{ __('فني') }}</option>
                    </select>
                </div>
                <div class="field"><label for="first_name">{{ __('الاسم الأول') }}</label><input id="first_name" name="first_name" value="{{ old('first_name') }}" autocomplete="given-name" required></div>
                <div class="field"><label for="last_name">{{ __('اسم العائلة') }}</label><input id="last_name" name="last_name" value="{{ old('last_name') }}" autocomplete="family-name" required></div>
                <div class="field"><label for="email">{{ __('البريد الإلكتروني') }}</label><input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required></div>
                <div class="field"><label for="phone">{{ __('رقم الهاتف') }}</label><input id="phone" name="phone" type="tel" value="{{ old('phone') }}" autocomplete="tel" required></div>
                <div class="field"><label for="location">{{ __('المدينة أو المنطقة') }}</label><input id="location" name="location" value="{{ old('location') }}" autocomplete="address-level2" required></div>
                <div class="field">
                    <label for="gender">{{ __('الجنس') }}</label>
                    <select id="gender" name="gender" required>
                        <option value="">{{ __('اختر') }}</option>
                        <option value="female" @selected(old('gender') === 'female')>{{ __('أنثى') }}</option>
                        <option value="male" @selected(old('gender') === 'male')>{{ __('ذكر') }}</option>
                    </select>
                </div>
                <div class="field">
                    <label for="password">{{ __('كلمة المرور') }}</label>
                    <input id="password" name="password" type="password" autocomplete="new-password" minlength="8" maxlength="72" aria-describedby="password-requirements" data-registration-password required>
                </div>
                <div class="field"><label for="password_confirmation">{{ __('تأكيد كلمة المرور') }}</label><input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required></div>
                <div class="field registration-image">
                    <label for="register-profile-image">{{ __('الصورة الشخصية (اختياري)') }}</label>
                    <x-forms.file-picker>
                        <input id="register-profile-image" name="profile_image" type="file" accept="image/jpeg,image/png,image/webp" aria-describedby="register-profile-image-help">
                    </x-forms.file-picker>
                    <small id="register-profile-image-help" class="muted">{{ __('صورة JPG أو PNG أو WebP حتى 5 ميغابايت.') }}</small>
                </div>
                <div class="password-requirements" id="password-requirements" hidden>
                        <strong>{{ __('شروط كلمة المرور') }}</strong>
                        <ul>
                            <li data-password-rule="length"><span aria-hidden="true">○</span> {{ __('8 أحرف على الأقل وبحد أقصى 72 بايت') }}</li>
                            <li data-password-rule="uppercase"><span aria-hidden="true">○</span> {{ __('حرف إنجليزي كبير (A–Z)') }}</li>
                            <li data-password-rule="lowercase"><span aria-hidden="true">○</span> {{ __('حرف إنجليزي صغير (a–z)') }}</li>
                            <li data-password-rule="number"><span aria-hidden="true">○</span> {{ __('رقم (0–9)') }}</li>
                            <li data-password-rule="symbol"><span aria-hidden="true">○</span> رمز مثل ! أو @</li>
                        </ul>
                </div>
                </div>
                <section class="registration-fields registration-profession" data-registration-vendor @if (old('account_type') !== 'vendor') hidden @endif>
                    <h2>{{ __('بيانات المهنة') }}</h2>
                    <p class="muted">{{ __('تراجع الإدارة بيانات المهنة والتحقق قبل ظهور ملفك للعملاء.') }}</p>
                    <div class="field">
                        <label for="register-trade">{{ __('التخصص') }}</label>
                        <select id="register-trade" name="work_type" data-vendor-required>
                            <option value="">{{ __('اختر تخصصك') }}</option>
                            @foreach ($specialties as $specialty)
                                <option value="{{ $specialty }}" @selected(old('work_type') === $specialty)>{{ $specialty }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="field"><label for="register-experience">{{ __('سنوات الخبرة') }}</label><input id="register-experience" name="experience_years" type="number" min="0" max="80" value="{{ is_scalar(old('experience_years')) ? old('experience_years') : '' }}" data-vendor-required></div>
                    <div class="field">
                        <label for="register-nationality">{{ __('الجنسية') }}</label>
                        <select id="register-nationality" name="nationality" data-vendor-required>
                            <option value="">{{ __('اختر') }}</option>
                            <option value="jordanian" @selected(old('nationality') === 'jordanian')>{{ __('أردني') }}</option>
                            <option value="non_jordanian" @selected(old('nationality') === 'non_jordanian')>{{ __('غير أردني') }}</option>
                        </select>
                    </div>
                    <div class="field" data-registration-identity="jordanian" hidden>
                        <label for="register-national-number">{{ __('الرقم الوطني') }}</label>
                        <input id="register-national-number" name="national_number" inputmode="numeric" pattern="[0-9]{10}" maxlength="10" dir="ltr" autocomplete="off" aria-describedby="register-national-number-help" data-vendor-required>
                        <small id="register-national-number-help" class="muted">{{ __('أدخل الأرقام العشرة من هويتك.') }}</small>
                    </div>
                    <div class="field" data-registration-identity="non_jordanian" hidden><label for="register-expiry">{{ __('تاريخ انتهاء تصريح العمل') }}</label><input id="register-expiry" name="permit_expiry_date" type="date" min="{{ now()->toDateString() }}" max="9999-12-31" value="{{ is_scalar(old('permit_expiry_date')) ? old('permit_expiry_date') : '' }}" data-vendor-required></div>
                    <div class="field" data-registration-identity="non_jordanian" hidden><label for="register-permit">{{ __('تصريح العمل') }}</label><x-forms.file-picker :document="true"><input id="register-permit" name="work_permit" type="file" accept=".pdf,.jpg,.jpeg,.png" aria-describedby="register-permit-help" data-vendor-required></x-forms.file-picker><small id="register-permit-help" class="muted">{{ __('PDF أو JPG أو PNG حتى 5 ميغابايت.') }}</small></div>
                    <div class="field registration-bio"><label for="register-bio">{{ __('نبذة عن خبرتك') }}</label><textarea id="register-bio" name="bio" rows="3" maxlength="5000" data-vendor-required>{{ is_string(old('bio')) ? old('bio') : '' }}</textarea></div>
                </section>
                <div class="registration-footer">
                    <div class="moderation-actions">
                        <button class="btn btn-yellow" type="submit">{{ __('إنشاء الحساب') }}</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</main>
@endsection
