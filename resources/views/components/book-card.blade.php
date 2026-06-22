{{--
    Material catalog card for a Book model (with category + authors loaded).
    The live search (catalog.js) rebuilds the same markup in JS.
--}}
@props(['book'])

@php
    $authors = $book->authors->map(fn ($a) => $a->fullName())->implode(', ');
    $available = $book->isAvailable();
@endphp

<article class="md-interactive group flex flex-col overflow-hidden rounded-xl bg-surface md-elevation-1">
    <div class="flex items-start justify-between gap-3 p-5 pb-0">
        <x-badge color="primary">{{ $book->category->name ?? 'Без категории' }}</x-badge>

        @if ($available)
            <x-badge color="success" icon="check_circle">Доступна</x-badge>
        @else
            <x-badge color="error" icon="cancel">Нет в наличии</x-badge>
        @endif
    </div>

    <div class="flex-1 p-5 pt-3">
        <h3 class="line-clamp-2 text-base font-medium leading-snug text-on-surface">
            <a href="{{ route('books.show', $book) }}" class="transition hover:text-primary">
                {{ $book->title }}
            </a>
        </h3>
        <p class="mt-1 line-clamp-1 text-sm text-on-surface-variant">{{ $authors ?: 'Автор не указан' }}</p>

        <dl class="mt-3 flex flex-wrap gap-x-4 gap-y-1 text-xs text-on-surface-variant">
            <div class="flex gap-1"><dt>Год:</dt><dd class="font-medium text-on-surface">{{ $book->year }}</dd></div>
            <div class="flex gap-1"><dt>ISBN:</dt><dd class="font-medium text-on-surface">{{ $book->isbn ?? '—' }}</dd></div>
        </dl>
    </div>

    <div class="flex items-center justify-between border-t border-outline-variant px-5 py-3">
        <span class="text-xs text-on-surface-variant">
            Доступно: <strong class="text-on-surface">{{ $book->copies_available }}</strong> / {{ $book->copies_total }}
        </span>
        <a href="{{ route('books.show', $book) }}" class="inline-flex items-center gap-1 text-sm font-medium text-primary transition hover:gap-2">
            Подробнее <span class="material-icons" style="font-size:16px">arrow_forward</span>
        </a>
    </div>
</article>
