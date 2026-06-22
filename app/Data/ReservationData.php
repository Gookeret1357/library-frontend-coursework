<?php

declare(strict_types=1);

namespace App\Data;

use Spatie\LaravelData\Data;

final class ReservationData extends Data
{
    public function __construct(
        public readonly int $user_id,
        public readonly int $book_id,
        public readonly string $reservation_date,
        public readonly string $expiration_date,
        public readonly string $status = 'active',
    ) {}
}
