<?php

declare(strict_types=1);

namespace App\Data;

use Spatie\LaravelData\Data;

final class ReaderData extends Data
{
    public function __construct(
        public readonly int $user_id,
        public readonly ?string $phone,
        public readonly ?string $address,
        public readonly ?string $membership_date,
    ) {}
}
