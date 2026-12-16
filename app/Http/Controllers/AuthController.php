<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(Request $request): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route(Auth::user()->isAdmin() ? 'admin.dashboard' : 'dashboard');
        }

        if ($request->boolean('timeout')) {
            $request->session()->now(
                'info',
                'Sesi Anda berakhir karena tidak ada aktivitas. Silakan masuk kembali untuk melanjutkan.'
            );
        }

        // Kontak administrator diambil dari profil (Nama Lengkap & Nomor
        // Telepon/WhatsApp) dan ditampilkan pada panduan lupa password.
        $administrator = User::query()
            ->admin()
            ->where('is_active', true)
            ->orderByRaw("CASE WHEN telepon IS NULL OR telepon = '' THEN 1 ELSE 0 END")
            ->orderBy('id')
            ->first();

        $kontakAdmin = $administrator ? [
            'nama' => trim((string) $administrator->name),
            'telepon' => $administrator->telepon,
            'whatsapp_url' => $administrator->whatsappUrl(
                'Halo Administrator ARTEGA, saya lupa password akun ARTEGA. Mohon bantuan untuk proses reset password. Terima kasih.'
            ),
            'whatsapp_number' => $administrator->whatsappNumber(),
        ] : null;

        return view('auth.login', compact('kontakAdmin'));
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'username' => ['required', 'string', 'max:40'],
            'password' => ['required', 'string'],
        ]);

        $credentials['username'] = Str::lower(trim($credentials['username']));
        $remember = $request->boolean('remember');

        // Batasi percobaan per username + IP. Pembatasan per IP saja bisa
        // mengunci seluruh pegawai yang berbagi satu IP kantor.
        $throttleKey = 'login:'.$credentials['username'].'|'.$request->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $detik = RateLimiter::availableIn($throttleKey);

            return back()
                ->withInput($request->only('username', 'remember'))
                ->withErrors([
                    'username' => 'Terlalu banyak percobaan masuk untuk akun ini. Coba lagi dalam '.$detik.' detik.',
                ]);
        }

        if (! Auth::attempt($credentials + ['is_active' => 1], $remember)) {
            RateLimiter::hit($throttleKey, 60);

            return back()
                ->withInput($request->only('username', 'remember'))
                ->withErrors(['username' => 'Username atau password salah, atau akun sedang tidak aktif.']);
        }

        RateLimiter::clear($throttleKey);
        $request->session()->regenerate();

        $user = Auth::user();

        return redirect()
            ->intended(route($user->isAdmin() ? 'admin.dashboard' : 'dashboard'))
            ->with('success', 'Selamat datang kembali, '.$user->name.'!');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda telah keluar dari sistem.');
    }
}
