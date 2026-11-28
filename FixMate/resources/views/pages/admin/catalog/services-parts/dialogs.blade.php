    <div class="service-modal-backdrop" id="service-modal-create" hidden>
        <section class="service-modal" role="dialog" aria-modal="true" aria-labelledby="service-create-title">
            <div class="service-modal-header">
                <h2 id="service-create-title">إضافة خدمة جديدة</h2>
                <button type="button" class="admin-action-button service-modal-close" data-service-close aria-label="{{ __('إغلاق') }}" title="{{ __('إغلاق') }}">
                    <x-admin.action-icon name="close" />
                    <span class="sr-only" data-admin-action-label>{{ __('إغلاق') }}</span>
                </button>
            </div>
            <form id="service-create-form" class="service-modal-form" action="{{ route('admin.addServices') }}" method="POST" enctype="multipart/form-data" data-turbo="false">
              @csrf
            <label>{{ __('اسم الخدمة') }} <input name="name" type="text" placeholder="أدخل اسم الخدمة" required></label>
                <label>{{ __('القسم') }}
                    <select name="category_id" required>
                        <option value="">اختر القسم</option>
                        @foreach (($categories ?? collect()) as $category)
                            <option value="{{ $category->id }}">{{ __($category->name) }}</option>
                        @endforeach
                    </select>
                </label>
                <label>{{ __('الوصف') }} <textarea name="description" rows="4" placeholder="اكتب وصف الخدمة" required></textarea></label>
                <label>صورة الخدمة <x-forms.file-picker><input name="image" type="file" accept="image/jpeg,image/png,image/webp" required aria-describedby="create-service-image-help"></x-forms.file-picker></label>
                <small id="create-service-image-help" class="muted">JPG أو PNG أو WebP، حتى 2 ميغابايت.</small>
                <div class="service-modal-actions">
                    <button type="button" class="admin-action-button services-btn services-btn-neutral" data-service-close title="{{ __('إلغاء') }}">
                        <x-admin.action-icon name="close" />
                        <span class="sr-only" data-admin-action-label>{{ __('إلغاء') }}</span>
                    </button>
                    <button type="submit" class="admin-action-button services-btn services-btn-primary" title="{{ __('حفظ الخدمة') }}">
                        <x-admin.action-icon name="save" />
                        <span class="sr-only" data-admin-action-label>{{ __('حفظ الخدمة') }}</span>
                    </button>
                </div>
            </form>
        </section>
    </div>

    <div class="service-modal-backdrop" id="service-modal-edit" hidden>
        <section class="service-modal" role="dialog" aria-modal="true" aria-labelledby="service-edit-title">
            <div class="service-modal-header">
                <h2 id="service-edit-title">تعديل الخدمة</h2>
                <button type="button" class="admin-action-button service-modal-close" data-service-close aria-label="{{ __('إغلاق') }}" title="{{ __('إغلاق') }}">
                    <x-admin.action-icon name="close" />
                    <span class="sr-only" data-admin-action-label>{{ __('إغلاق') }}</span>
                </button>
            </div>
            <form id="service-edit-form" data-action-template="{{ route('admin.editServices', ['service' => '__SERVICE_ID__']) }}" class="service-modal-form" method="POST" enctype="multipart/form-data" data-turbo="false">
                @csrf
                @method('PUT')
                <input type="hidden" name="service_id" id="edit-service-id">
                <label>{{ __('اسم الخدمة') }} <input id="edit-service-name" name="name" type="text" required></label>
                <label>{{ __('القسم') }}
                    <select id="edit-service-category" name="category_id" required>
                        <option value="">اختر القسم</option>
                        @foreach (($categories ?? collect()) as $category)
                            <option value="{{ $category->id }}">{{ __($category->name) }}</option>
                        @endforeach
                    </select>
                </label>
                <label>{{ __('الوصف') }} <textarea id="edit-service-description" name="description" rows="4" required></textarea></label>
                <figure class="offer-image-preview" id="edit-service-image-preview" hidden>
                    <img class="offer-image" width="480" height="270" alt="">
                    <figcaption>{{ __('الصورة الحالية') }}</figcaption>
                </figure>
                <label>استبدال الصورة (اختياري) <x-forms.file-picker><input name="image" type="file" accept="image/jpeg,image/png,image/webp" aria-describedby="edit-service-image-help"></x-forms.file-picker></label>
                <small id="edit-service-image-help" class="muted">JPG أو PNG أو WebP، حتى 2 ميغابايت.</small>
                <div class="service-modal-actions">
                    <button type="button" class="admin-action-button services-btn services-btn-neutral" data-service-close title="{{ __('إلغاء') }}">
                        <x-admin.action-icon name="close" />
                        <span class="sr-only" data-admin-action-label>{{ __('إلغاء') }}</span>
                    </button>
                    <button type="submit" class="admin-action-button services-btn services-btn-primary" title="{{ __('حفظ التعديلات') }}">
                        <x-admin.action-icon name="save" />
                        <span class="sr-only" data-admin-action-label>{{ __('حفظ التعديلات') }}</span>
                    </button>
                </div>
            </form>
        </section>
    </div>

    <div class="service-modal-backdrop" id="service-modal-toggle" hidden>
        <section class="service-modal service-modal-small" role="dialog" aria-modal="true" aria-labelledby="service-toggle-title">
            <div class="service-modal-header">
                <h2 id="service-toggle-title">تغيير حالة الخدمة</h2>
                <button type="button" class="admin-action-button service-modal-close" data-service-close aria-label="{{ __('إغلاق') }}" title="{{ __('إغلاق') }}">
                    <x-admin.action-icon name="close" />
                    <span class="sr-only" data-admin-action-label>{{ __('إغلاق') }}</span>
                </button>
            </div>
            <p id="service-toggle-message"></p>
            <form id="service-toggle-form" data-action-template="{{ route('admin.toggleServices', ['service' => '__SERVICE_ID__']) }}" method="POST" data-turbo="false">
                @csrf
                @method('PUT')
                <input type="hidden" name="service_id" id="toggle-service-id">
                <div class="service-modal-actions">
                    <button type="button" class="admin-action-button services-btn services-btn-neutral" data-service-close title="{{ __('إلغاء') }}">
                        <x-admin.action-icon name="close" />
                        <span class="sr-only" data-admin-action-label>{{ __('إلغاء') }}</span>
                    </button>
                    <button type="submit" class="admin-action-button services-btn services-btn-primary" id="service-toggle-confirm" title="{{ __('تأكيد') }}">
                        <x-admin.action-icon name="check" />
                        <span class="sr-only" data-admin-action-label>{{ __('تأكيد') }}</span>
                    </button>
                </div>
            </form>
        </section>
    </div>

    <div class="service-modal-backdrop" id="service-modal-delete" hidden>
        <section class="service-modal service-modal-small" role="dialog" aria-modal="true" aria-labelledby="service-delete-title">
            <div class="service-modal-header">
                <h2 id="service-delete-title">تأكيد حذف الخدمة</h2>
                <button type="button" class="admin-action-button service-modal-close" data-service-close aria-label="{{ __('إغلاق') }}" title="{{ __('إغلاق') }}">
                    <x-admin.action-icon name="close" />
                    <span class="sr-only" data-admin-action-label>{{ __('إغلاق') }}</span>
                </button>
            </div>
            <p id="service-delete-message"></p>
            <form id="service-delete-form" data-action-template="{{ route('admin.deleteServices', ['service' => '__SERVICE_ID__']) }}" method="POST" data-turbo="false">
                @csrf
                @method("DELETE")
                <input type="hidden" name="service_id" id="delete-service-id">
                <div class="service-modal-actions">
                    <button type="button" class="admin-action-button services-btn services-btn-neutral" data-service-close title="{{ __('إلغاء') }}">
                        <x-admin.action-icon name="close" />
                        <span class="sr-only" data-admin-action-label>{{ __('إلغاء') }}</span>
                    </button>
                    <button type="submit" class="admin-action-button services-btn services-btn-danger" title="{{ __('حذف الخدمة') }}">
                        <x-admin.action-icon name="delete" />
                        <span class="sr-only" data-admin-action-label>{{ __('حذف الخدمة') }}</span>
                    </button>
                </div>
            </form>
        </section>
    </div>

