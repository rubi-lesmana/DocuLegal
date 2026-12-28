<?php

use App\Http\Controllers\AttachmentController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepartementController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\DocumentReminderController;
use App\Http\Controllers\EmailCcController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\PublisherController;
use App\Http\Controllers\ReminderController;
use App\Http\Controllers\RenewalController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('auth.login');
});

Route::middleware('auth', 'verified')->group(function () {
    Route::view('/change-password', 'auth.change-password')
        ->name('password.change');
    Route::resource('/dashboard', DashboardController::class);
    Route::resource('/departements', DepartementController::class);
    Route::resource('/documents', DocumentController::class);
    Route::resource('/document-notifications', DocumentReminderController::class);
    Route::resource('email-cc', EmailCcController::class);
    Route::get('/attachments/{attachment}', [AttachmentController::class, 'show'])->name('attachments.show');
    Route::resource('/employees', EmployeeController::class);
    Route::resource('/publishers', PublisherController::class);
    Route::get('/renewals', [RenewalController::class, 'index'])->name('renewals.index');
    Route::get('/renewals/list', [RenewalController::class, 'all'])->name('renewals.list');
    Route::post('/documents/{document}/renewals', [RenewalController::class, 'store'])->name('renewals.store');
    Route::get('/renewals/{renewal}', [RenewalController::class, 'show'])->name('renewals.show');
    Route::get('/renewals/{renewal}/complete', [RenewalController::class, 'completeForm'])->name('renewals.complete.create');
    Route::post('/renewals/{renewal}/complete', [RenewalController::class, 'complete'])->name('renewals.complete');
    Route::post('/renewals/{renewal}/cancel', [RenewalController::class, 'cancel'])->name('renewals.cancel');
    Route::resource('/reminders', ReminderController::class);
    Route::resource('/users', UserController::class);
});