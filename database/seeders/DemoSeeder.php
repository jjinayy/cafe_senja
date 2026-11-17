<?php

namespace Database\Seeders;

use App\Models\BahanUtama;
use App\Services\MenuStatusService;
use App\Support\Satuan;
use Illuminate\Database\Seeder;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        // 0,3 liter ditulis seperti di CSV, lalu dinormalkan lewat jalur yang sama dengan impor.
        [$stokMl] = Satuan::keDasar(0.3, 'liter');

        $susu = BahanUtama::where('nama_normal', BahanUtama::normalkanNama('Susu UHT'))->firstOrFail();

        // Stok DIISI ke nilai pasti, tidak dikurangi, supaya aman dijalankan berulang.
        $susu->update(['stok' => $stokMl]);

        app(MenuStatusService::class)->segarkan();
    }
}