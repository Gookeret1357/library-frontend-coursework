/*
 * Register / Login forms.
 * Demonstrates a client-side POST to our API using the apiFetch() wrapper,
 * handling success, validation errors (422) and auth errors (401).
 */
import { apiFetch, authStore } from './lib/api.js';

export function initAuthForms() {
    const registerForm = document.getElementById('register-form');
    const loginForm = document.getElementById('login-form');

    if (registerForm) {
        bindAuthForm(registerForm, '/register', 'Регистрация успешна! Перенаправляем…');
    }
    if (loginForm) {
        bindAuthForm(loginForm, '/login', 'Вход выполнен! Перенаправляем…');
    }
}

function bindAuthForm(form, endpoint, successText) {
    const alertBox = form.querySelector('[data-form-alert]');
    const submitButton = form.querySelector('button[type="submit"]');
    const redirectTo = form.dataset.redirect || '/';

    form.addEventListener('submit', async (event) => {
        event.preventDefault();          // cancel the normal full-page submit
        clearFieldErrors(form);
        renderAlert(alertBox, null);

        // Collect all named inputs into a plain object
        const payload = Object.fromEntries(new FormData(form).entries());

        setLoading(submitButton, true);

        try {
            // POST JSON to /api/register or /api/login
            const data = await apiFetch(endpoint, {
                method: 'POST',
                body: JSON.stringify(payload),
            });

            authStore.save(data.token, data.user);   // remember Sanctum token + user
            renderAlert(alertBox, 'success', successText);
            setTimeout(() => { window.location.href = redirectTo; }, 900);
        } catch (error) {
            if (error.status === 422 && error.data?.errors) {
                // Laravel validation errors: { errors: { email: ["..."] } }
                showFieldErrors(form, error.data.errors);
                renderAlert(alertBox, 'error', 'Проверьте правильность заполнения полей.');
            } else {
                renderAlert(alertBox, 'error', error.message || 'Что-то пошло не так.');
            }
        } finally {
            setLoading(submitButton, false);
        }
    });
}

/* ---------- small DOM helpers ---------- */

function setLoading(button, isLoading) {
    if (!button) return;
    button.disabled = isLoading;
    if (isLoading) {
        button.dataset.label = button.textContent;
        button.textContent = 'Подождите…';
    } else if (button.dataset.label) {
        button.textContent = button.dataset.label;
    }
}

function clearFieldErrors(form) {
    form.querySelectorAll('[data-error-for]').forEach((el) => {
        el.textContent = '';
        el.classList.add('hidden');
    });
}

function showFieldErrors(form, errors) {
    Object.entries(errors).forEach(([field, messages]) => {
        const target = form.querySelector(`[data-error-for="${field}"]`);
        if (target) {
            target.textContent = messages[0];
            target.classList.remove('hidden');
        }
    });
}

/** Inject (or clear) a Material alert box. Mirrors the Blade <x-alert> look. */
function renderAlert(container, type, message) {
    if (!container) return;
    if (!type) {
        container.innerHTML = '';
        return;
    }

    const styles = {
        success: ['bg-success-container text-on-success-container', 'check_circle'],
        error: ['bg-error-container text-on-error-container', 'error'],
        info: ['bg-secondary-container text-on-secondary-container', 'info'],
    };
    const [wrap, icon] = styles[type] || styles.info;

    container.innerHTML = `
        <div role="alert" class="flex items-start gap-3 rounded-xl px-4 py-3 text-sm ${wrap}">
            <span class="material-icons" style="font-size:20px">${icon}</span>
            <div class="leading-relaxed">${message}</div>
        </div>`;
}
