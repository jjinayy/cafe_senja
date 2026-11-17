@extends('layouts.app')
@section('judul', 'Struk')
@section('isi')
<h1>Kedai Kopi Senja</h1>
<p>
    Struk: {{ $orderan->struk->nomor ?? '-' }}<br>
    Tanggal: {{ $orderan->created_at->format('d/m/Y H:i') }}<br>
    Meja: {{ $orderan->no_meja }}<br>
    Bayar: {{ strtoupper($orderan->metode_bayar) }}<br>
    Status: {{ ucfirst($orderan->status) }}
</p>

<table border="1" cellpadding="6">
    <tr><th>Menu</th><th>Jumlah</th><th>Harga</th><th>Subtotal</th></tr>
    @foreach ($orderan->detail as $d)
        <tr>
            <td>{{ $d->nama_menu }}</td>
            <td>{{ $d->jumlah }}</td>
            <td>Rp {{ number_format($d->harga_satuan, 0, ',', '.') }}</td>
            <td>Rp {{ number_format($d->subtotal, 0, ',', '.') }}</td>
        </tr>
    @endforeach
    <tr><td colspan="3">Subtotal</td><td>Rp {{ number_format($orderan->subtotal, 0, ',', '.') }}</td></tr>
    <tr><td colspan="3">Service charge (5%)</td><td>Rp {{ number_format($orderan->service_charge, 0, ',', '.') }}</td></tr>
    <tr><td colspan="3">Pajak (10%)</td><td>Rp {{ number_format($orderan->pajak, 0, ',', '.') }}</td></tr>
    <tr><th colspan="3">Total</th><th>Rp {{ number_format($orderan->total, 0, ',', '.') }}</th></tr>
</table>

<p><a href="{{ route('kasir.orderan') }}">Kembali ke orderan</a> | <a href="#" onclick="window.print(); return false;">Cetak</a></p>
@endsection