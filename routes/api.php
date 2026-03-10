<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\IoTApiController;

/*
|--------------------------------------------------------------------------
| API Routes - For ESP32-CAM IoT Integration
|--------------------------------------------------------------------------
*/

Route::get('/status', [IoTApiController::class, 'status']);
Route::post('/scan', [IoTApiController::class, 'scan']);
Route::get('/student/{student_id}', [IoTApiController::class, 'student']);