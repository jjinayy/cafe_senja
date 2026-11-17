@extends('layouts.app')
@section('judul', 'Resep')
@section('isi')
<h1>Resep</h1>

<table border="1" cellpadding="6">
    <tr><th>Menu</th><th>Bahan dan takaran per porsi</th><th>Aksi</th></tr>
    @forelse ($daftar as $m)
        <tr>
            <td>{{ $m->nama }}</td>
            <td>
                @forelse ($m->resep as $r)
                    {{ $r->bahanUtama->nama }}: {{ $r->takaran + 0 }} {{ $r->bahanUtama->satuan }}<br>
                @empty
                    <em>Belum ada resep</em>
                @endforelse
            </td>
            <td><a href="{{ route('manajer.resep.edit', $m) }}">Ubah resep</a></td>
        </tr>
    @empty
        <tr><td colspan="3">Belum ada menu.</td></tr>
    @endforelse
</table>
@endsection