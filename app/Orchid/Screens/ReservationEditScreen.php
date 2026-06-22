<?php

declare(strict_types=1);

namespace App\Orchid\Screens;

use App\Models\Book;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Http\Request;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Fields\DateTimer;
use Orchid\Screen\Fields\Relation;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Screen;
use Orchid\Support\Facades\Layout;
use Orchid\Support\Facades\Toast;

class ReservationEditScreen extends Screen
{
    public ?Reservation $reservation = null;

    public function query(Reservation $reservation = null): iterable
    {
        return [
            'reservation' => $reservation,
        ];
    }

    public function name(): ?string
    {
        return $this->reservation?->exists ? 'Редактировать бронирование' : 'Создать бронирование';
    }

    public function description(): ?string
    {
        return 'Основные данные бронирования';
    }

    public function commandBar(): iterable
    {
        return [
            Button::make('Сохранить')
                ->icon('check')
                ->method('save'),
            Button::make('Удалить')
                ->icon('trash')
                ->method('remove')
                ->confirm('Вы уверены?')
                ->canSee($this->reservation?->exists),
        ];
    }

    public function layout(): iterable
    {
        return [
            Layout::rows([
                Relation::make('reservation.user_id')
                    ->title('Читатель')
                    ->fromModel(User::class, 'name')
                    ->required(),

                Relation::make('reservation.book_id')
                    ->title('Книга')
                    ->fromModel(Book::class, 'title')
                    ->required(),

                DateTimer::make('reservation.reservation_date')
                    ->title('Дата бронирования')
                    ->format('Y-m-d')
                    ->value(now()->format('Y-m-d'))
                    ->required(),

                DateTimer::make('reservation.expiration_date')
                    ->title('Действует до')
                    ->format('Y-m-d')
                    ->value(now()->addDays(3)->format('Y-m-d'))
                    ->required(),

                Select::make('reservation.status')
                    ->title('Статус')
                    ->options([
                        'active' => 'Активно',
                        'fulfilled' => 'Выполнено',
                        'expired' => 'Истекло',
                        'cancelled' => 'Отменено',
                    ])
                    ->value('active')
                    ->required(),
            ]),
        ];
    }

    public function save(Request $request)
    {
        $data = $request->input('reservation');
        
        // Устанавливаем даты по умолчанию, если они не переданы
        if (empty($data['reservation_date'])) {
            $data['reservation_date'] = now()->format('Y-m-d');
        }
        if (empty($data['expiration_date'])) {
            $data['expiration_date'] = now()->addDays(3)->format('Y-m-d');
        }
        
        if ($this->reservation?->exists) {
            $this->reservation->update($data);
            Toast::info('Бронирование обновлено');
        } else {
            Reservation::create($data);
            Toast::info('Бронирование создано');
        }

        return redirect()->route('reservation.list');
    }

    public function remove()
    {
        $this->reservation->delete();
        Toast::info('Бронирование удалено');
        return redirect()->route('reservation.list');
    }
}
