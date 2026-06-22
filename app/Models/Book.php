<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

final class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'isbn',
        'year',
        'description',
        'category_id',
        'copies_total',
        'copies_available',
    ];

    protected $casts = [
        'year'             => 'integer',
        'copies_total'     => 'integer',
        'copies_available' => 'integer',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function authors(): BelongsToMany
    {
        return $this->belongsToMany(Author::class);
    }

    public function loans(): HasMany
    {
        return $this->hasMany(Loan::class);
    }

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }

    public function scopeAvailable(Builder $query): Builder
    {
        return $query->whereColumn('copies_available', '>', 0);
    }

    public function isAvailable(): bool
    {
        return $this->copies_available > 0;
    }

}
