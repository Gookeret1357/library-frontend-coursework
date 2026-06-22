<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

final class Author extends Model
{
    use HasFactory;

    protected $fillable = ['first_name', 'last_name', 'birth_date'];

    protected $casts = ['birth_date' => 'date'];

    public function books(): BelongsToMany
    {
        return $this->belongsToMany(Book::class);
    }

    public function fullName(): string
    {
        return "{$this->first_name} {$this->last_name}";
    }
}
