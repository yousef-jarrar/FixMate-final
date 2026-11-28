    @if ($vendors->isNotEmpty())
        <section class="fm-section fm-vendors" id="vendors" aria-labelledby="fm-vendors-title" data-vendor-carousel>
            <div class="fm-shell">
                <div class="fm-section-heading">
                    <h2 id="fm-vendors-title">{{ __('تعرّف على الفنيين') }}</h2>
                    <a class="fm-text-link" href="{{ route('vendors.index') }}">{{ __('عرض كل الفنيين') }} <span aria-hidden="true">←</span></a>
                </div>
                <div class="fm-vendor-frame">
                    <div class="fm-vendor-list" id="fm-vendor-track" dir="ltr" data-vendor-track tabindex="0" role="region" aria-label="بطاقات الفنيين">
                        @foreach ($vendors as $vendor)
                            <x-catalog.vendor-card :vendor="$vendor" />
                        @endforeach
                    </div>
                    <div class="fm-vendor-controls" data-vendor-controls hidden>
                        <button class="btn btn-outline btn-sm" type="button" data-vendor-previous aria-controls="fm-vendor-track" aria-label="عرض الفني السابق">→</button>
                        <button class="btn btn-outline btn-sm" type="button" data-vendor-next aria-controls="fm-vendor-track" aria-label="عرض الفني التالي">←</button>
                    </div>
                </div>
            </div>
        </section>
    @endif
