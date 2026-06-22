<?php

declare(strict_types=1);

namespace App\Orchid\Screens;

use App\Models\Author;
use Illuminate\Http\Request;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Screen;
use Orchid\Support\Facades\Layout;
use Orchid\Support\Facades\Toast;

class AuthorEditScreen extends Screen
{
    public ?Author $author = null;

    public function query(Author $author = null): iterable
    {
        return [
            'author' => $author,
        ];
    }

    public function name(): ?string
    {
        return $this->author?->exists ? 'Редактировать автора' : 'Создать автора';
    }

    public function description(): ?string
    {
        return 'Основные данные автора';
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
                ->canSee($this->author?->exists),
        ];
    }

    public function layout(): iterable
    {
        return [
            Layout::rows([
                Input::make('author.full_name')
                    ->title('ФИО')
                    ->required(),
            ]),
        ];
    }

    public function save(Request $request)
    {
        $data = $request->input('author');
        
        if ($this->author?->exists) {
            $this->author->update($data);
            Toast::info('Автор обновлён');
        } else {
            Author::create($data);
            Toast::info('Автор создан');
        }

        return redirect()->route('author.list');
    }

    public function remove()
    {
        $this->author->delete();
        Toast::info('Автор удалён');
        return redirect()->route('author.list');
    }
}
