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
        $expenses = $this->expenseService->getAll($request->user(), $filters);
        return $this->successResponse(ExpenseResource::collection($expenses));
    }

    public function store(StoreExpenseRequest $request)
    {
        $expense = $this->expenseService->create($request->validated(), $request->user()->id);
        return $this->successResponse(new ExpenseResource($expense), 'Expense created successfully', 201);
    }

    public function show(Expense $expense)
    {
        Gate::authorize('view', $expense);
        return $this->successResponse(new ExpenseResource($expense->load(['category', 'vendor', 'user'])));
    }

    public function update(UpdateExpenseRequest $request, Expense $expense)
    {
        Gate::authorize('update', $expense);

        $this->expenseService->update($expense, $request->validated());
        return $this->successResponse(new ExpenseResource($expense), 'Expense updated successfully');
    }


    public function destroy(Expense $expense)
    {
        Gate::authorize('delete', $expense);
        $this->expenseService->delete($expense);
        return $this->successResponse([], 'Expense deleted successfully');
    }
}