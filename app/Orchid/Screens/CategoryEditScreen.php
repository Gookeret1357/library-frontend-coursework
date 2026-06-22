<?php

declare(strict_types=1);

namespace App\Orchid\Screens;

use App\Models\Category;
use Illuminate\Http\Request;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Screen;
use Orchid\Support\Facades\Layout;
use Orchid\Support\Facades\Toast;

class CategoryEditScreen extends Screen
{
    public ?Category $category = null;

    public function query(Category $category = null): iterable
    {
        return [
            'category' => $category,
        ];
    }

    public function name(): ?string
    {
        return $this->category?->exists ? 'Редактировать категорию' : 'Создать категорию';
    }

    public function description(): ?string
    {
        return 'Основные данные категории';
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
                ->canSee($this->category?->exists),
        ];
    }

    public function layout(): iterable
    {
        return [
            Layout::rows([
                Input::make('category.name')
                    ->title('Название')
                    ->required(),
            ]),
        ];
    }

    public function save(Request $request)
    {
        $data = $request->input('category');
        
        if ($this->category?->exists) {
            $this->category->update($data);
            Toast::info('Категория обновлена');
        } else {
            Category::create($data);
            Toast::info('Категория создана');
        }

        return redirect()->route('category.list');
    }

    public function remove()
    {
        $this->category->delete();
        Toast::info('Категория удалена');
        return redirect()->route('category.list');
    }
}
