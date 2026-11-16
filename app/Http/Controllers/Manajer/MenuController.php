<?php

namespace App\Http\Controllers\Manajer;

use App\Http\Controllers\Controller;
use App\Http\Requests\SimpanMenuRequest;
use App\Models\DetailOrderan;
use App\Models\PilihanMenu;

class MenuController extends Controller
{
    public function index()
    {
        return view('manajer.menu.index', [
            'daftar' => PilihanMenu::withCount('resep')->orderBy('nama')->get(),
        ]);
    }

    public function create()
    {
        return view('manajer.menu.form', ['menu' => new PilihanMenu(['aktif' => true])]);
    }

    public function store(SimpanMenuRequest $request)
    {
        $menu = PilihanMenu::create($request->validated());

        // SEMENTARA: kembali ke daftar menu. Setelah halaman resep jadi, ganti dengan:
        // return redirect()->route('manajer.resep.edit', $menu)->with('sukses', 'Menu ditambahkan. Isi resepnya.');
        return redirect()->route('manajer.menu.index')->with('sukses', 'Menu ditambahkan.');
    }

    public function edit(PilihanMenu $menu)
    {
        return view('manajer.menu.form', compact('menu'));
    }

    public function update(SimpanMenuRequest $request, PilihanMenu $menu)
    {
        // Pesanan lama tidak berubah karena nama dan harga sudah disalin ke detail_orderan.
        $menu->update($request->validated());

        return redirect()->route('manajer.menu.index')->with('sukses', 'Menu diperbarui.');
    }

    public function destroy(PilihanMenu $menu)
    {
        if (DetailOrderan::where('pilihan_menu_id', $menu->id)->exists()) {
            return back()->withErrors(['hapus' => "Menu {$menu->nama} sudah pernah dipesan. Nonaktifkan saja, jangan dihapus."]);
        }

        $menu->delete(); // baris resep ikut terhapus (cascade)

        return redirect()->route('manajer.menu.index')->with('sukses', 'Menu dihapus.');
    }
}