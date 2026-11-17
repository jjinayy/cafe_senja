<?php

namespace App\Http\Controllers\Manajer;

use App\Http\Controllers\Controller;
use App\Http\Requests\SimpanResepRequest;
use App\Models\BahanUtama;
use App\Models\PilihanMenu;
use App\Services\MenuStatusService;
use Illuminate\Support\Facades\DB;

class ResepController extends Controller
{
        public function index()
    {
        return view('manajer.resep.index', [
            'daftar' => PilihanMenu::with('resep.bahanUtama')->orderBy('nama')->get(),
        ]);
    }

    public function edit(PilihanMenu $menu)
    {
        return view('manajer.resep.form', [
            'menu' => $menu->load('resep'),
            'bahan' => BahanUtama::orderBy('nama')->get(),
        ]);
    }

    public function update(SimpanResepRequest $request, PilihanMenu $menu, MenuStatusService $status)
    {
        DB::transaction(function () use ($request, $menu, $status) {
            // Resep diganti seluruhnya: hapus yang lama, simpan yang baru.
            $menu->resep()->delete();

            foreach ($request->validated('bahan') as $baris) {
                $menu->resep()->create([
                    'bahan_utama_id' => $baris['bahan_utama_id'],
                    'takaran' => $baris['takaran'],
                ]);
            }

            // Resep berubah, jadi status Tersedia/Habis menu dihitung ulang.
            $status->segarkan();
        });

             return redirect()->route('manajer.resep.index')->with('sukses', 'Resep disimpan.');
    }
}