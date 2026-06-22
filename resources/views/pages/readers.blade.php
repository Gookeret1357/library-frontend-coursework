@extends('layouts.app')

@section('title', 'Читатели')

@section('content')
    <x-page-header title="Читатели" subtitle="Зарегистрированные читатели библиотеки">
        <x-slot:actions>
            <x-button :href="route('register')" size="sm" icon="person_add">Добавить читателя</x-button>
        </x-slot:actions>
    </x-page-header>

    @if ($readers->isEmpty())
        <x-empty-state icon="group_off" title="Читателей пока нет"
                       message="Зарегистрируйте первого читателя через форму регистрации.">
            <x-slot:action>
                <x-button :href="route('register')">Зарегистрировать</x-button>
            </x-slot:action>
        </x-empty-state>
    @else
        <x-card class="overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-outline-variant text-left text-xs uppercase tracking-wide text-on-surface-variant">
                            <th scope="col" class="px-5 py-3 font-medium">Читатель</th>
                            <th scope="col" class="px-5 py-3 font-medium">E-mail</th>
                            <th scope="col" class="px-5 py-3 font-medium">Регистрация</th>
                            <th scope="col" class="px-5 py-3 font-medium">Активных выдач</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($readers as $reader)
                            <tr class="border-b border-outline-variant/40 last:border-0 hover:bg-surface-container-low">
                                <td class="px-5 py-3">
                                    <div class="flex items-center gap-3">
                                        <span class="grid h-9 w-9 place-items-center rounded-full bg-primary-container text-sm font-medium text-on-primary-container">
                                            {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($reader->name, 0, 1)) }}
                                        </span>
                                        <span class="font-medium text-on-surface">{{ $reader->name }}</span>
                                    </div>
                                </td>
                                <td class="px-5 py-3 text-on-surface-variant">{{ $reader->email }}</td>
                                <td class="px-5 py-3 text-on-surface-variant">{{ optional($reader->created_at)->format('d.m.Y') ?? '—' }}</td>
                                <td class="px-5 py-3">
                                    <x-badge :color="($activeLoanCounts[$reader->id] ?? 0) > 0 ? 'warning' : 'neutral'">
                                        {{ $activeLoanCounts[$reader->id] ?? 0 }}
                                    </x-badge>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </x-card>
    @endif
@endsection
