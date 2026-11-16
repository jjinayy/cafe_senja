<?php

namespace App\Services;

use App\Models\BahanUtama;
use App\Models\PilihanMenu;
use App\Models\Resep;
use App\Support\Csv;
use App\Support\PencocokNama;
use App\Support\Satuan;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class ImporDataService
{
    public function __construct(private MenuStatusService $menuStatus)
    {
    }

    // Menerima baris hasil Csv::baca() dan mengembalikan ringkasan hasil impor.
    public function impor(array $barisBahan, array $barisMenu, array $barisResep): array
    {
        $hasil = ['bahan' => 0, 'bahan_dilewati' => 0, 'menu' => 0, 'resep' => 0, 'tidak_diimpor' => []];

        DB::transaction(function () use ($barisBahan, $barisMenu, $barisResep, &$hasil) {
            $this->imporBahan($barisBahan, $hasil);
            $this->imporMenu($barisMenu, $hasil);
            $this->imporResep($barisResep, $hasil);
        });

        $this->menuStatus->segarkan();

        return $hasil;
    }

    private function imporBahan(array $baris, array &$hasil): void
    {
        foreach ($baris as $no => $r) {
            $nama = trim($r['nama']);
            $kunci = BahanUtama::normalkanNama($nama);

            if ($kunci === '' || BahanUtama::where('nama_normal', $kunci)->exists()) {
                $hasil['bahan_dilewati']++;
                continue;
            }

            try {
                [$stok, $dasar] = Satuan::keDasar(Csv::angka($r['stok']), $r['satuan']);
                $harga = Satuan::hargaKeDasar(Csv::angka($r['harga']), $r['satuan']);
            } catch (InvalidArgumentException $e) {
                $hasil['tidak_diimpor'][] = 'bahan.csv baris '.($no + 2).': '.$e->getMessage();
                continue;
            }

            BahanUtama::create([
                'nama' => $nama,
                'satuan' => $dasar,
                'stok' => $stok,
                'batas_minimum' => 0,
                'harga_per_satuan' => $harga,
                'harga_diperbarui_pada' => now(),
            ]);
            $hasil['bahan']++;
        }
    }

    private function imporMenu(array $baris, array &$hasil): void
    {
        foreach ($baris as $r) {
            PilihanMenu::updateOrCreate(
                ['nama' => trim($r['nama'])],
                [
                    'kategori' => $r['kategori'] ?? null,
                    'harga_jual' => (int) round(Csv::angka($r['harga'])),
                ]
            );
            $hasil['menu']++;
        }
    }

    private function imporResep(array $baris, array &$hasil): void
    {
        $kunciBahan = BahanUtama::all()
            ->mapWithKeys(fn ($b) => [$b->id => PencocokNama::kunci($b->nama)])->all();
        $menus = PilihanMenu::all()->keyBy(fn ($m) => mb_strtolower(trim($m->nama)));

        foreach ($baris as $no => $r) {
            $lokasi = 'resep.csv baris '.($no + 2);

            $menu = $menus[mb_strtolower(trim($r['menu']))] ?? null;
            if (! $menu) {
                $hasil['tidak_diimpor'][] = "$lokasi: menu '{$r['menu']}' tidak ada";
                continue;
            }

            $bahanId = PencocokNama::cocokkan($r['bahan'], $kunciBahan);
            if ($bahanId === null) {
                $hasil['tidak_diimpor'][] = "$lokasi: bahan '{$r['bahan']}' tidak terdaftar";
                continue;
            }

            // Bila resep.csv punya kolom satuan, takaran ikut dinormalkan.
            try {
                $takaran = ! empty($r['satuan'])
                    ? Satuan::keDasar(Csv::angka($r['takaran']), $r['satuan'])[0]
                    : Csv::angka($r['takaran']);
            } catch (InvalidArgumentException $e) {
                $hasil['tidak_diimpor'][] = "$lokasi: ".$e->getMessage();
                continue;
            }

            Resep::updateOrCreate(
                ['pilihan_menu_id' => $menu->id, 'bahan_utama_id' => $bahanId],
                ['takaran' => $takaran]
            );
            $hasil['resep']++;
        }
    }
}