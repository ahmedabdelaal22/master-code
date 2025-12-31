<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    Route::middleware('role:admin')->group(function () {
        Route::apiResource('vendors', \App\Http\Controllers\VendorController::class);
        Route::apiResource('categories', \App\Http\Controllers\ExpenseCategoryController::class);
    });

    Route::apiResource('expenses', \App\Http\Controllers\ExpenseController::class);
    Route::get('/reports/expenses', [\App\Http\Controllers\ReportController::class, 'expenses']);
});
