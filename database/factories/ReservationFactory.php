<?php

namespace Database\Factories;

use App\Models\Book;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ReservationFactory extends Factory
{
    public function definition(): array
    {
        $reservationDate = $this->faker->dateTimeBetween('-1 month', '+1 week');
        
        return [
            'user_id' => User::inRandomOrder()->first()?->id ?? User::factory(),
            'book_id' => Book::inRandomOrder()->first()?->id ?? Book::factory(),
            'reservation_date' => $reservationDate,
            'expiration_date' => \Carbon\Carbon::parse($reservationDate)->addDays(3),
            'status' => $this->faker->randomElement(['active', 'fulfilled', 'expired', 'cancelled']),
        ];
    }

    public function active(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'active',
        ]);
    }
}
