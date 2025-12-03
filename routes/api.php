<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\SessionController;
use App\Http\Controllers\Api\AttendanceController;
use App\Http\Controllers\Api\QrController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\ClassController;
use App\Http\Controllers\Api\EmailVerificationController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::post('/auth/register', [AuthController::class, 'register']);
Route::post('/auth/login', [AuthController::class, 'login']);

// Email verification routes (public)
Route::post('/email/verify/send', [EmailVerificationController::class, 'sendVerification']);
Route::get('/email/verify/{token}', [EmailVerificationController::class, 'verifyEmail']);
Route::post('/email/verify/resend', [EmailVerificationController::class, 'resendVerification']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    // Auth
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);

    // Sessions
    Route::get('/sessions', [SessionController::class, 'index']);
    Route::get('/sessions/{session}', [SessionController::class, 'show']);

    // Teacher & Admin can manage classes and sessions
    Route::middleware('check.role:admin,teacher')->group(function () {
        Route::apiResource('classes', ClassController::class);
        Route::post('/sessions', [SessionController::class, 'store']);
        Route::put('/sessions/{session}', [SessionController::class, 'update']);
        Route::put('/sessions/{session}/qr-settings', [SessionController::class, 'updateQrSettings']);
    });

    // Only Admin can delete
    Route::middleware('check.role:admin')->group(function () {
        Route::delete('/sessions/{session}', [SessionController::class, 'destroy']);
    });

    // Attendance
    Route::post('/attendance/submit', [AttendanceController::class, 'submit']);
    Route::get('/attendance/session/{session}', [AttendanceController::class, 'bySession'])
        ->middleware('check.role:admin,teacher');
    Route::get('/attendance/user/{user}', [AttendanceController::class, 'byUser']);

    // QR
    Route::post('/qr/validate', [QrController::class, 'validate']);

    // Users (Admin only)
    Route::middleware('check.role:admin')->group(function () {
        Route::apiResource('users', UserController::class);
    });
});
