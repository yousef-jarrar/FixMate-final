    <section class="services-hero">
        <div class="services-wrap">
            <h1>{{ $selectedCategory ? __('خدمات قسم :category', ['category' => __($selectedCategory->name)]) : __('خدمات الصيانة') }}</h1>
            <p>{{ $selectedCategory ? 'تصفح خدمات هذا القسم، واستخدم الفلاتر لتحديد الموقع والسعر والتقييم المناسب.' : __('اختار الخدمة المناسبة وقارن بين الفنيين والأسعار والتقييمات.') }}</p>

            <form class="services-search" method="GET" action="{{ route('market.index') }}">
                <input
                    type="search"
                    name="q"
                    value="{{ request('q') }}"
                    placeholder="{{ __('ابحث باسم الخدمة أو الفني') }}"
                    aria-label="{{ __('ابحث باسم الخدمة أو الفني') }}"
                >
                <input type="hidden" name="category" value="{{ $selectedCategory?->id }}">
                <button type="submit">{{ __('بحث') }}</button>
            </form>
        </div>
    </section>
