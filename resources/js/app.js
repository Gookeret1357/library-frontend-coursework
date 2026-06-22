/*
 * Vite entry point (configured in vite.config.js).
 * Imports the page modules and wires up shared behaviour.
 */
import { initCatalog } from './catalog.js';
import { initAuthForms } from './auth.js';
import { initAccount } from './account.js';
import { initRipples } from './ripple.js';

/** Mobile navigation toggle in the header. */
function initMobileMenu() {
    const button = document.getElementById('mobile-menu-button');
    const menu = document.getElementById('mobile-menu');
    if (!button || !menu) return;

    button.addEventListener('click', () => {
        const isOpen = !menu.classList.toggle('hidden');
        button.setAttribute('aria-expanded', String(isOpen));
    });
}

// Run everything once the DOM is ready. Each init() no-ops if its page
// elements are absent, so it's safe to call them on every page.
document.addEventListener('DOMContentLoaded', () => {
    initMobileMenu();
    initRipples();
    initCatalog();
    initAuthForms();
    initAccount();
});
