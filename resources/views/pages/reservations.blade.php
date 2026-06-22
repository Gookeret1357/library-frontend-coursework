@extends('layouts.app')

@section('title', 'Бронирования')

@section('content')
    <x-page-header title="Бронирования" subtitle="Активные и завершённые брони книг" />

    @if ($reservations->isEmpty())
        <x-empty-state icon="bookmark_border" title="Броней пока нет" message="Здесь появятся забронированные читателями книги." />
    @else
        <x-card class="overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-outline-variant text-left text-xs uppercase tracking-wide text-on-surface-variant">
                            <th scope="col" class="px-5 py-3 font-medium">Читатель</th>
                            <th scope="col" class="px-5 py-3 font-medium">Книга</th>
                            <th scope="col" class="px-5 py-3 font-medium">Дата брони</th>
                            <th scope="col" class="px-5 py-3 font-medium">Действует до</th>
                            <th scope="col" class="px-5 py-3 font-medium">Статус</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $statusMap = [
                                'active'    => ['warning', 'Активна'],
                                'fulfilled' => ['success', 'Выполнена'],
                                'expired'   => ['neutral', 'Истекла'],
                                'cancelled' => ['error', 'Отменена'],
                            ];
                        @endphp
                        @foreach ($reservations as $reservation)
                            @php [$badgeColor, $badgeLabel] = $statusMap[$reservation->status] ?? ['neutral', $reservation->status]; @endphp
                            <tr class="border-b border-outline-variant/40 last:border-0 hover:bg-surface-container-low">
                                <td class="px-5 py-3 font-medium text-on-surface">{{ $reservation->user->name ?? '—' }}</td>
                                <td class="px-5 py-3 text-on-surface-variant">{{ $reservation->book->title ?? '—' }}</td>
                                <td class="px-5 py-3 text-on-surface-variant">{{ optional($reservation->reservation_date)->format('d.m.Y') ?? '—' }}</td>
                                <td class="px-5 py-3 text-on-surface-variant">{{ optional($reservation->expiration_date)->format('d.m.Y') ?? '—' }}</td>
                                <td class="px-5 py-3"><x-badge :color="$badgeColor">{{ $badgeLabel }}</x-badge></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </x-card>
    @endif
@endsection
