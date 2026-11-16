<?php

namespace App\Support;

class Csv
{
    // Baca CSV jadi daftar baris asosiatif. Menangani BOM Excel dan pemisah titik koma.
    public static function baca(string $path): array
    {
        $baris = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        if (! $baris) {
            return [];
        }

        $baris[0] = preg_replace('/^\xEF\xBB\xBF/', '', $baris[0]);
        $pemisah = substr_count($baris[0], ';') > substr_count($baris[0], ',') ? ';' : ',';

        $header = array_map(
            fn ($h) => mb_strtolower(trim($h)),
            str_getcsv(array_shift($baris), $pemisah)
        );

        $hasil = [];
        foreach ($baris as $b) {
            $nilai = array_map('trim', str_getcsv($b, $pemisah));
            if (count($nilai) === count($header)) {
                $hasil[] = array_combine($header, $nilai);
            }
        }

        return $hasil;
    }

    // "1.500,5" -> 1500.5 ; "2,5" -> 2.5 ; "0.3" -> 0.3
    public static function angka(string $teks): float
    {
        $teks = str_replace(' ', '', trim($teks));

        if (str_contains($teks, '.') && str_contains($teks, ',')) {
            $teks = str_replace('.', '', $teks);
        }

        return (float) str_replace(',', '.', $teks);
    }
}