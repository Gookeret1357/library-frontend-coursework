<?php

declare(strict_types=1);

namespace App\Services;

use App\Data\ReservationData;
use App\Models\Reservation;
use Illuminate\Database\Eloquent\Collection;

final class ReservationService
{
    public function getAll(): Collection
    {
        return Reservation::with(['user', 'book'])->get();
    }

    public function getById(int $id): ?Reservation
    {
        return Reservation::with(['user', 'book'])->find($id);
    }

    public function create(ReservationData $data): Reservation
    {
        return Reservation::create($data->toArray())->load(['user', 'book']);
    }

    public function update(Reservation $reservation, ReservationData $data): Reservation
    {
        $reservation->update($data->toArray());
        return $reservation->fresh(['user', 'book']);
    }

    public function delete(Reservation $reservation): bool
    {
        return $reservation->delete();
    }
}
