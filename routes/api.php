<?php

use App\Http\Controllers\Api\TransactionController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Payment Service API Routes
|--------------------------------------------------------------------------
| Base URL: /api
|
| Flow:
|   cart-service (checkout)
|       ↓ POST /api/transactions
|   payment-service (buat transaksi, hitung kembalian/validasi)
|       ↓ return transaction_code, status
|   (kalau TRANSFER pending) → PATCH /api/transactions/{id}/confirm
*/

Route::prefix('transactions')->group(function () {

    // ── Spesifik dulu, sebelum /{id} ─────────────────────────────────────────
    Route::get('code/{code}', [TransactionController::class, 'showByCode']);

    // ── CRUD ──────────────────────────────────────────────────────────────────
    Route::post('/',   [TransactionController::class, 'store']);
    Route::get('/',    [TransactionController::class, 'index']);
    Route::get('{id}', [TransactionController::class, 'show']);

    // ── STATUS ACTIONS ───────────────────────────────────────────────────────
    Route::patch('{id}/confirm', [TransactionController::class, 'confirm']);
    Route::patch('{id}/cancel',  [TransactionController::class, 'cancel']);
});
