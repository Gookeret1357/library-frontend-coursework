<?php

namespace Database\Seeders;

use App\Models\Borrowing;
use Illuminate\Database\Seeder;

class BorrowingSeeder extends Seeder
{
    public function run(): void
    {
        Borrowing::factory()
            ->count(12)
            ->active()
            ->create();

        Borrowing::factory()
            ->count(16)
            ->create();
    }
}
