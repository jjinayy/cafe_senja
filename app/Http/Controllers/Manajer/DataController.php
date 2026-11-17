<?php

namespace App\Http\Controllers\Manajer;

use App\Http\Controllers\Controller;
use App\Models\BahanUtama;
use App\Services\HargaBahanService;
use App\Services\ImporDataService;
use App\Support\Csv;
use Illuminate\Http\Request;

class DataController extends Controller
{
    public function index()
    {
        return view('manajer.data', ['bahan' => BahanUtama::orderBy('nama')->get()]);
    }

    public function impor(Request $request, ImporDataService $impor)
    {
        $request->validate([
            'bahan' => ['required', 'file', 'mimes:csv,txt'],
            'menu' => ['required', 'file', 'mimes:csv,txt'],
            'resep' => ['required', 'file', 'mimes:csv,txt'],
        ]);

        $hasil = $impor->impor(
            Csv::baca($request->file('bahan')->getRealPath()),
            Csv::baca($request->file('menu')->getRealPath()),
            Csv::baca($request->file('resep')->getRealPath()),
        );

        return back()->with('hasil_impor', $hasil);
    }

    public function sinkronHarga(HargaBahanService $harga)
    {
        $hasil = $harga->perbarui(); // ['sumber' => 'supplier'|'fallback', 'pesan' => '...']

        return back()->with('sukses', $hasil['pesan']);
    }
}