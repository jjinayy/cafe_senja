<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Http\Requests\BuatOrderanRequest;
use App\Models\Orderan;
use App\Models\PilihanMenu;
use App\Services\OrderanService;
use Illuminate\Http\Request;

class KasirOrderanController extends Controller
{
    public function index()
    {
        return view('kasir.orderan', [
            'menu' => PilihanMenu::aktif()->orderBy('nama')->get(),
            'daftar' => Orderan::with('detail')->latest()->limit(50)->get(),
        ]);
    }

    public function store(BuatOrderanRequest $request, OrderanService $service)
    {
        $orderan = $service->buat($request->validated(), $request->user());

        return redirect()->route('kasir.struk', $orderan)->with('sukses', 'Pesanan dibuat.');
    }

    public function ubahStatus(Request $request, Orderan $orderan, OrderanService $service)
    {
        $data = $request->validate(['status' => ['required', 'in:diproses,selesai']]);

        $service->ubahStatus($orderan, $data['status']);

        return back()->with('sukses', 'Status diperbarui.');
    }

    public function batalkan(Orderan $orderan, OrderanService $service)
    {
        $service->batalkan($orderan);

        return back()->with('sukses', 'Pesanan dibatalkan dan stok dikembalikan.');
    }

    public function struk(Orderan $orderan)
    {
        return view('kasir.struk', ['orderan' => $orderan->load('detail', 'struk')]);
    }
}