<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BookController;
use App\Http\Controllers\Api\BorrowController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| All routes are prefixed with /api automatically.
| Authentication uses Laravel Sanctum token-based auth.
| Role-based access is enforced via the custom CheckRole middleware.
|
*/

// ──────────────────────────────────────────────
// Public Routes (no authentication required)
// ──────────────────────────────────────────────
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// ──────────────────────────────────────────────
// Authenticated Routes (any logged-in user)
// ──────────────────────────────────────────────
Route::middleware('auth:sanctum')->group(function () {
    // Auth
    Route::post('/logout', [AuthController::class, 'logout']);

    // Books — read access for all authenticated users
    Route::get('/books', [BookController::class, 'index']);

    // Borrowing — user's own borrow history
    Route::get('/my-borrows', [BorrowController::class, 'myBorrows']);

    // ──────────────────────────────────────────
    // Admin Only Routes
    // ──────────────────────────────────────────
    Route::middleware('role:admin')->group(function () {
        Route::post('/books', [BookController::class, 'store']);
        Route::put('/books/{id}', [BookController::class, 'update']);
        Route::delete('/books/{id}', [BookController::class, 'destroy']);

        Route::get('/admin/borrows', [BorrowController::class, 'allBorrows']);
    });

    // ──────────────────────────────────────────
    // Member Only Routes
    // ──────────────────────────────────────────
    Route::middleware('role:member')->group(function () {
        Route::post('/borrow/{bookId}', [BorrowController::class, 'borrow']);
        Route::post('/return/{borrowId}', [BorrowController::class, 'return']);
    });
});
