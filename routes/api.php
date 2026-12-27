<?php

use App\Http\Controllers\TaskReminderController;
use Illuminate\Support\Facades\Route;

Route::prefix('tasks/{task}/reminder')->group(function () {
    Route::get('/', [TaskReminderController::class, 'show']);
    Route::post('/', [TaskReminderController::class, 'storeOrUpdate']);
    Route::delete('/', [TaskReminderController::class, 'destroy']);
});
