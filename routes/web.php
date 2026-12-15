<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ChildController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserManagementController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ReportController;

/*
|--------------------------------------------------------------------------
| Phase 0: Landing Page (Leader Foundation)
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('welcome');
})->name('home');

/*
|--------------------------------------------------------------------------
| Module 1: User Auth & Child Profile (Nur Arissa - UC001-UC005)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Child Profile Management (UC004 & UC005)
    Route::get('/children', [ChildController::class, 'index'])->name('children.index');
    Route::get('/children/create', [ChildController::class, 'create'])->name('children.create');
    Route::post('/children', [ChildController::class, 'store'])->name('children.store');
    Route::get('/children/{child}/edit', [ChildController::class, 'edit'])->name('children.edit');
    Route::put('/children/{child}', [ChildController::class, 'update'])->name('children.update');
    Route::patch('/children/{child}/deactivate', [ChildController::class, 'deactivate'])->name('children.deactivate');
    Route::patch('/children/{child}/activate', [ChildController::class, 'activate'])->name('children.activate');
/*
|--------------------------------------------------------------------------
| Module 4: Reporting & Analytics (Muhammad Fairuz - UC010)
|--------------------------------------------------------------------------
| Routes to add: /reports, /reports/screenings, /reports/{child}/pdf
*/
Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
Route::get('/reports/screenings', [ReportController::class, 'screenings'])->name('reports.screenings');
Route::get('/reports/{child}/pdf', [ReportController::class, 'exportPdf'])->name('reports.pdf');

// ChildProgress (Developmental Milestones) CRUD
Route::post('/reports/progress', [ReportController::class, 'storeProgress'])->name('reports.progress.store');
Route::put('/reports/progress/{progress}', [ReportController::class, 'updateProgress'])->name('reports.progress.update');
Route::delete('/reports/progress/{progress}', [ReportController::class, 'destroyProgress'])->name('reports.progress.destroy');

    // NGO Administrator User Account Management
    Route::get('/users', [UserManagementController::class, 'index'])->name('users.index');
    Route::patch('/users/{user}/toggle-status', [UserManagementController::class, 'toggleStatus'])->name('users.toggleStatus');
});