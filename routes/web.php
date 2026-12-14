<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

Route::middleware(['guest', 'no-cache'])->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
});

Route::middleware(['auth', 'no-cache'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::prefix('anggota')->name('members.')->group(function () {
        Route::get('/', [MemberController::class, 'index'])->name('index');
        Route::post('/', [MemberController::class, 'store'])->name('store');
        Route::post('/periode', [MemberController::class, 'updatePeriod'])->name('period.update');
        Route::post('/periode/minggu-berjalan', [MemberController::class, 'resetToCurrentWeek'])->name('period.current');
        Route::post('/{student}/toggle-iuran', [MemberController::class, 'toggleDue'])->name('toggle-due');
        Route::post('/{student}/hapus', [MemberController::class, 'destroy'])->name('destroy');
        Route::delete('/{student}', [MemberController::class, 'destroy'])->name('destroy.delete');
    });

    Route::get('/pengeluaran', [ExpenseController::class, 'index'])->name('expenses.index');

    Route::prefix('transaksi')->name('transactions.')->group(function () {
        Route::post('/', [TransactionController::class, 'store'])->name('store');
        Route::post('/hapus-semua', [TransactionController::class, 'destroyAll'])->name('destroy-all');
        Route::post('/hapus-kas-umum', [TransactionController::class, 'destroyNonDues'])->name('destroy-non-dues');
        Route::delete('/{transaction}', [TransactionController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('riwayat')->name('history.')->group(function () {
        Route::get('/', [TransactionController::class, 'history'])->name('index');
        Route::get('/ekspor-kas', [TransactionController::class, 'exportTransactionsCsv'])->name('export-cash');
        Route::get('/ekspor-iuran', [TransactionController::class, 'exportDuesCsv'])->name('export-dues');
    });
});
