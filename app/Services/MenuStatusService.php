<?php

namespace App\Services;

use App\Models\PilihanMenu;

class MenuStatusService
{
    // Panggil setiap kali stok atau resep berubah.
    public function segarkan(): void
    {
        $menus = PilihanMenu::with('resep.bahanUtama')->get();

        foreach ($menus as $menu) {
            $stok = $menu->resep->mapWithKeys(
                fn ($r) => [$r->bahan_utama_id => (float) $r->bahanUtama->stok]
            )->all();
            $resep = $menu->resep->mapWithKeys(
                fn ($r) => [$r->bahan_utama_id => (float) $r->takaran]
            )->all();

            $status = AturanPesanan::cukupSatuPorsi($resep, $stok) ? 'tersedia' : 'habis';

            if ($menu->status_stok !== $status) {
                $menu->update(['status_stok' => $status]);
            }
        }
    }
}