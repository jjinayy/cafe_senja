<?php

namespace App\Http\Controllers\Manajer;

use App\Http\Controllers\Controller;
use App\Models\BahanUtama;
use App\Models\StokMasuk;
use App\Services\StokService;
use Illuminate\Http\Request;

class StokMasukController extends Controller
{
    public function index()
    {
        return view('manajer.stok.index', [
            'bahan' => BahanUtama::orderBy('nama')->get(),
            'riwayat' => StokMasuk::with('bahanUtama', 'manajer')->latest()->limit(50)->get(),
        ]);
    }

    public function store(Request $request, StokService $stok)
    {
        $data = $request->validate([
            'tanggal' => ['required', 'date'],
            'bahan_utama_id' => ['required', 'integer', 'exists:bahan_utama,id'],
            'jumlah' => ['required', 'numeric', 'gt:0'],
        ]);

        $stok->catatMasuk($data['tanggal'], (int) $data['bahan_utama_id'], (float) $data['jumlah'], $request->user());

        return back()->with('sukses', 'Stok masuk dicatat.');
    }
}