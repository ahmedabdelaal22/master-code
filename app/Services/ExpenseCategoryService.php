<?php

namespace App\Services;

use App\Models\ExpenseCategory;
use Illuminate\Database\Eloquent\Collection;

class ExpenseCategoryService
{
    public function getAll(): Collection
    {
        return ExpenseCategory::all();
    }

    public function create(array $data): ExpenseCategory
    {
        return ExpenseCategory::create($data);
    }

    public function update(ExpenseCategory $category, array $data): bool
    {
        return $category->update($data);
    }

    public function delete(ExpenseCategory $category): array
    {
        if ($category->expenses()->exists()) {
            return ['success' => false, 'message' => 'Cannot delete category with related expenses'];
        }

        $category->delete();
        return ['success' => true, 'message' => 'Category deleted successfully'];
    }
}
