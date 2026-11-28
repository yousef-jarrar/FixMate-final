export function serviceActions(root) {
    (() => {
        const modalIds = ['create', 'edit', 'toggle', 'delete'];
        const page = document.getElementById('admin-services');
        const results = page.querySelector('[data-service-results]');
        const filters = document.getElementById('service-filter-form');
        const status = page.querySelector('[data-service-api-status]');
        const api = JSON.parse(page.dataset.serviceActions);
        let lastTrigger = null;
        let listRequest;
        const closeModals = () => {
            modalIds.forEach(type => {
                const modal = document.getElementById('service-modal-' + type);
                if (modal) modal.hidden = true;
            });
            document.body.style.overflow = '';
            if (lastTrigger) lastTrigger.focus();
        };
        page.addEventListener('click', event => {
                const button = event.target.closest('[data-service-open]');
                if (!button) return;
                const type = button.dataset.serviceOpen;
                const modal = document.getElementById('service-modal-' + type);
                if (!modal) return;
                lastTrigger = button;
                if (type === 'edit') {
                    document.getElementById('edit-service-id').value = button.dataset.id || '';
                    document.getElementById('edit-service-name').value = button.dataset.editName || button.dataset.name || '';
                    document.getElementById('edit-service-description').value = button.dataset.description || '';
                    document.getElementById('edit-service-category').value = button.dataset.category || '';
                    const form = document.getElementById('service-edit-form');
                    const input = form.elements.image;
                    input.value = '';
                    input.dispatchEvent(new Event('change', { bubbles: true }));
                    const preview = document.getElementById('edit-service-image-preview');
                    const image = preview.querySelector('img');
                    if (button.dataset.image) image.src = button.dataset.image;
                    else image.removeAttribute('src');
                    preview.hidden = !button.dataset.image;
                    form.action = form.dataset.actionTemplate
                   .replace('__SERVICE_ID__', encodeURIComponent(button.dataset.id));
                }
                if (type === 'toggle') {
                    const activating = button.dataset.disabled === '1';
                    document.getElementById('toggle-service-id').value = button.dataset.id || '';
                    document.getElementById('service-toggle-title').textContent = activating ? 'تفعيل الخدمة' : 'تعطيل الخدمة';
                    document.getElementById('service-toggle-message').textContent = `هل أنت متأكد من ${activating ? 'تفعيل' : 'تعطيل'} خدمة «${button.dataset.name || ''}»؟`;
                    const confirm = document.getElementById('service-toggle-confirm');
                    confirm.title = activating ? 'تأكيد التفعيل' : 'تأكيد التعطيل';
                    confirm.querySelector('[data-admin-action-label]').textContent = confirm.title;
                    const form = document.getElementById('service-toggle-form');

                    form.action = form.dataset.actionTemplate
                   .replace('__SERVICE_ID__', encodeURIComponent(button.dataset.id));
                }
                if (type === 'delete') {
                    document.getElementById('delete-service-id').value = button.dataset.id || '';
                    document.getElementById('service-delete-message').textContent = `هل أنت متأكد من حذف خدمة «${button.dataset.name || ''}»؟`;
                    const form = document.getElementById('service-delete-form');
                    form.action = form.dataset.actionTemplate
                   .replace('__SERVICE_ID__', encodeURIComponent(button.dataset.id));
                }
                modal.hidden = false;
                document.body.style.overflow = 'hidden';
                modal.querySelector('[data-service-close]')?.focus();
        });

        async function refresh(address, updateHistory = false) {
            if (!page.dataset.serviceApi) return;
            listRequest?.abort();
            const request = new AbortController();
            listRequest = request;
            const target = new URL(page.dataset.serviceApi);
            target.search = address.search;
            status.hidden = false;
            status.textContent = 'جارٍ تحميل الخدمات…';
            results.setAttribute('aria-busy', 'true');
            try {
                const response = await fetch(target, {headers: {Accept: 'application/json'}, signal: request.signal});
                if (!response.ok) throw new Error('HTTP ' + response.status);
                const data = await response.json();
                if (request.signal.aborted) return;
                if (data.current_page > data.last_page) {
                    address.searchParams.set('page', data.last_page);
                    return refresh(address, true);
                }
                results.innerHTML = data.html;
                page.querySelector('.services-count').textContent = data.total + ' خدمة';
                status.hidden = true;
                if (updateHistory && address.href !== location.href) history.pushState(null, '', address);
            } catch {
                if (!request.signal.aborted) status.textContent = 'تعذّر تحميل الخدمات. حاول مرة ثانية.';
            } finally {
                if (listRequest === request) results.removeAttribute('aria-busy');
            }
        }

        if (page.dataset.serviceApi) {
            let searchTimer;
            const applyFilters = () => {
                clearTimeout(searchTimer);
                const address = new URL(filters.action);
                for (const [key, value] of new FormData(filters)) {
                    if (value.trim()) address.searchParams.set(key, value.trim());
                }
                refresh(address, true);
            };
            filters.addEventListener('submit', event => {
                event.preventDefault();
                applyFilters();
            });
            filters.querySelector('input[name="search"]').addEventListener('input', () => {
                clearTimeout(searchTimer);
                listRequest?.abort();
                searchTimer = setTimeout(applyFilters, 300);
            });
            filters.querySelectorAll('select').forEach(select => select.addEventListener('change', applyFilters));
            results.addEventListener('click', event => {
                const link = event.target.closest('.services-pagination a, [data-clear-service-filters]');
                if (!link || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
                event.preventDefault();
                clearTimeout(searchTimer);
                if (link.hasAttribute('data-clear-service-filters')) {
                    for (const field of filters.elements) {
                        if (field.name) field.value = '';
                    }
                }
                refresh(new URL(link.href), true);
            });
            window.addEventListener('popstate', () => {
                clearTimeout(searchTimer);
                const address = new URL(location.href);
                for (const field of filters.elements) {
                    if (field.name) field.value = address.searchParams.get(field.name) ?? '';
                }
                refresh(address);
            });
            refresh(new URL(location.href));
        }

        for (const type of modalIds) {
            if (!api[type]) continue;
            const form = document.getElementById('service-' + type + '-form');
            const submit = form.querySelector('[type="submit"]');
            form.addEventListener('submit', async event => {
                event.preventDefault();
                if (submit.disabled) return;
                const data = new FormData(form);
                const target = api[type].replace('__SERVICE_ID__', encodeURIComponent(data.get('service_id') ?? ''));
                if (type === 'toggle') data.set('is_active', lastTrigger?.dataset.disabled === '1' ? '1' : '0');
                form.querySelector('[data-service-form-error]')?.remove();
                submit.disabled = true;
                try {
                    const response = await fetch(target, {
                        method: type === 'delete' ? 'DELETE' : 'POST',
                        headers: {Accept: 'application/json', 'X-CSRF-TOKEN': data.get('_token')},
                        body: type === 'delete' ? undefined : data,
                    });
                    if (!response.ok || response.redirected) {
                        const error = await response.json().catch(() => ({}));
                        throw new Error(Object.values(error.errors ?? {}).flat().join(' ') || error.message || 'تعذّر حفظ الخدمة.');
                    }
                    if (type === 'create') {
                        form.reset();
                        form.elements.image.dispatchEvent(new Event('change', {bubbles: true}));
                    }
                    closeModals();
                    await refresh(new URL(location.href));
                } catch (error) {
                    const alert = document.createElement('p');
                    alert.className = 'services-alert services-alert-error';
                    alert.dataset.serviceFormError = '';
                    alert.setAttribute('role', 'alert');
                    alert.textContent = error.message;
                    form.prepend(alert);
                } finally {
                    submit.disabled = false;
                }
            });
        }
        document.querySelectorAll('[data-service-close]').forEach(button => button.addEventListener('click', closeModals));
        document.querySelectorAll('.service-modal-backdrop').forEach(backdrop => {
            backdrop.addEventListener('click', event => { if (event.target === backdrop) closeModals(); });
        });
        document.querySelectorAll('.service-modal-backdrop').forEach(modal => modal.addEventListener('keydown', event => {
            if (event.key === 'Escape' && modalIds.some(type => !document.getElementById('service-modal-' + type)?.hidden)) closeModals();
        }));
    })();
}
