<?php

use Illuminate\Support\Facades\Route;


use App\Http\Controllers\petController;

Route::get('/shelters', [petController::class, 'shelters']);
Route::get('/pets', [petController::class, 'Pets']);
Route::get('/adopters', [petController::class, 'adopters']);


