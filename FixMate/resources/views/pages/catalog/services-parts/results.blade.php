        <section aria-labelledby="market-results-title">
            <p class="fm-async-status" data-market-filter-status role="status"></p>
            <div data-market-results>
            <div class="results-heading">
                <div>
                    <h2 id="market-results-title">{{ $selectedCategory ? __('خدمات قسم :category', ['category' => __($selectedCategory->name)]) : __('الخدمات المتاحة') }}</h2>
                    <p>{{ app()->isLocale('en') ? trans_choice(':count خدمة متاحة', $services->total()) : $services->total().' خدمة متاحة' }}</p>
                </div>
            </div>

            <div class="services-grid">
                @forelse ($services as $item)
                    @php
                        $vendor = $item->vendor;
                        $categoryName = $item->service->category->name ?? '';
                        $image = $item->imageUrl() ?? \App\Services\VendorOfferImage::fallback($categoryName);

                        $rating = $vendor->reviews_received_avg_rating;
                        $isFavorite = in_array($item->id, $favoriteIds ?? []);
                        $description = $item->description
                            ?? $item->service->description
                            ?? 'خدمة متاحة للحجز';
                    @endphp

                    <article class="service-card fm-offer-card">
                        <x-catalog.favorite-heart :offer="$item" :saved="$isFavorite" />
                        <a class="service-image"
                           href="{{ route('market.show', $item) }}"
                           aria-label="تفاصيل {{ __($item->service->name) }}">
                            <img src="{{ $image }}"
                                 alt="{{ __($item->service->name) }}"
                                 loading="lazy">
                            <span class="service-category">{{ $categoryName }}</span>
                        </a>

                        <div class="service-card-body">
                            <h3 class="service-name">
                                <a href="{{ route('market.show', $item) }}">
                                    {{ __($item->service->name) }}
                                </a>
                            </h3>

                            <a class="vendor-link" href="{{ route('provider.show', $vendor) }}">
                                <x-account.account-picture :account="$vendor" class="vendor-avatar" aria-hidden="true" />

                                <span>
                                    {{ $vendor->first_name }} {{ $vendor->last_name }}
                                </span>
                            </a>

                            <div class="service-meta">
                                <span class="service-rating">
                                    ★ {{ $rating ? number_format($rating, 1) : 'جديد' }}
                                    @if ($vendor->reviews_received_count)
                                        ({{ $vendor->reviews_received_count }} تقييم)
                                    @endif
                                </span>
                                <span>📍 {{ $vendor->location ?? __('الأردن') }}</span>
                            </div>

                            <p class="service-description">
                                {{ \Illuminate\Support\Str::limit($description, 90) }}
                            </p>

                            <div class="service-card-bottom">
                                <span class="service-price">
                                    {{ number_format($item->price, 2) }} {{ __('د.أ') }}
                                </span>
                                <a class="service-details-link"
                                   href="{{ route('market.show', $item) }}">
                                    {{ __('تفاصيل الخدمة') }}
                                </a>
                            </div>

                        </div>
                    </article>
                @empty
                    <div class="service-card empty-results">
                        <h3>{{ __('ما لقينا خدمات مطابقة') }}</h3>
                        <p>{{ __('غيّر كلمات البحث أو الفلاتر وحاول مرة ثانية.') }}</p>
                    </div>
                @endforelse
            </div>

            @if ($services->lastPage() > 1)
                <div class="services-pagination">
                    {{ $services->withQueryString()->onEachSide(1)->links('components.shared.pager') }}
                </div>
            @endif
            </div>
        </section>
