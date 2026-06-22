<?php

declare(strict_types=1);

namespace App\Orchid;

use Orchid\Platform\OrchidServiceProvider;
use Orchid\Screen\Actions\Menu;

class PlatformProvider extends OrchidServiceProvider
{
    public function registerMainMenu(): array
    {
        return [
            Menu::make('Книги')
                ->icon('book')
                ->route('book.list')
                ->title('Каталог')
                ->active('book*'),
            
            Menu::make('Авторы')
                ->icon('people')
                ->route('author.list')
                ->active('author*'),
            
            Menu::make('Категории')
                ->icon('tags')
                ->route('category.list')
                ->active('category*'),
            
            Menu::make('Бронирования')
                ->icon('calendar')
                ->route('reservation.list')
                ->title('Циркуляция')
                ->active('reservation*'),
            
            Menu::make('Выдачи книг')
                ->icon('note')
                ->route('borrowing.list')
                ->active('borrowing*'),
        ];
    }

    public function registerProfileMenu(): array
    {
        return [];
    }

    public function permissions(): array
    {
        return [];
    }
}
