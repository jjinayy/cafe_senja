<?php

namespace App\Support;

class PencocokNama
{
    // Kunci pencocokan: huruf kecil, tanda baca dan spasi ganda dibuang.
    public static function kunci(string $nama): string
    {
        return trim(preg_replace('/[^a-z0-9]+/', ' ', mb_strtolower($nama)));
    }

    // Jarak edit: tambah, hapus, ganti, dan tukar huruf bersebelahan masing-masing bernilai 1.
    public static function jarak(string $a, string $b): int
    {
        $n = strlen($a);
        $m = strlen($b);
        $d = [];
        for ($i = 0; $i <= $n; $i++) {
            $d[$i][0] = $i;
        }
        for ($j = 0; $j <= $m; $j++) {
            $d[0][$j] = $j;
        }
        for ($i = 1; $i <= $n; $i++) {
            for ($j = 1; $j <= $m; $j++) {
                $biaya = $a[$i - 1] === $b[$j - 1] ? 0 : 1;
                $d[$i][$j] = min($d[$i - 1][$j] + 1, $d[$i][$j - 1] + 1, $d[$i - 1][$j - 1] + $biaya);
                if ($i > 1 && $j > 1 && $a[$i - 1] === $b[$j - 2] && $a[$i - 2] === $b[$j - 1]) {
                    $d[$i][$j] = min($d[$i][$j], $d[$i - 2][$j - 2] + 1);
                }
            }
        }

        return $d[$n][$m];
    }

    /**
     * Cocokkan nama dari resep.csv ke bahan terdaftar.
     *
     * @param  array<int,string>  $daftar  [bahan_id => kunci nama bahan]
     * @return int|null  id bahan, atau null bila tidak ada yang cocok atau ada dua yang sama miripnya
     */
    public static function cocokkan(string $nama, array $daftar): ?int
    {
        $kunci = self::kunci($nama);

        // 1. Sama persis setelah dinormalkan.
        foreach ($daftar as $id => $k) {
            if ($k === $kunci) {
                return $id;
            }
        }

        // 2. Paling mirip, dengan batas salah ketik sekitar 20% panjang nama.
        $batas = max(1, intdiv(strlen($kunci), 5));
        $terbaik = null;
        $jarakTerbaik = PHP_INT_MAX;
        $seri = false;

        foreach ($daftar as $id => $k) {
            $j = self::jarak($kunci, $k);
            if ($j < $jarakTerbaik) {
                $jarakTerbaik = $j;
                $terbaik = $id;
                $seri = false;
            } elseif ($j === $jarakTerbaik) {
                $seri = true;
            }
        }

        return ($terbaik !== null && $jarakTerbaik <= $batas && ! $seri) ? $terbaik : null;
    }
}