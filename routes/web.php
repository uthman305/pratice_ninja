<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NinjaController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/ninjas', [NinjaController::class, 'index']);
Route::get('/ninjas/create', [NinjaController::class, 'create']);
Route::post('/ninjas', [NinjaController::class, 'store']);
Route::get('/ninjas/{id}', [NinjaController::class, 'show']);
Route::get('/ninjas/{id}/edit', [NinjaController::class, 'edit']);
Route::put('/ninjas/{id}', [NinjaController::class, 'update']);
Route::delete('/ninjas/{id}', [NinjaController::class, 'destroy']);
