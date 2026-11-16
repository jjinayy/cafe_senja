<?php

namespace App\Services;

class AturanPesanan
{
    public const SERVICE_PERSEN = 5;
    public const PAJAK_PERSEN = 10;

    // Baru -> Diproses -> Selesai. Tidak boleh loncat atau mundur.
    private const LANGKAH = ['baru' => 'diproses', 'diproses' => 'selesai'];

    // Pembulatan ke rupiah terdekat (setengah naik), memakai bilangan bulat saja.
    private static function persen(int $nilai, int $persen): int
    {
        return intdiv($nilai * $persen + 50, 100);
    }

    // Service 5% dari subtotal, lalu pajak 10% dari (subtotal + service).
    public static function hitungBiaya(int $subtotal): array
    {
        $service = self::persen($subtotal, self::SERVICE_PERSEN);
        $pajak = self::persen($subtotal + $service, self::PAJAK_PERSEN);

        return [
            'subtotal' => $subtotal,
            'service_charge' => $service,
            'pajak' => $pajak,
            'total' => $subtotal + $service + $pajak,
        ];
    }

    // Gabungkan baris menu yang sama: [menu_id => total porsi].
    public static function gabungkanItem(array $items): array
    {
        $hasil = [];
        foreach ($items as $item) {
            $id = (int) $item['menu_id'];
            $hasil[$id] = ($hasil[$id] ?? 0) + (int) $item['jumlah'];
        }

        return $hasil;
    }

    // Kebutuhan bahan dari SELURUH item: takaran x porsi, dijumlahkan per bahan.
    // $porsiPerMenu = [menu_id => porsi], $resepPerMenu = [menu_id => [bahan_id => takaran]]
    public static function hitungKebutuhan(array $porsiPerMenu, array $resepPerMenu): array
    {
        $butuh = [];
        foreach ($porsiPerMenu as $menuId => $porsi) {
            foreach ($resepPerMenu[$menuId] as $bahanId => $takaran) {
                $butuh[$bahanId] = ($butuh[$bahanId] ?? 0) + $takaran * $porsi;
            }
        }

        return $butuh;
    }

    // Bahan yang kurang: [bahan_id => ['butuh' => x, 'ada' => y, 'kurang' => z]]
    public static function cariKekurangan(array $butuh, array $stok): array
    {
        $kurang = [];
        foreach ($butuh as $bahanId => $perlu) {
            $ada = $stok[$bahanId] ?? 0;
            if (round($ada, 3) < round($perlu, 3)) {
                $kurang[$bahanId] = [
                    'butuh' => round($perlu, 3),
                    'ada' => round($ada, 3),
                    'kurang' => round($perlu - $ada, 3),
                ];
            }
        }

        return $kurang;
    }

    // Menu Habis bila ada bahan yang tidak cukup untuk 1 porsi.
    public static function cukupSatuPorsi(array $resep, array $stok): bool
    {
        foreach ($resep as $bahanId => $takaran) {
            if (round($stok[$bahanId] ?? 0, 3) < round($takaran, 3)) {
                return false;
            }
        }

        return true;
    }

    public static function bolehPindahStatus(string $dari, string $ke): bool
    {
        return (self::LANGKAH[$dari] ?? null) === $ke;
    }

    // Pembatalan hanya saat status Baru.
    public static function bolehBatal(string $status): bool
    {
        return $status === 'baru';
    }
}