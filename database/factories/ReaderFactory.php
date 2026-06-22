<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Reader;
use Illuminate\Database\Eloquent\Factories\Factory;

class ReaderFactory extends Factory
{
    protected $model = Reader::class;

    public function definition(): array
    {
        return [
            'phone'            => $this->faker->phoneNumber(),
            'address'          => $this->faker->address(),
            'membership_date'  => $this->faker->dateTimeBetween('2020-01-01', '2024-01-01'),
        ];
    }
}
