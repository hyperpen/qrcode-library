<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\LogController;
use App\Http\Controllers\IoTApiController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Dashboard
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// Students
Route::resource('students', StudentController::class);
Route::get('/students/{student}/print', [StudentController::class, 'print'])->name('students.print');

// Logs
Route::get('/logs', [LogController::class, 'index'])->name('logs.index');
Route::post('/logs', [LogController::class, 'store'])->name('logs.store');
Route::delete('/logs/{log}', [LogController::class, 'destroy'])->name('logs.destroy');
Route::get('/logs/export', [LogController::class, 'export'])->name('logs.export');

// API Docs page
Route::get('/api-docs', fn() => view('api-docs.index'))->name('api.docs');
