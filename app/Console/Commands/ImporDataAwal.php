<?php

namespace App\Console\Commands;

use App\Services\ImporDataService;
use App\Support\Csv;
use Illuminate\Console\Command;

class ImporDataAwal extends Command
{
    protected $signature = 'impor:data-awal {folder=database/data-awal}';

    protected $description = 'Impor bahan.csv, menu.csv, dan resep.csv dari klien';

    public function handle(ImporDataService $impor): int
    {
        $folder = base_path($this->argument('folder'));

        foreach (['bahan.csv', 'menu.csv', 'resep.csv'] as $berkas) {
            if (! is_file("$folder/$berkas")) {
                $this->error("Berkas tidak ditemukan: $folder/$berkas");

                return self::FAILURE;
            }
        }

        $hasil = $impor->impor(
            Csv::baca("$folder/bahan.csv"),
            Csv::baca("$folder/menu.csv"),
            Csv::baca("$folder/resep.csv"),
        );

        $this->table(['Hasil', 'Jumlah'], [
            ['Bahan diimpor', $hasil['bahan']],
            ['Bahan ganda dilewati', $hasil['bahan_dilewati']],
            ['Menu diimpor', $hasil['menu']],
            ['Item resep diimpor', $hasil['resep']],
            ['Baris tidak diimpor', count($hasil['tidak_diimpor'])],
        ]);
        foreach ($hasil['tidak_diimpor'] as $catatan) {
            $this->warn($catatan);
        }

        return self::SUCCESS;
    }
}