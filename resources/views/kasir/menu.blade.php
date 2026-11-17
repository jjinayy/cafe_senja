@extends('layouts.app')
@section('judul', 'Menu')
@section('isi')
<h1>Menu</h1>

<table border="1" cellpadding="6">
    <tr><th>Nama</th><th>Kategori</th><th>Harga</th><th>Status</th></tr>
    @forelse ($daftar as $m)
        <tr>
            <td>{{ $m->nama }}</td>
            <td>{{ $m->kategori }}</td>
            <td>Rp {{ number_format($m->harga_jual, 0, ',', '.') }}</td>
            <td>{{ $m->status_stok === 'habis' ? 'Habis' : 'Tersedia' }}</td>
        </tr>
    @empty
        <tr><td colspan="4">Belum ada menu aktif.</td></tr>
    @endforelse
</table>
@endsection