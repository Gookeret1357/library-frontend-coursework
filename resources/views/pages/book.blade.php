@extends('layouts.app')

@section('title', $book->title)
@section('description', \Illuminate\Support\Str::limit(strip_tags($book->description ?? $book->title), 150))

@section('content')
    {{-- Хлебные крошки --}}
    <nav class="mb-4 text-sm" aria-label="Хлебные крошки">
        <ol class="flex items-center gap-2 text-on-surface-variant">
            <li><a href="{{ route('dashboard') }}" class="transition hover:text-primary">Главная</a></li>
            <li aria-hidden="true">/</li>
            <li><a href="{{ route('catalog') }}" class="transition hover:text-primary">Каталог</a></li>
            <li aria-hidden="true">/</li>
            <li class="text-on-surface">{{ \Illuminate\Support\Str::limit($book->title, 40) }}</li>
        </ol>
    </nav>

    <div class="grid gap-6 lg:grid-cols-3">
        {{-- Основная информация --}}
        <article class="lg:col-span-2">
            <x-card class="p-6 sm:p-8">
                <div class="flex flex-wrap items-center gap-2">
                    <x-badge color="primary">{{ $book->category->name ?? 'Без категории' }}</x-badge>
                    @if ($book->isAvailable())
                        <x-badge color="success" icon="check_circle">Доступна</x-badge>
                    @else
                        <x-badge color="error" icon="cancel">Нет в наличии</x-badge>
                    @endif
                </div>

                <h1 class="mt-4 text-3xl font-bold tracking-tight text-on-surface">{{ $book->title }}</h1>
                <p class="mt-2 text-on-surface-variant">
                    {{ $book->authors->map(fn ($a) => $a->fullName())->implode(', ') ?: 'Автор не указан' }}
                </p>

                <dl class="mt-6 grid grid-cols-2 gap-4 border-t border-outline-variant pt-6 sm:grid-cols-4">
                    <div>
                        <dt class="text-xs uppercase tracking-wide text-on-surface-variant">Год</dt>
                        <dd class="mt-1 font-medium text-on-surface">{{ $book->year }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs uppercase tracking-wide text-on-surface-variant">ISBN</dt>
                        <dd class="mt-1 font-medium text-on-surface">{{ $book->isbn ?? '—' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs uppercase tracking-wide text-on-surface-variant">Всего копий</dt>
                        <dd class="mt-1 font-medium text-on-surface">{{ $book->copies_total }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs uppercase tracking-wide text-on-surface-variant">Доступно</dt>
                        <dd class="mt-1 font-medium text-on-surface">{{ $book->copies_available }}</dd>
                    </div>
                </dl>

                <div class="mt-6 border-t border-outline-variant pt-6">
                    <h2 class="text-lg font-medium text-on-surface">Описание</h2>
                    <p class="mt-2 leading-relaxed text-on-surface-variant">
                        {{ $book->description ?: 'Описание для этой книги пока не добавлено.' }}
                    </p>
                </div>
            </x-card>
        </article>

        {{-- Сайдбар: доступность + действия + похожее --}}
        <aside class="space-y-6">
            <x-card class="p-6">
                @if ($book->isAvailable())
                    <p class="text-sm text-on-surface-variant">Сейчас доступно</p>
                    <p class="mt-1 text-3xl font-bold text-success">
                        {{ $book->copies_available }} <span class="text-base font-normal text-on-surface-variant">из {{ $book->copies_total }}</span>
                    </p>
                    <x-button :href="route('login')" class="mt-4 w-full" icon="bookmark_add">Войти, чтобы забронировать</x-button>
                    <p class="mt-2 text-xs text-on-surface-variant">Бронирование доступно авторизованным читателям.</p>
                @else
                    <p class="text-sm text-on-surface-variant">Статус</p>
                    <p class="mt-1 text-2xl font-bold text-error">Нет в наличии</p>
                    <x-button variant="outlined" class="mt-4 w-full" disabled>Все копии выданы</x-button>
                @endif
            </x-card>

            @if ($related->isNotEmpty())
                <x-card class="p-6">
                    <h2 class="font-medium text-on-surface">Похожие книги</h2>
                    <ul class="mt-3 space-y-1">
                        @foreach ($related as $item)
                            <li>
                                <a href="{{ route('books.show', $item) }}" class="block rounded-lg p-2 transition hover:bg-surface-container">
                                    <span class="block font-medium text-on-surface">{{ $item->title }}</span>
                                    <span class="block text-sm text-on-surface-variant">{{ $item->authors->map(fn ($a) => $a->fullName())->implode(', ') ?: 'Автор не указан' }}</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </x-card>
            @endif
        </aside>
    </div>
@endsection
