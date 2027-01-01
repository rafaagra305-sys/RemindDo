<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\NotificationSettingController;
use Illuminate\Support\Facades\Artisan;

Route::get('/cron/reminders/{token}', function ($token) {
    if ($token !== env('CRON_SECRET', 'reminddo-rahasia-123')) {
        abort(403);
    }
    Artisan::call('reminders:send');
    return response()->json(['status' => 'ok']);
});
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::resource('tasks', TaskController::class)->except(['show']);
    Route::patch('/tasks/{task}/toggle', [TaskController::class, 'toggle'])->name('tasks.toggle');
});

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::resource('tasks', TaskController::class)->except(['show']);
    Route::patch('/tasks/{task}/toggle', [TaskController::class, 'toggle'])->name('tasks.toggle');

    Route::patch('/tasks/{task}/status', [TaskController::class, 'updateStatus'])->name('tasks.status');

    Route::get('/settings/notifications', [NotificationSettingController::class, 'edit'])->name('settings.notifications.edit');
    Route::patch('/settings/notifications', [NotificationSettingController::class, 'update'])->name('settings.notifications.update');

    Route::get('/tasks/{task}/attachment/download', [TaskController::class, 'downloadAttachment'])->name('tasks.attachment.download');
    Route::delete('/tasks/{task}/attachment', [TaskController::class, 'destroyAttachment'])->name('tasks.attachment.destroy');
});
