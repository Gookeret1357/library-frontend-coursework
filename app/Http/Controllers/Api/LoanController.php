<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Data\LoanData;
use App\Http\Controllers\Controller;
use App\Http\Resources\LoanResource;
use App\Models\Loan;
use App\Services\LoanService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

final class LoanController extends Controller
{
    public function __construct(
        private LoanService $loanService
    ) {}

    public function index(): AnonymousResourceCollection
    {
        return LoanResource::collection($this->loanService->getAll());
    }

    public function store(LoanData $data): LoanResource
    {
        return new LoanResource($this->loanService->create($data));
    }

    public function show(Loan $loan): LoanResource
    {
        return new LoanResource($loan->load(['user', 'book']));
    }

    public function update(Loan $loan, LoanData $data): LoanResource
    {
        return new LoanResource($this->loanService->update($loan, $data));
    }

    public function destroy(Loan $loan): JsonResponse
    {
        $this->loanService->delete($loan);
        return response()->json(null, 204);
    }
}
