@extends('layouts.app')
@section('judul', 'Margin per Menu')
@section('isi')
<h1>HPP dan Margin per Menu</h1>
<p>Harga bahan terakhir diperbarui: {{ $diperbarui ? \Carbon\Carbon::parse($diperbarui)->format('d/m/Y H:i') : 'belum pernah' }}</p>

<table border="1" cellpadding="6">
    <tr><th>Menu</th><th>Harga jual</th><th>HPP</th><th>Margin</th></tr>
    @foreach ($baris as $m)
        <tr>
            <td>{{ $m['nama'] }}</td>
            <td>Rp {{ number_format($m['harga_jual'], 0, ',', '.') }}</td>
            <td>{{ $m['hpp'] === null ? 'Belum lengkap' : 'Rp '.number_format($m['hpp'], 2, ',', '.') }}</td>
            <td>{{ $m['margin'] === null ? '-' : 'Rp '.number_format($m['margin'], 2, ',', '.') }}</td>
        </tr>
    @endforeach
</table>
@endsection