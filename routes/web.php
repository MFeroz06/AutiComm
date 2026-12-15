<?php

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

/*
|--------------------------------------------------------------------------
| Module 4: Reporting & Analytics (Muhammad Fairuz - UC010)
|--------------------------------------------------------------------------
| Routes to add: /reports, /reports/screenings, /reports/{child}/pdf
*/

/*
|--------------------------------------------------------------------------
| Module 5: AAC Child Mode (Adam Asyraf - UC011-UC012)
|--------------------------------------------------------------------------
| Routes to add: /aac/child, /aac/customize
*/