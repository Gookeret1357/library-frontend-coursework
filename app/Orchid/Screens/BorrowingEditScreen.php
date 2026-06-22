<?php

declare(strict_types=1);

namespace App\Orchid\Screens;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\User;
use Illuminate\Http\Request;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Fields\DateTimer;
use Orchid\Screen\Fields\Relation;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Screen;
use Orchid\Support\Facades\Layout;
use Orchid\Support\Facades\Toast;

class BorrowingEditScreen extends Screen
{
    public ?Borrowing $borrowing = null;

    public function query(Borrowing $borrowing = null): iterable
    {
        return [
            'borrowing' => $borrowing,
        ];
    }

    public function name(): ?string
    {
        return $this->borrowing?->exists ? 'Редактировать выдачу' : 'Выдать книгу';
    }

    public function description(): ?string
    {
        return 'Основные данные выдачи книги';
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
                ->canSee($this->borrowing?->exists),
        ];
    }

    public function layout(): iterable
    {
        return [
            Layout::rows([
                Relation::make('borrowing.user_id')
                    ->title('Читатель')
                    ->fromModel(User::class, 'name')
                    ->required(),

                Relation::make('borrowing.book_id')
                    ->title('Книга')
                    ->fromModel(Book::class, 'title')
                    ->required(),

                DateTimer::make('borrowing.borrow_date')
                    ->title('Дата выдачи')
                    ->format('Y-m-d')
                    ->value(now()->format('Y-m-d'))
                    ->required(),

                DateTimer::make('borrowing.due_date')
                    ->title('Вернуть до')
                    ->format('Y-m-d')
                    ->value(now()->addDays(14)->format('Y-m-d'))
                    ->required(),

                Select::make('borrowing.status')
                    ->title('Статус')
                    ->options([
                        'active' => 'Активна',
                        'returned' => 'Возвращена',
                        'overdue' => 'Просрочена',
                    ])
                    ->value('active')
                    ->required(),
            ]),
        ];
    }

    public function save(Request $request)
    {
        $data = $request->input('borrowing');
        
        // Устанавливаем даты по умолчанию, если они не переданы
        if (empty($data['borrow_date'])) {
            $data['borrow_date'] = now()->format('Y-m-d');
        }
        if (empty($data['due_date'])) {
            $data['due_date'] = now()->addDays(14)->format('Y-m-d');
        }
        
        if ($this->borrowing?->exists) {
            $this->borrowing->update($data);
            Toast::info('Выдача обновлена');
        } else {
            Borrowing::create($data);
            Toast::info('Книга выдана');
        }

        return redirect()->route('borrowing.list');
    }

    public function remove()
    {
        $this->borrowing->delete();
        Toast::info('Выдача удалена');
        return redirect()->route('borrowing.list');
    }
}
