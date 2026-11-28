            <section class="sd-card sd-card-content sd-booking-section" id="booking" aria-labelledby="booking-availability">
                <h2 class="sd-heading" id="booking-availability">{{ __('المواعيد المتاحة') }}</h2>
                <p class="muted">{{ __('عرض منشور لفني وافقت الإدارة على طلب انضمامه.') }} <a href="{{ route('contact') }}">{{ __('تواصل معنا بشأن السلامة') }}</a></p>
                <p class="sd-booking-intro">
                    {{ __('اختر موعدًا مناسبًا وأرسل الطلب للفني. بعد موافقته يظهر لك مبلغ الدفع لتأكيد الحجز.') }}
                </p>

                    <form method="POST"
                          action="{{ route('booking.store', $vendorService) }}"
                          class="sd-booking-form" data-slot-picker>
                        @csrf

                        <div class="sd-booking-calendar">
                                <fieldset class="fixmate-calendar">
                                    <legend>{{ __('اختر يوم الزيارة · توقيت الأردن') }}</legend>
                                        <nav class="fixmate-calendar-nav" aria-label="التنقل بين أشهر تقويم الحجز">
                                            @if ($calendarMonth->gt($calendarToday->copy()->startOfMonth()))
                                                <a href="{{ $calendarLink($calendarMonth->copy()->subMonth()) }}" aria-label="{{ __('الشهر السابق') }}">→</a>
                                            @else
                                                <span aria-hidden="true">→</span>
                                            @endif
                                            <h3>{{ $calendarMonth->locale(app()->getLocale())->translatedFormat('F Y') }}</h3>
                                            @if ($calendarMonth->format('Y-m') !== '9999-12')
                                                <a href="{{ $calendarLink($calendarMonth->copy()->addMonth()) }}" aria-label="{{ __('الشهر التالي') }}">←</a>
                                            @else
                                                <span aria-hidden="true">←</span>
                                            @endif
                                        </nav>
                                        <div class="fixmate-calendar-grid">
                                            @foreach (['أحد', 'اثنين', 'ثلاثاء', 'أربعاء', 'خميس', 'جمعة', 'سبت'] as $weekday)
                                                <span aria-hidden="true">{{ __($weekday) }}</span>
                                            @endforeach
                                            @for ($blank = 0; $blank < $calendarMonth->dayOfWeek; $blank++)
                                                <span aria-hidden="true"></span>
                                            @endfor
                                            @for ($number = 1; $number <= $calendarMonth->daysInMonth; $number++)
                                                @php $available = $bookableDays->get($number); @endphp
                                                @if ($available)
                                                    <label><input class="sr-only" type="radio" name="visit_day" data-slot-day value="{{ $number }}"
                                                        data-slot-date="{{ $available['date']->toDateString() }}" data-slot-options="{{ json_encode($available['ranges']) }}"
                                                        required @if ($available['date']->isSameDay($calendarToday)) aria-current="date" @endif aria-label="{{ $available['date']->locale(app()->getLocale())->translatedFormat('l, d F Y') }}"><b>{{ $number }}</b></label>
                                                @else
                                                    <span class="calendar-unavailable" aria-label="{{ $number }} غير متاح">{{ $number }}</span>
                                                @endif
                                            @endfor
                                        </div>
                                </fieldset>
                        </div>

                        @if ($hasSlots)
                        <div class="sd-picker sd-booking-fields">
                            <div>
                                <label for="slot-time">{{ __('ساعة بدء الزيارة · توقيت الأردن') }}</label>
                                <input id="slot-time" type="time" dir="ltr" data-slot-time-input aria-describedby="slot-time-help" required disabled>
                                <input type="hidden" name="slot" data-slot-value>
                                <p id="slot-time-help" class="sd-muted" data-slot-time-help aria-live="polite">{{ __('اختر يومًا من التقويم لإدخال الساعة.') }}</p>
                            </div>

                        <div class="sd-picker visit-location">
                            <div>
                                <label for="visit-area">{{ __('منطقة الزيارة (اختياري)') }}</label>
                                <select id="visit-area" name="visit_area">
                                    <option value="">{{ __('اختر') }}</option>
                                    @foreach (config('jordan_areas') as $governorate => [$englishName, $districts])
                                        <optgroup label="{{ app()->isLocale('en') ? $englishName : $governorate }}">
                                            @foreach ([$governorate => $englishName] + $districts as $ar => $en)
                                                <option value="{{ $ar }}" @selected($selectedArea === $ar)>{{ app()->isLocale('en') ? $en : $ar }}</option>
                                            @endforeach
                                        </optgroup>
                                    @endforeach
                                    @foreach ($legacyAreas as $area)
                                        <option value="{{ $area }}" @selected($selectedArea === $area)>{{ $area }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <details data-visit-picker>
                                <summary>{{ __('حدّد موقع الزيارة على الخريطة') }}</summary>
                                <p class="sd-muted">{{ __('اضغط على الخريطة لتحديد المدخل. يشوف الفني الموقع الدقيق بعد تأكيد الحجز.') }}</p>
                                <div class="visit-map" data-visit-map aria-label="{{ __('خريطة موقع الزيارة') }}"></div>
                                <div class="moderation-actions">
                                    <button class="btn btn-outline btn-sm" type="button" data-visit-current>{{ __('استخدم موقعي') }}</button>
                                    <button class="btn btn-outline btn-sm" type="button" data-visit-clear>{{ __('إزالة الموقع') }}</button>
                                </div>
                                <p class="sd-muted" data-visit-status role="status"></p>
                                <input type="hidden" name="visit_latitude" value="{{ is_numeric(old('visit_latitude')) ? old('visit_latitude') : '' }}">
                                <input type="hidden" name="visit_longitude" value="{{ is_numeric(old('visit_longitude')) ? old('visit_longitude') : '' }}">
                            </details>
                            <div>
                                <label for="visit-notes">{{ __('وصف الوصول (اختياري)') }}</label>
                                <input id="visit-notes" name="visit_notes" maxlength="255" value="{{ is_string(old('visit_notes')) ? old('visit_notes') : '' }}">
                            </div>
                        </div>
                        <button class="sd-button sd-booking-submit" type="submit">
                            {{ __('إرسال طلب الحجز') }}
                        </button>
                        </div>
                        @else
                            <p class="sd-muted sd-booking-empty">{{ __('لا توجد مواعيد متاحة في هذا الشهر. جرّب شهرًا آخر.') }}</p>
                        @endif
                    </form>
            </section>
