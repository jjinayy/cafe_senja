<?php

namespace App\Http\Controllers\Manajer;

use App\Http\Controllers\Controller;
use App\Models\BahanUtama;
use App\Models\DetailOrderan;
use App\Services\MarginService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function penjualan(Request $request)
    {
                $request->merge([
            'dari' => $request->input('dari') ?: now()->startOfMonth()->toDateString(),
            'sampai' => $request->input('sampai') ?: now()->toDateString(),
        ]);

        $data = $request->validate([
            'dari' => ['required', 'date'],
            'sampai' => ['required', 'date', 'after_or_equal:dari'],
        ]);
        // Angka diambil dari detail_orderan (salinan saat transaksi), bukan dari pilihan_menu.
        $baris = DetailOrderan::query()
            ->join('orderan', 'orderan.id', '=', 'detail_orderan.orderan_id')
            ->where('orderan.status', '!=', 'dibatalkan')
            ->whereBetween('orderan.created_at', [
                Carbon::parse($data['dari'])->startOfDay(),
                Carbon::parse($data['sampai'])->endOfDay(),
            ])
            ->groupBy('detail_orderan.pilihan_menu_id')
            ->selectRaw('detail_orderan.pilihan_menu_id,
                MAX(detail_orderan.nama_menu) as nama_menu,
                SUM(detail_orderan.jumlah) as terjual,
                SUM(detail_orderan.subtotal) as pendapatan')
            ->orderByDesc('terjual')
            ->get();

        return view('manajer.laporan.penjualan', compact('baris', 'data'));
    }

    public function bahanMenipis()
    {
        $baris = BahanUtama::menipis()->orderBy('nama')->get();

        return view('manajer.laporan.menipis', compact('baris'));
    }

    public function margin(MarginService $margin)
    {
        return view('manajer.laporan.margin', [
            'baris' => $margin->daftar(),
            'diperbarui' => BahanUtama::min('harga_diperbarui_pada'),
        ]);
    }
}