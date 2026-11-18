<?php

namespace App\Services;

use App\Exceptions\AturanBisnisException;
use App\Models\BahanUtama;
use App\Models\Orderan;
use App\Models\PilihanMenu;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class OrderanService
{
    public function __construct(private MenuStatusService $menuStatus)
    {
    }

    // $data = ['no_meja' => 3, 'metode_bayar' => 'tunai',
    //          'items' => [['menu_id' => 1, 'jumlah' => 2], ...]]
    public function buat(array $data, User $pembuat): Orderan
    {
        return DB::transaction(function () use ($data, $pembuat) {
            $dariApk = $pembuat->peran === 'pelanggan';

            if ($dariApk) {
                // Kunci baris user supaya dua permintaan bersamaan tidak lolos keduanya.
                User::whereKey($pembuat->id)->lockForUpdate()->first();

                $adaBaru = Orderan::where('pelanggan_id', $pembuat->id)
                    ->where('status', 'baru')->exists();
                if ($adaBaru) {
                    throw new AturanBisnisException('Kamu masih punya pesanan berstatus Baru.');
                }
            } elseif ($pembuat->peran !== 'kasir') {
                // Manajer tidak boleh membuat pesanan.
                throw new AturanBisnisException('Hanya Kasir dan Pelanggan yang boleh membuat pesanan.');
            }

            // 1. Gabungkan baris menu yang sama, lalu ambil menu dan resepnya.
            $porsiPerMenu = AturanPesanan::gabungkanItem($data['items']);
            $menus = PilihanMenu::with('resep')
                ->whereIn('id', array_keys($porsiPerMenu))->get()->keyBy('id');

            // 2. Menu harus ada, aktif, punya resep, dan tidak Habis.
            $resepPerMenu = [];
            foreach ($porsiPerMenu as $menuId => $porsi) {
                $menu = $menus[$menuId] ?? null;
                if (! $menu) {
                    throw new AturanBisnisException('Menu tidak ditemukan.');
                }
                if (! $menu->aktif) {
                    throw new AturanBisnisException("Menu {$menu->nama} tidak aktif.");
                }
                if ($menu->resep->isEmpty()) {
                    throw new AturanBisnisException("Menu {$menu->nama} belum punya resep.");
                }
                if ($menu->status_stok === 'habis') {
                    throw new AturanBisnisException("Menu {$menu->nama} sedang Habis.");
                }
                $resepPerMenu[$menuId] = $menu->resep
                    ->pluck('takaran', 'bahan_utama_id')
                    ->map(fn ($t) => (float) $t)->all();
            }

            // 3. Kunci baris bahan, hitung kebutuhan GABUNGAN, cek stok.
            $butuh = AturanPesanan::hitungKebutuhan($porsiPerMenu, $resepPerMenu);
            $bahan = BahanUtama::whereIn('id', array_keys($butuh))
                ->lockForUpdate()->get()->keyBy('id');
            $stok = $bahan->map(fn ($b) => (float) $b->stok)->all();

                        $kurang = AturanPesanan::cariKekurangan($butuh, $stok);
            if ($kurang) {
                $detail = [];
                $ringkas = [];
                foreach (array_keys($kurang) as $bahanId) {
                    $nama = $bahan[$bahanId]->nama;
                    $satuan = $bahan[$bahanId]->satuan;
                    $perlu = (float) $butuh[$bahanId];
                    $ada = (float) $stok[$bahanId];

                    $detail[] = [
                        'bahan' => $nama,
                        'satuan' => $satuan,
                        'butuh' => $perlu,
                        'tersedia' => $ada,
                        'kurang' => $perlu - $ada,
                    ];
                    $ringkas[] = "{$nama} (butuh ".round($perlu, 2)." {$satuan}, tersedia ".round($ada, 2)." {$satuan})";
                }
                throw new AturanBisnisException('Stok bahan tidak cukup: '.implode('; ', $ringkas).'.', $detail);
            }

            // 4. Potong stok: takaran resep x porsi.
            foreach ($butuh as $bahanId => $jumlah) {
                $bahan[$bahanId]->decrement('stok', $jumlah);
            }

            // 5. Biaya dihitung dari harga jual SAAT INI, lalu disalin ke pesanan.
            $subtotal = 0;
            $baris = [];
            foreach ($porsiPerMenu as $menuId => $porsi) {
                $menu = $menus[$menuId];
                $sub = $menu->harga_jual * $porsi;
                $subtotal += $sub;
                $baris[] = [
                    'pilihan_menu_id' => $menuId,
                    'nama_menu' => $menu->nama,
                    'jumlah' => $porsi,
                    'harga_satuan' => $menu->harga_jual,
                    'subtotal' => $sub,
                ];
            }

            $orderan = Orderan::create([
                'pelanggan_id' => $dariApk ? $pembuat->id : null,
                'kasir_id' => $dariApk ? null : $pembuat->id,
                'asal' => $dariApk ? 'apk' : 'kasir',
                'no_meja' => $data['no_meja'],
                'metode_bayar' => $data['metode_bayar'],
                'status' => 'baru',
            ] + AturanPesanan::hitungBiaya($subtotal));

                 $orderan->detail()->createMany($baris);

            foreach ($butuh as $bahanId => $jumlah) {
                DB::table('pemakaian_bahan')->insert([
                    'orderan_id' => $orderan->id,
                    'bahan_utama_id' => $bahanId,
                    'jumlah' => $jumlah,
                ]);
            }

            $orderan->struk()->create([
                'nomor' => 'STR-'.now()->format('Ymd').'-'.str_pad((string) $orderan->id, 5, '0', STR_PAD_LEFT),
            ]);

            // 6. Stok berubah, jadi status Habis menu dihitung ulang.
            $this->menuStatus->segarkan();

            return $orderan->load('detail', 'struk');
        });
    }

    public function ubahStatus(Orderan $orderan, string $tujuan): Orderan
    {
        return DB::transaction(function () use ($orderan, $tujuan) {
            // Kunci baris pesanan supaya dua klik bersamaan tidak saling menimpa.
            $terkini = Orderan::whereKey($orderan->id)->lockForUpdate()->firstOrFail();

            if (! AturanPesanan::bolehPindahStatus($terkini->status, $tujuan)) {
                throw new AturanBisnisException(
                    "Status tidak boleh berubah dari {$terkini->status} ke {$tujuan}."
                );
            }

            $terkini->update(['status' => $tujuan]);

            return $terkini;
        });
    }

    public function batalkan(Orderan $orderan): Orderan
    {
        return DB::transaction(function () use ($orderan) {
            $terkini = Orderan::whereKey($orderan->id)->lockForUpdate()->firstOrFail();

            if (! AturanPesanan::bolehBatal($terkini->status)) {
                throw new AturanBisnisException('Pesanan hanya bisa dibatalkan saat status Baru.');
            }

            // Kembalikan persis jumlah yang dulu dipotong (dari pemakaian_bahan), bukan dari resep saat ini.
            foreach ($terkini->pemakaian as $p) {
                BahanUtama::whereKey($p->bahan_utama_id)->lockForUpdate()->first()
                    ->increment('stok', (float) $p->jumlah);
            }

            $terkini->update(['status' => 'dibatalkan']);
            $this->menuStatus->segarkan();

            return $terkini;
        });
    }
}