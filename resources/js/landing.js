/**
 * Microinteractions for the Hexágono landing pages
 * (resources/views/welcome.blade.php and resources/views/pixelart.blade.php).
 *
 * Plain JavaScript, no framework: a light/dark theme toggle,
 * scroll-triggered fade-ins, a mobile nav toggle, and a fetch()-based
 * contact form submit that shows success/validation errors without a
 * full page reload.
 */

document.addEventListener('DOMContentLoaded', () => {
    initThemeToggle();
    initMobileNav();
    initScrollReveal();
    initContactForm();
});

/**
 * Switches between light and dark mode and remembers the choice in
 * localStorage. The initial theme is applied before first paint by an
 * inline script in the page <head>, so this only handles the toggle.
 */
function initThemeToggle() {
    document.querySelectorAll('[data-theme-toggle]').forEach((button) => {
        button.addEventListener('click', () => {
            const isDark = document.documentElement.classList.toggle('dark');

            localStorage.setItem('theme', isDark ? 'dark' : 'light');
        });
    });
}

/**
 * Toggles the mobile navigation panel and keeps the trigger's
 * aria-expanded state in sync for keyboard/screen-reader users.
 */
function initMobileNav() {
    const toggle = document.getElementById('mobile-nav-toggle');
    const panel = document.getElementById('mobile-nav-panel');

    if (!toggle || !panel) {
        return;
    }

    toggle.addEventListener('click', () => {
        const isOpen = panel.classList.toggle('hidden') === false;
        toggle.setAttribute('aria-expanded', String(isOpen));
    });

    panel.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', () => {
            panel.classList.add('hidden');
            toggle.setAttribute('aria-expanded', 'false');
        });
    });
}

/**
 * Fades sections/cards in as they enter the viewport. Elements are marked
 * up with the `.reveal` class (see resources/css/app.css); this only ever
 * adds `.is-visible`, so content stays readable if JS fails to load.
 */
function initScrollReveal() {
    const targets = document.querySelectorAll('.reveal');

    if (!('IntersectionObserver' in window) || targets.length === 0) {
        targets.forEach((el) => el.classList.add('is-visible'));

        return;
    }

    const observer = new IntersectionObserver(
        (entries) => {
            for (const entry of entries) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            }
        },
        { threshold: 0.15, rootMargin: '0px 0px -40px 0px' }
    );

    targets.forEach((el) => observer.observe(el));
}

/**
 * Submits the contact form via fetch() so the visitor gets inline
 * success/validation feedback without leaving the page. Sends
 * "Accept: application/json" so ContactController@store returns JSON
 * instead of redirecting.
 */
function initContactForm() {
    const form = document.getElementById('contact-form');

    if (!form) {
        return;
    }

    const submitButton = form.querySelector('button[type="submit"]');
    const statusBox = document.getElementById('contact-form-status');

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        clearFieldErrors(form);
        setStatus(statusBox, null);
        setLoading(submitButton, true);

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                headers: {
                    Accept: 'application/json',
                },
                body: new FormData(form),
            });

            const data = await response.json();

            if (response.status === 422) {
                showFieldErrors(form, data.errors || {});
                setStatus(statusBox, 'error', 'Revisa los campos marcados e inténtalo de nuevo.');

                return;
            }

            if (!response.ok) {
                throw new Error('Unexpected response');
            }

            form.reset();
            setStatus(statusBox, 'success', data.message);
        } catch (error) {
            setStatus(
                statusBox,
                'error',
                'No fue posible enviar tu mensaje. Inténtalo de nuevo o escríbenos directamente por correo.'
            );
        } finally {
            setLoading(submitButton, false);
        }
    });
}

/**
 * @param {HTMLButtonElement|null} button
 * @param {boolean} isLoading
 */
function setLoading(button, isLoading) {
    if (!button) {
        return;
    }

    button.disabled = isLoading;
    button.dataset.originalText ??= button.textContent ?? '';
    button.textContent = isLoading ? 'Enviando…' : button.dataset.originalText;
}

/**
 * @param {HTMLElement|null} box
 * @param {'success'|'error'|null} type
 * @param {string} [message]
 */
function setStatus(box, type, message) {
    if (!box) {
        return;
    }

    if (!type) {
        box.classList.add('hidden');
        box.textContent = '';

        return;
    }

    // Each page can set its own colors with data-success-class /
    // data-error-class on the status box; these are the defaults.
    const successClasses = (box.dataset.successClass ?? 'text-electric border-electric/30').split(' ');
    const errorClasses = (box.dataset.errorClass ?? 'text-red-400 border-red-400/30').split(' ');

    box.textContent = message ?? '';
    box.classList.remove('hidden', ...successClasses, ...errorClasses);
    box.classList.add(...(type === 'success' ? successClasses : errorClasses));
}

/**
 * @param {HTMLFormElement} form
 * @param {Record<string, string[]>} errors
 */
function showFieldErrors(form, errors) {
    for (const [field, messages] of Object.entries(errors)) {
        const el = form.querySelector(`[data-error-for="${field}"]`);

        if (el) {
            el.textContent = messages[0] ?? '';
            el.classList.remove('hidden');
        }

        const input = form.querySelector(`[name="${field}"]`);
        input?.classList.add('border-red-400/60');
    }
}

/**
 * @param {HTMLFormElement} form
 */
function clearFieldErrors(form) {
    form.querySelectorAll('[data-error-for]').forEach((el) => {
        el.textContent = '';
        el.classList.add('hidden');
    });

    form.querySelectorAll('[name]').forEach((el) => el.classList.remove('border-red-400/60'));
}
