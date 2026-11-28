<div
    class="request-modal-backdrop"
    id="request-decision-modal"
    hidden
>
    <section
        class="request-modal"
        role="dialog"
        aria-modal="true"
        aria-labelledby="request-modal-title"
    >

        <div class="request-modal-header">

            <h2 id="request-modal-title">
                {{ __('مراجعة الطلب') }}
            </h2>

            <button
                type="button"
                class="admin-action-button request-modal-close"
                data-request-close
                aria-label="{{ __('إغلاق') }}"
             title="{{ __('إغلاق') }}">
                <x-admin.action-icon name="close" />
                <span class="sr-only" data-admin-action-label>{{ __('إغلاق') }}</span>
            </button>

        </div>

        <p id="request-modal-message"></p>

        <form
            id="request-decision-form" data-action-template="{{ route('admin.service-requests.decide', ['offer' => '__OFFER_ID__']) }}"
            method="POST"
            data-turbo="false"
        >
            @csrf

            <input
                type="hidden"
                name="decision"
                id="request-decision-value"
            >

            <div id="request-reason-field" hidden>

                <label for="request-rejection-reason">
                    سبب الرفض
                </label>

                <textarea
                    name="rejection_reason"
                    id="request-rejection-reason"
                    maxlength="500"
                    placeholder="اكتب سبب رفض الخدمة"
                ></textarea>

            </div>

            <div class="request-modal-actions">

                <button
                    type="button"
                    class="admin-action-button btn btn-outline"
                    data-request-close
                 title="{{ __('إلغاء') }}">
                    <x-admin.action-icon name="close" />
                    <span class="sr-only" data-admin-action-label>{{ __('إلغاء') }}</span>
                </button>

                <button
                    type="submit"
                    class="admin-action-button btn"
                    id="request-decision-confirm"
                 title="{{ __('تأكيد') }}">
                    <x-admin.action-icon name="check" />
                    <span class="sr-only" data-admin-action-label>{{ __('تأكيد') }}</span>
                </button>

            </div>

        </form>

    </section>
</div>

