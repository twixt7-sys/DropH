<?php

use App\Http\Controllers\Api\V1\Admin\AdminAppointmentController;
use App\Http\Controllers\Api\V1\Admin\AdminDoctorController;
use App\Http\Controllers\Api\V1\Admin\AdminPatientController;
use App\Http\Controllers\Api\V1\Admin\AdminReportController;
use App\Http\Controllers\Api\V1\Admin\AdminScheduleController;
use App\Http\Controllers\Api\V1\AppointmentController;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\Doctor\DoctorAppointmentController;
use App\Http\Controllers\Api\V1\Doctor\DoctorScheduleController;
use App\Http\Controllers\Api\V1\DoctorDirectoryController;
use App\Http\Controllers\Api\V1\NotificationController;
use App\Http\Controllers\Api\V1\ProfileController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function (): void {
    Route::post('/auth/register', [AuthController::class, 'register']);
    Route::post('/auth/login', [AuthController::class, 'login']);
    Route::post('/auth/forgot-password', [AuthController::class, 'forgotPassword']);

    Route::get('/doctors', [DoctorDirectoryController::class, 'index']);
    Route::get('/doctors/schedules', [DoctorDirectoryController::class, 'schedules']);

    Route::middleware('auth:sanctum')->group(function (): void {
        Route::post('/auth/logout', [AuthController::class, 'logout']);
        Route::get('/auth/user', [AuthController::class, 'user']);

        Route::get('/appointments', [AppointmentController::class, 'index']);
        Route::post('/appointments/book', [AppointmentController::class, 'store']);
        Route::put('/appointments/{appointment}/reschedule', [AppointmentController::class, 'reschedule']);
        Route::delete('/appointments/{appointment}', [AppointmentController::class, 'destroy']);

        Route::get('/notifications', [NotificationController::class, 'index']);
        Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead']);
        Route::post('/notifications/{notification}/read', [NotificationController::class, 'markRead']);

        Route::put('/profile', [ProfileController::class, 'update']);
        Route::put('/profile/password', [ProfileController::class, 'updatePassword']);

        Route::middleware('role:doctor')->prefix('doctor')->group(function (): void {
            Route::get('/appointments', [DoctorAppointmentController::class, 'index']);
            Route::patch('/appointments/{appointment}/status', [DoctorAppointmentController::class, 'updateStatus']);
            Route::get('/schedules', [DoctorScheduleController::class, 'index']);
            Route::post('/schedules', [DoctorScheduleController::class, 'store']);
            Route::put('/schedules/{schedule}', [DoctorScheduleController::class, 'update']);
            Route::delete('/schedules/{schedule}', [DoctorScheduleController::class, 'destroy']);
        });

        Route::middleware('role:admin,staff')->prefix('admin')->group(function (): void {
            Route::get('/reports', [AdminReportController::class, 'index']);
            Route::get('/appointments', [AdminAppointmentController::class, 'index']);
            Route::get('/patients', [AdminPatientController::class, 'index']);
            Route::get('/doctors', [AdminDoctorController::class, 'index']);
            Route::post('/doctors', [AdminDoctorController::class, 'store']);
            Route::put('/doctors/{doctor}', [AdminDoctorController::class, 'update']);
            Route::delete('/doctors/{doctor}', [AdminDoctorController::class, 'destroy']);
            Route::post('/doctors/{doctor}/schedules', [AdminScheduleController::class, 'store']);
        });
    });
});
