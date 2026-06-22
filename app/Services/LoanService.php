<?php

declare(strict_types=1);

namespace App\Services;

use App\Data\LoanData;
use App\Models\Loan;
use Illuminate\Database\Eloquent\Collection;

final class LoanService
{
    public function getAll(): Collection
    {
        return Loan::with(['user', 'book'])->get();
    }

    public function getById(int $id): ?Loan
    {
        return Loan::with(['user', 'book'])->find($id);
    }

    public function create(LoanData $data): Loan
    {
        $loan = Loan::create($data->toArray());
        
        // Уменьшаем количество доступных копий
        $loan->book->decrement('copies_available');
        
        return $loan->load(['user', 'book']);
    }

    public function update(Loan $loan, LoanData $data): Loan
    {
        $loan->update($data->toArray());
        return $loan->fresh(['user', 'book']);
    }

    public function delete(Loan $loan): bool
    {
        // Возвращаем копию книги
        $loan->book->increment('copies_available');
        return $loan->delete();
    }
}
