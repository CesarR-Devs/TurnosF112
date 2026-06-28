<?php
declare(strict_types=1);

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\TwoFactorController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ShiftController;
use App\Http\Controllers\ResourceController;
use App\Http\Controllers\ColorController;
use App\Http\Controllers\ImportController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\BackupController;
use App\Http\Controllers\StaffController;
use Illuminate\Support\Facades\Route;

// Auth (unauthenticated)
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'authenticate'])->name('login.post');
});

// 2FA (authenticated but not 2FA-verified)
Route::middleware('auth')->group(function () {
    Route::get('/two-factor', [TwoFactorController::class, 'show'])->name('two-factor.show');
    Route::post('/two-factor', [TwoFactorController::class, 'verify'])->name('two-factor.verify');
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
});

// Admin + Operator + Developer routes (require 2FA)
Route::middleware(['auth','two-factor','role:admin,developer,operator'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/shifts/new', [ShiftController::class, 'create'])->name('shifts.new');
    Route::post('/shifts', [ShiftController::class, 'store'])->name('shifts.store');
    Route::get('/shifts/database', [ShiftController::class, 'index'])->name('shifts.database');
    Route::put('/shifts/{shift}', [ShiftController::class, 'update'])->name('shifts.update');
    Route::delete('/shifts/{shift}', [ShiftController::class, 'destroy'])->name('shifts.destroy');
    Route::get('/shifts/export', [ShiftController::class, 'export'])->name('shifts.export');
    Route::get('/settings/colors', [ColorController::class, 'index'])->name('colors.index');
    Route::patch('/settings/colors/{resource}', [ColorController::class, 'update'])->name('colors.update');
    Route::post('/settings/colors', [ColorController::class, 'store'])->name('colors.store');
    Route::delete('/settings/colors/{resource}', [ColorController::class, 'destroy'])->name('colors.destroy');
    Route::get('/api/resources', [ResourceController::class, 'index'])->name('resources.index');
});

// Admin + Developer only
Route::middleware(['auth','two-factor','role:admin,developer'])->group(function () {
    Route::get('/settings/import', [ImportController::class, 'index'])->name('import.index');
    Route::post('/settings/import', [ImportController::class, 'process'])->name('import.process');
    Route::get('/settings/import/template', [ImportController::class, 'template'])->name('import.template');
    Route::get('/settings/users', [UserController::class, 'index'])->name('users.index');
    Route::post('/settings/users', [UserController::class, 'store'])->name('users.store');
    Route::put('/settings/users/{user}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/settings/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
    Route::delete('/settings/users', [UserController::class, 'destroyAll'])->name('users.destroy-all');
    Route::post('/settings/reset/request', [UserController::class, 'resetRequest'])->name('reset.request');
    Route::post('/settings/reset/confirm', [UserController::class, 'resetConfirm'])->name('reset.confirm');
    Route::get('/settings/backup', [BackupController::class, 'index'])->name('backup.index');
    Route::post('/settings/backup', [BackupController::class, 'create'])->name('backup.create');
    Route::get('/settings/backup/{name}/download', [BackupController::class, 'download'])->name('backup.download');
    Route::post('/settings/backup/{name}/restore', [BackupController::class, 'restore'])->name('backup.restore');
    Route::delete('/settings/backup/{name}', [BackupController::class, 'destroy'])->name('backup.destroy');
});

// Staff only (Médico, DUE, TES)
Route::middleware(['auth','two-factor','role:doctor,due,tes'])->group(function () {
    Route::get('/staff/welcome', [StaffController::class, 'welcome'])->name('staff.welcome');
    Route::get('/staff/dashboard', [StaffController::class, 'dashboard'])->name('staff.dashboard');
});
