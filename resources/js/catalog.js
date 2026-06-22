/*
 * Catalog live search (CLIENT-SIDE data loading).
 * Calls our own API with fetch(), receives JSON, rebuilds the cards — no reload.
 */

function escapeHtml(value) {
    return String(value ?? '').replace(/[&<>"']/g, (s) => ({
        '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;',
    }[s]));
}

/** Build one Material book card. Mirrors the Blade <x-book-card> markup. */
function bookCard(book) {
    const authors = (book.authors || []).map((a) => a.full_name).join(', ') || 'Автор не указан';

    const badge = book.is_available
        ? '<span class="inline-flex items-center gap-1 rounded-full px-2.5 py-1 text-xs font-medium bg-success-container text-on-success-container"><span class="material-icons" style="font-size:14px">check_circle</span>Доступна</span>'
        : '<span class="inline-flex items-center gap-1 rounded-full px-2.5 py-1 text-xs font-medium bg-error-container text-on-error-container"><span class="material-icons" style="font-size:14px">cancel</span>Нет в наличии</span>';

    return `
    <article class="md-interactive group flex flex-col overflow-hidden rounded-xl bg-surface animate-fade-in">
        <div class="flex items-start justify-between gap-3 p-5 pb-0">
            <span class="inline-flex items-center rounded-full bg-primary-container px-2.5 py-1 text-xs font-medium text-on-primary-container">
                ${escapeHtml(book.category?.name || 'Без категории')}
            </span>
            ${badge}
        </div>
        <div class="flex-1 p-5 pt-3">
            <h3 class="line-clamp-2 text-base font-medium leading-snug text-on-surface">
                <a href="/books/${book.id}" class="transition hover:text-primary">${escapeHtml(book.title)}</a>
            </h3>
            <p class="mt-1 line-clamp-1 text-sm text-on-surface-variant">${escapeHtml(authors)}</p>
            <dl class="mt-3 flex flex-wrap gap-x-4 gap-y-1 text-xs text-on-surface-variant">
                <div class="flex gap-1"><dt>Год:</dt><dd class="font-medium text-on-surface">${escapeHtml(book.year ?? '—')}</dd></div>
                <div class="flex gap-1"><dt>ISBN:</dt><dd class="font-medium text-on-surface">${escapeHtml(book.isbn || '—')}</dd></div>
            </dl>
        </div>
        <div class="flex items-center justify-between border-t border-outline-variant px-5 py-3">
            <span class="text-xs text-on-surface-variant">Доступно: <strong class="text-on-surface">${book.copies_available}</strong> / ${book.copies_total}</span>
            <a href="/books/${book.id}" class="inline-flex items-center gap-1 text-sm font-medium text-primary">Подробнее <span class="material-icons" style="font-size:16px">arrow_forward</span></a>
        </div>
    </article>`;
}

/** Loading placeholders while the request is in flight. */
function skeletons(count = 6) {
    const one = `
        <div class="rounded-xl bg-surface p-5 md-elevation-1">
            <div class="skeleton h-5 w-24 rounded-full"></div>
            <div class="skeleton mt-4 h-5 w-3/4 rounded"></div>
            <div class="skeleton mt-2 h-4 w-1/2 rounded"></div>
            <div class="skeleton mt-6 h-3 w-full rounded"></div>
        </div>`;
    return Array.from({ length: count }, () => one).join('');
}

function emptyState(query) {
    return `
        <div class="flex flex-col items-center justify-center rounded-xl border border-dashed border-outline-variant bg-surface-container-low px-6 py-16 text-center">
            <span class="material-icons text-on-surface-variant" style="font-size:48px">search_off</span>
            <h3 class="mt-4 text-base font-medium text-on-surface">Ничего не найдено</h3>
            <p class="mt-1 max-w-sm text-sm text-on-surface-variant">По запросу «${escapeHtml(query)}» книг нет. Попробуйте другой запрос.</p>
        </div>`;
}

export function initCatalog() {
    const input = document.getElementById('book-search');
    const grid = document.getElementById('catalog-grid');
    const count = document.getElementById('catalog-count');
    const hint = document.getElementById('catalog-hint');

    if (!input || !grid) return; // not on the catalog page

    const searchUrl = grid.dataset.searchUrl;   // "/api/books/search"
    const initialHtml = grid.innerHTML;          // server-rendered list, to restore
    let debounce;

    input.addEventListener('input', () => {
        clearTimeout(debounce);
        const query = input.value.trim();

        if (query === '') {
            grid.innerHTML = initialHtml;
            count.textContent = `Найдено: ${grid.querySelectorAll('article').length}`;
            return;
        }

        debounce = setTimeout(() => runSearch(query), 300);
    });

    async function runSearch(query) {
        hint.classList.remove('hidden');
        grid.innerHTML = skeletons();

        try {
            const response = await fetch(`${searchUrl}?q=${encodeURIComponent(query)}`, {
                headers: { Accept: 'application/json' },
            });
            const json = await response.json();
            const books = json.data ?? [];

            grid.innerHTML = books.length
                ? books.map(bookCard).join('')
                : `<div class="sm:col-span-2 xl:col-span-3">${emptyState(query)}</div>`;

            count.textContent = `Найдено: ${books.length}`;
        } catch (error) {
            grid.innerHTML = `<div class="sm:col-span-2 xl:col-span-3 py-10 text-center text-sm text-error">
                Не удалось загрузить результаты. Проверьте, что сервер запущен.
            </div>`;
        } finally {
            hint.classList.add('hidden');
        }
    }
}
