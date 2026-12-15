<?php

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
| Routes to add: /login, /register, /logout, /dashboard, /children, /users
*/

/*
|--------------------------------------------------------------------------
| Module 2: M-CHAT-R Screening (Ling Yu An - UC006-UC007)
|--------------------------------------------------------------------------
| Routes to add: /screening (4 pages x 5 questions), /screening/result
*/

/*
|--------------------------------------------------------------------------
| Module 3: Notifications & Emergency Alerts (Ling Yu An - UC008-UC009)
|--------------------------------------------------------------------------
| Routes to add: /notifications, /alerts, /emergency-sos
*/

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

/*
|--------------------------------------------------------------------------
| Module 5: AAC Child Mode (Adam Asyraf - UC011-UC012)
|--------------------------------------------------------------------------
| Routes to add: /aac/child, /aac/customize
*/