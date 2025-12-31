<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use Illuminate\Http\Request;
use App\Services\ReportService;

class ReportController extends Controller
{
    public function __construct(protected ReportService $reportService)
    {
    }

    public function expenses(Request $request)
    {
        $report = $this->reportService->getMonthlyExpenses();
        return $this->successResponse($report);
    }
}
