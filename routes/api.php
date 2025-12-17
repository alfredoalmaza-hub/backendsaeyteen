<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\BatchController;
use App\Http\Controllers\Api\AspirantController;
use App\Http\Controllers\Api\PhaseController;
use App\Http\Controllers\Api\AttendanceController;
use App\Http\Controllers\Api\ReportController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\AuthController;

Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout']);


/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
| All routes here are protected by Sanctum SPA authentication
*/

Route::middleware('auth:sanctum')->group(function () {

    /*
    |----------------------------------------------------------------------
    | Auth / User
    |----------------------------------------------------------------------
    */
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    /*
    |----------------------------------------------------------------------
    | Dashboard
    |----------------------------------------------------------------------
    */
    Route::get('/dashboard', [DashboardController::class, 'index']);
    Route::get('/dashboard/analytics', [DashboardController::class, 'analytics']);

    /*
    |----------------------------------------------------------------------
    | Batches
    |----------------------------------------------------------------------
    */
    Route::get('/batches', [BatchController::class, 'index']);
    Route::get('/batches/active', [BatchController::class, 'active']);
    Route::get('/batches/{batch}', [BatchController::class, 'show']);

    Route::middleware('clear.dashboard.cache')->group(function () {
        Route::post('/batches', [BatchController::class, 'store']);
        Route::post('/batches/{batch}/activate', [BatchController::class, 'activate']);
        Route::post('/batches/{batch}/complete', [BatchController::class, 'complete']);
        Route::delete('/batches/{batch}', [BatchController::class, 'destroy']);
    });

    /*
    |----------------------------------------------------------------------
    | Aspirants
    |----------------------------------------------------------------------
    */
    Route::get('/aspirants', [AspirantController::class, 'index']);
    Route::get('/aspirants/{aspirant}', [AspirantController::class, 'show']);

    Route::middleware('clear.dashboard.cache')->group(function () {
        Route::post('/aspirants', [AspirantController::class, 'store']);
        Route::post('/aspirants/import-csv', [AspirantController::class, 'importCsv']);
        Route::post('/aspirants/handle-duplicate', [AspirantController::class, 'handleDuplicate']);
        Route::put('/aspirants/{aspirant}', [AspirantController::class, 'update']);
        Route::patch('/aspirants/{aspirant}/status', [AspirantController::class, 'updateStatus']);
        Route::delete('/aspirants/{aspirant}', [AspirantController::class, 'destroy']);
    });

    /*
    |----------------------------------------------------------------------
    | Zones & Chapels
    |----------------------------------------------------------------------
    */
    Route::get('/zones', [AspirantController::class, 'getZones']);
    Route::get('/chapels', [AspirantController::class, 'getChapels']);

    /*
    |----------------------------------------------------------------------
    | Phases
    |----------------------------------------------------------------------
    */
    Route::middleware('clear.dashboard.cache')->group(function () {
        Route::post('/phases/{phase}/activate', [PhaseController::class, 'activate']);
        Route::post('/phases/{phase}/complete', [PhaseController::class, 'complete']);
        Route::post('/phases/{phase}/reset-attendance', [PhaseController::class, 'resetAttendance']);
        Route::post('/phases/{phase}/reactivate', [PhaseController::class, 'reactivate']);
    });

    /*
    |----------------------------------------------------------------------
    | Attendance
    |----------------------------------------------------------------------
    */
    Route::get('/phases/{phase}/attendance', [AttendanceController::class, 'getPhaseAttendance']);

    Route::middleware('clear.dashboard.cache')->group(function () {
        Route::post('/attendance/mark', [AttendanceController::class, 'markAttendance']);
        Route::post('/attendance/bulk-mark', [AttendanceController::class, 'bulkMarkAttendance']);
        Route::post('/phases/{phase}/finish-installment', [AttendanceController::class, 'finishInstallment']);
    });

    /*
    |----------------------------------------------------------------------
    | Reports
    |----------------------------------------------------------------------
    */
    Route::get('/reports/batches', [ReportController::class, 'getBatches']);
    Route::get('/reports/batches/{batchId}/aspirants', [ReportController::class, 'getBatchAspirants']);
    Route::get('/reports/batches/{batch}/download', [ReportController::class, 'downloadBatchReport']);

    /*
    |----------------------------------------------------------------------
    | Profile
    |----------------------------------------------------------------------
    */
    Route::get('/profile', [ProfileController::class, 'show']);
    Route::put('/profile', [ProfileController::class, 'update']);
    Route::post('/profile/picture', [ProfileController::class, 'updateProfilePicture']);
    Route::put('/profile/password', [ProfileController::class, 'updatePassword']);
});
