<?php

namespace App\Services;

use App\Exceptions\AturanBisnisException;
use App\Models\BahanUtama;
use App\Models\StokMasuk;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class StokService
{
    public function __construct(private MenuStatusService $menuStatus)
    {
    }

    public function catatMasuk(string $tanggal, int $bahanId, float $jumlah, User $manajer): StokMasuk
    {
        if ($jumlah <= 0) {
            throw new AturanBisnisException('Jumlah stok masuk harus lebih dari 0.');
        }

        return DB::transaction(function () use ($tanggal, $bahanId, $jumlah, $manajer) {
            $bahan = BahanUtama::whereKey($bahanId)->lockForUpdate()->firstOrFail();

            $catatan = StokMasuk::create([
                'tanggal' => $tanggal,
                'bahan_utama_id' => $bahan->id,
                'jumlah' => $jumlah,
                'manajer_id' => $manajer->id,
            ]);

            $bahan->increment('stok', $jumlah);

            // Stok naik, jadi menu yang tadinya Habis bisa kembali Tersedia.
            $this->menuStatus->segarkan();

            return $catatan;
        });
    }
}