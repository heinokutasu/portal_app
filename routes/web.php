<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\AbsentReasonController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\VehicleController;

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

    // Calendar Event
    Route::post('/portal/events',         [DashboardController::class, 'storeEvent'])->name('events.store');
    Route::put('/portal/events/{event}',  [DashboardController::class, 'updateEvent'])->name('events.update');
    Route::delete('/portal/events/{event}', [DashboardController::class, 'destroyEvent'])->name('events.destroy');

    // 4. DYNAMIC MODULE-PROTECTED ROUTES
    // We remove 'role:admin' and use our new 'module.access' middleware
    Route::middleware('module.access')->group(function () {

    Route::get('/news', function () {
            return 'This is the news page, visible to anyone with the Module assigned.';
        });

        // These routes will now be accessible to ANY role,
        // PROVIDED you checked the box for them in the Permission Matrix.
        
        // Attendance Module
        Route::prefix('attendance')->name('attendance.')->group(function () {
            Route::get('/', [AttendanceController::class, 'index'])->name('index');
            Route::get('{uploadHistory}/print/{employee}', [AttendanceController::class, 'printEmployee'])->name('print');
            Route::get('{uploadHistory}', [AttendanceController::class, 'show'])->name('show');

            Route::prefix('upload')->name('upload.')->group(function () {
                Route::post('/', [AttendanceController::class, 'upload'])->name('store');
                Route::delete('{uploadHistory}', [AttendanceController::class, 'destroy'])->name('destroy');
                Route::get('confirm', [AttendanceController::class, 'confirmView'])->name('confirm');
                Route::post('confirm', [AttendanceController::class, 'confirmUpload'])->name('confirmed');
            });

            Route::prefix('absent-reason')->name('absent-reason.')->group(function () {
                Route::post('/', [AbsentReasonController::class, 'store'])->name('store');
                Route::put('{absentReason}', [AbsentReasonController::class, 'update'])->name('update');
            });
        });

            // Company Route
            Route::resource('companies', CompanyController::class);

            // Staff Route
            Route::resource('staff', StaffController::class);

            // Extra routes for soft delete management
            Route::patch('staff/{id}/restore',      [StaffController::class, 'restore'])->name('staff.restore');
            Route::delete('staff/{id}/force-delete',[StaffController::class, 'forceDelete'])->name('staff.force-delete');

            // Vehicle Route
            Route::resource('vehicles', VehicleController::class);

    });

    // 5. CRITICAL SYSTEM SETTINGS (Still keep these Admin-Only)
    // You don't want a Moderator accidentally giving themselves Admin rights!
    Route::middleware('role:admin')->group(function () {
        Route::get('/admin/dashboard', [AdminController::class, 'stats']);
        Route::get('/admin/users', [AdminController::class, 'manageUsers']);
        Route::post('/admin/users', [AdminController::class, 'storeUser']);
        Route::put('/admin/users/{id}', [AdminController::class, 'updateUser']);

        // New Edit Routes
        Route::get('/admin/modules/{id}/edit', [AdminController::class, 'editModule']);
        Route::put('/admin/modules/{id}', [AdminController::class, 'updateModule']);
        Route::delete('/admin/modules/{id}', [AdminController::class, 'deleteModule']);
        Route::post('/admin/users/{id}/toggle', [AdminController::class, 'toggleUserStatus']);

        Route::get('/admin/permissions', [AdminController::class, 'managePermissions']);
        Route::post('/admin/modules', [AdminController::class, 'storeModule']);
        Route::post('/admin/permissions/sync', [AdminController::class, 'syncPermissions']);
        Route::post('/admin/roles', [AdminController::class, 'storeRole']);
    });
});
