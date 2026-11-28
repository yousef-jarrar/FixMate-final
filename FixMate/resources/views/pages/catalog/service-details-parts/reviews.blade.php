        <section class="sd-card sd-card-content sd-reviews">
            <h2 class="sd-heading">{{ __('تقييمات العملاء') }}</h2>

            @forelse ($reviews as $review)
                <article class="sd-review">
                    <div class="sd-review-top">
                        <strong>
                            {{ $review->reviewer->first_name }}
                            {{ $review->reviewer->last_name }}
                        </strong>

                        <span class="sd-stars">
                            {{ str_repeat('★', (int) $review->rating) }}{{ str_repeat('☆', 5 - (int) $review->rating) }}
                        </span>
                    </div>

                    @if ($review->comment)
                        <p class="sd-review-comment">{{ $review->comment }}</p>
                    @endif
                </article>
            @empty
                <p class="sd-muted">{{ __('لا توجد تقييمات لهذه الخدمة حتى الآن.') }}</p>
            @endforelse

            @if (method_exists($reviews, 'hasPages') && $reviews->hasPages())
                <nav class="sd-review-pagination" aria-label="صفحات التقييمات">
                    @if ($reviews->onFirstPage())
                        <span class="sd-page-disabled">{{ __('السابق') }}</span>
                    @else
                        <a href="{{ $reviews->previousPageUrl() }}">{{ __('السابق') }}</a>
                    @endif

                    <span>
                        صفحة {{ $reviews->currentPage() }}
                        من {{ $reviews->lastPage() }}
                    </span>

                    @if ($reviews->hasMorePages())
                        <a href="{{ $reviews->nextPageUrl() }}">{{ __('التالي') }}</a>
                    @else
                        <span class="sd-page-disabled">{{ __('التالي') }}</span>
                    @endif
                </nav>
            @endif
        </section>
