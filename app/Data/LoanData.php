<?php

declare(strict_types=1);

namespace App\Data;

use Spatie\LaravelData\Data;

final class LoanData extends Data
{
    public function __construct(
        public readonly int $user_id,
        public readonly int $book_id,
        public readonly string $borrow_date,
        public readonly string $due_date,
        public readonly ?string $return_date = null,
        public readonly string $status = 'active',
    ) {}
}
