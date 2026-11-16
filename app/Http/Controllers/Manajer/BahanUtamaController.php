<?php

namespace App\Http\Controllers\Manajer;

use App\Http\Controllers\Controller;
use App\Http\Requests\SimpanBahanRequest;
use App\Models\BahanUtama;
use App\Models\PemakaianBahan;
use App\Models\StokMasuk;

class BahanUtamaController extends Controller
{
    public function index()
    {
        return view('manajer.bahan.index', ['daftar' => BahanUtama::orderBy('nama')->get()]);
    }

    public function create()
    {
        return view('manajer.bahan.form', ['bahan' => new BahanUtama()]);
    }

    public function store(SimpanBahanRequest $request)
    {
        // Stok awal 0 (default migration). Stok hanya bertambah lewat "stok masuk".
        BahanUtama::create($request->safe()->only(['nama', 'satuan', 'batas_minimum']));

        return redirect()->route('manajer.bahan.index')->with('sukses', 'Bahan ditambahkan.');
    }

    public function edit(BahanUtama $bahan)
    {
        return view('manajer.bahan.form', compact('bahan'));
    }

    public function update(SimpanBahanRequest $request, BahanUtama $bahan)
    {
        // Satuan dan stok tidak diubah di sini supaya resep dan riwayat tetap konsisten.
        $bahan->update($request->safe()->only(['nama', 'batas_minimum']));

        return redirect()->route('manajer.bahan.index')->with('sukses', 'Bahan diperbarui.');
    }

    public function destroy(BahanUtama $bahan)
    {
        $dipakai = $bahan->resep()->exists()
            || PemakaianBahan::where('bahan_utama_id', $bahan->id)->exists()
            || StokMasuk::where('bahan_utama_id', $bahan->id)->exists();

        if ($dipakai) {
            return back()->withErrors(['hapus' => "Bahan {$bahan->nama} sudah dipakai di resep atau riwayat, jadi tidak bisa dihapus."]);
        }

        $bahan->delete();

        return redirect()->route('manajer.bahan.index')->with('sukses', 'Bahan dihapus.');
    }
}