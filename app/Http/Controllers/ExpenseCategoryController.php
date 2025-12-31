<?php

namespace App\Http\Controllers;

use App\Models\ExpenseCategory;
use App\Http\Requests\StoreExpenseCategoryRequest;
use App\Http\Requests\UpdateExpenseCategoryRequest;
use App\Services\ExpenseCategoryService;

use App\Http\Resources\ExpenseCategoryResource;

class ExpenseCategoryController extends Controller
{
    public function __construct(protected ExpenseCategoryService $categoryService)
    {
    }

    public function index()
    {
        $categories = $this->categoryService->getAll();
        return $this->successResponse(ExpenseCategoryResource::collection($categories));
    }

    public function store(StoreExpenseCategoryRequest $request)
    {
        $category = $this->categoryService->create($request->validated());
        return $this->successResponse(new ExpenseCategoryResource($category), 'Category created successfully', 201);
    }

    public function show(ExpenseCategory $category)
    {
        return $this->successResponse(new ExpenseCategoryResource($category));
    }

    public function update(UpdateExpenseCategoryRequest $request, ExpenseCategory $category)
    {
        $this->categoryService->update($category, $request->validated());
        return $this->successResponse(new ExpenseCategoryResource($category), 'Category updated successfully');
    }

    public function destroy(ExpenseCategory $category)
    {
        $result = $this->categoryService->delete($category);

        if (!$result['success']) {
            return $this->errorResponse($result['message'], 422);
        }

        return $this->successResponse([], $result['message']);
    }
}
