<?php

namespace App\Services;

use App\Models\BahanUtama;
use App\Support\PencocokNama;
use Carbon\Carbon;

class HargaBahanService
{
    public function __construct(private SupplierService $supplier)
    {
    }

    public function perbarui(): array
    {
        $harga = $this->supplier->ambilHarga();

        // Fallback: layanan gagal, harga lama tetap dipakai dan tanggalnya ditampilkan.
        if ($harga === null) {
            $terakhir = BahanUtama::max('harga_diperbarui_pada');

            return [
                'sumber' => 'fallback',
                'pesan' => $terakhir
                    ? 'Layanan Supplier tidak bisa dihubungi. Memakai harga terakhir per '
                        .Carbon::parse($terakhir)->format('d/m/Y H:i').'.'
                    : 'Layanan Supplier tidak bisa dihubungi dan belum ada harga tersimpan.',
            ];
        }

        $kunciBahan = BahanUtama::all()
            ->mapWithKeys(fn ($b) => [$b->id => PencocokNama::kunci($b->nama)])->all();

                foreach ($harga as $item) {
            $id = PencocokNama::cocokkan((string) ($item['nama'] ?? ''), $kunciBahan);

            if ($id !== null && is_numeric($item['harga_per_satuan'] ?? null)) {
                BahanUtama::whereKey($id)->update([
                    'harga_per_satuan' => $item['harga_per_satuan'],
                    'harga_diperbarui_pada' => now(),
                ]);
            }
        }

        return ['sumber' => 'supplier', 'pesan' => 'Harga diperbarui dari Supplier.'];
    }
}