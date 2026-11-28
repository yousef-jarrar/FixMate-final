<dialog class="hub-dialog archive-dialog" id="archive-dialog" aria-labelledby="archive-title" aria-describedby="archive-message">
    <h2 id="archive-title">{{ __('تأكيد الحذف') }}</h2>
    <p id="archive-message"></p>
    <form method="POST">
        @csrf
        @method('DELETE')
        <div class="moderation-actions">
            @if (request()->routeIs('admin.*'))
                <button class="btn btn-outline admin-action-button" type="button" data-close-dialog autofocus title="{{ __('إلغاء') }}">
                    <x-admin.action-icon name="close" />
                    <span class="sr-only">{{ __('إلغاء') }}</span>
                </button>
                <button class="btn btn-danger admin-action-button" type="submit" title="{{ __('تأكيد الحذف') }}">
                    <x-admin.action-icon name="archive" />
                    <span class="sr-only">{{ __('تأكيد الحذف') }}</span>
                </button>
            @else
                <button class="btn btn-outline" type="button" data-close-dialog autofocus>{{ __('إلغاء') }}</button>
                <button class="btn btn-danger" type="submit">{{ __('تأكيد الحذف') }}</button>
            @endif
        </div>
    </form>
</dialog>
