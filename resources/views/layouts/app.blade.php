<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('judul') - Kedai Kopi Senja</title>
</head>
<body>
<nav>
    @auth
        @if (auth()->user()->peran === 'manajer')
            <a href="{{ route('manajer.bahan.index') }}">Bahan</a>
            <a href="{{ route('manajer.menu.index') }}">Menu</a>
            <a href="{{ route('manajer.resep.index') }}">Resep</a>
            <a href="{{ route('manajer.stok.index') }}">Stok masuk</a>
            <a href="{{ route('manajer.laporan.penjualan', ['dari' => now()->startOfMonth()->toDateString(), 'sampai' => now()->toDateString()]) }}">Laporan penjualan</a>
            <a href="{{ route('manajer.laporan.menipis') }}">Bahan menipis</a>
            <a href="{{ route('manajer.laporan.margin') }}">Margin</a>
            <a href="{{ route('manajer.data') }}">Data dan harga</a>
        @else
            <a href="{{ route('kasir.orderan') }}">Orderan</a>
            <a href="{{ route('kasir.menu') }}">Menu</a>
            <a href="{{ route('kasir.pelanggan') }}">Pelanggan</a>
        @endif
        <form method="POST" action="{{ route('logout') }}" style="display:inline">
            @csrf
                    <a href="{{ route('password.ganti') }}">Ganti password</a>
            <button type="submit">Keluar</button>
        </form>
    @endauth
</nav>

<main>
    @if (session('sukses'))
        <p style="color:green">{{ session('sukses') }}</p>
    @endif

    @if ($errors->any())
        <ul style="color:red">
            @foreach ($errors->all() as $pesan)
                <li>{{ $pesan }}</li>
            @endforeach
        </ul>
    @endif

    @yield('isi')
</main>

@stack('skrip')
</body>
</html>