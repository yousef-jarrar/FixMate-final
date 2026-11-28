                <article class="sd-card">
                    <img class="sd-cover" src="{{ $cover }}" alt="{{ __($vendorService->service->name) }}">

                    <div class="sd-card-content">
                        <span class="sd-category">{{ $categoryName }}</span>

                        <h1 class="sd-title">
                            {{ __($vendorService->service->name) }}
                        </h1>

                        <p class="sd-description">
                            {{ $vendorService->description
                                ?? $vendorService->service->description
                                ?? __('لا يوجد وصف إضافي لهذه الخدمة.') }}
                        </p>
                    </div>
                </article>
