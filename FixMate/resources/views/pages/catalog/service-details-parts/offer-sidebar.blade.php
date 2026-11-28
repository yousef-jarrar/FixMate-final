            <aside class="sd-aside">
                <section class="sd-card sd-aside-card">
                    <p class="sd-price-label">{{ __('سعر الخدمة') }}</p>
                    <p class="sd-price">
                        {{ number_format($vendorService->price, 2) }} {{ __('د.أ') }}
                    </p>

                    @guest
                        <a class="sd-button" href="{{ route('login') }}">
                            {{ __('سجّل الدخول للحجز') }}
                        </a>
                    @elseif ($canBook)
                        <a class="sd-button" href="#booking">{{ __('اختر موعدًا') }}</a>


                        @if ($isCustomer)
                        <form method="POST"
                              action="{{ route('favorites.toggle', $vendorService) }}">
                            @csrf
                            <button class="sd-button sd-button-outline" type="submit">
                                {{ $isFavorite ? '♥ إزالة من المفضلة' : '♡ إضافة للمفضلة' }}
                            </button>
                        </form>
                        @endif
                    @else
                        <p class="sd-muted">{{ __('الحجز غير متاح لهذا الحساب على هذه الخدمة.') }}</p>
                    @endguest
                </section>


                <section class="sd-card sd-aside-card">
                    <h2 class="sd-heading">{{ __('مقدّم الخدمة') }}</h2>

                    <div class="sd-vendor">
                        <x-account.account-picture :account="$vendor" class="sd-avatar" aria-hidden="true" />

                        <div>
                            <p class="sd-vendor-name">
                                {{ $vendor->first_name }} {{ $vendor->last_name }}
                            </p>
                            <div class="sd-muted">
                                📍 {{ $vendor->location ?? __('الأردن') }}
                            </div>
                        </div>
                    </div>

                    <p class="sd-rating">
                        <span class="sd-stars">★</span>
                        {{ $reviewsCount ? number_format($rating, 1) : 'جديد' }}
                        · {{ $reviewsCount }} تقييم
                        @if ($vendor->vendorProfile)
                            · {{ $vendor->vendorProfile->experience_years }} سنوات خبرة
                        @endif
                    </p>

                    <a class="sd-button sd-button-outline"
                       href="{{ route('provider.show', $vendor) }}">
                        {{ __('عرض ملف الفني') }}
                    </a>
                </section>


            </aside>
