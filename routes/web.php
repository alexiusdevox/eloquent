<?php

use App\Http\Controllers\ComplianceController;
use App\Http\Controllers\NodeController;
use App\Http\Controllers\ScheduleController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'landing')->name('home');

Route::resource('nodes', NodeController::class);

Route::get('compliance', [ComplianceController::class, 'index'])->name('compliance');

Route::get('when', [ScheduleController::class, 'index'])->name('schedule.when');
