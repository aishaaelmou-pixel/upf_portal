<?php

use App\Http\Controllers\Api\AbsenceApiController;
use App\Http\Controllers\Api\AuthApiController;
use App\Http\Controllers\Api\GradeApiController;
use App\Http\Controllers\Api\ModuleApiController;
use App\Http\Controllers\Api\ScheduleApiController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthApiController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthApiController::class, 'logout']);
    Route::get('/me', [AuthApiController::class, 'me']);
    Route::get('/notes', [GradeApiController::class, 'index']);
    Route::get('/emploi-du-temps', [ScheduleApiController::class, 'index']);
    Route::get('/absences', [AbsenceApiController::class, 'index']);
    Route::get('/modules', [ModuleApiController::class, 'index']);
    Route::get('/modules/{module}', [ModuleApiController::class, 'show']);
});
