@extends('layouts.app')
@section('judul', 'Bahan Menipis')
@section('isi')
<h1>Bahan Menipis</h1>
<p>Stok sama dengan atau di bawah batas minimum.</p>

<table border="1" cellpadding="6">
    <tr><th>Bahan</th><th>Stok</th><th>Batas minimum</th></tr>
    @forelse ($baris as $b)
        <tr>
            <td>{{ $b->nama }}</td>
            <td>{{ $b->stok + 0 }} {{ $b->satuan }}</td>
            <td>{{ $b->batas_minimum + 0 }} {{ $b->satuan }}</td>
        </tr>
    @empty
        <tr><td colspan="3">Semua stok aman.</td></tr>
    @endforelse
</table>
@endsection