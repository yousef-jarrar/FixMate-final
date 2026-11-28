export function userActions(root) {
    (() => {
        let previousModalFocus = null;

        function showUserModal(modalId) {
            const modal = document.getElementById(modalId);

            previousModalFocus = document.activeElement;
            modal.hidden = false;

            document.body.style.overflow = 'hidden';

            const closeButton = modal.querySelector('.modal-close');

            closeButton?.focus();
        }

        function openStatusModal(button) {
            const isActive = button.dataset.status === 'active';
            const action = isActive ? 'تعطيل' : 'تفعيل';
            document.getElementById('statusUserTitle').textContent = 'تأكيد ' + action + ' المستخدم';
            document.getElementById('statusUserAction').textContent = action;
            document.getElementById('statusUserName').textContent = button.dataset.name;
            document.getElementById('statusUserId').value = button.dataset.id;
            document.getElementById('statusUserValue').value = isActive ? 'inactive' : 'active';
            const confirm = document.getElementById('confirmStatusUserButton');
            confirm.title = 'تأكيد ' + action;
            confirm.querySelector('[data-admin-action-label]').textContent = confirm.title;
            const form = document.getElementById('statusUserForm');

            form.action = form.dataset.actionTemplate
                .replace('__USER_ID__', encodeURIComponent(button.dataset.id));
            showUserModal('statusUserModal');
        }

        function openDeleteModal(button) {
            const id = button.dataset.id;

            document.getElementById('deleteUserName').textContent =
                button.dataset.name;

            const form = document.getElementById('deleteUserForm');

            form.action = form.dataset.actionTemplate
                .replace('__USER_ID__', encodeURIComponent(id));


            showUserModal('deleteUserModal');
        }

        function closeUserModal(modalId) {
            const modal = document.getElementById(modalId);

            modal.hidden = true;
            document.body.style.overflow = '';

            previousModalFocus?.focus();
        }

        document.querySelectorAll('[data-user-status]').forEach(button => button.addEventListener('click', () => openStatusModal(button)));
        document.querySelectorAll('[data-user-delete]').forEach(button => button.addEventListener('click', () => openDeleteModal(button)));
        document.querySelectorAll('[data-user-close]').forEach(button => button.addEventListener('click', () => closeUserModal(button.dataset.userClose)));

         
        document.querySelectorAll('.user-modal').forEach(modal => {
            modal.addEventListener('click', function (event) {
                if (event.target === modal) {
                    closeUserModal(modal.id);
                }
            });
        });

         
        document.querySelectorAll('.user-modal').forEach(modal => modal.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                document.querySelectorAll('.user-modal').forEach(modal => {
                    if (!modal.hidden) {
                        closeUserModal(modal.id);
                    }
                });
            }
        }));
    })();
}
