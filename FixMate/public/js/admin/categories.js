export function categoryList(root) {
    (() => {
        const dashboard = document.getElementById('category-dashboard');
        if (!dashboard.dataset.apiUrl) return;
        const form = document.getElementById('category-search-form');
        const results = dashboard.querySelector('[data-category-results]');
        const status = document.getElementById('category-load-status');
        const english = document.documentElement.lang === 'en';
        let request;
        let selectedArchive;

        function pageLink(query, page) {
            const url = new URL(form.action);
            if (query) url.searchParams.set('q', query);
            if (page > 1) url.searchParams.set('page', page);
            return url;
        }

        async function load(query, page, updateAddress = false) {
            request?.abort();
            const current = new AbortController();
            request = current;
            const url = new URL(dashboard.dataset.apiUrl);
            if (query) url.searchParams.set('q', query);
            if (page > 1) url.searchParams.set('page', page);
            status.hidden = false;
            status.textContent = english ? 'Loading categories…' : 'جارٍ تحميل الأقسام…';
            results.setAttribute('aria-busy', 'true');
            try {
                const response = await fetch(url, {
                    headers: { Accept: 'application/json' },
                    signal: current.signal,
                });
                if (!response.ok) throw new Error('HTTP ' + response.status);
                const result = await response.json();
                if (current.signal.aborted) return;
                if (page > result.last_page) {
                    load(query, result.last_page, true);
                    return;
                }
                if (typeof result.html !== 'string') throw new Error('Missing category results');
                results.innerHTML = result.html;
                status.hidden = true;
                if (updateAddress) {
                    const address = pageLink(query, result.current_page);
                    if (location.href !== address.href) history.pushState(null, '', address);
                }
            } catch {
                if (!current.signal.aborted) {
                    status.textContent = english ? 'Could not load categories. Please try again.' : 'تعذّر تحميل الأقسام. جرّب مرة ثانية.';
                }
            } finally {
                if (request === current) results.removeAttribute('aria-busy');
            }
        }

        const search = form.elements.q;
        if (dashboard.dataset.deleteUrl) {
            results.addEventListener('click', event => {
                const trigger = event.target.closest('[data-archive-action]');
                if (!trigger) return;
                const id = trigger.closest('[data-category-id]')?.dataset.categoryId;
                selectedArchive = /^[1-9]\d*$/.test(id ?? '') ? {
                    id,
                    action: new URL(trigger.dataset.archiveAction, location.href).href,
                } : null;
                document.querySelector('[data-category-delete-error]')?.remove();
            });

            document.addEventListener('submit', async event => {
                const archiveForm = event.target;
                if (!root.isConnected || !archiveForm.matches('#archive-dialog form') || !selectedArchive
                    || archiveForm.action !== selectedArchive.action) return;
                event.preventDefault();
                const submit = archiveForm.querySelector('[type="submit"]');
                if (submit.disabled) return;
                submit.disabled = true;
                archiveForm.querySelector('[data-category-delete-error]')?.remove();
                const target = dashboard.dataset.deleteUrl.replace('__category__', selectedArchive.id);

                try {
                    const response = await fetch(target, {
                        method: 'DELETE',
                        credentials: 'same-origin',
                        headers: {
                            Accept: 'application/json',
                            'X-CSRF-TOKEN': archiveForm.elements._token.value,
                        },
                    });
                    if (response.status !== 204) throw new Error('HTTP ' + response.status);
                    archiveForm.closest('dialog').close();
                    selectedArchive = null;
                    const params = new URL(location.href).searchParams;
                    load(params.get('q') ?? '', Number(params.get('page') ?? 1));
                } catch {
                    const message = document.createElement('p');
                    message.className = 'notice';
                    message.dataset.categoryDeleteError = '';
                    message.setAttribute('role', 'alert');
                    message.textContent = english ? 'Could not archive this category. Try again.' : 'تعذّر حذف القسم. جرّب مرة ثانية.';
                    archiveForm.prepend(message);
                } finally {
                    submit.disabled = false;
                }
            });
        }
        form.addEventListener('submit', event => {
            event.preventDefault();
            load(search.value.trim(), 1, true);
        });
        dashboard.querySelector('[data-clear-category-search]').addEventListener('click', event => {
            event.preventDefault();
            search.value = '';
            load('', 1, true);
        });
        results.addEventListener('click', event => {
            const link = event.target.closest('#category-pagination a[href]');
            if (!link || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
            event.preventDefault();
            const params = new URL(link.href).searchParams;
            const query = params.get('q') ?? '';
            search.value = query;
            load(query, Number(params.get('page') ?? 1), true);
        });
        function loadAddress() {
            const params = new URL(location.href).searchParams;
            search.value = params.get('q') ?? '';
            load(search.value.trim(), Number(params.get('page') ?? 1));
        }
        window.addEventListener('popstate', () => { if (root.isConnected) loadAddress(); });
        loadAddress();
    })();
}
