<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\SupplyController;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

Route::resource('customers',    CustomerController::class);
Route::resource('services',     ServiceController::class);
Route::resource('employees',    EmployeeController::class);
Route::resource('transactions', TransactionController::class);
Route::resource('supplies',     SupplyController::class);
Route::resource('payments',     PaymentController::class)->only([
    'index', 'show', 'edit', 'update'
]);