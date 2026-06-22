<?php

declare(strict_types=1);

namespace App\Services;

use App\Data\BookData;
use App\Models\Book;
use Illuminate\Database\Eloquent\Collection;

final class BookService
{
    public function getAll(): Collection
    {
        return Book::with(['category', 'authors'])->get();
    }

    public function getAvailable(): Collection
    {
        return Book::with(['category', 'authors'])->available()->get();
    }

    public function getById(int $id): ?Book
    {
        return Book::with(['category', 'authors'])->find($id);
    }

    public function search(string $query): Collection
    {
        return Book::with(['category', 'authors'])
            ->where('title', 'like', "%{$query}%")
            ->orWhere('isbn', 'like', "%{$query}%")
            ->get();
    }

    public function create(BookData $data): Book
    {
        return Book::create($data->toArray())->load(['category', 'authors']);
    }

    public function update(Book $book, BookData $data): Book
    {
        $book->update($data->toArray());
        return $book->fresh(['category', 'authors']);
    }

    public function delete(Book $book): bool
    {
        return $book->delete();
    }
}
