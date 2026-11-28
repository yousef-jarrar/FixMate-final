@php
    $groups = config('jordan_areas');
    $storedAreas = auth()->user()->vendorProfile?->service_areas ?? [];
    $selectedAreas = old('coverage_selection') ? (array) old('coverage_areas', []) : $storedAreas;
    $legacyAreas = array_diff($storedAreas, array_keys(\App\Services\JordanAreas::names()));
    $english = app()->isLocale('en');
@endphp
<fieldset class="field coverage-picker" data-coverage-picker>
    <legend>{{ __('مناطق تغطية الخدمة') }}</legend>
    <input type="hidden" name="coverage_selection" value="1">
    <label for="coverage-search">{{ __('ابحث عن منطقة') }}</label>
    <input id="coverage-search" type="search" data-coverage-search autocomplete="off" placeholder="{{ __('مثال: الجبيهة أو Jubaiha') }}">
    <p class="muted coverage-count" data-coverage-count role="status"
       data-label="{{ __('المناطق المختارة') }}">{{ __('المناطق المختارة') }} ({{ count($selectedAreas) }})</p>
    <div class="coverage-options" role="group" aria-label="{{ __('مناطق تغطية الخدمة') }}">
        @foreach ($groups as $governorate => [$englishName, $districts])
            <div class="coverage-group" data-coverage-group>
                <strong>{{ $english ? $englishName : $governorate }}</strong>
                @foreach ([$governorate => $englishName] + $districts as $ar => $en)
                    <label data-coverage-option data-search="{{ $ar.' '.$en.' '.$governorate.' '.$englishName }}">
                        <input type="checkbox" name="coverage_areas[]" value="{{ $ar }}" @checked(in_array($ar, $selectedAreas, true))>
                        <span>{{ $english ? $en : $ar }}</span>
                    </label>
                @endforeach
            </div>
        @endforeach
        @if ($legacyAreas)
            <div class="coverage-group" data-coverage-group>
                <strong>{{ __('مناطقك المحفوظة سابقًا') }}</strong>
                @foreach ($legacyAreas as $area)
                    <label data-coverage-option data-search="{{ $area }}">
                        <input type="checkbox" name="coverage_areas[]" value="{{ $area }}" @checked(in_array($area, $selectedAreas, true))>
                        <span>{{ $area }}</span>
                    </label>
                @endforeach
            </div>
        @endif
        <p class="muted" data-coverage-empty hidden>{{ __('لا توجد مناطق مطابقة للبحث.') }}</p>
    </div>
    <small class="muted">{{ __('يمكنك اختيار أكثر من منطقة.') }}</small>
</fieldset>
