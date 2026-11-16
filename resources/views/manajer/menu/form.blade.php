@extends('layouts.app')
@section('judul', $menu->exists ? 'Ubah Menu' : 'Tambah Menu')
@section('isi')
<h1>{{ $menu->exists ? 'Ubah Menu' : 'Tambah Menu' }}</h1>

<form method="POST" action="{{ $menu->exists ? route('manajer.menu.update', $menu) : route('manajer.menu.store') }}">
    @csrf
    @if ($menu->exists) @method('PUT') @endif

    <p>
        <label>Nama</label><br>
        <input type="text" name="nama" value="{{ old('nama', $menu->nama) }}" required>
    </p>
    <p>
        <label>Kategori</label><br>
        <input type="text" name="kategori" value="{{ old('kategori', $menu->kategori) }}">
    </p>
    <p>
        <label>Harga jual (Rp, bilangan bulat)</label><br>
        <input type="number" min="1" step="1" name="harga_jual" value="{{ old('harga_jual', $menu->harga_jual) }}" required>
    </p>
    <p>
        <input type="hidden" name="aktif" value="0">
        <label><input type="checkbox" name="aktif" value="1" @checked(old('aktif', $menu->aktif))> Aktif (tampil untuk dipesan)</label>
    </p>

    <button type="submit">Simpan</button>
    <a href="{{ route('manajer.menu.index') }}">Batal</a>
</form>
@endsection