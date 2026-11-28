            <section class="panel">
                <h2>{{ __('إضافة فترة عمل') }}</h2>
                <form method="POST" action="{{ route('vendor.availability.store') }}" class="availability-create-form">
                    @csrf
                    <div class="form-row availability-create-fields">
                        <div class="field">
                            <label for="new-day">{{ __('اليوم') }}</label>
                            <select class="input" id="new-day" name="day_of_week" required>
                                @foreach ($days as $day => $label)
                                    <option value="{{ $day }}" @selected((string) old('day_of_week') === (string) $day)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="field">
                            <label for="new-start">{{ __('بداية الفترة') }}</label>
                            <input class="input" id="new-start" name="start_time" type="time" value="{{ old('start_time') }}" required>
                        </div>
                        <div class="field">
                            <label for="new-end">{{ __('نهاية الفترة') }}</label>
                            <input class="input" id="new-end" name="end_time" type="time" value="{{ old('end_time') }}" required>
                        </div>
                    </div>
                    <button class="btn btn-yellow" type="submit">{{ __('إضافة فترة') }}</button>
                </form>
            </section>
