<?php

namespace App\Support;

class Hpp
{
    /**
     * HPP menu = jumlah (takaran x harga bahan per satuan dasar).
     *
     * @param  array<int,float>  $resep  [bahan_id => takaran]
     * @param  array<int,float|null>  $harga  [bahan_id => harga per satuan dasar]
     * @return float|null  null bila menu belum punya resep atau ada bahan tanpa harga
     */
    public static function hitung(array $resep, array $harga): ?float
    {
        if ($resep === []) {
            return null;
        }

        $total = 0.0;
        foreach ($resep as $bahanId => $takaran) {
            if (! isset($harga[$bahanId])) {
                return null;
            }
            $total += $takaran * $harga[$bahanId];
        }

        return round($total, 2);
    }

    // Margin = harga jual - HPP.
    public static function margin(int $hargaJual, ?float $hpp): ?float
    {
        return $hpp === null ? null : round($hargaJual - $hpp, 2);
    }
}