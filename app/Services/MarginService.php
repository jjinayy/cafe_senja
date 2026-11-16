<?php

namespace App\Services;

use App\Models\PilihanMenu;
use App\Support\Hpp;

class MarginService
{
    // Dipakai halaman "Melihat HPP dan Margin" dan "Laporan Margin per Menu".
    public function daftar()
    {
        return PilihanMenu::with('resep.bahanUtama')->orderBy('nama')->get()
            ->map(function ($menu) {
                $hpp = $menu->hitungHpp();

                return [
                    'nama' => $menu->nama,
                    'harga_jual' => $menu->harga_jual,
                    'hpp' => $hpp,
                    'margin' => Hpp::margin($menu->harga_jual, $hpp),
                ];
            })
            // Margin terkecil dulu; menu yang HPP-nya belum lengkap ditaruh di akhir.
            ->sortBy(fn ($m) => $m['margin'] ?? PHP_INT_MAX)
            ->values();
    }
}