<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BudgetController;
use App\Http\Controllers\Api\ExpenseController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\Admin\AdminDashboardController;
use App\Http\Controllers\Api\Admin\AdminExpenseController;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);

    Route::get('/profile', [ProfileController::class, 'show']);
    Route::put('/profile', [ProfileController::class, 'update']);

    Route::get('/expenses', [ExpenseController::class, 'index']);
    Route::post('/expenses', [ExpenseController::class, 'store']);
    Route::get('/expenses/{id}', [ExpenseController::class, 'show']);

    // Budget routes
    Route::get('/budget/current', [BudgetController::class, 'getCurrentBudget']);
    Route::get('/budget/history', [BudgetController::class, 'getHistory']);
    Route::post('/budget/advance', [BudgetController::class, 'advanceMonth']);

    Route::middleware('admin')->prefix('admin')->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index']);
        Route::get('/expenses', [AdminExpenseController::class, 'index']);
        Route::get('/expenses/{id}', [AdminExpenseController::class, 'show']);
        Route::post('/expenses/{id}/approve', [AdminExpenseController::class, 'approve']);
        Route::post('/expenses/{id}/reject', [AdminExpenseController::class, 'reject']);
    });
});
