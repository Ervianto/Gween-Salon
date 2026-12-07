<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SalonSettingController;

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    Route::middleware('role:owner')->group(function () {
        Route::get('/settings', [SalonSettingController::class, 'index'])
            ->name('settings.index');

        Route::put('/settings', [SalonSettingController::class, 'update'])
            ->name('settings.update');
    });

});