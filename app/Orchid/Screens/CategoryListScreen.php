<?php

declare(strict_types=1);

namespace App\Orchid\Screens;

use App\Models\Category;
use Orchid\Screen\Actions\Link;
use Orchid\Screen\Screen;
use Orchid\Screen\TD;
use Orchid\Support\Facades\Layout;

class CategoryListScreen extends Screen
{
    public function query(): iterable
    {
        return [
            'categories' => Category::withCount('books')->paginate(15),
        ];
    }

    public function name(): ?string
    {
        return 'Категории';
    }

    public function description(): ?string
    {
        return 'Управление категориями';
    }

    public function commandBar(): iterable
    {
        return [
            Link::make('Создать категорию')
                ->icon('plus')
                ->route('category.create'),
        ];
    }

    public function layout(): iterable
    {
        return [
            Layout::table('categories', [
                TD::make('id', 'ID')
                    ->width('50')
                    ->align(TD::ALIGN_RIGHT)
                    ->render(fn (Category $category) => $category->id),
                TD::make('name', 'Название')
                    ->render(fn (Category $category) => Link::make($category->name)
                        ->route('category.edit', $category)),
                TD::make('books_count', 'Книг')
                    ->width('100')
                    ->align(TD::ALIGN_CENTER)
                    ->render(fn (Category $category) => $category->books_count),
            ]),
        ];
    }
}
