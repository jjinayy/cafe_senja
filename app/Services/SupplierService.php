<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;

class SupplierService
{
    // Mengembalikan daftar harga, atau null bila layanan gagal (mati, timeout, API key ditolak, JSON rusak).
    public function ambilHarga(): ?array
    {
        try {
            $respons = Http::withHeaders(['X-API-Key' => config('services.supplier.key')])
                ->acceptJson()
                ->timeout(5)
                ->get(rtrim((string) config('services.supplier.url'), '/').'/harga-bahan');
        } catch (ConnectionException $e) {
            return null;
        }

        if (! $respons->successful()) {
            return null; // termasuk 401 atau 403 saat API key salah, dan 5xx
        }

        $data = $respons->json('data');

        return is_array($data) ? $data : null;
    }
}