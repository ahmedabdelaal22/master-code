<?php

namespace App\Services;

use App\Models\Expense;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;

class ExpenseService
{
    public function getAll(User $user, array $filters = []): Collection
    {
        $query = Expense::query();

        if ($user->role !== 'admin') {
            $query->where('created_by', $user->id);
        }

        if (!empty($filters['date'])) {
            $query->whereDate('date', $filters['date']);
        }

        if (!empty($filters['vendor_id'])) {
            $query->where('vendor_id', $filters['vendor_id']);
        }

        if (!empty($filters['category_id'])) {
            $query->where('category_id', $filters['category_id']);
        }

        return $query->with(['category', 'vendor', 'user'])->get();
    }

    public function create(array $data, int $userId): Expense
    {
        return Expense::create([
            ...$data,
            'created_by' => $userId,
        ]);
    }

    public function update(Expense $expense, array $data): bool
    {
        return $expense->update($data);
    }

    public function delete(Expense $expense): ?bool
    {
        return $expense->delete();
    }
}
