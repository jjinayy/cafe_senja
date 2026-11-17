<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\PilihanMenu;

class KasirMenuController extends Controller
{
    public function index()
    {
        return view('kasir.menu', [
            'daftar' => PilihanMenu::aktif()->orderBy('nama')->get(),
        ]);
    }
}