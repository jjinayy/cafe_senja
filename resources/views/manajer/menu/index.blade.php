@extends('layouts.app')
@section('judul', 'Menu')
@section('isi')
<h1>Pilihan Menu</h1>
<a href="{{ route('manajer.menu.create') }}">+ Tambah menu</a>

<table border="1" cellpadding="6">
    <tr><th>Nama</th><th>Kategori</th><th>Harga</th><th>Status stok</th><th>Aktif</th><th>Bahan di resep</th><th>Aksi</th></tr>
    @forelse ($daftar as $m)
        <tr>
            <td>{{ $m->nama }}</td>
            <td>{{ $m->kategori }}</td>
            <td>Rp {{ number_format($m->harga_jual, 0, ',', '.') }}</td>
            <td>{{ $m->status_stok === 'habis' ? 'Habis' : 'Tersedia' }}</td>
            <td>{{ $m->aktif ? 'Ya' : 'Tidak' }}</td>
            <td>{{ $m->resep_count }}</td>
            <td>
                {{-- SEMENTARA: tombol Resep ditambahkan setelah halaman resep jadi --}}
                <a href="{{ route('manajer.menu.edit', $m) }}">Ubah</a>
                <form method="POST" action="{{ route('manajer.menu.destroy', $m) }}" style="display:inline"
                      onsubmit="return confirm('Hapus menu ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Hapus</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="7">Belum ada menu.</td></tr>
    @endforelse
</table>
@endsection