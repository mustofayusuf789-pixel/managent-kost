<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\RoomApiController; // Pastikan namespace folder Api-nya bener

Route::get('/rooms', [RoomApiController::class, 'index']);
Route::post('/rooms', [RoomApiController::class, 'store']);