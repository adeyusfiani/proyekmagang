<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ApiController;

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Rute khusus untuk komunikasi dengan perangkat IoT
Route::post('/iot/pintu', [ApiController::class, 'handlePintu']);
Route::post('/iot/lampu', [ApiController::class, 'handleLampu']);
Route::post('/iot/suhu', [ApiController::class, 'handleSuhu']);
Route::get('/logs', [ApiController::class, 'getLogs']);