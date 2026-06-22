<?php

declare(strict_types=1);

namespace App\Data;

use Spatie\LaravelData\Data;

final class BookData extends Data
{
    public function __construct(
        public readonly string $title,
        public readonly ?string $isbn,
        public readonly int $year,
        public readonly ?string $description,
        public readonly int $category_id,
        public readonly int $copies_total = 1,
        public readonly int $copies_available = 1,
    ) {}
}
