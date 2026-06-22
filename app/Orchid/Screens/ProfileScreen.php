<?php

declare(strict_types=1);

namespace App\Orchid\Screens;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Screen;
use Orchid\Support\Facades\Layout;
use Orchid\Support\Facades\Toast;

class ProfileScreen extends Screen
{
    public function query(): iterable
    {
        return [
            'user' => Auth::user(),
        ];
    }

    public function name(): ?string
    {
        return 'Профиль';
    }

    public function description(): ?string
    {
        return 'Настройки профиля пользователя';
    }

    public function layout(): iterable
    {
        return [
            Layout::rows([
                Input::make('user.name')
                    ->title('Имя')
                    ->required(),

                Input::make('user.email')
                    ->title('Email')
                    ->type('email')
                    ->required(),

                Input::make('password')
                    ->title('Новый пароль')
                    ->type('password')
                    ->placeholder('Оставьте пустым, чтобы не менять'),
            ]),
        ];
    }

    public function save(Request $request)
    {
        $user = Auth::user();
        
        $data = $request->input('user');
        $user->name = $data['name'];
        $user->email = $data['email'];
        
        if ($request->filled('password')) {
            $user->password = Hash::make($request->input('password'));
        }
        
        $user->save();
        
        Toast::info('Профиль обновлён');
        
        return redirect()->route('platform.profile');
    }
}
