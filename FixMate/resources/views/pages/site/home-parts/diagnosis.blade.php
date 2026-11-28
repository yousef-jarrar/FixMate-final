    <section class="fm-section fm-diagnosis-section" id="fixmate-diagnosis" aria-labelledby="fixmate-diagnosis-title">
        <div class="fm-shell fm-diagnosis-layout">
            <div class="fm-diagnosis-copy">
                <p class="fm-eyebrow">{{ __('تشخيص FixMate') }}</p>
                <h2 id="fixmate-diagnosis-title">{{ __('مش عارف أي فني تحتاج؟') }}</h2>
                <p>{{ __('اوصف العطل أو أرفق صورة. بنساعدك تعرف السبب المحتمل قبل ما تختار فني.') }}</p>
                <dl class="fm-diagnosis-guide">
                    <div><dt>{{ __('الحلول المقترحة') }}</dt><dd>{{ __('خطوات آمنة تناسب المشكلة.') }}</dd></div>
                    <div><dt>{{ __('تكلفة تقديرية') }}</dt><dd>{{ __('نطاق أولي بالدينار الأردني.') }}</dd></div>
                    <div><dt>{{ __('عروض فنيين') }}</dt><dd>{{ __('عروض مطابقة تقدر تحجز منها.') }}</dd></div>
                </dl>
            </div>
            <div class="assistant-search fm-diagnosis-panel">
                @auth
                    <h3>{{ __('شو المشكلة اللي لاحظتها؟') }}</h3>
                    <p class="fm-form-help" id="diagnosis-input-help">{{ __('يكفي وصف العطل أو إرفاق صورة واضحة.') }}</p>
                    <form method="POST" action="{{ route('fixmate.diagnosis') }}" enctype="multipart/form-data" data-fixmate-diagnosis data-browse-url="{{ route('market.index') }}">
                        @csrf
                        <div class="fm-diagnosis-field">
                            <label for="diagnosis-area">{{ __('منطقة الزيارة (اختياري)') }}</label>
                            <select id="diagnosis-area" name="visit_area">
                                <option value="">{{ __('اختر') }}</option>
                                @foreach (config('jordan_areas') as $governorate => [$englishName, $districts])
                                    <optgroup label="{{ app()->isLocale('en') ? $englishName : $governorate }}">
                                        @foreach ([$governorate => $englishName] + $districts as $ar => $en)
                                            <option value="{{ $ar }}">{{ app()->isLocale('en') ? $en : $ar }}</option>
                                        @endforeach
                                    </optgroup>
                                @endforeach
                                @foreach (collect($serviceAreas)->diff(array_keys(\App\Services\JordanAreas::names())) as $area)
                                    <option value="{{ $area }}">{{ $area }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="fm-diagnosis-field">
                            <label for="diagnosis-problem">{{ __('وصف العطل') }}</label>
                            <textarea class="searchbox" id="diagnosis-problem" name="problem" rows="4" placeholder="{{ __('مثال: المكيف شغال بس مش ببرّد') }}" maxlength="1000" aria-describedby="diagnosis-input-help"></textarea>
                        </div>
                        <div class="fm-diagnosis-field">
                            <label for="diagnosis-image">{{ __('صورة العطل') }}</label>
                            <x-forms.file-picker><input id="diagnosis-image" name="image" type="file" accept="image/jpeg,image/png,image/webp" aria-describedby="diagnosis-image-help"></x-forms.file-picker>
                            <small class="fm-form-help" id="diagnosis-image-help">{{ __('JPG أو PNG أو WebP، حتى 5 ميغابايت.') }}</small>
                            <div class="fm-upload-preview" data-diagnosis-preview hidden>
                                <img alt="{{ __('معاينة الصورة المرفقة') }}" width="64" height="64">
                                <button class="btn btn-outline btn-sm" type="button" data-diagnosis-remove>{{ __('إزالة الصورة') }}</button>
                            </div>
                        </div>
                        <button class="btn btn-yellow" type="submit">{{ __('حلّل المشكلة') }}</button>
                    </form>
                    <p class="fm-async-status" data-diagnosis-status role="status"></p>
                    <div class="assistant-answer" data-diagnosis-result hidden></div>
                @else
                    <h3>{{ __('ابدأ التشخيص من حسابك') }}</h3>
                    <p>{{ __('سجّل الدخول لعرض الحلول وعروض الفنيين المطابقة.') }}</p>
                    <div class="fm-actions">
                        <a class="btn btn-yellow" href="{{ route('login') }}">{{ __('سجّل الدخول لبدء التشخيص') }}</a>
                        <a class="fm-text-link" href="{{ route('register') }}">{{ __('إنشاء حساب') }}</a>
                    </div>
                @endauth
            </div>
        </div>
    </section>
