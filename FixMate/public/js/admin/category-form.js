export function categoryForm(root) {
    (() => {
        const form = document.querySelector('[data-category-api-form]');
        if (!form?.dataset.apiUrl) return;

        const submit = form.querySelector('[type="submit"]');
        const alert = form.querySelector('[data-category-form-error]');
        const english = document.documentElement.lang === 'en';

        form.addEventListener('submit', async event => {
            event.preventDefault();
            if (submit.disabled) return;
            submit.disabled = true;
            alert.hidden = true;
            form.querySelectorAll('.field-error').forEach(error => error.remove());
            form.querySelectorAll('.has-error').forEach(field => field.classList.remove('has-error'));
            form.querySelectorAll('[aria-invalid]').forEach(input => input.removeAttribute('aria-invalid'));
            form.setAttribute('aria-busy', 'true');

            try {
                const response = await fetch(form.dataset.apiUrl, {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: {
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': form.elements._token.value,
                    },
                    body: new FormData(form),
                });

                if (!response.redirected && [200, 201].includes(response.status)) {
                    location.assign(form.dataset.indexUrl);
                    return;
                }

                if (response.status === 422) {
                    const result = await response.json();
                    let firstInvalid;
                    for (const [name, messages] of Object.entries(result.errors ?? {})) {
                        const input = form.elements.namedItem(name);
                        const field = input instanceof HTMLElement ? input.closest('.field') : null;
                        if (!field) continue;
                        const error = document.createElement('span');
                        error.className = 'field-error';
                        error.textContent = messages[0];
                        field.classList.add('has-error');
                        field.append(error);
                        input.setAttribute('aria-invalid', 'true');
                        firstInvalid ??= input;
                    }
                    alert.textContent = english ? 'Check the highlighted fields.' : 'راجع الحقول المبيّنة أدناه.';
                    firstInvalid?.focus();
                } else if ([401, 403, 419].includes(response.status)) {
                    alert.textContent = english ? 'Check your sign-in and try again.' : 'تأكّد من تسجيل الدخول بحساب الأدمن وحاول مرة ثانية.';
                } else {
                    throw new Error('HTTP ' + response.status);
                }
                alert.hidden = false;
            } catch {
                alert.textContent = english ? 'Could not save the category. Try again.' : 'تعذّر حفظ القسم. جرّب مرة ثانية.';
                alert.hidden = false;
            } finally {
                form.removeAttribute('aria-busy');
                submit.disabled = false;
            }
        });
    })();
}
