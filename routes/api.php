<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WalletController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\TransferController;
use App\Http\Controllers\HealthController;


Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// wallets details
Route::post('/wallets', [WalletController::class, 'store']);
Route::get('/wallets', [WalletController::class, 'index']);
Route::get('/wallets/{id}', [WalletController::class, 'show']);
Route::get('/wallets/{id}/balance', [WalletController::class, 'balance']);

// Transactions Route
Route::post('/wallets/{id}/deposit', [TransactionController::class, 'deposit']);
Route::post('/wallets/{id}/withdraw', [TransactionController::class, 'withdraw']);
Route::get('/wallets/{id}/transactions', [TransactionController::class, 'index']);


// Transfer Route
Route::post('/transfers',[TransferController::class,'store']);


Route::get('/health',[HealthController::class,'index']);
