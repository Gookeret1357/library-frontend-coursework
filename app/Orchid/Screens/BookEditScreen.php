<?php

declare(strict_types=1);

namespace App\Orchid\Screens;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Select;
use Orchid\Screen\Fields\TextArea;
use Orchid\Screen\Screen;
use Orchid\Support\Facades\Layout;
use Orchid\Support\Facades\Toast;

class BookEditScreen extends Screen
{
    public ?Book $book = null;

    public function query(Book $book = null): iterable
    {
        return [
            'book' => $book,
        ];
    }

    public function name(): ?string
    {
        return $this->book?->exists ? 'Редактировать книгу' : 'Создать книгу';
    }

    public function description(): ?string
    {
        return 'Основные данные книги';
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
                ->canSee($this->book?->exists),
        ];
    }

    public function layout(): iterable
    {
        return [
            Layout::rows([
                Input::make('book.title')->title('Название')->required(),
                Input::make('book.isbn')->title('ISBN'),
                Input::make('book.year')->title('Год')->type('number')->required(),
                TextArea::make('book.description')->title('Описание')->rows(5),
                Select::make('book.category_id')
                    ->fromQuery(Category::query(), 'name')
                    ->title('Категория')
                    ->required(),
                Input::make('book.copies_total')->title('Всего')->type('number')->default(1),
                Input::make('book.copies_available')->title('Доступно')->type('number')->default(1),
            ]),
        ];
    }

    public function save(Request $request)
    {
        $data = $request->input('book');
        if ($this->book?->exists) {
            $this->book->update($data);
            Toast::info('Книга обновлена');
        } else {
            Book::create($data);
            Toast::info('Книга создана');
        }
        return redirect()->route('book.list');
    }

    public function remove()
    {
        $this->book->delete();
        Toast::info('Книга удалена');
        return redirect()->route('book.list');
    }
}
