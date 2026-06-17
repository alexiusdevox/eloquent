<?php

use App\Http\Controllers\ComplianceController;
use App\Http\Controllers\NodeController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('nodes.index'));

Route::resource('nodes', NodeController::class);

Route::get('compliance', [ComplianceController::class, 'index'])->name('compliance');
