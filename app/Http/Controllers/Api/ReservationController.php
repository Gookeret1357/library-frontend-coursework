<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Data\ReservationData;
use App\Http\Controllers\Controller;
use App\Http\Resources\ReservationResource;
use App\Models\Reservation;
use App\Services\ReservationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

final class ReservationController extends Controller
{
    public function __construct(
        private ReservationService $reservationService
    ) {}

    public function index(): AnonymousResourceCollection
    {
        return ReservationResource::collection($this->reservationService->getAll());
    }

    public function store(ReservationData $data): ReservationResource
    {
        return new ReservationResource($this->reservationService->create($data));
    }

    public function show(Reservation $reservation): ReservationResource
    {
        return new ReservationResource($reservation->load(['user', 'book']));
    }

    public function update(Reservation $reservation, ReservationData $data): ReservationResource
    {
        return new ReservationResource($this->reservationService->update($reservation, $data));
    }

    public function destroy(Reservation $reservation): JsonResponse
    {
        $this->reservationService->delete($reservation);
        return response()->json(null, 204);
    }
}
