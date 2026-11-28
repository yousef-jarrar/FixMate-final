    <section class="fm-section fm-steps" id="how-it-works">
        <div class="fm-shell">
            <h2>{{ __('كيف تحجز زيارة؟') }}</h2>
            <ol>
                <li><h3>{{ __('اختار عرضًا') }}</h3><p>{{ __('راجع الخدمة والسعر وتقييمات الفني.') }}</p></li>
                <li><h3>{{ __('حدّد موعدك') }}</h3><p>{{ __('أرسل طلبك من التقويم وانتظر موافقة الفني.') }}</p></li>
                <li><h3>{{ __('أكّد الحجز') }}</h3><p>{{ __('ادفع العربون بعد الموافقة وتابع الحجز من حسابك.') }}</p></li>
            </ol>
        </div>
    </section>

    <section class="fm-section fm-faq" id="faq">
        <div class="fm-shell fm-faq-layout">
            <h2>{{ __('أسئلة شائعة') }}</h2>
            @include('components.site.home-faq')
            @if (auth()->guest() || (auth()->user()->role === 'customer' && auth()->user()->status === 'active'))
                <aside class="fm-join">
                    <h3>{{ __('بتشتغل بالصيانة؟') }}</h3>
                    <a class="fm-text-link" href="{{ route('vendor.apply') }}">{{ __('قدّم طلب الانضمام') }} <span aria-hidden="true">←</span></a>
                </aside>
            @endif
        </div>
    </section>
