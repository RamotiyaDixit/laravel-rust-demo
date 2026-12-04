<?php

use App\Http\Controllers\AnalysisController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AnalysisController::class, 'index'])->name('home');
Route::post('/analyze', [AnalysisController::class, 'analyze'])->name('analyze');
Route::post('/statistics', [AnalysisController::class, 'statistics'])->name('statistics');
