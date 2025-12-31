<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Http\Requests\StoreExpenseRequest;
use App\Http\Requests\UpdateExpenseRequest;
use App\Services\ExpenseService;
use App\Http\Resources\ExpenseResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ExpenseController extends Controller
{
    public function __construct(protected ExpenseService $expenseService)
    {
    }

    public function index(Request $request)
    {
        // Filters handled by service
        $filters = $request->only(['date', 'vendor_id', 'category_id']);
        return ExpenseResource::collection($this->expenseService->getAll($request->user(), $filters));
    }

    public function store(StoreExpenseRequest $request)
    {
        $expense = $this->expenseService->create($request->validated(), $request->user()->id);
        return new ExpenseResource($expense);
    }

    public function show(Expense $expense)
    {
        Gate::authorize('view', $expense);
        return new ExpenseResource($expense->load(['category', 'vendor', 'user']));
    }

    public function update(UpdateExpenseRequest $request, Expense $expense)
    {
        Gate::authorize('update', $expense);

        $this->expenseService->update($expense, $request->validated());
        return new ExpenseResource($expense);
    }


    public function destroy(Expense $expense)
    {
        Gate::authorize('delete', $expense);
        $this->expenseService->delete($expense);
        return $this->successResponse([], 'Expense deleted successfully');
    }
}