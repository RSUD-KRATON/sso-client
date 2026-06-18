<?php

namespace RsudKraton\SsoClient\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;

class SsoClientController extends Controller
{
    /**
     * Redirect pengguna ke halaman login SSO Pusat
     */
    public function login()
    {
        // Jika sudah login di aplikasi klien, lewati proses SSO dan langsung ke halaman tujuan
        if (Auth::check()) {
            return redirect(config('sso-client.redirect_after_login'));
        }

        $ssoUrl = config('sso-client.server_url') . '/login';
        $query = http_build_query([
            'client_id' => config('sso-client.client_id'),
            'callback' => config('sso-client.callback_url'),
        ]);

        return redirect($ssoUrl . '?' . $query);
    }

    /**
     * Redirect pengguna ke halaman ganti password SSO Pusat
     */
    public function changePassword()
    {
        if (!Auth::check()) {
            return redirect()->route('sso.login');
        }

        $ssoUrl = config('sso-client.server_url') . '/profile/change-password';
        $query = http_build_query([
            'client_id' => config('sso-client.client_id'),
            'callback' => config('sso-client.callback_url'),
        ]);

        return redirect($ssoUrl . '?' . $query);
    }

    /**
     * Tangani rute callback dari SSO Pusat
     */
    public function callback(Request $request)
    {
        $token = $request->query('token');

        if (!$token) {
            return redirect(config('sso-client.redirect_after_logout'))->withErrors(['sso' => 'Token tidak ditemukan dari server SSO.']);
        }

        try {
            // Decode JWT Token lokal (karena semua menggunakan kunci dan secret yang tersentralisasi/tidak divalidasi signaturnya di klien)
            $tokenParts = explode('.', $token);
            if (count($tokenParts) !== 3) {
                return redirect(config('sso-client.redirect_after_logout'))->withErrors(['sso' => 'Format token SSO tidak valid.']);
            }

            $payload = base64_decode(strtr($tokenParts[1], '-_', '+/'));
            $data = json_decode($payload, true);

            if (!$data || !isset($data['username'])) {
                return redirect(config('sso-client.redirect_after_logout'))->withErrors(['sso' => 'Payload token SSO tidak mengandung username.']);
            }

            // Karena menggunakan database tersentralisasi, cari user berdasarkan username
            // Kita gunakan model User bawaan Laravel yang dikonfigurasikan di app
            $userModelClass = config('auth.providers.users.model', \App\Models\User::class);
            $user = $userModelClass::where('username', $data['username'])->first();

            if (!$user) {
                return redirect(config('sso-client.redirect_after_logout'))->withErrors(['sso' => 'Akun tidak ditemukan di database aplikasi klien meskipun login SSO berhasil.']);
            }

            // Login manual di aplikasi klien
            Auth::login($user);

            return redirect(config('sso-client.redirect_after_login'));

        } catch (\Exception $e) {
            \Log::error('SSO Decoding Exception', ['message' => $e->getMessage()]);
            return redirect(config('sso-client.redirect_after_logout'))->withErrors(['sso' => 'Gagal memproses token SSO: ' . $e->getMessage()]);
        }
    }

    /**
     * Keluar dari aplikasi klien (Single Logout - SLO)
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        $ssoLogoutUrl = rtrim(config('sso-client.server_url'), '/') . '/sso/logout';
        $query = http_build_query([
            'callback' => config('sso-client.redirect_after_logout'),
        ]);

        return redirect($ssoLogoutUrl . '?' . $query);
    }
}
