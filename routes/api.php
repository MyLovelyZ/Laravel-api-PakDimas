<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\TransactionController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| All routes are prefixed with /api automatically via bootstrap/app.php.
|
*/

// ─── Public Routes ──────────────────────────────────────────────────────────
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login',    [AuthController::class, 'login']);

// ─── Protected Routes (requires Sanctum token) ──────────────────────────────
Route::middleware('auth:sanctum')->group(function () {

    // Auth
    Route::get('/user',    fn (Request $request) => $request->user());
    Route::get('/users',   [AuthController::class, 'index']);
    Route::post('/logout', [AuthController::class, 'logout']);

    // ── Books ────────────────────────────────────────────────────────────────
    Route::get('/books',          [BookController::class, 'index']);
    Route::post('/books',         [BookController::class, 'store']);
    Route::get('/books/{id}',     [BookController::class, 'show']);
    Route::put('/books/{id}',     [BookController::class, 'update']);
    Route::delete('/books/{id}',  [BookController::class, 'destroy']);

    // ── Categories ───────────────────────────────────────────────────────────
    Route::get('/categories',         [CategoryController::class, 'index']);
    Route::post('/categories',        [CategoryController::class, 'store']);
    Route::get('/categories/{id}',    [CategoryController::class, 'show']);
    Route::put('/categories/{id}',    [CategoryController::class, 'update']);
    Route::delete('/categories/{id}', [CategoryController::class, 'destroy']);

    // ── Transactions ─────────────────────────────────────────────────────────
    Route::get('/transactions',         [TransactionController::class, 'index']);
    Route::post('/transactions',        [TransactionController::class, 'store']);
    Route::get('/transactions/{id}',    [TransactionController::class, 'show']);
    Route::put('/transactions/{id}',    [TransactionController::class, 'update']);
    Route::delete('/transactions/{id}', [TransactionController::class, 'destroy']);
});
