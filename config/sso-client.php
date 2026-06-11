<?php

return [
    /*
    |--------------------------------------------------------------------------
    | SSO Server URL
    |--------------------------------------------------------------------------
    |
    | URL utama dari aplikasi SSO-SIMRS (contoh: http://sso-simrs.test)
    | Jangan diakhiri dengan garis miring (slash).
    |
    */
    'server_url' => env('SSO_SERVER_URL', 'http://sso-simrs.test'),

    /*
    |--------------------------------------------------------------------------
    | SSO Client ID
    |--------------------------------------------------------------------------
    |
    | ID Klien yang sudah didaftarkan di aplikasi SSO-SIMRS untuk 
    | aplikasi ini (contoh: e-pendaftaran, e-rekammedis).
    |
    */
    'client_id' => env('SSO_CLIENT_ID', 'client-app'),

    /*
    |--------------------------------------------------------------------------
    | SSO Callback URL
    |--------------------------------------------------------------------------
    |
    | Rute callback di aplikasi klien ini. Secara bawaan (default),
    | package ini mendaftarkan rute /sso/callback.
    |
    */
    'callback_url' => env('SSO_CALLBACK_URL', env('APP_URL') . '/sso/callback'),

    /*
    |--------------------------------------------------------------------------
    | Redirect After Login
    |--------------------------------------------------------------------------
    |
    | Rute yang dituju setelah proses login SSO berhasil.
    |
    */
    'redirect_after_login' => env('SSO_REDIRECT_URL', '/dashboard'),

    /*
    |--------------------------------------------------------------------------
    | Redirect After Logout
    |--------------------------------------------------------------------------
    |
    | Rute yang dituju setelah logout dari aplikasi.
    |
    */
    'redirect_after_logout' => env('SSO_LOGOUT_REDIRECT_URL', '/login'),
];
