export function initializeOverviewActivity(dialog, signal) {
    const trigger = document.querySelector('[data-open-dialog="' + dialog.id + '"]');
    const scroll = dialog.querySelector('[data-activity-scroll]');
    const items = dialog.querySelector('[data-activity-items]');
    const status = dialog.querySelector('[data-activity-status]');
    const more = dialog.querySelector('[data-activity-more]');
    let next = dialog.dataset.overviewActivity;
    let loading = false;
    let failed = false;

    async function load() {
        if (loading || !next) return;
        loading = true;
        failed = false;
        more.hidden = true;
        scroll.setAttribute('aria-busy', 'true');
        status.textContent = 'جارٍ تحميل السجلات…';
        try {
            const response = await fetch(next, { headers: { Accept: 'application/json' }, signal });
            if (!response.ok) throw new Error('Could not load activity');
            const page = await response.json();
            items.insertAdjacentHTML('beforeend', page.html);
            next = page.next;
            status.textContent = '';
        } catch {
            failed = true;
            if (!signal.aborted) status.textContent = 'تعذّر تحميل السجلات. حاول مرة ثانية.';
        } finally {
            loading = false;
            scroll.removeAttribute('aria-busy');
            more.hidden = !next;
        }
    }

    trigger?.addEventListener('click', () => {
        if (!items.childElementCount) load();
    }, { signal });
    more.addEventListener('click', load, { signal });
    const observer = new IntersectionObserver(([entry]) => {
        if (entry.isIntersecting && dialog.open && !failed) load();
    }, { root: scroll, rootMargin: '0px 0px 40px 0px' });
    observer.observe(more);
    signal.addEventListener('abort', () => observer.disconnect(), { once: true });
}
