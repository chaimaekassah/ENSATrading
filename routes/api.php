<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ActifController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\Signal_socialController;
use App\Http\Controllers\Moyen_paiementController;
use App\Http\Controllers\Actif_orderController;
use App\Http\Controllers\Actif_order_paiementController;

// Routes User
Route::prefix('user')->group(function () {
    Route::post('/register', [UserController::class, 'register']);
    Route::post('/login', [UserController::class, 'loginUser']);
});

// Routes Actif
Route::prefix('actif')->group(function () {
    Route::get('/', [ActifController::class, 'index']); // GET au lieu de POST
    Route::get('/{id}', [ActifController::class, 'show']);
    Route::post('/', [ActifController::class, 'store']);
    Route::put('/{id}', [ActifController::class, 'update']);
    Route::delete('/{id}', [ActifController::class, 'destroy']);
});

// Routes Order
Route::prefix('order')->group(function () {
    Route::get('/', [OrderController::class, 'index']);
    Route::get('/{id}', [OrderController::class, 'show']);
    Route::post('/', [OrderController::class, 'store']);
    Route::put('/{id}', [OrderController::class, 'update']);
    Route::delete('/{id}', [OrderController::class, 'destroy']);
});

// Routes Transaction
Route::prefix('transaction')->group(function () {
    Route::get('/', [TransactionController::class, 'index']);
    Route::get('/{id}', [TransactionController::class, 'show']);
    Route::post('/', [TransactionController::class, 'store']);
    Route::put('/{id}', [TransactionController::class, 'update']);
    Route::delete('/{id}', [TransactionController::class, 'destroy']);
});

// Routes Notification
Route::prefix('notification')->group(function () {
    Route::get('/', [NotificationController::class, 'index']);
    Route::get('/{id}', [NotificationController::class, 'show']);
    Route::post('/', [NotificationController::class, 'store']);
    Route::put('/{id}', [NotificationController::class, 'update']);
    Route::delete('/{id}', [NotificationController::class, 'destroy']);
});

// Routes Signal Social
Route::prefix('signal_social')->group(function () {
    Route::get('/', [Signal_socialController::class, 'index']);
    Route::get('/{id}', [Signal_socialController::class, 'show']);
    Route::post('/', [Signal_socialController::class, 'store']);
    Route::put('/{id}', [Signal_socialController::class, 'update']);
    Route::delete('/{id}', [Signal_socialController::class, 'destroy']);
});

// Routes Moyen Paiement
Route::prefix('moyen_paiement')->group(function () {
    Route::get('/', [Moyen_paiementController::class, 'index']);
    Route::get('/{id}', [Moyen_paiementController::class, 'show']);
    Route::post('/', [Moyen_paiementController::class, 'store']);
    Route::put('/{id}', [Moyen_paiementController::class, 'update']);
    Route::delete('/{id}', [Moyen_paiementController::class, 'destroy']);
});

// Routes Actif Order
Route::prefix('actif_order')->group(function () {
    Route::get('/', [Actif_orderController::class, 'index']);
    Route::get('/{id}', [Actif_orderController::class, 'show']);
    Route::post('/', [Actif_orderController::class, 'store']);
    Route::put('/{id}', [Actif_orderController::class, 'update']);
    Route::delete('/{id}', [Actif_orderController::class, 'destroy']);
});

// Routes Actif Order Paiement
Route::prefix('actif_order_paiement')->group(function () {
    Route::get('/', [Actif_order_paiementController::class, 'show']);
    Route::get('/{id}', [Actif_order_paiementController::class, 'show']);
    Route::post('/', [Actif_order_paiementController::class, 'store']);
    Route::put('/{id}', [Actif_order_paiementController::class, 'update']);
    Route::delete('/{id}', [Actif_order_paiementController::class, 'destroy']);
});
















/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/


