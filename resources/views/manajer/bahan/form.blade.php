@extends('layouts.app')
@section('judul', $bahan->exists ? 'Ubah Bahan' : 'Tambah Bahan')
@section('isi')
<h1>{{ $bahan->exists ? 'Ubah Bahan' : 'Tambah Bahan' }}</h1>

<form method="POST" action="{{ $bahan->exists ? route('manajer.bahan.update', $bahan) : route('manajer.bahan.store') }}">
    @csrf
    @if ($bahan->exists) @method('PUT') @endif

    <p>
        <label>Nama</label><br>
        <input type="text" name="nama" value="{{ old('nama', $bahan->nama) }}" required>
    </p>

    <p>
        <label>Satuan</label><br>
        <select name="satuan" @disabled($bahan->exists)>
            @foreach (['g', 'ml', 'pcs'] as $s)
                <option value="{{ $s }}" @selected(old('satuan', $bahan->satuan) === $s)>{{ $s }}</option>
            @endforeach
        </select>
        @if ($bahan->exists) <small>Satuan tidak bisa diubah setelah bahan dibuat.</small> @endif
    </p>

    <p>
        <label>Batas minimum</label><br>
        <input type="number" step="0.001" min="0" name="batas_minimum" value="{{ old('batas_minimum', $bahan->batas_minimum + 0) }}" required>
    </p>

    <button type="submit">Simpan</button>
    <a href="{{ route('manajer.bahan.index') }}">Batal</a>
</form>
@endsection