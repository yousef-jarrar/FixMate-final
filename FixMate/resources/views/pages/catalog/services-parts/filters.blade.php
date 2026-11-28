        <details class="filter-panel" data-market-filters open>
            <summary>{{ __('فلترة الخدمات') }}</summary>

            <form method="GET" action="{{ route('market.index') }}" data-market-filter-form>
                <div class="filter-field">
                    <label for="filter-q">{{ __('الخدمة أو الفني') }}</label>
                    <input id="filter-q"
                           type="search"
                           name="q"
                           value="{{ request('q') }}"
                           placeholder="{{ __('اكتب كلمة البحث') }}">
                </div>

                <div class="filter-field">
                    <label for="category">{{ __('القسم') }}</label>
                    <select id="category" name="category">
                        <option value="">{{ __('كل الأقسام') }}</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}"
                                @selected(request('category') == $category->id)>
                                {{ __($category->name) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="filter-field">
                    <label for="location">{{ __('الموقع') }}</label>
                    <select id="location" name="location">
                        <option value="">{{ __('كل المواقع') }}</option>
                        @foreach ($locations as $location)
                            <option value="{{ $location }}"
                                @selected(request('location') === $location)>
                                {{ $location }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="filter-field">
                    <label>{{ __('السعر بالدينار') }}</label>
                    <div class="price-range">
                        <input type="number"
                               min="0"
                               step="0.5"
                               name="min_price"
                               value="{{ request('min_price') }}"
                               placeholder="من">
                        <input type="number"
                               min="0"
                               step="0.5"
                               name="max_price"
                               value="{{ request('max_price') }}"
                               placeholder="إلى">
                    </div>
                </div>

                <div class="filter-field">
                    <label for="rating">{{ __('أقل تقييم') }}</label>
                    <select id="rating" name="rating">
                        <option value="">{{ __('كل التقييمات') }}</option>
                        @foreach (['3' => '3 نجوم فأعلى', '4' => '4 نجوم فأعلى', '4.5' => '4.5 نجوم فأعلى'] as $value => $label)
                            <option value="{{ $value }}"
                                @selected(request('rating') === (string) $value)>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="filter-field">
                    <label for="sort">{{ __('ترتيب حسب') }}</label>
                    <select id="sort" name="sort">
                        <option value="latest" @selected(request('sort', 'latest') === 'latest')>{{ __('الأحدث') }}</option>
                        <option value="price_asc" @selected(request('sort') === 'price_asc')>{{ __('السعر من الأقل للأعلى') }}</option>
                        <option value="price_desc" @selected(request('sort') === 'price_desc')>{{ __('السعر من الأعلى للأقل') }}</option>
                    </select>
                </div>

                <a class="clear-filters" href="{{ route('market.index') }}">{{ __('مسح الفلاتر') }}</a>
            </form>
        </details>
