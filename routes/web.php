<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\BookmarkController;
use App\Http\Controllers\CalendarEventController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\ResourceController;
use App\Http\Controllers\StudyClassController;
use App\Http\Controllers\StudyNoteController;
use App\Http\Controllers\StudyTaskController;
use App\Http\Controllers\TeacherApplicationController;

Route::get('/', LandingController::class)->name('home');

Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:6,1')->name('login.store');
Route::get('/register', [AuthController::class, 'registerForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:6,1')->name('register.store');
Route::post('/newsletter', [NewsletterController::class, 'store'])->middleware('throttle:5,1')->name('newsletter.store');

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::put('/cuenta/password', [AccountController::class, 'updatePassword'])->name('account.password');
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::post('/clases', [StudyClassController::class, 'store'])->name('classes.store');
    Route::delete('/clases/{studyClass}', [StudyClassController::class, 'destroy'])->name('classes.destroy');
    Route::post('/clases/{studyClass}/reservar', [BookingController::class, 'store'])->name('classes.book');
    Route::post('/clases/{studyClass}/guardar', [BookmarkController::class, 'toggle'])->name('classes.bookmark');
    Route::delete('/reservas/{booking}', [BookingController::class, 'destroy'])->name('bookings.destroy');
    Route::post('/calendario', [CalendarEventController::class, 'store'])->name('calendar.store');
    Route::delete('/calendario/{event}', [CalendarEventController::class, 'destroy'])->name('calendar.destroy');
    Route::post('/tareas', [StudyTaskController::class, 'store'])->name('tasks.store');
    Route::put('/tareas/aplicar', [StudyTaskController::class, 'sync'])->name('tasks.sync');
    Route::patch('/tareas/{task}', [StudyTaskController::class, 'update'])->name('tasks.update');
    Route::delete('/tareas/{task}', [StudyTaskController::class, 'destroy'])->name('tasks.destroy');
    Route::put('/notas', [StudyNoteController::class, 'update'])->name('notes.update');
    Route::post('/docente/evidencias', [TeacherApplicationController::class, 'resubmit'])->middleware('role:teacher')->name('teacher-application.resubmit');
    Route::post('/recursos', [ResourceController::class, 'store'])->name('resources.store');
    Route::get('/recursos/{resource}/descargar', [ResourceController::class, 'download'])->name('resources.download');
});

Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('dashboard');
    Route::patch('/solicitudes-docentes/{application}', [AdminController::class, 'reviewTeacherApplication'])->name('teacher-applications.review');
    Route::get('/evidencias-docentes/{file}', [TeacherApplicationController::class, 'downloadEvidence'])->name('teacher-evidence.download');
    Route::patch('/users/{user}/role', [AdminController::class, 'updateRole'])->name('users.role');
    Route::patch('/users/{user}/verify', [AdminController::class, 'toggleTeacherVerification'])->name('users.verify');
    Route::delete('/users/{user}', [AdminController::class, 'destroyUser'])->name('users.destroy');
    Route::patch('/classes/{studyClass}/status', [AdminController::class, 'updateClassStatus'])->name('classes.status');
    Route::patch('/resources/{resource}/status', [AdminController::class, 'updateResourceStatus'])->name('resources.status');
    Route::delete('/resources/{resource}', [AdminController::class, 'destroyResource'])->name('resources.destroy');
    Route::delete('/newsletters/{subscription}', [AdminController::class, 'destroySubscription'])->name('newsletters.destroy');
});
