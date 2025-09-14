<?php

use App\Http\Controllers\Admin\CicilanController;
use App\Http\Controllers\admin\DashboardController;
use App\Http\Controllers\Admin\MobilController;
use App\Http\Controllers\Admin\PaketController;
use App\Http\Controllers\Admin\PembelianController;
use App\Http\Controllers\Admin\PembeliController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::middleware('guest')->group(function() {
    Route::get('/auth/login', function () {
        return view('admin.pages.auth.login');
    })->name('admin.login');

    Route::post('/login', [AuthController::class, 'loginProcess'])->name('login.process');

    Route::get('/auth/forgot_password', function () {
        return view('admin.pages.auth.forgot_pass');
    })->name('admin.forgot_password');
    Route::post('/auth/forgot_password', [AuthController::class, 'forgotProcess'])->name('forgot.process');
    Route::get('/auth/forgot_password/success', [AuthController::class, 'forgotSuccess'])->name('forgot.success');

    Route::get('/auth/reset_password/{token}', [AuthController::class, 'reset'])->name('reset');
    Route::post('/auth/reset_password', [AuthController::class, 'resetProcess'])->name('reset.process');
});

Route::middleware('auth')->group(function() {
    Route::post('/auth/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/', [DashboardController::class, 'dashboard'])->name('admin.app');
    Route::prefix('/master/mobil')->group(function() {
        Route::get('/', [MobilController::class, 'index'])->name('admin.mobil');
        Route::get('/create', [MobilController::class, 'create'])->name('admin.mobil.create');
        Route::post('/', [MobilController::class, 'store'])->name('admin.mobil.store');
        Route::get('/{id}', [MobilController::class, 'show'])->name('admin.mobil.show');
        Route::get('/{id}/edit', [MobilController::class, 'edit'])->name('admin.mobil.edit');
        Route::post('/{id}', [MobilController::class, 'update'])->name('admin.mobil.update');
        Route::delete('/{id}', [MobilController::class, 'delete'])->name('admin.mobil.delete');
    });

    Route::prefix('/master/paket')->group(function() {
        Route::get('/', [PaketController::class, 'index'])->name('admin.paket');
        Route::get('/create', [PaketController::class, 'create'])->name('admin.paket.create');
        Route::post('/', [PaketController::class, 'store'])->name('admin.paket.store');
        Route::get('/{id}', [PaketController::class, 'show'])->name('admin.paket.show');
        Route::get('/{id}/edit', [PaketController::class, 'edit'])->name('admin.paket.edit');
        Route::post('/{id}', [PaketController::class, 'update'])->name('admin.paket.update');
        Route::delete('/{id}', [PaketController::class, 'delete'])->name('admin.paket.delete');
    });


    Route::prefix('/pelanggan/pembeli')->group(function() {
        Route::get('/', [PembeliController::class, 'index'])->name('admin.pembeli');
        Route::get('/create', [PembeliController::class, 'create'])->name('admin.pembeli.create');
        Route::post('/', [PembeliController::class, 'store'])->name('admin.pembeli.store');
        Route::get('/{id}', [PembeliController::class, 'show'])->name('admin.pembeli.show');
        Route::get('/{id}/edit', [PembeliController::class, 'edit'])->name('admin.pembeli.edit');
        Route::post('/{id}', [PembeliController::class, 'update'])->name('admin.pembeli.update');
        Route::delete('/{id}', [PembeliController::class, 'delete'])->name('admin.pembeli.delete');
    });

    Route::prefix('/pelanggan/cicilan')->group(function() {
        Route::get('/', [CicilanController::class, 'index'])->name('admin.cicilan');
        Route::post('/{trx}/{id}', [CicilanController::class, 'update'])->name('admin.cicilan.update');
    });

    Route::prefix('/order')->group(function() {
        Route::get('/', [PembelianController::class, 'index'])->name('admin.pembelian');
        Route::get('/admin/pembelian/cek-jatuh-tempo', [PembelianController::class, 'cekJatuhTempo'])->name('admin.pembelian.cekJatuhTempo');
        Route::get('/download', [PembelianController::class, 'download'])->name('admin.pembelian.download');
        Route::get('/create', [PembelianController::class, 'create'])->name('admin.pembelian.create');
        Route::post('/', [PembelianController::class, 'store'])->name('admin.pembelian.store');
        Route::get('/{id}', [PembelianController::class, 'show'])->name('admin.pembelian.show');
        Route::get('/{id}/edit', [PembelianController::class, 'edit'])->name('admin.pembelian.edit');
        Route::post('/{id}', [PembelianController::class, 'update'])->name('admin.pembelian.update');
        Route::delete('/{id}', [PembelianController::class, 'delete'])->name('admin.pembelian.delete');
    });
});
