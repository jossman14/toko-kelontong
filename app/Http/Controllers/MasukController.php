<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class MasukController extends Controller
{
    public function create(): View
    {
        return view('masuk');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate(['email' => 'required|string|email|max:255', 'password' => 'required|string|max:255']);

        // Per email+IP menahan tebakan ke satu akun, per IP menahan tebakan ke banyak akun.
        $batas = ['masuk:'.Str::lower($data['email']).'|'.$request->ip() => 5, 'masuk-ip:'.$request->ip() => 20];
        foreach ($batas as $kunci => $maks) {
            if (RateLimiter::tooManyAttempts($kunci, $maks)) {
                throw ValidationException::withMessages(['email' => 'Terlalu banyak percobaan. Coba lagi dalam '.RateLimiter::availableIn($kunci).' detik.']);
            }
        }
        if (! Auth::attempt($data)) {
            array_map(fn ($kunci) => RateLimiter::hit($kunci), array_keys($batas));
            throw ValidationException::withMessages(['email' => 'Email atau kata sandi salah.']);
        }
        RateLimiter::clear(array_key_first($batas));
        $request->session()->regenerate();

        return redirect()->intended('/');
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/masuk');
    }
}
