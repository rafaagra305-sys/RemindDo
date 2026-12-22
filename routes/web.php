<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Mail;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/test-email', function () {
    Mail::raw('Halo! Ini email percobaan dari aplikasi RemindDo', function ($message) {
        $message->to('ozon1908@gmail.com')
                ->subject('Tes SMTP Gmail - F1-01');
    });

    return 'Email berhasil dikirim! Cek inbox atau folder spam.';
});
