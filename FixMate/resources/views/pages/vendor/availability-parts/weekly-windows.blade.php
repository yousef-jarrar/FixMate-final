            <section class="panel">
                <h2>{{ __('فتراتك الأسبوعية') }}</h2>
                <div class="availability-days">
                @forelse ($availabilities->groupBy('day_of_week') as $day => $periods)
                    <section class="availability-day">
                        <header class="availability-day-heading">
                            <h3>{{ $days[(int) $day] ?? 'يوم غير محدد' }}</h3>
                            <span class="availability-period-count">{{ $periods->count() }} فترة</span>
                        </header>
                        <div class="availability-periods">
                            @foreach ($periods as $availability)
                                <details class="availability-card">
                                    <summary class="availability-summary">
                                        <span class="availability-time">
                                            {{ substr($availability->start_time, 0, 5) }}–{{ substr($availability->end_time, 0, 5) }}
                                        </span>
                                        <span class="availability-summary-meta">
                                            <span class="availability-status {{ $availability->is_active ? '' : 'is-inactive' }}">
                                                {{ $availability->is_active ? 'فعّالة' : 'متوقفة' }}
                                            </span>
                                            <span>{{ $availability->bookings_count }} حجز مرتبط</span>
                                        </span>
                                        <span class="availability-edit-label">{{ __('إدارة الفترة') }}</span>
                                    </summary>
                                    <div class="availability-editor">
                                        <form id="availability-update-{{ $availability->id }}" method="POST" action="{{ route('vendor.availability.update', $availability) }}" class="availability-form">
                                            @csrf
                                            @method('PATCH')
                                            <div class="form-row">
                                                <div class="field">
                                                    <label for="day-{{ $availability->id }}">{{ __('اليوم') }}</label>
                                                    <select class="input" id="day-{{ $availability->id }}" name="day_of_week" required>
                                                        @foreach ($days as $optionDay => $label)
                                                            <option value="{{ $optionDay }}" @selected((int) $availability->day_of_week === $optionDay)>{{ $label }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="field">
                                                    <label for="start-{{ $availability->id }}">من</label>
                                                    <input class="input" id="start-{{ $availability->id }}" name="start_time" type="time" value="{{ substr($availability->start_time, 0, 5) }}" required>
                                                </div>
                                                <div class="field">
                                                    <label for="end-{{ $availability->id }}">إلى</label>
                                                    <input class="input" id="end-{{ $availability->id }}" name="end_time" type="time" value="{{ substr($availability->end_time, 0, 5) }}" required>
                                                </div>
                                            </div>
                                            <label class="availability-active">
                                                <input type="hidden" name="is_active" value="0">
                                                <input type="checkbox" name="is_active" value="1" @checked($availability->is_active)>
                                                {{ __('الفترة فعّالة') }}
                                            </label>
                                        </form>
                                        <div class="availability-actions">
                                            <button class="btn btn-outline btn-sm" type="submit" form="availability-update-{{ $availability->id }}">{{ __('حفظ التعديلات') }}</button>
                                            @if ($availability->is_active)
                                                <form method="POST" action="{{ route('vendor.availability.destroy', $availability) }}" class="availability-disable-form">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="btn btn-outline btn-sm" type="submit">{{ __('تعطيل الفترة') }}</button>
                                                </form>
                                            @endif
                                        </div>
                                    </div>
                                </details>
                            @endforeach
                        </div>
                    </section>
                @empty
                    <p class="muted">{{ __('ما أضفت فترات عمل بعد. أضف فترة حتى تظهر مواعيدك للعملاء.') }}</p>
                @endforelse
            </section>
