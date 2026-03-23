<?php

use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExceptionController;
use App\Http\Controllers\ImportController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\PaymentController;
use Illuminate\Support\Facades\Route;

Route::get('/',           [DashboardController::class, 'index'])->name('dashboard');
Route::get('/customers',  [CustomerController::class, 'index'])->name('customers.index');
Route::get('/invoices',   [InvoiceController::class, 'index'])->name('invoices.index');
Route::get('/payments',   [PaymentController::class, 'index'])->name('payments.index');
Route::get('/import',     [ImportController::class, 'index'])->name('import.index');
Route::post('/import',    [ImportController::class, 'store'])->name('import.store');
Route::post('/import/clear', [ImportController::class, 'clearData'])->name('import.clear');
Route::get('/exceptions', [ExceptionController::class, 'index'])->name('exceptions.index');
