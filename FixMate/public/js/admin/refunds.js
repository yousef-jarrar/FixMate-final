export function refundActions(root) {
    (function () {
        function initializeRefunds() {
            const page = root;
            if (!page || page.dataset.refundsInitialized === 'true') return;
            page.dataset.refundsInitialized = 'true';

            function closeDialogs() {
                page.querySelectorAll('dialog[open]').forEach(function (dialog) {
                    dialog.close();
                });
            }

            page.addEventListener('click', function (event) {
                const target = event.target;
                if (!(target instanceof Element)) return;

                const detailsButton = target.closest('[data-refund-details]');
                if (detailsButton) {
                    const dialog = document.getElementById('refund-details-' + detailsButton.dataset.refundDetails);
                    if (!dialog) return;
                    closeDialogs();
                    dialog.showModal();
                    return;
                }

                const closeButton = target.closest('[data-close-refund]');
                if (closeButton) {
                    const dialog = closeButton.closest('dialog');
                    if (dialog && dialog.open) dialog.close();
                    return;
                }

                const decisionButton = target.closest('[data-refund-confirm]');
                if (!decisionButton) return;

                const id = decisionButton.dataset.refundConfirm;
                const decision = decisionButton.dataset.decision;
                if (!['accepted', 'rejected'].includes(decision)) return;

                const dialog = document.getElementById('refund-confirm-' + id);
                if (!dialog) return;
                const input = dialog.querySelector('[data-refund-decision-input]');
                const message = dialog.querySelector('[data-confirm-message]');
                if (!input || !message) return;

                input.value = decision;
                message.textContent = decision === 'accepted'
                    ? 'هل أنت متأكد من قبول الاعتراض؟ سيتم اعتماد توزيع 70% للعميل، و15% لمقدم الخدمة، و15% للمنصة.'
                    : 'هل أنت متأكد من رفض الاعتراض؟ سيتم اعتماد التوزيع الطبيعي: 85% لمقدم الخدمة و15% للمنصة.';
                if (dialog.hasAttribute('data-no-show')) {
                    message.textContent = decision === 'accepted' ? 'سيُردّ كامل العربون للعميل.' : 'سيعود الحجز إلى مؤكد.';
                }

                closeDialogs();
                dialog.showModal();
            });

            page.addEventListener('submit', function (event) {
                const form = event.target;
                if (!(form instanceof HTMLFormElement) || !form.matches('[data-refund-decision-form]')) return;

                const input = form.querySelector('[data-refund-decision-input]');
                if (!input || !['accepted', 'rejected'].includes(input.value)) {
                    event.preventDefault();
                    return;
                }
                if (page.closest('[data-admin-api-content]')) return;
                if (form.dataset.submitting === 'true') {
                    event.preventDefault();
                    return;
                }
                form.dataset.submitting = 'true';
                const button = form.querySelector('[data-confirm-final]');
                if (button) {
                    button.disabled = true;
                    button.title = 'جارٍ الحفظ...';
                    button.querySelector('[data-admin-action-label]').textContent = button.title;
                }
            });

        }

        initializeRefunds();

         
        document.addEventListener('turbo:before-cache', function () {
            const page = root;
            if (!page) return;
            page.querySelectorAll('dialog[open]').forEach(function (dialog) { dialog.close(); });
            delete page.dataset.refundsInitialized;
            page.querySelectorAll('[data-refund-decision-form]').forEach(function (form) {
                delete form.dataset.submitting;
                const button = form.querySelector('[data-confirm-final]');
                if (button) {
                    button.disabled = false;
                    button.title = 'تأكيد';
                    button.querySelector('[data-admin-action-label]').textContent = button.title;
                }
            });
        }, { once: true });
    })();
}
