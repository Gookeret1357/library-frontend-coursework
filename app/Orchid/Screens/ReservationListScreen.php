<?php

declare(strict_types=1);

namespace App\Orchid\Screens;

use App\Models\Reservation;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Screen;
use Orchid\Screen\TD;
use Orchid\Support\Facades\Layout;

class ReservationListScreen extends Screen
{
    public function query(): iterable
    {
        return [
            'reservations' => Reservation::with(['user', 'book'])->paginate(15),
        ];
    }

    public function name(): ?string
    {
        return 'Бронирования';
    }

    public function description(): ?string
    {
        return 'Управление бронированиями книг';
    }

    public function commandBar(): iterable
    {
        return [
            Link::make('Создать бронирование')
                ->icon('plus')
                ->route('reservation.create'),
        ];
    }

    public function layout(): iterable
    {
        return [
            Layout::table('reservations', [
                TD::make('id', 'ID')
                    ->width('50')
                    ->align(TD::ALIGN_RIGHT)
                    ->render(fn (Reservation $reservation) => $reservation->id),
                TD::make('user.name', 'Читатель')
                    ->render(fn (Reservation $reservation) => $reservation->user->name ?? '—'),
                TD::make('book.title', 'Книга')
                    ->render(fn (Reservation $reservation) => $reservation->book->title),
                TD::make('reservation_date', 'Дата бронирования')
                    ->render(fn (Reservation $reservation) => $reservation->reservation_date?->format('d.m.Y') ?? '—'),
                TD::make('expiration_date', 'Действует до')
                    ->render(fn (Reservation $reservation) => $reservation->expiration_date?->format('d.m.Y') ?? '—'),
                TD::make('status', 'Статус')
                    ->width('120')
                    ->align(TD::ALIGN_CENTER)
                    ->render(fn (Reservation $reservation) => $reservation->status),
            ]),
        ];
    }
}
