<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Mail;
use App\Mail\TaskReminderMail;

// 1. Preview tampilan HTML langsung di browser
Route::get('/preview-email', function () {
    return new TaskReminderMail(
        userName: 'Akmal',
        taskTitle: 'Laporan Akhir PAW Semester 3',
        urgency: 'high', // coba ganti: high, medium, low
        deadline: '25 Desember 2026, 23:59 WIB',
        taskUrl: url('/'),
        description: 'Upload file PDF dan pastikan semua fitur reminder sudah terintegrasi.'
    );
});

// 2. Tes kirim asli ke Gmail
Route::get('/test-reminder-email', function () {
    Mail::to('mochamada88@gmail.com')->send(new TaskReminderMail(
        userName: 'Akmal',
        taskTitle: 'Laporan Akhir PAW Semester 3',
        urgency: 'high',
        deadline: '25 Desember 2026, 23:59 WIB',
        taskUrl: url('/'),
        description: 'Upload file PDF dan pastikan semua fitur reminder sudah terintegrasi.'
    ));

    return 'Email template F1-02 berhasil dikirim! Cek inbox Gmail.';
});
