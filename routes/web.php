<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\VisitorController;
use App\Http\Controllers\UserManagementController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\ScanController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;

Route::middleware('guest')->group(function () {
    Route::get('/',          fn() => redirect('/login'));
    Route::get('/login',     [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login',    [AuthController::class, 'login']);
    Route::get('/register',  [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/about',     fn() => view('about'))->name('about');
    Route::get('/profile',   fn() => view('profile'))->name('profile');
    Route::post('/logout',   [AuthController::class, 'logout'])->name('logout');

    // Visitor Pass
    Route::middleware('permission:visitor_pass')->group(function () {
        Route::get('/visitor-pass',          [VisitorController::class, 'index'])->name('visitor.index');
        Route::get('/visitor-pass/create',   [VisitorController::class, 'create'])->name('visitor.form');
        Route::post('/visitor-pass',         [VisitorController::class, 'store'])->name('visitor.store');
        Route::get('/visitor-pass/{id}',     [VisitorController::class, 'show'])->name('visitor.show');
    });

    // Approve/Reject and Scanner
    Route::middleware('permission:approve_passes')->group(function () {
        Route::get('/admin/passes',          [VisitorController::class, 'admin'])->name('admin.passes');
        Route::post('/admin/approve/{id}',   [VisitorController::class, 'approve'])->name('admin.approve');
        Route::post('/admin/reject/{id}',    [VisitorController::class, 'reject'])->name('admin.reject');

        // Security Scanner
        Route::get('/security/scan',         [ScanController::class, 'index'])->name('security.scan');
        Route::post('/security/scan',        [ScanController::class, 'scan'])->name('security.scan.check');
    });

    // User Management
    Route::middleware('permission:user_management')->group(function () {
        Route::get('/admin/users',              [UserManagementController::class, 'index'])->name('admin.users');
        Route::post('/admin/users',             [UserManagementController::class, 'store'])->name('admin.users.store');
        Route::post('/admin/users/{id}/role',   [UserManagementController::class, 'updateRole'])->name('admin.users.role');
        Route::post('/admin/users/{id}/delete', [UserManagementController::class, 'destroy'])->name('admin.users.delete');
    });

    // Roles Management
    Route::middleware('permission:roles_management')->group(function () {
        Route::get('/admin/roles',              [RoleController::class, 'index'])->name('admin.roles');
        Route::post('/admin/roles',             [RoleController::class, 'store'])->name('admin.roles.store');
        Route::post('/admin/roles/{id}',        [RoleController::class, 'update'])->name('admin.roles.update');
        Route::post('/admin/roles/{id}/delete', [RoleController::class, 'destroy'])->name('admin.roles.delete');
    });
});
