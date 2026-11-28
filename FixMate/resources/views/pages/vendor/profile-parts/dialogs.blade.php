<dialog class="hub-dialog" id="service-details-dialog" aria-labelledby="service-dialog-title">
    <div class="dialog-head">
        <h2 id="service-dialog-title"></h2>
        <button type="button" class="btn btn-outline btn-sm" data-close-dialog>{{ __('إغلاق') }}</button>
    </div>
    <img class="offer-image" alt="" width="480" height="270" data-service-image data-optional-image hidden>
    <p data-service-description></p>
    <strong class="price" data-service-price></strong>
    <p class="muted" data-service-duration hidden></p>
    <h3>{{ __('تقييمات العملاء') }}</h3>
    <div class="service-review-scroll" tabindex="0" aria-label="قائمة تقييمات العملاء">
        <div data-review-list></div>
        <p data-review-status role="status"></p>
        <button class="btn btn-outline btn-sm" type="button" data-more-reviews hidden>تحميل المزيد</button>
    </div>
</dialog>

@if ($ownProfile && $tab === 'services')
    @include('pages.vendor.services.partials.request-dialog')
    @include('pages.vendor.services.partials.suggestion-dialog')
@endif
@if ($ownProfile && $tab === 'portfolio')
    <dialog class="hub-dialog" id="project-form" aria-labelledby="project-form-title" @if ($errors->portfolio->any()) data-auto-dialog @endif>
        <div class="dialog-head">
            <h2 id="project-form-title">إضافة مشروع إلى معرض الأعمال</h2>
            <button type="button" class="btn btn-outline btn-sm" data-close-dialog>{{ __('إغلاق') }}</button>
        </div>
        @if ($errors->portfolio->any())
            <ul class="notice" role="alert">
                @foreach ($errors->portfolio->all() as $error)<li>{{ $error }}</li>@endforeach
            </ul>
        @endif
        <form method="POST" action="{{ route('vendor.portfolio.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="field"><label for="project-name">{{ __('اسم المشروع') }}</label><input id="project-name" name="name" maxlength="255" value="{{ is_string(old('name')) ? old('name') : '' }}" required></div>
            <div class="field"><label for="project-description">وصف المشروع</label><textarea id="project-description" name="description" rows="4" maxlength="5000" required>{{ is_string(old('description')) ? old('description') : '' }}</textarea></div>
            <div class="field"><label for="project-price">{{ __('قيمة المشروع (د.أ)') }}</label><input id="project-price" name="project_price" type="number" min="0" max="99999999.99" step="0.01" value="{{ is_scalar(old('project_price')) ? old('project_price') : '' }}"></div>
            <div class="field"><label for="project-date">{{ __('تاريخ الإنجاز') }}</label><input type="date" id="project-date" name="completion_date" min="1900-01-01" max="{{ now()->toDateString() }}" value="{{ is_string(old('completion_date')) ? old('completion_date') : '' }}"></div>
            @include('pages.vendor.portfolio.partials.image-fields', ['projectImages' => collect(), 'requiresImage' => true])
            <button class="btn btn-yellow" type="submit">{{ __('حفظ المشروع') }}</button>
        </form>
    </dialog>
@endif
