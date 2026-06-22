@extends('layouts.app')

@section('title', 'Выдачи')

@section('content')
    <x-page-header title="История выдач" subtitle="Все выдачи книг читателям" />

    @if ($loans->isEmpty())
        <x-empty-state icon="import_contacts" title="Выдач пока нет" message="Здесь появятся записи о выданных книгах." />
    @else
        <x-card class="overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-outline-variant text-left text-xs uppercase tracking-wide text-on-surface-variant">
                            <th scope="col" class="px-5 py-3 font-medium">Читатель</th>
                            <th scope="col" class="px-5 py-3 font-medium">Книга</th>
                            <th scope="col" class="px-5 py-3 font-medium">Выдана</th>
                            <th scope="col" class="px-5 py-3 font-medium">Вернуть до</th>
                            <th scope="col" class="px-5 py-3 font-medium">Возвращена</th>
                            <th scope="col" class="px-5 py-3 font-medium">Статус</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($loans as $loan)
                            <tr class="border-b border-outline-variant/40 last:border-0 hover:bg-surface-container-low">
                                <td class="px-5 py-3 font-medium text-on-surface">{{ $loan->user->name ?? '—' }}</td>
                                <td class="px-5 py-3 text-on-surface-variant">{{ $loan->book->title ?? '—' }}</td>
                                <td class="px-5 py-3 text-on-surface-variant">{{ optional($loan->borrow_date)->format('d.m.Y') ?? '—' }}</td>
                                <td class="px-5 py-3 text-on-surface-variant">{{ optional($loan->due_date)->format('d.m.Y') ?? '—' }}</td>
                                <td class="px-5 py-3 text-on-surface-variant">{{ optional($loan->return_date)->format('d.m.Y') ?? '—' }}</td>
                                <td class="px-5 py-3">@include('partials.loan-status', ['loan' => $loan])</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </x-card>
    @endif
@endsection
