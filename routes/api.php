<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ContactController;
use App\Http\Controllers\Api\MatterController;
use App\Http\Controllers\Api\TaskController;
use App\Http\Controllers\Api\CalendarController;
use App\Http\Controllers\Api\ActivityController;
use App\Http\Controllers\Api\BillController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\SettingController;

// Public routes
Route::post('/auth/login', [AuthController::class, 'login']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    // Auth routes
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::post('/auth/register', [AuthController::class, 'register']);
    Route::get('/auth/user', [AuthController::class, 'user']);
    Route::put('/auth/profile', [AuthController::class, 'updateProfile']);
    Route::put('/auth/password', [AuthController::class, 'changePassword']);

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index']);

    // Users
    Route::get('/users', [UserController::class, 'index']);
    Route::get('/users/{id}', [UserController::class, 'show']);

    // Settings (Admin only)
    Route::middleware('role:admin')->group(function () {
        Route::get('/settings', [SettingController::class, 'index']);
        Route::get('/settings/group/{group}', [SettingController::class, 'getByGroup']);
        Route::get('/settings/{key}', [SettingController::class, 'show']);
        Route::put('/settings/{key}', [SettingController::class, 'update']);
        Route::post('/settings/bulk', [SettingController::class, 'updateBulk']);
    });

    // Contacts
    Route::apiResource('contacts', ContactController::class);

    // Matters
    Route::apiResource('matters', MatterController::class);
    Route::get('/matters/{id}/timeline', [MatterController::class, 'timeline']);

    // Tasks
    Route::apiResource('tasks', TaskController::class);

    // Calendar
    Route::apiResource('calendar/events', CalendarController::class);
    Route::get('/calendar', [CalendarController::class, 'index']);

    // Activities
    Route::apiResource('activities', ActivityController::class);

    // Bills
    Route::apiResource('bills', BillController::class);
    Route::post('/bills/{id}/approve', [BillController::class, 'approve']);
    Route::post('/bills/{id}/send', [BillController::class, 'send']);
    Route::get('/bills/{id}/statement', [BillController::class, 'statement']);
});
