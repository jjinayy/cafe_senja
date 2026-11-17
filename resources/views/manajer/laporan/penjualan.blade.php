@extends('layouts.app')
@section('judul', 'Laporan Penjualan')
@section('isi')
<h1>Laporan Penjualan per Menu</h1>

<form method="GET" action="{{ route('manajer.laporan.penjualan') }}">
    <label>Dari</label> <input type="date" name="dari" value="{{ $data['dari'] }}" required>
    <label>Sampai</label> <input type="date" name="sampai" value="{{ $data['sampai'] }}" required>
    <button type="submit">Tampilkan</button>
</form>

<table border="1" cellpadding="6">
    <tr><th>Menu</th><th>Terjual</th><th>Pendapatan</th></tr>
    @forelse ($baris as $b)
        <tr>
            <td>{{ $b->nama_menu }}</td>
            <td>{{ $b->terjual }}</td>
            <td>Rp {{ number_format($b->pendapatan, 0, ',', '.') }}</td>
        </tr>
    @empty
        <tr><td colspan="3">Tidak ada penjualan pada periode ini.</td></tr>
    @endforelse
    @if ($baris->count())
        <tr>
            <th>Total</th>
            <th>{{ $baris->sum('terjual') }}</th>
            <th>Rp {{ number_format($baris->sum('pendapatan'), 0, ',', '.') }}</th>
        </tr>
    @endif
</table>
@endsection