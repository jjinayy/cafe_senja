@extends('layouts.app')
@section('judul', 'Stok Masuk')
@section('isi')
<h1>Stok Masuk</h1>

<form method="POST" action="{{ route('manajer.stok.simpan') }}">
    @csrf
    <p>
        <label>Tanggal</label><br>
        <input type="date" name="tanggal" value="{{ old('tanggal', now()->toDateString()) }}" required>
    </p>
    <p>
        <label>Bahan</label><br>
        <select name="bahan_utama_id" required>
            @foreach ($bahan as $b)
                <option value="{{ $b->id }}" @selected(old('bahan_utama_id') == $b->id)>{{ $b->nama }} (stok {{ $b->stok + 0 }} {{ $b->satuan }})</option>
            @endforeach
        </select>
    </p>
    <p>
        <label>Jumlah (dalam satuan dasar bahan)</label><br>
        <input type="number" step="0.001" min="0.001" name="jumlah" value="{{ old('jumlah') }}" required>
    </p>
    <button type="submit">Catat stok masuk</button>
</form>

<h2>Riwayat terakhir</h2>
<table border="1" cellpadding="6">
    <tr><th>Tanggal</th><th>Bahan</th><th>Jumlah</th><th>Dicatat oleh</th></tr>
    @forelse ($riwayat as $r)
        <tr>
            <td>{{ $r->tanggal->format('d/m/Y') }}</td>
            <td>{{ $r->bahanUtama->nama }}</td>
            <td>{{ $r->jumlah + 0 }} {{ $r->bahanUtama->satuan }}</td>
            <td>{{ $r->manajer->name }}</td>
        </tr>
    @empty
        <tr><td colspan="4">Belum ada stok masuk.</td></tr>
    @endforelse
</table>
@endsection