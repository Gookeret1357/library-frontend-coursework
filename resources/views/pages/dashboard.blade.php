@extends('layouts.app')

@section('title', 'Дашборд')

@section('content')
    <x-page-header title="Дашборд" subtitle="Сводная статистика библиотечного фонда">
        <x-slot:actions>
            <x-button :href="route('catalog')" variant="tonal" size="sm" icon="menu_book">Каталог</x-button>
            <x-button :href="route('register')" size="sm" icon="person_add">Новый читатель</x-button>
        </x-slot:actions>
    </x-page-header>

    {{-- Статистика. Адаптивная сетка: 1 → 2 → 3 колонки --}}
    <section aria-label="Ключевые показатели" class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
        <x-stat-card label="Всего книг"      :value="$stats['books']"        icon="menu_book"       color="primary" />
        <x-stat-card label="Доступно сейчас" :value="$stats['available']"    icon="check_circle"    color="success" />
        <x-stat-card label="Читателей"        :value="$stats['readers']"      icon="group"           color="tertiary" />
        <x-stat-card label="Активных выдач"   :value="$stats['activeLoans']"  icon="import_contacts" color="primary" />
        <x-stat-card label="Просрочено"       :value="$stats['overdue']"      icon="schedule"        color="error" />
        <x-stat-card label="Активных броней"  :value="$stats['reservations']" icon="bookmark"        color="warning" />
    </section>

    <div class="mt-8 grid grid-cols-1 gap-6 lg:grid-cols-3">

        {{-- Последние выдачи (табличные данные → настоящая <table>) --}}
        <x-card class="lg:col-span-2 overflow-hidden">
            <div class="flex items-center justify-between border-b border-outline-variant px-5 py-4">
                <h2 class="font-medium text-on-surface">Последние выдачи</h2>
                <a href="{{ route('loans') }}" class="inline-flex items-center gap-1 text-sm font-medium text-primary">
                    Все выдачи <span class="material-icons" style="font-size:16px">arrow_forward</span>
                </a>
            </div>

            @if ($recentLoans->isEmpty())
                <p class="px-5 py-10 text-center text-sm text-on-surface-variant">Пока нет ни одной выдачи.</p>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b border-outline-variant text-left text-xs uppercase tracking-wide text-on-surface-variant">
                                <th scope="col" class="px-5 py-3 font-medium">Читатель</th>
                                <th scope="col" class="px-5 py-3 font-medium">Книга</th>
                                <th scope="col" class="px-5 py-3 font-medium">Срок</th>
                                <th scope="col" class="px-5 py-3 font-medium">Статус</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($recentLoans as $loan)
                                <tr class="border-b border-outline-variant/40 last:border-0 hover:bg-surface-container-low">
                                    <td class="px-5 py-3 font-medium text-on-surface">{{ $loan->user->name ?? '—' }}</td>
                                    <td class="px-5 py-3 text-on-surface-variant">{{ $loan->book->title ?? '—' }}</td>
                                    <td class="px-5 py-3 text-on-surface-variant">{{ optional($loan->due_date)->format('d.m.Y') ?? '—' }}</td>
                                    <td class="px-5 py-3">@include('partials.loan-status', ['loan' => $loan])</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </x-card>

        {{-- Книг по категориям — мини-диаграмма --}}
        <x-card class="p-5">
            <h2 class="font-medium text-on-surface">Книг по категориям</h2>
            <p class="mt-1 text-sm text-on-surface-variant">Топ категорий фонда</p>

            @php $maxBooks = max(1, optional($popularCategories->first())->books_count ?? 1); @endphp

            <ul class="mt-5 space-y-4">
                @forelse ($popularCategories as $category)
                    <li>
                        <div class="mb-1 flex items-center justify-between text-sm">
                            <span class="font-medium text-on-surface">{{ $category->name }}</span>
                            <span class="text-on-surface-variant">{{ $category->books_count }}</span>
                        </div>
                        <div class="h-2 w-full overflow-hidden rounded-full bg-surface-container-high">
                            <div class="h-full rounded-full bg-primary transition-all"
                                 style="width: {{ round($category->books_count / $maxBooks * 100) }}%"></div>
                        </div>
                    </li>
                @empty
                    <li class="text-sm text-on-surface-variant">Нет данных.</li>
                @endforelse
            </ul>
        </x-card>
    </div>
@endsection
