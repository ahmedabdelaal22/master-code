<?php

namespace App\Services;

use App\Models\Expense;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Collection;

class ReportService
{
    public function getMonthlyExpenses(): Collection
    {
        $driver = DB::getDriverName();
        $dateFormat = $driver === 'sqlite' ? 'strftime("%Y-%m", date)' : 'DATE_FORMAT(date, "%Y-%m")';

        return Expense::selectRaw("$dateFormat as month, category_id, SUM(amount) as total")
            ->groupBy('month', 'category_id')
            ->with('category:id,name')
            ->get()
            ->map(function ($item) {
                return [
                    'month' => $item->month,
                    'category' => $item->category ? $item->category->name : 'N/A',
                    'total' => (float) $item->total,
                ];
            });
    }
}
