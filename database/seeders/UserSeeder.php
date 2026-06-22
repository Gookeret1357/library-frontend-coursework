<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Реальные читатели (роль reader), пароль у всех — "password"
        $readers = [
            'Иван Иванов'         => 'ivan@library.com',
            'Мария Петрова'       => 'maria@library.com',
            'Алексей Смирнов'     => 'alexey@library.com',
            'Екатерина Кузнецова' => 'ekaterina@library.com',
            'Дмитрий Соколов'     => 'dmitry@library.com',
            'Анна Попова'         => 'anna@library.com',
            'Сергей Волков'       => 'sergey@library.com',
            'Ольга Морозова'      => 'olga@library.com',
        ];

        foreach ($readers as $name => $email) {
            User::create([
                'name'     => $name,
                'email'    => $email,
                'password' => Hash::make('password'),
                'role'     => UserRole::Reader,
            ]);
        }

        // Библиотекарь (админ) с правами Orchid
        $admin = User::create([
            'name'     => 'Админ',
            'email'    => 'admin@library.com',
            'password' => Hash::make('password'),
            'role'     => UserRole::Librarian,
        ]);

        $adminRole = \Orchid\Platform\Models\Role::firstOrCreate(
            ['slug' => 'admin'],
            ['name' => 'Admin', 'permissions' => ['*']]
        );
        $admin->roles()->sync([$adminRole->id]);
    }
}
