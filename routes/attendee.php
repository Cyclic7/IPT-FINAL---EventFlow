<?php

use App\Http\Controllers\Attendee\DashboardController;
use App\Http\Controllers\Attendee\EventController;
use App\Http\Controllers\Attendee\RegistrationController;
use Illuminate\Support\Facades\Route;

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

Route::get('events', [EventController::class, 'index'])->name('events.index');
Route::get('events/{event}', [EventController::class, 'show'])->name('events.show');

Route::resource('registrations', RegistrationController::class)->only(['index', 'show', 'destroy']);
Route::post('registrations', [RegistrationController::class, 'store'])->name('registrations.store');
Route::get('registrations/{registration}/download', [RegistrationController::class, 'downloadPdf'])->name('registrations.download');
