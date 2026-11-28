let currentPage;
let pageEvents;

function updateFilePicker(input) {
    const name = input.closest('[data-file-picker]').querySelector('.file-picker-name');
    const files = Array.from(input.files, (file) => file.name);
    name.textContent = files.join('، ') || name.dataset.empty;
    name.title = files.join('، ');
}

function initializeMarketFilters(filters, signal) {
    const form = filters.querySelector('[data-market-filter-form]');
    const results = document.querySelector('[data-market-results]');
    const status = document.querySelector('[data-market-filter-status]');
    if (!form || !results || !status) return;

    let debounce;
    let request;
    let pendingUrl;

    async function apply() {
        clearTimeout(debounce);
        const url = new URL(form.action);
        for (const [key, value] of new FormData(form)) {
            if (typeof value === 'string' && value.trim()) url.searchParams.set(key, value.trim());
        }
        if (pendingUrl === url.href && request && !request.signal.aborted) return;
        request?.abort();
        if (url.href === location.href) {
            results.removeAttribute('aria-busy');
            status.textContent = '';
            return;
        }

        const controller = new AbortController();
        request = controller;
        pendingUrl = url.href;
        results.setAttribute('aria-busy', 'true');
        status.textContent = 'جارٍ تحديث النتائج…';
        try {
            const response = await fetch(url, { signal: controller.signal });
            if (!response.ok) throw new Error('Filter request failed');
            const page = new DOMParser().parseFromString(await response.text(), 'text/html');
            const update = page.querySelector('[data-market-results]');
            if (!update) throw new Error('Missing market results');
            if (controller.signal.aborted) return;
            results.replaceChildren(...update.childNodes);
            history.pushState(null, '', url);
            const mainSearch = document.querySelector('.services-search [name="q"]');
            if (mainSearch) mainSearch.value = form.elements.q.value;
            const category = document.querySelector('.services-search [name="category"]');
            if (category) category.value = form.elements.category.value;
            for (const selector of ['.services-hero h1', '.services-hero p']) {
                const element = document.querySelector(selector);
                const replacement = page.querySelector(selector);
                if (element && replacement) element.textContent = replacement.textContent;
            }
            status.textContent = results.querySelector('.results-heading p')?.textContent.trim() ?? 'تم تحديث النتائج.';
        } catch {
            if (!controller.signal.aborted) status.textContent = 'تعذّر تحديث النتائج. اضغط Enter أو غيّر الفلتر وحاول مرة ثانية.';
        } finally {
            if (request === controller) {
                request = null;
                pendingUrl = null;
                results.removeAttribute('aria-busy');
            }
        }
    }

    form.addEventListener('input', (event) => {
        if (!event.target.matches('input[type="search"], input[type="number"]')) return;
        request?.abort();
        clearTimeout(debounce);
        debounce = setTimeout(apply, 350);
    }, { signal });
    form.addEventListener('change', apply, { signal });
    form.addEventListener('keydown', (event) => {
        if (event.key !== 'Enter' || !event.target.matches('input')) return;
        event.preventDefault();
        apply();
    }, { signal });
    form.addEventListener('submit', (event) => {
        event.preventDefault();
        apply();
    }, { signal });
    window.addEventListener('popstate', () => location.reload(), { signal });
    signal.addEventListener('abort', () => {
        clearTimeout(debounce);
        request?.abort();
    }, { once: true });
}

document.addEventListener('submit', async (event) => {
    const form = event.target.closest('[data-favorite-form]');
    if (!form) return;
    event.preventDefault();
    const button = form.querySelector('button');
    const status = document.querySelector('[data-favorite-status]');
    if (button.disabled) return;
    button.disabled = true;
    if (status) {
        status.classList.add('sr-only');
        status.textContent = '';
    }
    try {
        const response = await fetch(form.action, { method: 'POST', headers: { Accept: 'application/json' }, body: new FormData(form) });
        if (!response.ok) throw new Error('Could not update favorite');
        const { saved, count } = await response.json();
        button.setAttribute('aria-pressed', String(saved));
        button.title = saved ? 'إزالة من المفضلة' : 'حفظ في المفضلة';
        form.elements.saved.value = saved ? '0' : '1';
        const nav = document.querySelector('[data-favorite-nav]');
        if (nav) {
            nav.setAttribute('aria-label', 'المفضلة، ' + count + ' خدمة محفوظة');
            const badge = nav.querySelector('[data-favorite-count]');
            badge.textContent = count > 99 ? '99+' : String(count);
            badge.hidden = count === 0;
        }
        const card = form.closest('[data-saved-offer]');
        if (card && !saved) {
            const grid = card.closest('[data-favorites-grid]');
            card.remove();
            const empty = grid.querySelector('[data-favorites-empty]');
            empty.hidden = !!grid.querySelector('[data-saved-offer]');
            (grid.querySelector('[data-saved-offer] button') || empty.querySelector('a'))?.focus();
        }
        if (status) status.textContent = saved ? 'تم حفظ الخدمة في المفضلة.' : 'تمت إزالة الخدمة من المفضلة.';
    } catch {
        if (status) {
            status.classList.remove('sr-only');
            status.textContent = 'تعذّر تحديث المفضلة. حاول مرة ثانية.';
        }
    } finally {
        button.disabled = false;
    }
});

document.addEventListener('change', (event) => {
    if (event.target.matches('[data-file-picker] input[type="file"]')) updateFilePicker(event.target);
    if (event.target.matches('[data-offer-image-field] input[type="file"]')) {
        const input = event.target;
        const file = input.files[0];
        const preview = input.closest('[data-offer-image-field]').querySelector('[data-offer-image-preview]');
        const image = preview.querySelector('img');
        const caption = preview.querySelector('figcaption');
        image.dataset.original ??= image.getAttribute('src') ?? '';
        if (image.dataset.original) image.src = image.dataset.original;
        else image.removeAttribute('src');
        preview.hidden = !image.dataset.original;
        caption.textContent = 'الصورة الحالية';

        if (file && ['image/jpeg', 'image/png', 'image/webp'].includes(file.type) && file.size <= 5 * 1024 * 1024) {
            const reader = new FileReader();
            reader.addEventListener('load', () => {
                if (input.files[0] !== file) return;
                image.src = reader.result;
                caption.textContent = 'معاينة الصورة المختارة';
                preview.hidden = false;
            }, { once: true });
            reader.readAsDataURL(file);
        }
    }
    if (event.target.matches('[data-inline-choice] input[type="radio"]')) {
        const choice = event.target.closest('[data-inline-choice]');
        choice.querySelector('[data-choice-label]').textContent = event.target.nextElementSibling.textContent;
    }
});

document.addEventListener('invalid', (event) => {
    const choice = event.target.closest('[data-inline-choice]');
    if (choice) choice.open = true;
}, true);

function initializeVendorCarousel(carousel, signal) {
    const track = carousel.querySelector('[data-vendor-track]');
    const controls = carousel.querySelector('[data-vendor-controls]');
    const reducedMotion = matchMedia('(prefers-reduced-motion: reduce)');
    const cards = Array.from(track.children);
    const duplicates = cards.map((card) => {
        const copy = card.cloneNode(true);
        copy.setAttribute('aria-hidden', 'true');
        copy.tabIndex = -1;
        copy.hidden = true;
        return copy;
    });
    track.append(...duplicates);

    let loopWidth = 0;
    let cardWidth = 0;
    let position = 0;
    let lastTime = 0;
    let frame = 0;
    let lastInteraction = 0;

    function slide(direction) {
        if (!loopWidth) return;
        lastInteraction = Date.now();
        const left = track.scrollLeft % loopWidth;
        const start = direction < 0 && left < cardWidth ? left + loopWidth : left;
        if (Math.abs(track.scrollLeft - start) > 1) track.scrollLeft = start;
        track.scrollBy({ left: direction * cardWidth, behavior: reducedMotion.matches ? 'instant' : 'smooth' });
    }

    function animate(time) {
        const elapsed = lastTime ? Math.min(time - lastTime, 50) : 0;
        lastTime = time;
        if (!document.hidden && !track.matches(':hover') && !carousel.matches(':focus-within') && Date.now() - lastInteraction > 900) {
            position = (position + elapsed * .08) % loopWidth;
            track.scrollLeft = position;
        } else {
            position = track.scrollLeft % loopWidth;
        }
        frame = requestAnimationFrame(animate);
    }

    let visible = false;
    function syncAnimation() {
        const shouldPlay = visible && loopWidth > 0 && !reducedMotion.matches;
        if (shouldPlay && !frame) {
            lastTime = 0;
            position = track.scrollLeft % loopWidth;
            frame = requestAnimationFrame(animate);
        } else if (!shouldPlay && frame) {
            cancelAnimationFrame(frame);
            frame = 0;
        }
    }

    controls.querySelector('[data-vendor-next]').addEventListener('click', () => slide(1), { signal });
    controls.querySelector('[data-vendor-previous]').addEventListener('click', () => slide(-1), { signal });
    track.addEventListener('pointerdown', () => { lastInteraction = Date.now(); }, { signal });
    track.addEventListener('wheel', () => { lastInteraction = Date.now(); }, { signal, passive: true });

    const resize = new ResizeObserver(() => {
        cardWidth = cards[0].getBoundingClientRect().width;
        const contentWidth = cardWidth * cards.length;
        loopWidth = contentWidth > track.clientWidth + 2 ? contentWidth : 0;
        duplicates.forEach((card) => { card.hidden = !loopWidth; });
        controls.hidden = !loopWidth;
        position = loopWidth ? track.scrollLeft % loopWidth : 0;
        syncAnimation();
    });
    resize.observe(track);
    const viewport = new IntersectionObserver(([entry]) => {
        visible = entry.isIntersecting;
        syncAnimation();
    }, { threshold: .25 });
    viewport.observe(track);
    reducedMotion.addEventListener('change', syncAnimation, { signal });
    signal.addEventListener('abort', () => {
        cancelAnimationFrame(frame);
        resize.disconnect();
        viewport.disconnect();
        duplicates.forEach((card) => card.remove());
    }, { once: true });
}

function initializePage() {
    const page = document.querySelector('[data-admin-api-content]')?.firstElementChild ?? document.body;
    if (currentPage === page) return;
    pageEvents?.abort();
    currentPage = page;
    pageEvents = new AbortController();
    const { signal } = pageEvents;
    document.querySelectorAll('[data-vendor-carousel]').forEach((carousel) => initializeVendorCarousel(carousel, signal));
    const menuToggle = document.getElementById('menu-toggle');
    const menu = document.getElementById('navlinks');
    if (menuToggle && menu) {
        menuToggle.addEventListener('click', () => {
            menuToggle.setAttribute('aria-expanded', String(menu.classList.toggle('open')));
        }, { signal });
        document.addEventListener('keydown', (event) => {
            if (event.key !== 'Escape' || !menu.classList.contains('open')) return;
            menu.classList.remove('open');
            menuToggle.setAttribute('aria-expanded', 'false');
            menuToggle.focus();
        }, { signal });
    }
    const heroVideo = document.querySelector('[data-hero-inline-video]');
    if (heroVideo) {
        const sound = document.querySelector('[data-hero-video-sound]');
        let activated = false;
        if (sound) {
            const syncSound = () => {
                const silent = heroVideo.paused || heroVideo.muted;
                const label = silent ? 'تشغيل الصوت' : 'كتم الصوت';
                sound.toggleAttribute('data-muted', silent);
                sound.setAttribute('aria-label', label);
                sound.title = label;
            };
            sound.hidden = false;
            syncSound();
            for (const event of ['volumechange', 'play', 'pause']) {
                heroVideo.addEventListener(event, syncSound, { signal });
            }
            sound.addEventListener('click', () => {
                activated = true;
                if (heroVideo.paused) {
                    heroVideo.muted = false;
                    heroVideo.play().catch(syncSound);
                } else {
                    heroVideo.muted = !heroVideo.muted;
                }
            }, { signal });
        }

        heroVideo.addEventListener('ended', () => {
            heroVideo.muted = true;
            heroVideo.loop = true;
            heroVideo.currentTime = 0;
            heroVideo.play().catch(() => {});
        }, { once: true, signal });

        if (!matchMedia('(prefers-reduced-motion: reduce)').matches && !navigator.connection?.saveData) {
            const observer = new IntersectionObserver(([entry]) => {
                if (!entry.isIntersecting) return;
                observer.disconnect();
                if (activated) return;
                heroVideo.play().catch(() => {
                    if (activated) return;
                    heroVideo.muted = true;
                    return heroVideo.play().catch(() => {});
                });
            }, { threshold: .25 });
            observer.observe(heroVideo);
            signal.addEventListener('abort', () => observer.disconnect(), { once: true });
        }
    }
    const skip = document.querySelector('[data-skip-content]');
    const main = document.querySelector('main, [role="main"], .auth-content, .profile-layout > section, .dashboard-content');
    if (skip && main) {
        main.id ||= 'main-content';
        main.tabIndex = -1;
        skip.href = '#' + main.id;
        skip.hidden = false;
    }

    const marketFilters = document.querySelector('[data-market-filters]');
    if (marketFilters) {
        if (matchMedia('(max-width: 720px)').matches) marketFilters.open = false;
        initializeMarketFilters(marketFilters, signal);
    }

    const tables = document.querySelectorAll('.table-wrap:not([tabindex])');
    if (tables.length) {
        const observer = new ResizeObserver((entries) => {
            entries.forEach(({ target }) => {
                const scrollable = target.scrollWidth > target.clientWidth + 1;
                target.tabIndex = scrollable ? 0 : -1;
                target.setAttribute('role', scrollable ? 'region' : 'group');
                target.setAttribute('aria-label', scrollable ? 'جدول قابل للتمرير أفقيًا' : 'جدول البيانات');
            });
        });
        tables.forEach((table) => observer.observe(table));
        signal.addEventListener('abort', () => observer.disconnect(), { once: true });
    }
    document.querySelectorAll('[data-file-picker] input[type="file"]').forEach(updateFilePicker);

    const registrationPassword = document.querySelector('[data-registration-password]');
    if (registrationPassword) {
        const checklist = document.getElementById('password-requirements');
        const confirmation = registrationPassword.form.elements.password_confirmation;
        const encoder = new TextEncoder();

        function updatePasswordRequirements() {
            const value = registrationPassword.value;
            const requirements = {
                length: Array.from(value).length >= 8 && encoder.encode(value).length <= 72,
                uppercase: /[A-Z]/.test(value),
                lowercase: /[a-z]/.test(value),
                number: /[0-9]/.test(value),
                symbol: /[\p{P}\p{S}]/u.test(value),
            };
            checklist.querySelectorAll('[data-password-rule]').forEach((item) => {
                const met = requirements[item.dataset.passwordRule];
                item.classList.toggle('is-met', met);
                item.querySelector('span').textContent = met ? '✓' : '○';
            });
            const valid = Object.values(requirements).every(Boolean);
            checklist.hidden = value.length === 0 || valid;
            registrationPassword.setCustomValidity(value && !valid ? 'أكمل شروط كلمة المرور.' : '');
            confirmation.setCustomValidity(confirmation.value && confirmation.value !== value ? 'كلمتا المرور غير متطابقتين.' : '');
        }

        registrationPassword.addEventListener('input', updatePasswordRequirements, { signal });
        confirmation.addEventListener('input', updatePasswordRequirements, { signal });
        updatePasswordRequirements();
    }

    const serviceDialog = document.getElementById('service-details-dialog');
    let serviceRequest;
    let nextReviews;

    async function loadReviews() {
        if (!nextReviews || !serviceDialog.open) return;

        serviceRequest?.abort();
        const request = new AbortController();
        serviceRequest = request;
        const button = serviceDialog.querySelector('[data-more-reviews]');
        const status = serviceDialog.querySelector('[data-review-status]');
        const list = serviceDialog.querySelector('[data-review-list]');
        const scroll = serviceDialog.querySelector('.service-review-scroll');
        const position = scroll.scrollTop;
        const restoreButtonFocus = document.activeElement === button;
        button.disabled = true;
        status.textContent = 'جارٍ تحميل التقييمات…';

        try {
            const response = await fetch(nextReviews, { signal: request.signal, headers: { Accept: 'application/json' } });
            if (!response.ok) throw new Error('Reviews request failed');
            const page = await response.json();
            if (request.signal.aborted) return;
            const fragment = document.createDocumentFragment();
            for (const review of page.data) {
                const row = document.createElement('article');
                row.className = 'service-review';
                const heading = document.createElement('strong');
                heading.textContent = review.first_name + ' · ';
                const stars = document.createElement('span');
                const rating = Math.min(5, Math.max(0, Number(review.rating) || 0));
                stars.className = 'rating-display';
                stars.textContent = '★'.repeat(rating) + '☆'.repeat(5 - rating);
                stars.setAttribute('aria-label', rating + ' من 5 نجوم');
                heading.append(stars);
                row.append(heading);
                if (review.created_at) {
                    const date = document.createElement('time');
                    date.textContent = review.created_at.slice(0, 10);
                    date.dir = 'ltr';
                    row.append(date);
                }
                if (review.comment) {
                    const comment = document.createElement('p');
                    comment.textContent = review.comment;
                    row.append(comment);
                }
                fragment.append(row);
            }
            list.append(fragment);
            nextReviews = page.next_page_url;
            status.textContent = list.children.length ? '' : 'لا توجد تقييمات لهذه الخدمة بعد.';
            button.hidden = !nextReviews;
        } catch (error) {
            if (request.signal.aborted) return;
            status.textContent = 'تعذر تحميل التقييمات. جرّب مرة أخرى.';
            button.hidden = false;
        } finally {
            if (!request.signal.aborted) {
                button.disabled = false;
                if (restoreButtonFocus) (button.hidden ? scroll : button).focus({ preventScroll: true });
                scroll.scrollTop = position;
            }
        }
    }

    document.addEventListener('click', (event) => {
        const choiceDone = event.target.closest('[data-choice-done]');
        if (choiceDone) {
            const choice = choiceDone.closest('[data-inline-choice]');
            choice.open = false;
            choice.querySelector('summary').focus();
        }
        const archive = event.target.closest('[data-archive-action]');
        if (archive) {
            const dialog = document.getElementById('archive-dialog');
            dialog.querySelector('form').action = archive.dataset.archiveAction;
            dialog.querySelector('#archive-message').textContent = archive.dataset.archiveMessage;
            dialog.showModal();
        }
        const close = event.target.closest('[data-close-dialog]');
        if (close) close.closest('dialog').close();

        const open = event.target.closest('[data-open-dialog]');
        if (open) document.getElementById(open.dataset.openDialog)?.showModal();

        const service = event.target.closest('[data-service-dialog]');
        if (service) {
            serviceRequest?.abort();
            nextReviews = service.dataset.reviewsUrl;
            serviceDialog.querySelector('h2').textContent = service.dataset.name;
            serviceDialog.querySelector('[data-service-description]').textContent = service.dataset.description;
            serviceDialog.querySelector('[data-service-price]').textContent = service.dataset.price;
            const image = serviceDialog.querySelector('[data-service-image]');
            image.hidden = !service.dataset.image;
            if (service.dataset.image) image.src = service.dataset.image;
            else image.removeAttribute('src');
            const duration = serviceDialog.querySelector('[data-service-duration]');
            duration.textContent = service.dataset.duration;
            duration.hidden = !service.dataset.duration;
            serviceDialog.querySelector('[data-review-list]').replaceChildren();
            serviceDialog.querySelector('[data-more-reviews]').hidden = true;
            serviceDialog.querySelector('.service-review-scroll').scrollTop = 0;
            serviceDialog.showModal();
            loadReviews();
        }

        if (event.target.closest('[data-more-reviews]')) loadReviews();
    }, { signal });

    document.querySelectorAll('[data-optional-image]').forEach((image) => {
        image.addEventListener('error', () => image.hidden = true);
        if (image.hasAttribute('src') && image.complete && !image.naturalWidth) image.hidden = true;
    });

    document.querySelectorAll('[data-directory-fallback]').forEach((image) => {
        const restore = () => {
            if (image.getAttribute('src') !== image.dataset.directoryFallback) image.src = image.dataset.directoryFallback;
        };
        image.addEventListener('error', restore);
        if (image.complete && !image.naturalWidth) restore();
    });

    serviceDialog?.addEventListener('close', () => serviceRequest?.abort());
    document.querySelector('dialog[data-auto-dialog]')?.showModal();

    for (const fields of document.querySelectorAll('[data-project-image-fields]')) {
        const rows = fields.querySelector('[data-image-rows]');
        const add = fields.querySelector('[data-add-image-field]');
        const removals = [...fields.querySelectorAll('[name="remove_images[]"]')];
        const limit = fields.querySelector('[data-image-limit]');
        const template = rows.firstElementChild.cloneNode(true);
        const requiresImage = fields.hasAttribute('data-requires-image');
        const previews = new Map();

        if (rows.firstElementChild.hidden) rows.firstElementChild.remove();
        add.hidden = false;

        const update = () => {
            const kept = removals.filter((checkbox) => !checkbox.checked).length;
            const inputs = [...rows.querySelectorAll('input')];
            const selected = inputs.filter((input) => input.files.length).length;
            const total = kept + selected;
            rows.querySelectorAll('[data-image-label]').forEach((label, index) => {
                label.textContent = 'صورة جديدة ' + (index + 1);
            });
            inputs.forEach((input, index) => {
                input.required = requiresImage && selected === 0 && index === 0;
            });
            const overflow = total > 8;
            for (const checkbox of removals) {
                checkbox.setCustomValidity(overflow ? 'احذف صورة أو أزل أحد الملفات الجديدة حتى يكون المجموع 8 صور.' : '');
            }
            add.disabled = kept + inputs.length >= 8;
            limit.textContent = overflow ? 'احذف صورة أو أزل أحد الملفات الجديدة.' : total + ' من 8 صور';
        };

        const clearPreview = (input) => {
            if (previews.has(input)) URL.revokeObjectURL(previews.get(input));
            previews.delete(input);
            const preview = input.closest('[data-image-row]').querySelector('[data-image-preview]');
            preview.hidden = true;
            preview.removeAttribute('src');
            return preview;
        };

        fields.addEventListener('click', (event) => {
            if (event.target.closest('[data-add-image-field]')) {
                const row = template.cloneNode(true);
                const input = row.querySelector('input');
                row.hidden = false;
                input.disabled = false;
                row.querySelector('[data-remove-image-field]').hidden = false;
                rows.append(row);
                update();
                input.focus();
            }

            const remove = event.target.closest('[data-remove-image-field]');
            if (remove) {
                const row = remove.closest('[data-image-row]');
                const input = row.querySelector('input');
                clearPreview(input);
                if (requiresImage && rows.children.length === 1) {
                    input.value = '';
                    updateFilePicker(input);
                    input.setCustomValidity('');
                    input.focus();
                } else {
                    row.remove();
                    add.focus();
                }
                update();
            }
        });

        fields.addEventListener('change', (event) => {
            const input = event.target;
            if (input.matches('input[type="file"]')) {
                const preview = clearPreview(input);
                const file = input.files[0];
                const invalid = file && (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type) || file.size > 5 * 1024 * 1024);
                input.setCustomValidity(invalid ? 'اختر صورة JPG أو PNG أو WebP بحجم لا يتجاوز 5 ميغابايت.' : '');
                if (file && !invalid) {
                    const url = URL.createObjectURL(file);
                    previews.set(input, url);
                    preview.src = url;
                    preview.hidden = false;
                }
            }
            update();
        });

        signal.addEventListener('abort', () => {
            previews.forEach((url) => URL.revokeObjectURL(url));
        });
        rows.querySelector('[data-remove-image-field]')?.removeAttribute('hidden');
        update();
    }

    document.querySelectorAll('[data-step-dialog]').forEach((dialog) => {
        const form = dialog.querySelector('[data-step-form]') || dialog;
        const steps = Array.from(form.querySelectorAll('[data-step]'));
        const back = form.querySelector('[data-step-back]');
        const next = form.querySelector('[data-step-next]');
        const submit = form.querySelector('[data-step-submit]');
        const progress = form.querySelector('[data-step-progress]');
        const nationality = form.querySelector('[data-step-nationality]');
        const identityGroups = Array.from(form.querySelectorAll('[data-step-identity]'));
        let index = Math.max(0, steps.findIndex((step) => step.querySelector('[role="alert"]')));

        const updateProgress = () => {
            if (!progress) return;
            const required = Array.from(form.querySelectorAll('[required]'))
                .filter((field) => !field.closest('[data-step-identity][hidden]'));
            const filled = required.filter((field) => field.value.trim() && field.validity.valid).length;
            const meter = progress.querySelector('progress');
            meter.value = Math.floor(100 * filled / (required.length || 1));
            progress.querySelector('[data-step-percent]').textContent = `${meter.value}%`;
        };

        const updateIdentity = () => {
            identityGroups.forEach((group) => {
                group.hidden = group.dataset.stepIdentity !== nationality.value;
                group.disabled = group.hidden;
            });
            updateProgress();
        };

        const show = () => {
            steps.forEach((step, position) => {
                step.hidden = index !== position;
                if (step instanceof HTMLFieldSetElement) step.disabled = step.hidden;
            });
            back.hidden = index === 0;
            next.hidden = index === steps.length - 1;
            if (submit) submit.hidden = !next.hidden;
            updateProgress();
        };
        next.addEventListener('click', () => {
            if (Array.from(steps[index].querySelectorAll('input, textarea, select')).every((field) => field.reportValidity())) {
                index++;
                show();
            }
        });
        back.addEventListener('click', () => {
            index--;
            show();
        });
        form.addEventListener('submit', (event) => {
            if (index !== steps.length - 1) {
                event.preventDefault();
                next.click();
                return;
            }
            steps.forEach((step) => {
                if (step instanceof HTMLFieldSetElement) step.disabled = false;
            });
        });
        nationality?.addEventListener('change', updateIdentity, { signal });
        form.addEventListener('input', updateProgress, { signal });
        form.addEventListener('change', updateProgress, { signal });
        updateIdentity();
        show();
        if (dialog.hasAttribute('data-auto-open') && !dialog.open) dialog.showModal();
    });

    const diagnosis = document.querySelector('[data-fixmate-diagnosis]');
    if (diagnosis) {
        const english = document.documentElement.lang === 'en';
        const t = (arabic, translation) => english ? translation : arabic;
        const section = diagnosis.closest('section');
        const status = section.querySelector('[data-diagnosis-status]');
        const result = section.querySelector('[data-diagnosis-result]');
        const submit = diagnosis.querySelector('button[type="submit"]');
        const money = new Intl.NumberFormat(english ? 'en-JO' : 'ar-JO', { style: 'currency', currency: 'JOD' });
        const upload = diagnosis.elements.image;
        const preview = diagnosis.querySelector('[data-diagnosis-preview]');
        let previewUrl;

        if (preview) {
            const photo = preview.querySelector('img');
            const clearPreview = () => {
                if (previewUrl) URL.revokeObjectURL(previewUrl);
                previewUrl = null;
                photo.removeAttribute('src');
                preview.hidden = true;
            };
            upload.addEventListener('change', () => {
                clearPreview();
                const file = upload.files[0];
                if (!file || !['image/jpeg', 'image/png', 'image/webp'].includes(file.type) || file.size > 5 * 1024 * 1024) return;
                previewUrl = URL.createObjectURL(file);
                photo.src = previewUrl;
                preview.hidden = false;
            }, { signal });
            preview.querySelector('[data-diagnosis-remove]').addEventListener('click', () => {
                upload.value = '';
                updateFilePicker(upload);
                clearPreview();
                upload.focus();
            }, { signal });
            signal.addEventListener('abort', clearPreview, { once: true });
        }

        diagnosis.addEventListener('submit', async (event) => {
            event.preventDefault();
            const data = new FormData(diagnosis);
            if (!data.get('problem').trim() && !data.get('image').size) {
                status.textContent = t('اكتب وصف المشكلة أو أرفق صورة.', 'Describe the issue or attach a photo.');
                return;
            }

            result.hidden = true;
            result.replaceChildren();
            status.textContent = t('جارٍ تشخيص المشكلة…', 'Diagnosing the issue…');
            submit.disabled = true;

            const addText = (tag, value, parent = result) => {
                const element = document.createElement(tag);
                element.textContent = value;
                parent.append(element);
                return element;
            };

            try {
                const response = await fetch(diagnosis.action, { method: 'POST', headers: { Accept: 'application/json' }, body: data });
                const answer = await response.json();
                if (!response.ok) {
                    throw new Error(response.status === 422 ? t(
                        'تأكد من الوصف أو اختر صورة JPG أو PNG أو WebP حتى 5 ميغابايت.',
                        'Check the description or select a JPG, PNG, or WebP image up to 5 MB.'
                    ) : answer.message);
                }

                addText('h3', answer.problem);
                addText('p', answer.analysis);
                if (answer.confidence) addText('p', t('الثقة في التشخيص: ', 'Diagnosis confidence: ') + answer.confidence);
                if (answer.solutions.length) {
                    addText('h4', t('الحلول المقترحة', 'Suggested solutions'));
                    const solutions = addText('ul', '');
                    answer.solutions.forEach((solution) => addText('li', solution, solutions));
                }
                addText('p', answer.cost_min === null ? t('التكلفة التقديرية غير متاحة.', 'An estimated cost is unavailable.')
                    : t('التكلفة التقديرية: ', 'Estimated cost: ') + money.format(answer.cost_min) + ' – ' + money.format(answer.cost_max));
                addText('h4', answer.visit_area ? t('عروض الفنيين في ', 'Technician offers in ') + answer.visit_area : t('عروض الفنيين', 'Technician offers'));
                if (answer.offers.length) {
                    if (answer.related_offers) {
                        addText('p', t('هذه عروض من نفس التخصص في منطقتك. تأكّد من وصف الخدمة قبل الحجز.', 'These are related offers in your area. Check the service description before booking.'));
                    }
                    if (answer.offer_price_min != null) {
                        addText('p', t('أسعار العروض على FixMate: ', 'FixMate offer prices: ') + money.format(answer.offer_price_min) + ' – ' + money.format(answer.offer_price_max));
                    }
                    const offers = addText('ul', '');
                    offers.className = 'fm-diagnosis-offers';
                    answer.offers.forEach((offer) => {
                        const item = addText('li', '', offers);
                        addText('strong', offer.name, item);
                        addText('p', offer.service + ' · ' + money.format(offer.price), item);
                        const link = addText('a', t('احجز مع ', 'Book with ') + offer.name, item);
                        link.className = 'btn btn-yellow btn-sm';
                        link.href = offer.url + '#booking-availability';
                    });
                } else {
                    addText('p', answer.visit_area
                        ? (answer.matched_service
                            ? t('لا توجد عروض منشورة للتخصص المناسب في ', 'There are no published offers in the matching specialty in ') + answer.visit_area + '.'
                            : t('لم يحدد التشخيص خدمة من الكتالوج.', 'The diagnosis did not identify a service from the catalog.'))
                        : t('لم نجد عرضًا مطابقًا للتشخيص.', 'No offer matches this diagnosis.'));
                    const browse = addText('a', t('تصفّح كل الخدمات', 'Browse all services'));
                    browse.href = diagnosis.dataset.browseUrl;
                }
                status.textContent = t('نتيجة التشخيص جاهزة.', 'Your diagnosis is ready.');
                result.hidden = false;
            } catch (error) {
                status.textContent = error instanceof Error && error.message ? error.message : t('تعذّر التشخيص. جرّب مرة ثانية.', 'Diagnosis failed. Please try again.');
            } finally {
                submit.disabled = false;
            }
        });
    }

    document.querySelectorAll('.account-avatar img, .technician-avatar img').forEach((image) => {
        const showInitials = () => image.hidden = true;
        image.addEventListener('error', showInitials);
        if (image.complete && !image.naturalWidth) showInitials();
    });

    const gallery = document.querySelector('[data-project-gallery]');
    gallery?.addEventListener('click', (event) => {
        const button = event.target.closest('[data-project-photo]');
        if (!button) return;
        const image = gallery.querySelector('[data-project-main]');
        image.src = button.dataset.projectPhoto;
        image.alt = button.dataset.photoAlt;
        gallery.querySelector('[data-project-stage]').href = button.dataset.projectPhoto;
        gallery.querySelector('[aria-pressed="true"]').setAttribute('aria-pressed', 'false');
        button.setAttribute('aria-pressed', 'true');
    });

    for (const notificationMenu of document.querySelectorAll('.notification-dropdown, .account-dropdown')) {
        document.addEventListener('click', (event) => {
            if (notificationMenu.open && !notificationMenu.contains(event.target)) notificationMenu.open = false;
        }, { signal });
        notificationMenu.addEventListener('keydown', (event) => {
            if (event.key !== 'Escape' || !notificationMenu.open) return;
            notificationMenu.open = false;
            notificationMenu.querySelector('summary').focus();
        });
    }

    const registration = document.querySelector('[data-registration]');
    if (registration) {
        const type = registration.querySelector('#account-type');
        const profession = registration.querySelector('[data-registration-vendor]');
        const nationality = registration.elements.nationality;
        const progress = registration.querySelector('[data-registration-progress]');
        const meter = progress.querySelector('progress');
        const percentage = progress.querySelector('[data-registration-percent]');
        const identityFields = Array.from(profession.querySelectorAll('[data-registration-identity]'));
        const vendorFields = Array.from(profession.querySelectorAll('[data-vendor-required]'));

        const updateProgress = () => {
            if (progress.hidden) return;
            const required = Array.from(registration.querySelectorAll('[required]:enabled'));
            const completed = required.filter((field) => field.value.trim() && field.validity.valid).length;
            meter.value = Math.round(completed / required.length * 100);
            percentage.textContent = `${meter.value}%`;
        };

        const render = () => {
            const vendor = type.value === 'vendor';
            profession.hidden = !vendor;
            progress.hidden = !vendor;
            identityFields.forEach((group) => {
                group.hidden = !vendor || group.dataset.registrationIdentity !== nationality.value;
            });
            vendorFields.forEach((field) => {
                const group = field.closest('[data-registration-identity]');
                const active = vendor && !group?.hidden;
                field.disabled = !active;
                field.required = active;
            });
            updateProgress();
        };
        registration.addEventListener('input', updateProgress, { signal });
        registration.addEventListener('change', render, { signal });
        render();
    }

    signal.addEventListener('abort', () => {
        serviceRequest?.abort();
    });
}

document.addEventListener('turbo:load', initializePage);
document.addEventListener('turbo:before-cache', () => {
    document.querySelectorAll('dialog[open]').forEach((dialog) => dialog.close());
    const overlays = document.querySelectorAll('.user-modal:not([hidden]), .service-modal-backdrop:not([hidden]), #request-decision-modal:not([hidden])');
    if (overlays.length) {
        overlays.forEach((overlay) => overlay.hidden = true);
        document.body.style.overflow = '';
    }
});
initializePage();

function checkoutCountdown(root) {
    (() => {
        const end = new Date(root.dataset.deadline).getTime();
        const form = document.getElementById('checkout-form');
        const label = document.getElementById('countdown');
        const expired = document.getElementById('expired-message');

        function tick() {
            if (!root.isConnected) { clearInterval(timer); return; }
            const seconds = Math.max(0, Math.ceil((end - Date.now()) / 1000));
            label.textContent = [Math.floor(seconds / 60), seconds % 60]
                .map(value => String(value).padStart(2, '0')).join(':');
            if (seconds === 0) {
                form.hidden = true;
                expired.hidden = false;
                clearInterval(timer);
            }
        }

        const timer = setInterval(tick, 1000);
        tick();
    })();
}

function bookingCharts(root) {
    (async function () {
        const bookingsCanvas = document.getElementById('bookingsChart');
        const statusCanvas = document.getElementById('statusChart');
        const bookings = JSON.parse(bookingsCanvas.dataset.chart);
        const statuses = JSON.parse(statusCanvas.dataset.chart);

         
        const statusNames = {
            pending: 'قيد الانتظار',
            awaiting_payment: 'بانتظار العربون',
            approved: 'مقبول',
            confirmed: 'مؤكد',
            paid: 'مدفوع',
            in_progress: 'قيد التنفيذ',
            completed: 'مكتمل',
            cancelled: 'ملغي',
            refunded: 'مسترد',
            objection_pending: 'اعتراض قيد المراجعة',
            rejected: 'مرفوض',
            expired: 'منتهي',
            closed: 'مغلق',
        };

        if (!window.Chart) {
            window.serviceHubChartLibrary ??= new Promise((resolve, reject) => {
                const script = document.createElement('script');
                script.src = 'https://cdn.jsdelivr.net/npm/chart.js';
                script.addEventListener('load', resolve, { once: true });
                script.addEventListener('error', reject, { once: true });
                document.head.append(script);
            });

            try {
                await window.serviceHubChartLibrary;
            } catch {
                delete window.serviceHubChartLibrary;
                if (bookingsCanvas.isConnected) {
                    for (const canvas of [bookingsCanvas, statusCanvas]) {
                        const message = document.createElement('p');
                        message.textContent = 'تعذّر تحميل الرسم البياني.';
                        canvas.replaceWith(message);
                    }
                }
                return;
            }
        }

        if (!bookingsCanvas.isConnected || !statusCanvas.isConnected) return;
        const Chart = window.Chart;
        Chart.defaults.font.family = "'IBM Plex Sans Arabic', 'Cairo', sans-serif";

        const bookingsChart = new Chart(bookingsCanvas, {
            type: 'line',
            data: {
                labels: bookings.labels,
                datasets: [{
                    label: 'الحجوزات',
                    data: bookings.values,
                    borderColor: '#202124',
                    backgroundColor: 'rgba(255,210,31,.20)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.35,
                    pointBackgroundColor: '#FFD21F'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { precision: 0 }
                    }
                }
            }
        });

        const statusChart = statuses.values.length ? new Chart(statusCanvas, {
            type: 'doughnut',
            data: {
                labels: statuses.labels.map(function (status) {
                    return statusNames[status] || status;
                }),
                datasets: [{
                    data: statuses.values,
                    backgroundColor: [
                        '#FFD21F',
                        '#202124',
                        '#0B6B52',
                        '#2457C5',
                        '#B42318',
                        '#7A4B00',
                        '#9CA3AF',
                        '#7C3AED'
                    ],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '65%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            usePointStyle: true,
                            padding: 16
                        }
                    }
                }
            }
        }) : null;
        const events = new AbortController();
        const dispose = () => {
            bookingsChart.destroy();
            statusChart?.destroy();
            events.abort();
        };
        document.addEventListener('turbo:before-cache', dispose, { signal: events.signal });
        document.addEventListener('turbo:before-render', dispose, { signal: events.signal });
    })();
}

function invoicePrint(root) {
    root.addEventListener('click', () => window.print());
}

const actions = [
    ["#checkout-form[data-deadline]", checkoutCountdown],
    ["#bookingsChart[data-chart]", bookingCharts],
    ["[data-print-invoice]", invoicePrint],
];

const initialized = new WeakSet();

function initializeBookingPageActions() {
    for (const [selector, initialize] of actions) {
        for (const element of document.querySelectorAll(selector)) {
            if (initialized.has(element)) continue;
            initialize(element);
            initialized.add(element);
        }
    }
}

initializeBookingPageActions();
document.addEventListener("turbo:load", initializeBookingPageActions);
