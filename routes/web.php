<?php

use App\Http\Controllers\CustomerController;
use Illuminate\Support\Facades\Route;

Route::get('/', [CustomerController::class, 'index'])->name('home');
Route::get('customer/trash', [CustomerController::class, 'trash'])->name('customer.trash');
Route::get('customer/restore/{id}', [CustomerController::class, 'restore'])->name('customer.restore');
Route::delete('customer/force-delete/{id}', [CustomerController::class, 'forceDelete'])->name('customer.force-delete');
Route::resource('customer', CustomerController::class);
