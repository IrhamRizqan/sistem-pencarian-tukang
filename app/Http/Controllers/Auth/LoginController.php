<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function show(): View
    {
        return view('auth.login');
    }

    public function store(LoginRequest $request): RedirectResponse
    {
        $peran = $request->string('peran')->toString();
        $username = $request->string('username')->toString();
        $throttleKey = Str::lower($peran.'|'.$username).'|'.$request->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $detik = RateLimiter::availableIn($throttleKey);

            return back()
                ->withInput($request->only('peran', 'username'))
                ->withErrors([
                    'username' => "Terlalu banyak percobaan masuk. Coba lagi dalam {$detik} detik.",
                ]);
        }

        $berhasil = Auth::guard($peran)->attempt([
            'username' => $username,
            'password' => $request->string('password')->toString(),
        ]);

        if (! $berhasil) {
            RateLimiter::hit($throttleKey, 60);

            return back()
                ->withInput($request->only('peran', 'username'))
                ->withErrors([
                    'username' => 'Username/Password salah',
                ]);
        }

        RateLimiter::clear($throttleKey);
        $request->session()->regenerate();

        $tujuanDefault = $peran === 'tukang'
            ? route('tukang.dashboard')
            : route('beranda');

        return redirect()->intended($tujuanDefault)->with('sukses', 'Berhasil masuk.');
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('tukang')->logout();
        Auth::guard('konsumen')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('beranda')->with('sukses', 'Anda telah keluar.');
    }
}
