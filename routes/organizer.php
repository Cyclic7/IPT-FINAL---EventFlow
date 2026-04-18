<?php

use App\Http\Controllers\Organizer\DashboardController;
use App\Http\Controllers\Organizer\EventController;
use App\Http\Controllers\Organizer\RegistrationController;
use App\Http\Controllers\Organizer\ReportController;
use Illuminate\Support\Facades\Route;

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

Route::resource('events', EventController::class);
Route::get('events/{event}/registrations', [RegistrationController::class, 'index'])->name('events.registrations');
Route::match(['get', 'post'], 'events/{event}/check-in', [RegistrationController::class, 'checkIn'])->name('events.check-in');
Route::patch('registrations/{registration}/confirm', [RegistrationController::class, 'confirm'])->name('registrations.confirm');
Route::patch('registrations/{registration}/cancel', [RegistrationController::class, 'cancel'])->name('registrations.cancel');

Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
Route::get('reports/event/{event}', [ReportController::class, 'eventReport'])->name('reports.event');
