<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PasswordController extends Controller
{
    public function form()
    {
        return view('auth.ganti-password');
    }

    public function simpan(Request $request)
    {
        $data = $request->validate([
            'password_lama' => ['required', 'current_password'],
            'password_baru' => ['required', 'string', 'min:8', 'different:password_lama'],
        ]);

        $request->user()->forceFill([
            'password' => $data['password_baru'],
            'wajib_ganti_password' => false,
        ])->save();

        $tujuan = $request->user()->peran === 'manajer' ? '/manajer/bahan' : '/kasir/orderan';

        return redirect($tujuan)->with('sukses', 'Password diganti.');
    }
}