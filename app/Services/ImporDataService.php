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
            $this->imporResep($barisResep, $barisMenu, $hasil);
        });

        $this->menuStatus->segarkan();

        return $hasil;
    }

    // bahan.csv: kode, nama_bahan, stok_awal, satuan, harga_per_satuan
    private function imporBahan(array $baris, array &$hasil): void
    {
        foreach ($baris as $no => $r) {
            $lokasi = 'bahan.csv baris '.($no + 2);
            $nama = trim($r['nama_bahan'] ?? '');
            $kunci = BahanUtama::normalkanNama($nama);

            if ($kunci === '') {
                $hasil['tidak_diimpor'][] = "$lokasi: nama bahan kosong";
                continue;
            }

            // Bahan ganda dilewati dan dihitung.
            if (BahanUtama::where('nama_normal', $kunci)->exists()) {
                $hasil['bahan_dilewati']++;
                continue;
            }

            try {
                [$stok, $dasar] = Satuan::keDasar(Csv::angka($r['stok_awal'] ?? ''), $r['satuan'] ?? '');
                $harga = Satuan::hargaKeDasar(Csv::angka($r['harga_per_satuan'] ?? ''), $r['satuan'] ?? '');
            } catch (InvalidArgumentException $e) {
                $hasil['tidak_diimpor'][] = "$lokasi: ".$e->getMessage();
                continue;
            }

            if ($stok < 0 || $harga < 0) {
                $hasil['tidak_diimpor'][] = "$lokasi: stok atau harga negatif";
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

    // menu.csv: kode, nama_menu, kategori, harga_jual
    private function imporMenu(array $baris, array &$hasil): void
    {
        foreach ($baris as $no => $r) {
            $lokasi = 'menu.csv baris '.($no + 2);
            $nama = trim($r['nama_menu'] ?? '');
            $harga = Csv::angka($r['harga_jual'] ?? '');

            if ($nama === '' || $harga <= 0) {
                $hasil['tidak_diimpor'][] = "$lokasi: nama kosong atau harga tidak valid";
                continue;
            }

            PilihanMenu::updateOrCreate(
                ['nama' => $nama],
                [
                    'kategori' => ($r['kategori'] ?? '') !== '' ? $r['kategori'] : null,
                    'harga_jual' => (int) round($harga),
                ]
            );
            $hasil['menu']++;
        }
    }

    // resep.csv: kode_menu, nama_bahan, takaran, satuan
    // resep.csv memanggil menu lewat KODE, sedangkan tabel menu menyimpan nama,
    // jadi kode dipetakan dulu ke nama dari menu.csv.
    private function imporResep(array $baris, array $barisMenu, array &$hasil): void
    {
        $kodeKeNama = [];
        foreach ($barisMenu as $m) {
            $kodeKeNama[mb_strtolower(trim($m['kode'] ?? ''))] = trim($m['nama_menu'] ?? '');
        }

        $kunciBahan = BahanUtama::all()
            ->mapWithKeys(fn ($b) => [$b->id => PencocokNama::kunci($b->nama)])->all();
        $menus = PilihanMenu::all()->keyBy(fn ($m) => mb_strtolower(trim($m->nama)));

        foreach ($baris as $no => $r) {
            $lokasi = 'resep.csv baris '.($no + 2);

            $kode = mb_strtolower(trim($r['kode_menu'] ?? ''));
            $nama = $kodeKeNama[$kode] ?? null;
            $menu = $nama !== null ? ($menus[mb_strtolower($nama)] ?? null) : null;
            if (! $menu) {
                $hasil['tidak_diimpor'][] = "$lokasi: menu dengan kode '{$r['kode_menu']}' tidak ada";
                continue;
            }

            $bahanId = PencocokNama::cocokkan($r['nama_bahan'] ?? '', $kunciBahan);
            if ($bahanId === null) {
                $hasil['tidak_diimpor'][] = "$lokasi: bahan '{$r['nama_bahan']}' tidak terdaftar";
                continue;
            }

            try {
                $takaran = ! empty($r['satuan'])
                    ? Satuan::keDasar(Csv::angka($r['takaran'] ?? ''), $r['satuan'])[0]
                    : Csv::angka($r['takaran'] ?? '');
            } catch (InvalidArgumentException $e) {
                $hasil['tidak_diimpor'][] = "$lokasi: ".$e->getMessage();
                continue;
            }

            if ($takaran <= 0) {
                $hasil['tidak_diimpor'][] = "$lokasi: takaran harus lebih dari 0";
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