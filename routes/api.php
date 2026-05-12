<?php

use App\Http\Controllers\Api\Auth\LoginController;
use App\Http\Controllers\Api\CurrencyController;
use App\Http\Controllers\Api\QuotationController;
use Illuminate\Support\Facades\Route;

Route::post('auth/login', [LoginController::class, 'login'])->name('login');

Route::middleware('auth:sanctum')->group(function () {
    Route::get('currencies', CurrencyController::class)->name('currencies');
    Route::post('auth/logout', [LoginController::class, 'logout'])->name('auth.logout');
    Route::post('quotation', [QuotationController::class, 'quotation'])->name('quotation');
    Route::get('my-quotations', [QuotationController::class, 'myQuotations'])->name('my-quotations');

    // Lets assume these are the superadmin routes for future use
    Route::middleware('is_superadmin')->prefix('admin')->group(function () {
        Route::get('quotations', [QuotationController::class, 'list'])->name('admin.quotations.list');
    });
});
