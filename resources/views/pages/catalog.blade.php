@extends('layouts.app')

@section('title', 'Каталог')

@section('content')
    <x-page-header title="Каталог книг" subtitle="Поиск и фильтрация по фонду библиотеки" />

    <div class="grid gap-6 lg:grid-cols-4">

        {{-- ───────── Серверные фильтры (работают без JavaScript) ───────── --}}
        <aside class="lg:col-span-1">
            <x-card class="p-5">
                <h2 class="flex items-center gap-2 font-medium text-on-surface">
                    <span class="material-icons text-primary" style="font-size:20px">tune</span> Фильтры
                </h2>

                <form method="GET" action="{{ route('catalog') }}" class="mt-4 space-y-4">
                    <div>
                        <label for="category" class="mb-1.5 block text-sm font-medium text-on-surface-variant">Категория</label>
                        <select id="category" name="category"
                                class="block w-full rounded-lg border border-outline bg-surface px-3 py-2.5 text-sm text-on-surface focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary">
                            <option value="">Все категории</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected($selectedCategory === $category->id)>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <label class="flex items-center gap-2">
                        <input type="checkbox" name="available" value="1" @checked($onlyAvailable)
                               class="h-4 w-4 rounded border-outline text-primary focus:ring-primary">
                        <span class="text-sm text-on-surface">Только доступные</span>
                    </label>

                    <div class="flex gap-2 pt-1">
                        <x-button type="submit" size="sm">Применить</x-button>
                        <x-button :href="route('catalog')" variant="text" size="sm">Сбросить</x-button>
                    </div>
                </form>
            </x-card>
        </aside>

        {{-- ───────── Поиск + сетка результатов ───────── --}}
        <div class="lg:col-span-3">

            {{-- Клиентский живой поиск --}}
            <div class="relative">
                <span class="material-icons pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-on-surface-variant">search</span>
                <input id="book-search" type="search" autocomplete="off"
                       placeholder="Живой поиск по названию или ISBN…"
                       aria-label="Поиск книг"
                       class="w-full rounded-full border border-outline bg-surface py-3 pl-12 pr-4 text-sm text-on-surface placeholder:text-on-surface-variant/70 focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary transition">
            </div>

            <div class="mt-4 flex items-center justify-between">
                <p id="catalog-count" class="text-sm text-on-surface-variant" aria-live="polite">
                    Найдено: {{ $books->count() }}
                </p>
                <p id="catalog-hint" class="hidden text-sm text-on-surface-variant">Идёт поиск…</p>
            </div>

            <section id="catalog-grid"
                     data-search-url="{{ url('/api/books/search') }}"
                     class="mt-4 grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-3">
                @forelse ($books as $book)
                    <x-book-card :book="$book" />
                @empty
                    <div class="sm:col-span-2 xl:col-span-3">
                        <x-empty-state icon="search_off" title="Книги не найдены"
                                       message="Попробуйте изменить фильтры или сбросить их." />
                    </div>
                @endforelse
            </section>
        </div>
    </div>
@endsection
