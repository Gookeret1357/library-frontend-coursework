<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Фантастика',
            'Детективы',
            'Романы',
            'Научная литература',
            'История',
            'Биографии',
            'Поэзия',
            'Драма',
            'Приключения',
            'Ужасы',
            'Фэнтези',
            'Триллеры',
            'Классика',
            'Современная проза',
            'Детская литература',
        ];

        foreach ($categories as $name) {
            Category::create([
                'name' => $name,
                'slug' => Str::slug($name),
                'description' => "Категория: {$name}",
            ]);
        }
    }
}
