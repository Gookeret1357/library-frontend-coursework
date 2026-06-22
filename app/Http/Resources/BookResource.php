<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

final class BookResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'isbn' => $this->isbn,
            'year' => $this->year,
            'description' => $this->description,
            'copies_total' => $this->copies_total,
            'copies_available' => $this->copies_available,
            'is_available' => $this->isAvailable(),
            'category' => $this->whenLoaded('category', fn () => [
                'id' => $this->category->id,
                'name' => $this->category->name,
            ]),
            'authors' => $this->whenLoaded('authors', fn () => 
                $this->authors->map(fn ($author) => [
                    'id' => $author->id,
                    'full_name' => $author->fullName(),
                ])
            ),
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
