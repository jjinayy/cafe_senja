<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class KasirPelangganController extends Controller
{
    public function index()
    {
        return view('kasir.pelanggan');
    }

    public function resetPassword(Request $request)
    {
        $data = $request->validate(['no_hp' => ['required', 'string']]);

        $pelanggan = User::where('peran', 'pelanggan')->where('no_hp', $data['no_hp'])->first();
        if (! $pelanggan) {
            return back()->withErrors(['no_hp' => 'Pelanggan dengan nomor ini tidak ditemukan.']);
        }

        $sementara = Str::upper(Str::random(8));

        $pelanggan->forceFill([
            'password' => $sementara,
            'wajib_ganti_password' => true,
        ])->save();
        $pelanggan->tokens()->delete(); // keluarkan dari semua perangkat

        return back()->with('password_sementara', $sementara);
    }
}