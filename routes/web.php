<?php

use App\Http\Controllers\AttachmentController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepartementController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\DocumentReminderController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\PublisherController;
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
    Route::resource('/document-reminders', DocumentReminderController::class);
    Route::get('/attachments/{attachment}', [AttachmentController::class, 'show'])->name('attachments.show');
    Route::resource('/employees', EmployeeController::class);
    Route::resource('/publishers', PublisherController::class);
    Route::resource('/users', UserController::class);
});