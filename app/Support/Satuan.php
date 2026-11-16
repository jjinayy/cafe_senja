<?php

namespace App\Support;

use InvalidArgumentException;

class Satuan
{
    // satuan tertulis (huruf kecil) => [satuan dasar, faktor ke satuan dasar]
    private const PETA = [
        'kg' => ['g', 1000], 'kilogram' => ['g', 1000],
        'g' => ['g', 1], 'gr' => ['g', 1], 'gram' => ['g', 1],
        'l' => ['ml', 1000], 'lt' => ['ml', 1000], 'liter' => ['ml', 1000],
        'ml' => ['ml', 1], 'mililiter' => ['ml', 1],
        'pcs' => ['pcs', 1], 'pc' => ['pcs', 1], 'buah' => ['pcs', 1],
    ];

    /** @return array{0:string,1:int} [satuan dasar, faktor] */
    public static function peta(string $satuan): array
    {
        $kunci = rtrim(mb_strtolower(trim($satuan)), '.');

        return self::PETA[$kunci]
            ?? throw new InvalidArgumentException("Satuan tidak dikenal: '{$satuan}'");
    }

    // Jumlah dalam satuan tertulis -> jumlah dalam satuan dasar.
    public static function keDasar(float $jumlah, string $satuan): array
    {
        [$dasar, $faktor] = self::peta($satuan);

        return [round($jumlah * $faktor, 3), $dasar];
    }

    // Harga per satuan tertulis -> harga per satuan dasar (Rp 120.000/kg = Rp 120/g).
    public static function hargaKeDasar(float $harga, string $satuan): float
    {
        [, $faktor] = self::peta($satuan);

        return round($harga / $faktor, 4);
    }
}