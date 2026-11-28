    <section class="fm-section fm-catalog" id="categories" aria-labelledby="fm-categories-title">
        <div class="fm-shell">
            <div class="fm-section-heading">
                <h2 id="fm-categories-title">{{ __('اختار نوع الصيانة') }}</h2>
                <a class="fm-text-link" href="{{ route('categories.index') }}">{{ __('كل الأقسام') }} <span aria-hidden="true">←</span></a>
            </div>
            <div class="fm-directory">
                @forelse ($categories as $category)
                    <x-catalog.category-card :category="$category" />
                @empty
                    <p class="fm-empty" role="status">{{ __('لا توجد أقسام منشورة حاليًا.') }} <a href="{{ route('contact') }}">{{ __('تواصل معنا للحصول على مساعدة.') }}</a></p>
                @endforelse
            </div>
        </div>
    </section>
