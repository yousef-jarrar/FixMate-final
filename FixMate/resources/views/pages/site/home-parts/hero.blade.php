    <section class="fm-hero" aria-labelledby="fm-hero-title">
        <div class="fm-shell fm-hero-inner">
            <div class="fm-hero-copy">
                <p class="fm-eyebrow">{{ __('صيانة منزلية في الأردن') }}</p>
                <h1 id="fm-hero-title">{{ __('عطل بالبيت؟') }}<br>{{ __('احجز') }} <em>{{ __('الفني المناسب.') }}</em></h1>
                <p class="fm-hero-description">{{ __('قارن عروض الصيانة، شوف السعر، واختار موعد الزيارة من حسابك.') }}</p>
                <div class="fm-actions">
                    <a class="btn btn-yellow" href="{{ route('market.index') }}">{{ __('تصفّح خدمات الصيانة') }} <span aria-hidden="true">←</span></a>
                    <a class="fm-text-link" href="#fixmate-diagnosis">{{ __('شخّص المشكلة') }}</a>
                </div>
            </div>
            <figure class="fm-hero-video">
                <video id="fixmate-hero-video" playsinline preload="metadata" data-hero-inline-video
                    poster="{{ asset('assets/fixmate/hero-poster.jpg') }}"
                    aria-label="فيديو تعريفي عن خدمات الصيانة المنزلية من FixMate" width="478" height="850">
                    <source src="{{ asset('assets/fixmate/hero.mp4') }}" type="video/mp4">
                    <a href="{{ asset('assets/fixmate/hero.mp4') }}">{{ __('افتح الفيديو') }}</a>
                </video>
                <button class="fm-hero-sound" type="button" data-hero-video-sound aria-controls="fixmate-hero-video" aria-label="تشغيل الصوت" hidden>
                    <span class="fm-sound-icon" aria-hidden="true"></span>
                </button>
            </figure>
        </div>
    </section>
