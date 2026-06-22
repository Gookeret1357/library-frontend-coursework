<?php

declare(strict_types=1);

namespace App\Orchid\Screens;

use App\Models\Author;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Screen;
use Orchid\Screen\TD;
use Orchid\Support\Facades\Layout;

class AuthorListScreen extends Screen
{
    public function query(): iterable
    {
        return [
            'authors' => Author::withCount('books')->paginate(15),
        ];
    }

    public function name(): ?string
    {
        return 'Авторы';
    }

    public function description(): ?string
    {
        return 'Управление авторами';
    }

    public function commandBar(): iterable
    {
        return [
            Link::make('Создать автора')
                ->icon('plus')
                ->route('author.create'),
        ];
    }

    public function layout(): iterable
    {
        return [
            Layout::table('authors', [
                TD::make('id', 'ID')
                    ->width('50')
                    ->align(TD::ALIGN_RIGHT)
                    ->render(fn (Author $author) => $author->id),
                TD::make('full_name', 'ФИО')
                    ->render(fn (Author $author) => Link::make($author->full_name)
                        ->route('author.edit', $author)),
                TD::make('books_count', 'Книг')
                    ->width('100')
                    ->align(TD::ALIGN_CENTER)
                    ->render(fn (Author $author) => $author->books_count),
            ]),
        ];
    }
}
