<?php

use App\Http\Controllers\PatternPartApiController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth'])->group(function () {
    Route::post('/projects/{project}/pattern/upload', [PatternPartApiController::class, 'upload'])->name('api.pattern.upload');
    Route::get('/projects/{project}/pattern/parts', [PatternPartApiController::class, 'index'])->name('api.pattern.parts.index');
    Route::post('/projects/{project}/pattern/parts/adjustments', [PatternPartApiController::class, 'saveAdjustments'])->name('api.pattern.parts.adjustments');
});
