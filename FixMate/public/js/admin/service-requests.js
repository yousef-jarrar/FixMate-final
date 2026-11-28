export function vendorRequestActions(root) {
    (() => {

        const modal = document.getElementById('request-decision-modal');
        const form = document.getElementById('request-decision-form');
        const title = document.getElementById('request-modal-title');
        const message = document.getElementById('request-modal-message');
        const decisionInput = document.getElementById('request-decision-value');
        const reasonField = document.getElementById('request-reason-field');
        const reasonInput = document.getElementById('request-rejection-reason');
        const confirmButton = document.getElementById('request-decision-confirm');

        let lastTrigger = null;

        const routeTemplate = root.dataset.actionTemplate;

        function closeModal() {
            modal.hidden = true;
            document.body.style.overflow = '';

            if (lastTrigger) {
                lastTrigger.focus();
            }
        }

        document.querySelectorAll('[data-request-action]').forEach(button => {

            button.addEventListener('click', () => {

                lastTrigger = button;

                const decision = button.dataset.requestAction;
                const offerId = button.dataset.id;
                const serviceName = button.dataset.name || '';

                const approving = decision === 'active';

                form.action = routeTemplate.replace(
                    '__OFFER_ID__',
                    encodeURIComponent(offerId)
                );

                decisionInput.value = decision;

                title.textContent = approving
                    ? 'تأكيد الموافقة'
                    : 'رفض طلب الخدمة';

                message.textContent = approving
                    ? `هل أنت متأكد من الموافقة على خدمة «${serviceName}»؟`
                    : `يرجى كتابة سبب رفض خدمة «${serviceName}».`;

                reasonField.hidden = approving;

                reasonInput.required = !approving;
                reasonInput.value = '';

                confirmButton.title = approving
                    ? 'تأكيد الموافقة'
                    : 'تأكيد الرفض';

                confirmButton.querySelector('[data-admin-action-label]').textContent = confirmButton.title;
                confirmButton.classList.toggle('request-approve', approving);
                confirmButton.classList.toggle('request-reject', !approving);

                modal.hidden = false;
                document.body.style.overflow = 'hidden';

                if (approving) {
                    confirmButton.focus();
                } else {
                    reasonInput.focus();
                }

            });

        });

        document.querySelectorAll('[data-request-close]').forEach(button => {
            button.addEventListener('click', closeModal);
        });

        modal.addEventListener('click', event => {
            if (event.target === modal) {
                closeModal();
            }
        });

        modal.addEventListener('keydown', event => {
            if (event.key === 'Escape' && !modal.hidden) {
                closeModal();
            }
        });

    })();
}
