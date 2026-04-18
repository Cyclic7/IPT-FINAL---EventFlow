<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EventController;
use App\Http\Controllers\Admin\RegistrationController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ReportController;
use Illuminate\Support\Facades\Route;

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::get('/reports/download', [DashboardController::class, 'downloadReport'])->name('reports.download');

Route::resource('events', EventController::class);
Route::resource('users', UserController::class);
Route::patch('registrations/{registration}/confirm', [RegistrationController::class, 'confirm'])->name('registrations.confirm');
Route::patch('registrations/{registration}/cancel', [RegistrationController::class, 'cancel'])->name('registrations.cancel');
Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
