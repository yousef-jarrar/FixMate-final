        <div class="requests-list" style="margin-top: 20px;">

            @forelse ($requests as $offer)

                <article class="panel request-card">

                    <div class="request-top">

                        <div>
                            <h2>
                                {{ $offer->service->name ?? 'خدمة غير معروفة' }}
                            </h2>

                            <p class="muted">
                                {{ $offer->service->category->name ?? 'بدون قسم' }}
                                ·
                                {{ $offer->vendor->first_name ?? '' }}
                                {{ $offer->vendor->last_name ?? '' }}
                            </p>
                        </div>

                        <span class="request-status
                            {{ match($offer->status) {
                                'pending' => 'status-pending',
                                'active' => 'status-active',
                                'rejected' => 'status-rejected',
                                default => ''
                            } }}
                        ">
                            {{ match($offer->status) {
                                'pending' => __('قيد المراجعة'),
                                'active' => 'مقبول',
                                'rejected' => __('مرفوض'),
                                default => $offer->status
                            } }}
                        </span>

                    </div>

                    <p class="request-description">
                        {{ $offer->description }}
                    </p>
                    @if ($offerImage = $offer->imageUrl())
                        <figure class="offer-image-preview">
                            <img class="offer-image" src="{{ $offerImage }}" alt="صورة الخدمة" width="480" height="270" loading="lazy">
                        </figure>
                    @endif

                    <div class="request-details">

                        <span>
                            السعر:
                            {{ number_format($offer->price, 2) }} {{ __('د.أ') }}
                        </span>

                        @if ($offer->duration_minutes)
                            <span>
                                المدة:
                                {{ $offer->duration_minutes }} دقيقة
                            </span>
                        @endif

                    </div>

                    @if ($offer->status === 'pending')

                        <div class="request-actions">

                            <button
                                type="button"
                                class="admin-action-button btn request-approve"
                                data-request-action="active"
                                data-id="{{ $offer->id }}"
                                data-name="{{ $offer->service->name ?? '' }}"
                             title="{{ __('موافقة') }}">
                                <x-admin.action-icon name="check" />
                                <span class="sr-only" data-admin-action-label>{{ __('موافقة') }}</span>
                            </button>

                            <button
                                type="button"
                                class="admin-action-button btn request-reject"
                                data-request-action="rejected"
                                data-id="{{ $offer->id }}"
                                data-name="{{ $offer->service->name ?? '' }}"
                             title="{{ __('رفض') }}">
                                <x-admin.action-icon name="close" />
                                <span class="sr-only" data-admin-action-label>{{ __('رفض') }}</span>
                            </button>

                        </div>

                    @elseif ($offer->rejection_reason)

                        <div class="request-reason">
                            <strong>سبب الرفض:</strong>
                            {{ $offer->rejection_reason }}
                        </div>

                    @endif

                </article>

            @empty

                <div class="panel requests-empty">
                    <h3>لا توجد طلبات</h3>
                    <p class="muted">
                        لا توجد طلبات مطابقة للبحث أو الفلترة.
                    </p>
                </div>

            @endforelse

        </div>
