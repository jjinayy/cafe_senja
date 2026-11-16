@extends('layouts.app')
@section('judul', 'Bahan Utama')
@section('isi')
<h1>Bahan Utama</h1>
<a href="{{ route('manajer.bahan.create') }}">+ Tambah bahan</a>

<table border="1" cellpadding="6">
    <tr><th>Nama</th><th>Satuan</th><th>Stok</th><th>Batas minimum</th><th>Aksi</th></tr>
    @forelse ($daftar as $b)
        <tr>
            <td>{{ $b->nama }}</td>
            <td>{{ $b->satuan }}</td>
            <td>{{ $b->stok + 0 }}</td>
            <td>{{ $b->batas_minimum + 0 }}</td>
            <td>
                <a href="{{ route('manajer.bahan.edit', $b) }}">Ubah</a>
                <form method="POST" action="{{ route('manajer.bahan.destroy', $b) }}" style="display:inline"
                      onsubmit="return confirm('Hapus bahan ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Hapus</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="5">Belum ada bahan.</td></tr>
    @endforelse
</table>
@endsection