<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('judul') - Kedai Kopi Senja</title>
    @include('layouts.gaya')
</head>
<body class="min-h-screen">

@php
    $menuNav = [];
    if (auth()->check() && auth()->user()->peran === 'manajer') {
        $menuNav = [
            ['manajer.bahan.*', 'manajer.bahan.index', 'Bahan'],
            ['manajer.menu.*', 'manajer.menu.index', 'Menu'],
            ['manajer.resep.*', 'manajer.resep.index', 'Resep'],
            ['manajer.stok.*', 'manajer.stok.index', 'Stok masuk'],
            ['manajer.laporan.penjualan', 'manajer.laporan.penjualan', 'Laporan penjualan'],
            ['manajer.laporan.menipis', 'manajer.laporan.menipis', 'Bahan menipis'],
            ['manajer.laporan.margin', 'manajer.laporan.margin', 'Margin'],
            ['manajer.data*', 'manajer.data', 'Data dan harga'],
        ];
    } elseif (auth()->check() && auth()->user()->peran === 'kasir') {
        $menuNav = [
            ['kasir.orderan*', 'kasir.orderan', 'Orderan'],
            ['kasir.menu*', 'kasir.menu', 'Menu'],
            ['kasir.pelanggan*', 'kasir.pelanggan', 'Pelanggan'],
        ];
    }
@endphp

@auth
<nav class="bg-kopi text-susu print:hidden">
    <div class="mx-auto flex max-w-6xl flex-wrap items-center gap-x-1 gap-y-2 px-6 py-3">
        <span class="mr-4 text-sm font-bold uppercase tracking-wide text-latte">Kedai Kopi Senja</span>

        @foreach ($menuNav as [$pola, $rute, $nama])
            <a href="{{ route($rute) }}"
               class="rounded-md px-3 py-1.5 text-sm font-semibold no-underline hover:no-underline
                      {{ request()->routeIs($pola) ? 'bg-mocha text-susu' : 'text-susu/80 hover:bg-mocha-gelap hover:text-susu' }}">
                {{ $nama }}
            </a>
        @endforeach

        <div class="ml-auto flex items-center gap-2">
            <a href="{{ url('/ganti-password') }}"
               class="rounded-md px-3 py-1.5 text-sm font-semibold text-susu/80 no-underline hover:bg-mocha-gelap hover:text-susu hover:no-underline">
                Ganti password
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="bg-latte px-3 py-1.5 text-kopi hover:bg-susu">Keluar</button>
            </form>
        </div>
    </div>
</nav>
@endauth

<main class="mx-auto max-w-6xl px-6 py-6">
    @if (session('sukses'))
        <div class="mb-4 rounded-lg border border-emerald-300 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-800">
            {{ session('sukses') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-4 rounded-lg border border-red-300 bg-red-50 px-4 py-3 text-sm text-red-800">
            @foreach ($errors->all() as $pesan)
                <div>{{ $pesan }}</div>
            @endforeach
        </div>
    @endif

    <div class="overflow-x-auto rounded-2xl border border-garis bg-susu p-6 shadow-sm">
        @yield('isi')
    </div>
</main>

@stack('skrip')
</body>
</html>