/*
 * Header account widget.
 * If a token is stored, calls GET /api/me (an AUTHENTICATED request) and swaps
 * the "Войти / Регистрация" buttons for a greeting + logout button.
 */
import { apiFetch, authStore } from './lib/api.js';

function escapeHtml(value) {
    return String(value ?? '').replace(/[&<>"']/g, (s) => ({
        '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;',
    }[s]));
}

export async function initAccount() {
    const container = document.getElementById('auth-actions');
    if (!container || !authStore.token()) return;   // guest -> keep default buttons

    try {
        // Bearer token is attached automatically by apiFetch
        const user = await apiFetch('/me');
        renderLoggedIn(container, user);
    } catch (error) {
        // Token expired or invalid -> drop it and stay a guest
        authStore.clear();
    }
}

function renderLoggedIn(container, user) {
    const name = user?.name || authStore.user()?.name || 'Профиль';

    container.innerHTML = `
        <span class="hidden text-sm text-on-surface-variant lg:inline">Привет, <strong class="text-on-surface">${escapeHtml(name)}</strong></span>
        <button id="logout-button" type="button"
                class="md-ripple md-state inline-flex items-center gap-1 rounded-full px-4 py-2 text-sm font-medium text-on-surface-variant transition hover:text-error">
            <span class="material-icons" style="font-size:18px">logout</span> Выйти
        </button>`;

    container.querySelector('#logout-button').addEventListener('click', logout);
}

async function logout() {
    try {
        await apiFetch('/logout', { method: 'POST' });   // revoke the token server-side
    } catch (error) {
        // Ignore network errors — we clear the local token regardless
    }
    authStore.clear();
    window.location.href = '/';
}
