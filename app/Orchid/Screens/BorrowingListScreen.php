<?php

declare(strict_types=1);

namespace App\Orchid\Screens;

use App\Models\Borrowing;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Screen;
use Orchid\Screen\TD;
use Orchid\Support\Facades\Layout;

class BorrowingListScreen extends Screen
{
    public function query(): iterable
    {
        return [
            'borrowings' => Borrowing::with(['user', 'book'])->paginate(15),
        ];
    }

    public function name(): ?string
    {
        return 'Выдачи книг';
    }

    public function description(): ?string
    {
        return 'Управление выдачей книг';
    }

    public function commandBar(): iterable
    {
        return [
            Link::make('Выдать книгу')
                ->icon('plus')
                ->route('borrowing.create'),
        ];
    }

    public function layout(): iterable
    {
        return [
            Layout::table('borrowings', [
                TD::make('id', 'ID')
                    ->width('50')
                    ->align(TD::ALIGN_RIGHT)
                    ->render(fn (Borrowing $borrowing) => $borrowing->id),
                TD::make('user.name', 'Читатель')
                    ->render(fn (Borrowing $borrowing) => $borrowing->user->name ?? '—'),
                TD::make('book.title', 'Книга')
                    ->render(fn (Borrowing $borrowing) => $borrowing->book->title),
                TD::make('borrow_date', 'Дата выдачи')
                    ->render(fn (Borrowing $borrowing) => $borrowing->borrow_date->format('d.m.Y')),
                TD::make('due_date', 'Вернуть до')
                    ->render(fn (Borrowing $borrowing) => $borrowing->due_date->format('d.m.Y')),
                TD::make('return_date', 'Дата возврата')
                    ->render(fn (Borrowing $borrowing) => $borrowing->return_date?->format('d.m.Y') ?? '—'),
                TD::make('status', 'Статус')
                    ->width('120')
                    ->align(TD::ALIGN_CENTER)
                    ->render(fn (Borrowing $borrowing) => $borrowing->status),
                TD::make('actions', '')
                    ->width('100')
                    ->align(TD::ALIGN_CENTER)
                    ->render(fn (Borrowing $borrowing) => 
                        $borrowing->status === 'active' 
                            ? Button::make('Вернуть')
                                ->icon('check')
                                ->method('returnBook', ['borrowingId' => $borrowing->id])
                                ->confirm('Подтвердить возврат книги?')
                            : ''
                    ),
            ]),
        ];
    }

    public function returnBook(int $borrowingId)
    {
        $borrowing = Borrowing::findOrFail($borrowingId);
        
        if ($borrowing->status === 'active') {
            $borrowing->update([
                'status' => 'returned',
                'return_date' => now(),
            ]);
            
            // Увеличиваем количество доступных копий книги
            $borrowing->book->increment('copies_available');
            
            \Orchid\Support\Facades\Toast::info('Книга возвращена');
        }
        
        return redirect()->route('borrowing.list');
    }
}
