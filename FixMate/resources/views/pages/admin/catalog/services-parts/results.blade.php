<span data-services-total="{{ $services->total() }}" hidden></span>
                <div class="services-grid">
                    @forelse (($services ?? collect()) as $service)
                        @php
                            $serviceImage = $service->display_image_url;
                            $isDisabled = !$service->is_active;
                        @endphp
                        <article class="service-card">
                            <div class="service-card-image">
                            @if ($serviceImage)
                                <img
                                    src="{{ $serviceImage }}"
                                    alt="صورة خدمة {{ __($service->name) }}"
                                    loading="lazy"
                                >
                            @endif
                            </div>
                            <div class="service-card-content">
                                <span class="service-category">{{ $service->category->name ?? 'بدون قسم' }}</span>
                                <h3>{{ __($service->name) }}</h3>
                                <p class="service-description">{{ $service->description ?: 'لا يوجد وصف لهذه الخدمة.' }}</p>
                                <div class="service-card-actions">
                                    <button type="button" class="admin-action-button services-btn services-btn-edit"
                                        data-service-open="edit"
                                        data-id="{{ $service->id }}"
                                        data-name="{{ __($service->name) }}"
                                        data-edit-name="{{ $service->name }}"
                                        data-description="{{ $service->description }}"
                                        data-category="{{ $service->category_id }}"
                                        data-image="{{ $serviceImage }}" title="{{ __('تعديل') }}">
                                        <x-admin.action-icon name="edit" />
                                        <span class="sr-only" data-admin-action-label>{{ __('تعديل') }}</span>
                                    </button>
                                    <button type="button"
                                     class="admin-action-button services-btn services-btn-toggle {{ $isDisabled ? 'services-btn-deactivate' : 'services-btn-activate' }}"
                                     data-service-open="toggle"
                                     data-id="{{ $service->id }}"
                                     data-name="{{ __($service->name) }}"
                                     data-disabled="{{ $isDisabled ? '1' : '0' }}" title="{{ $isDisabled ? 'تفعيل' : 'تعطيل' }}">
                                        <x-admin.action-icon name="power" />
                                        <span class="sr-only" data-admin-action-label>{{ $isDisabled ? 'تفعيل' : 'تعطيل' }}</span>
                                    </button>
                                    <button type="button" class="admin-action-button services-btn services-btn-delete"
                                        data-service-open="delete" data-id="{{ $service->id }}"
                                        data-name="{{ __($service->name) }}" title="{{ __('حذف') }}">
                                        <x-admin.action-icon name="delete" />
                                        <span class="sr-only" data-admin-action-label>{{ __('حذف') }}</span>
                                    </button>
                                </div>
                            </div>
                        </article>
                    @empty
                        <div class="services-empty">
                            @if (request()->anyFilled(['search', 'category_id', 'status']))
                                <h3>{{ __('لا توجد خدمات تطابق البحث والفلاتر') }}</h3>
                                <p class="muted">{{ __('جرّب تغيير القسم أو الحالة، أو امسح الفلاتر للعودة إلى كل الخدمات.') }}</p>
                                <a class="admin-action-button services-btn services-btn-primary" data-clear-service-filters href="{{ route('admin.admin-services') }}" title="{{ __('مسح الفلاتر') }}">
                                    <x-admin.action-icon name="reset" />
                                    <span class="sr-only" data-admin-action-label>{{ __('مسح الفلاتر') }}</span>
                                </a>
                            @else
                                <h3>لا توجد خدمات لعرضها</h3>
                                <p class="muted">يمكنك إضافة أول خدمة من الزر الموجود أعلى الصفحة.</p>
                                <button type="button" class="admin-action-button services-btn services-btn-primary" data-service-open="create" title="{{ __('إضافة خدمة') }}">
                                    <x-admin.action-icon name="add" />
                                    <span class="sr-only" data-admin-action-label>{{ __('إضافة خدمة') }}</span>
                                </button>
                            @endif
                        </div>
                    @endforelse
                </div>

                @if (isset($services) && method_exists($services, 'links'))
                    <div class="services-pagination" data-turbo="false">
                        {{ $services->withQueryString()->onEachSide(1)->links('components.shared.pager') }}
                    </div>
                @endif
