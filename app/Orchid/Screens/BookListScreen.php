<?php

declare(strict_types=1);

namespace App\Orchid\Screens;

use App\Models\Book;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Screen;
use Orchid\Screen\TD;
use Orchid\Support\Facades\Layout;

class BookListScreen extends Screen
{
    public function query(): iterable
    {
        return [
            'books' => Book::paginate(15),
        ];
    }

    public function name(): ?string
    {
        return 'Книги';
    }

    public function description(): ?string
    {
        return 'Управление каталогом книг';
    }

    public function commandBar(): iterable
    {
        return [
            Link::make('Создать книгу')
                ->icon('plus')
                ->route('book.create'),
        ];
    }

    public function layout(): iterable
    {
        return [
            Layout::table('books', [
                TD::make('id', 'ID')
                    ->width('50')
                    ->align(TD::ALIGN_RIGHT)
                    ->render(fn (Book $book) => $book->id),
                TD::make('title', 'Название')
                    ->render(fn (Book $book) => Link::make($book->title)
                        ->route('book.edit', $book)),
                TD::make('isbn', 'ISBN')
                    ->sort()
                    ->render(fn (Book $book) => $book->isbn ?? '—'),
                TD::make('year', 'Год')
                    ->width('100')
                    ->align(TD::ALIGN_CENTER)
                    ->render(fn (Book $book) => $book->year),
                TD::make('copies_available', 'Доступно')
                    ->width('100')
                    ->align(TD::ALIGN_CENTER)
                    ->render(fn (Book $book) => $book->copies_available),
            ]),
        ];
    }
}
