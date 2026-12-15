<?php

use App\Http\Controllers\AacBoardController;
use App\Http\Controllers\AacButtonController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ChildController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserManagementController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ScreeningController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\EmergencyAlertController;

/*
|--------------------------------------------------------------------------
| Phase 0: Landing Page (Leader Foundation)
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }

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

<<<<<<< HEAD
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
=======
/*
|--------------------------------------------------------------------------
| Module 2: M-CHAT-R Screening (Ling Yu An - UC006-UC007)
|--------------------------------------------------------------------------
| Routes to add: /screening (4 pages x 5 questions), /screening/result
*/
Route::get('/screening', [ScreeningController::class, 'index'])->name('screening.index');
Route::post('/screening/start', [ScreeningController::class, 'start'])->name('screening.start');
Route::get('/screening/{screeningID}/page/{page}', [ScreeningController::class, 'showPage'])->name('screening.page');
Route::post('/screening/{screeningID}/page/{page}', [ScreeningController::class, 'storePage'])->name('screening.storePage');
Route::get('/screening/result/{screeningID}', [ScreeningController::class, 'result'])->name('screening.result');

// Admin-Only M-CHAT-R Question Bank CRUD
Route::get('/screening/questions', [ScreeningController::class, 'manageQuestions'])->name('screening.questions.index');
Route::post('/screening/questions', [ScreeningController::class, 'storeQuestion'])->name('screening.questions.store');
Route::put('/screening/questions/{questionID}', [ScreeningController::class, 'updateQuestion'])->name('screening.questions.update');
Route::delete('/screening/questions/{questionID}', [ScreeningController::class, 'destroyQuestion'])->name('screening.questions.destroy');


/*
|--------------------------------------------------------------------------
| Module 3: Notifications & Emergency Alerts (Ling Yu An - UC008-UC009)
|--------------------------------------------------------------------------
| Routes to add: /notifications, /alerts, /emergency-sos
*/
Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
Route::post('/notifications/{notificationID}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])->name('notifications.readAll');

Route::get('/alerts', [EmergencyAlertController::class, 'index'])->name('alerts.index');
Route::get('/emergency-sos', [EmergencyAlertController::class, 'sosPage'])->name('emergency.sosPage');
Route::post('/emergency-sos', [EmergencyAlertController::class, 'triggerSos'])->name('emergency.sos');
>>>>>>> yuan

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
    | Module 5: AAC Child Mode & Customisation (Adam Asyraf - UC011-UC012)
    |--------------------------------------------------------------------------
    */
    // UC011: Child Communication Mode
    Route::get('/aac/child', [AacBoardController::class, 'index'])->name('aac.child');
    Route::get('/aac/child/tiles', [AacBoardController::class, 'getTiles'])->name('aac.child.tiles');
    Route::post('/aac/child/tap', [AacBoardController::class, 'tapTile'])->name('aac.child.tap');

    // UC012: Customize Communication Buttons (Parent-Only)
    Route::get('/aac/customize', [AacButtonController::class, 'index'])->name('aac.customize');
    Route::post('/aac/buttons', [AacButtonController::class, 'store'])->name('aac.buttons.store');
    Route::put('/aac/buttons/{button}', [AacButtonController::class, 'update'])->name('aac.buttons.update');
    Route::delete('/aac/buttons/{button}', [AacButtonController::class, 'destroy'])->name('aac.buttons.destroy');

    // NGO Administrator User Account Management
    Route::get('/users', [UserManagementController::class, 'index'])->name('users.index');
    Route::patch('/users/{user}/toggle-status', [UserManagementController::class, 'toggleStatus'])->name('users.toggleStatus');
});