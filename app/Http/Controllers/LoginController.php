<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function tampil()
    {
        return view('auth.login');
    }

    public function proses(Request $request)
    {
        $kredensial = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        // Hanya akun staf yang boleh login lewat web.
        $berhasil = Auth::attempt($kredensial + [
            fn ($query) => $query->whereIn('peran', ['kasir', 'manajer']),
        ]);

        if (! $berhasil) {
            return back()->withErrors(['username' => 'Username atau password salah.'])->onlyInput('username');
        }

        $request->session()->regenerate();

        return redirect()->intended(
            $request->user()->peran === 'manajer' ? '/manajer/bahan' : '/kasir/orderan'
        );
    }

    public function keluar(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}