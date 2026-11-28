<section class="panel admin-section">
    <div class="admin-section-heading">
        <h3>{{ $title }}</h3>
        @if ($entries->count() > 2)
            <button class="admin-action-button btn btn-outline btn-sm" type="button" data-open-dialog="overview-{{ $type }}" aria-haspopup="dialog" title="{{ __('عرض الباقي') }}">
                <x-admin.action-icon name="more" />
                <span class="sr-only" data-admin-action-label>{{ __('عرض الباقي') }}</span>
            </button>
        @endif
    </div>

    @include('pages.admin.dashboard.partials.activity-items', ['entries' => $entries->take(2)])

    @if ($entries->count() > 2)
        <dialog class="hub-dialog fm-activity-dialog" id="overview-{{ $type }}"
                data-overview-activity="{{ route(Route::has('api.admin.dashboard.activity') ? 'api.admin.dashboard.activity' : 'admin.dashboard.activity', $type) }}"
                aria-labelledby="overview-{{ $type }}-title">
            <header class="dialog-head">
                <h2 id="overview-{{ $type }}-title">{{ $title }}</h2>
                <button class="admin-action-button btn btn-outline btn-sm" type="button" data-close-dialog autofocus title="{{ __('إغلاق') }}">
                    <x-admin.action-icon name="close" />
                    <span class="sr-only" data-admin-action-label>{{ __('إغلاق') }}</span>
                </button>
            </header>
            <div class="fm-activity-scroll" data-activity-scroll tabindex="0" role="region" aria-label="{{ $title }}">
                <div data-activity-items></div>
                <p class="muted" data-activity-status role="status"></p>
                <button class="admin-action-button btn btn-outline btn-sm" type="button" data-activity-more hidden title="{{ __('تحميل المزيد') }}">
                    <x-admin.action-icon name="more" />
                    <span class="sr-only" data-admin-action-label>{{ __('تحميل المزيد') }}</span>
                </button>
            </div>
        </dialog>
    @endif
</section>
