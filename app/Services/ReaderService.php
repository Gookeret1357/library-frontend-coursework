<?php

declare(strict_types=1);

namespace App\Services;

use App\Data\ReaderData;
use App\Models\Reader;
use Illuminate\Database\Eloquent\Collection;

final class ReaderService
{
    public function getAll(): Collection
    {
        return Reader::with('user')->get();
    }

    public function getById(int $id): ?Reader
    {
        return Reader::with('user')->find($id);
    }

    public function create(ReaderData $data): Reader
    {
        return Reader::create($data->toArray())->load('user');
    }

    public function update(Reader $reader, ReaderData $data): Reader
    {
        $reader->update($data->toArray());
        return $reader->fresh(['user']);
    }

    public function delete(Reader $reader): bool
    {
        return $reader->delete();
    }
}
