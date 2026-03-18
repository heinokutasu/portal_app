<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\AbsentReasonController;

// 1. PUBLIC ROUTES
Route::get('/', function () {
    return view('welcome');
});

// 2. GUEST ONLY ROUTES (Login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
});

// 3. AUTHENTICATED ROUTES (Any logged-in user)
Route::middleware('auth')->group(function () {

    // Logout
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    // Standard User Dashboard
    Route::get('/portal', [DashboardController::class, 'index'])->name('dashboard');
    
    // Attendance Module
    Route::get('/attendance', [AttendanceController::class, 'index'])->name('attendance.index');
    Route::post('/upload', [AttendanceController::class, 'upload'])->name('attendance.upload');
    Route::get('/report/{uploadHistory}', [AttendanceController::class, 'show'])->name('attendance.show');
    Route::delete('/upload/{uploadHistory}', [AttendanceController::class, 'destroy'])->name('attendance.destroy');
    Route::post('/absent-reason', [AbsentReasonController::class, 'store'])->name('absent-reason.store');
    Route::put('absent-reason/{absentReason}', [AbsentReasonController::class, 'update'])->name('absent-reason.update');
    Route::get('/upload/confirm',  [AttendanceController::class, 'confirmView'])->name('attendance.confirmView');
    Route::post('/upload/confirm', [AttendanceController::class, 'confirmUpload'])->name('attendance.confirmUpload');
    Route::get('attendance/{uploadHistory}/print/{employee}', [AttendanceController::class, 'printEmployee'])->name('attendance.print');

    // 4. DYNAMIC MODULE-PROTECTED ROUTES
    // We remove 'role:admin' and use our new 'module.access' middleware
    Route::middleware(['auth', 'module.access'])->group(function () {

        // These routes will now be accessible to ANY role,
        // PROVIDED you checked the box for them in the Permission Matrix.

        Route::get('/admin/dashboard', [AdminController::class, 'stats']);
        Route::get('/admin/stats', [AdminController::class, 'stats']);
        Route::get('/admin/users', [AdminController::class, 'manageUsers']);
        Route::post('/admin/users', [AdminController::class, 'storeUser']);
        Route::put('/admin/users/{id}', [AdminController::class, 'updateUser']);

        // New Edit Routes
        Route::get('/admin/modules/{id}/edit', [AdminController::class, 'editModule']);
        Route::put('/admin/modules/{id}', [AdminController::class, 'updateModule']);
        Route::delete('/admin/modules/{id}', [AdminController::class, 'deleteModule']);

        Route::post('/admin/users/{id}/toggle', [AdminController::class, 'toggleUserStatus']);

        Route::get('/admin/reports', function () {
            return 'This is reports page, visible to anyone with the Module assigned.';
        });

        // Post creation can also be a module now!
        Route::get('/post/create', [PostController::class, 'create']);

        Route::get('/news', function () {
            return 'This is the news page, visible to anyone with the Module assigned.';
        });

        Route::get('/reports', function () {
            return 'This is the reports page, visible to anyone with the Module assigned.';
        });

        Route::get('/finance', function () {
            return 'This is the finance page, visible to anyone with the Module assigned.';
        });
    });

    // 5. CRITICAL SYSTEM SETTINGS (Still keep these Admin-Only)
    // You don't want a Moderator accidentally giving themselves Admin rights!
    Route::middleware(['auth', 'role:admin'])->group(function () {
        Route::get('/admin/permissions', [AdminController::class, 'managePermissions']);
        Route::post('/admin/modules', [AdminController::class, 'storeModule']);
        Route::post('/admin/permissions/sync', [AdminController::class, 'syncPermissions']);
        Route::post('/admin/roles', [AdminController::class, 'storeRole']);
    });
});
