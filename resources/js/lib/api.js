/*
 * Tiny helper around fetch() for talking to our own JSON API.
 * Keeps token handling and error parsing in one place so pages stay clean.
 */

const API_BASE = '/api';

/**
 * Perform an API request and return the parsed JSON.
 * Throws an Error (with .status and .data) when the response is not OK,
 * so callers can `try/catch` and react to validation errors (422), etc.
 */
export async function apiFetch(path, options = {}) {
    const token = authStore.token();

    const headers = {
        Accept: 'application/json',
        // Only send a JSON content-type when we actually have a body
        ...(options.body ? { 'Content-Type': 'application/json' } : {}),
        // Attach the Sanctum token for protected endpoints
        ...(token ? { Authorization: `Bearer ${token}` } : {}),
        ...options.headers,
    };

    const response = await fetch(`${API_BASE}${path}`, { ...options, headers });

    // 204 No Content has an empty body
    const data = response.status === 204 ? null : await response.json().catch(() => null);

    if (!response.ok) {
        const error = new Error(data?.message || `Ошибка запроса (${response.status})`);
        error.status = response.status;
        error.data = data;
        throw error;
    }

    return data;
}

/** Stores the auth token + user in localStorage so it survives reloads. */
export const authStore = {
    token: () => localStorage.getItem('auth_token'),
    user: () => JSON.parse(localStorage.getItem('auth_user') || 'null'),
    save(token, user) {
        localStorage.setItem('auth_token', token);
        if (user) localStorage.setItem('auth_user', JSON.stringify(user));
    },
    clear() {
        localStorage.removeItem('auth_token');
        localStorage.removeItem('auth_user');
    },
};
