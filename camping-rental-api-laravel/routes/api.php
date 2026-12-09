<?php

use App\Http\Controllers\CustomerController;
use App\Http\Controllers\EquipmentController;
use App\Http\Controllers\RentalController;
use Illuminate\Support\Facades\Route;

Route::get('/equipment', [EquipmentController::class, 'index']);
Route::get('/equipment/{id}', [EquipmentController::class, 'show'])->whereNumber('id');
Route::post('/equipment', [EquipmentController::class, 'store']);

Route::get('/customers', [CustomerController::class, 'index']);
Route::get('/customers/{id}', [CustomerController::class, 'show'])->whereNumber('id');
Route::post('/customers', [CustomerController::class, 'store']);
Route::get('/customers/{id}/rentals', [CustomerController::class, 'rentals'])->whereNumber('id');

Route::get('/rentals', [RentalController::class, 'index']);
Route::get('/rentals/{id}', [RentalController::class, 'show'])->whereNumber('id');
Route::post('/rentals', [RentalController::class, 'store']);
Route::patch('/rentals/{id}/pickup', [RentalController::class, 'pickUp'])->whereNumber('id');
Route::patch('/rentals/{id}/return', [RentalController::class, 'return'])->whereNumber('id');
Route::patch('/rentals/{id}/cancel', [RentalController::class, 'cancel'])->whereNumber('id');
