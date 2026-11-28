    @if ($tab === 'services')
    <section @class(['section', 'owner-services' => $ownProfile]) id="services">
        <div class="section-head">
            <h2>{{ __('الخدمات المتاحة') }}</h2>
            @if ($ownProfile)
                <div class="moderation-actions">
                    <button type="button" class="btn btn-yellow" data-open-dialog="offer-form">{{ __('إضافة خدمة') }}</button>
                    <button type="button" class="btn btn-outline" data-open-dialog="suggestion-form">{{ __('اقتراح خدمة') }}</button>
                </div>
            @endif
        </div>
        @if (session('offer_status'))<div class="notice" role="status">{{ session('offer_status') }}</div>@endif
        <div class="grid profile-service-cards">
            @forelse ($services as $service)
                <article class="panel profile-service-card">
                    <img class="offer-image" src="{{ $service->image_url ?? asset('assets/demo/directory/category-maintenance.jpg') }}" alt="" width="480" height="270" loading="lazy">
                    <h3>{{ __($service->name) }}</h3>
                    <p class="profile-service-description">{{ $service->description ?: $service->default_description }}</p>
                    <strong class="price">{{ number_format($service->price, 2) }} {{ __('د.أ') }}</strong>
                    @if ($service->duration_minutes)<p class="muted">{{ $service->duration_minutes }} دقيقة تقريبًا</p>@endif
                    <div class="profile-service-actions">
                        <button type="button" class="btn btn-outline" data-service-dialog
                            data-name="{{ __($service->name) }}"
                            data-price="{{ number_format($service->price, 2) }} {{ __('د.أ') }}"
                            data-duration="{{ $service->duration_minutes ? $service->duration_minutes.' دقيقة تقريبًا' : '' }}"
                            data-image="{{ $service->image_url }}"
                            data-description="{{ $service->description ?: $service->default_description }}"
                            data-reviews-url="{{ route('vendor.service.reviews', $service->id) }}">{{ __('التفاصيل والتقييمات') }}</button>
                        @if ($ownProfile)
                            @include('pages.vendor.services.partials.offer-management', ['offer' => $service])
                        @endif
                    </div>
                </article>
            @empty
                <p class="muted">{{ __('لا توجد خدمات متاحة.') }}</p>
            @endforelse
        </div>
        {{ $services->fragment('services')->onEachSide(1)->links('components.shared.pager') }}
        @if ($ownProfile && $requests->isNotEmpty())
            <section class="offer-history" aria-label="طلبات واقتراحات الخدمات">
                <h3>طلبات واقتراحات الخدمات</h3>
                <div class="profile-service-cards">
                @foreach ($requests as $requestRow)
                    <article class="panel profile-service-card">
                        <img class="offer-image" src="{{ $requestRow->image_url ?? asset('assets/demo/directory/category-maintenance.jpg') }}" alt="" width="480" height="270" loading="lazy">
                        <div class="offer-request-heading">
                            <h4>{{ __($requestRow->service->name) }}</h4>
                            <span class="hub-status" data-status="{{ $requestRow->status === 'pending' ? 'held' : 'issue' }}">{{ $requestRow->status === 'pending' ? __('قيد المراجعة') : __('مرفوض') }}</span>
                        </div>
                        <p class="profile-service-description">{{ $requestRow->rejection_reason ?: $requestRow->description }}</p>
                        <p class="offer-request-price"><bdi>{{ number_format($requestRow->price, 2) }}</bdi> د.أ</p>
                        <div class="moderation-actions">@include('pages.vendor.services.partials.offer-management', ['offer' => $requestRow])</div>
                    </article>
                @endforeach
                </div>
                {{ $requests->fragment('services')->onEachSide(1)->links('components.shared.pager') }}
            </section>
        @endif
    </section>
    @endif
