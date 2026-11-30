<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthApiController;
use App\Http\Controllers\Api\ShipmentApiController;

// Public Auth API
Route::post('/register', [AuthApiController::class, 'register']);
Route::post('/login', [AuthApiController::class, 'login']);

// Protected API Routes
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthApiController::class, 'logout']);
    Route::get('/user', [AuthApiController::class, 'user']);

    // Shipments & Tracking
    Route::get('/shipments', [ShipmentApiController::class, 'index']);
    Route::post('/shipments', [ShipmentApiController::class, 'store']);
    Route::get('/shipments/{id}', [ShipmentApiController::class, 'show']);
    Route::put('/shipments/{id}', [ShipmentApiController::class, 'update']);
    Route::patch('/shipments/{id}', [ShipmentApiController::class, 'update']);
    Route::delete('/shipments/{id}', [ShipmentApiController::class, 'destroy']);

    Route::get('/shipments/{id}/tracking', [ShipmentApiController::class, 'getTracking']);
    Route::post('/shipments/{id}/tracking', [ShipmentApiController::class, 'postTracking']);

    Route::get('/shipments/{id}/exceptions', [ShipmentApiController::class, 'getExceptions']);
    Route::post('/shipments/{id}/exceptions', [ShipmentApiController::class, 'postExceptions']);
    Route::patch('/exceptions/{id}', [ShipmentApiController::class, 'patchException']);
    Route::delete('/exceptions/{id}', [ShipmentApiController::class, 'deleteException']);

    // Carriers & Locations
    Route::get('/carriers', [ShipmentApiController::class, 'getCarriers']);
    Route::post('/carriers', [ShipmentApiController::class, 'postCarriers']);

    Route::get('/locations', [ShipmentApiController::class, 'getLocations']);
    Route::post('/locations', [ShipmentApiController::class, 'postLocations']);
});
