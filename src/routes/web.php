<?php

use Illuminate\Support\Facades\Route;
use RsudKraton\SsoClient\Controllers\SsoClientController;

Route::middleware('web')->group(function () {
    Route::get('/sso/login', [SsoClientController::class, 'login'])->name('sso.login');
    Route::get('/sso/callback', [SsoClientController::class, 'callback'])->name('sso.callback');
    Route::get('/sso/logout', [SsoClientController::class, 'logout'])->name('sso.logout');
    Route::get('/sso/change-password', [SsoClientController::class, 'changePassword'])->name('sso.change-password');
});
