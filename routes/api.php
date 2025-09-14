<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DashboardController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::post('/forgot-password', [AuthController::class, 'forgot']);
Route::post('/resend-otp', [AuthController::class, 'otp']);
Route::post('/check-otp', [AuthController::class, 'otp']);
Route::post('/reset-password', [AuthController::class, 'reset']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);
Route::post('/register/verification', [AuthController::class, 'verification']);

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');
Route::get('/me', [AuthController::class, 'user'])->middleware('auth:sanctum');

Route::middleware('auth:sanctum')->group(function () {

    Route::get('/mobil', [DashboardController::class, 'mobil']);
    Route::get('/mobil/{kode}', [DashboardController::class, 'mobilShow']);
    Route::get('/paket', [DashboardController::class, 'paket']);
    Route::get('/paket/{kode}', [DashboardController::class, 'paketShow']);
    Route::get('/order', [DashboardController::class, 'order']);
    Route::get('/order/{id}', [DashboardController::class, 'showOrder']);
    Route::post('/new-order', [DashboardController::class, 'newOrder']);
    Route::get('/cicilan', [DashboardController::class, 'cicilan']);
    Route::post('/update-cicilan/{trx}/{id}', [DashboardController::class, 'updateCicilan']);
});