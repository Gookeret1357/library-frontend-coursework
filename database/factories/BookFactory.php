<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

class BookFactory extends Factory
{
    protected $model = Book::class;

    public function definition(): array
    {
        return [
            'title'            => $this->faker->unique()->sentence(3),
            'isbn'             => $this->faker->isbn13(),
            'year'             => $this->faker->year(),
            'description'      => $this->faker->paragraph(),
            'category_id'      => Category::factory(),
            'copies_total'     => $this->faker->numberBetween(1, 10),
            'copies_available' => $this->faker->numberBetween(0, 5),
        ];
    }

    public function available(): static
    {
        return $this->state(fn () => ['copies_available' => 3]);
    }
}
