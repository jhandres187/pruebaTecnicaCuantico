<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

 
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

use App\Http\Controllers\ReservationController;

Route::post('/reservations', [ReservationController::class, 'store']);
Route::delete('/reservations/{reservation}', [ReservationController::class, 'cancel']);
Route::get('/customers/{customer}/reservations', [ReservationController::class, 'index']);
