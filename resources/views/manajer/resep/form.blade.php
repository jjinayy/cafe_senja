@extends('layouts.app')
@section('judul', 'Resep ' . $menu->nama)
@section('isi')
<h1>Resep: {{ $menu->nama }}</h1>

@php
    $baris = old('bahan', $menu->resep->map(fn ($r) => [
        'bahan_utama_id' => $r->bahan_utama_id,
        'takaran' => (float) $r->takaran,
    ])->all());
@endphp

<form method="POST" action="{{ route('manajer.resep.update', $menu) }}">
    @csrf
    @method('PUT')

    <table border="1" cellpadding="6" id="tabel-resep" data-jumlah="{{ count($baris) }}">
        <tr><th>Bahan</th><th>Takaran per porsi</th><th></th></tr>
        @foreach ($baris as $i => $b)
            <tr>
                <td>
                    <select name="bahan[{{ $i }}][bahan_utama_id]">
                        @foreach ($bahan as $opsi)
                            <option value="{{ $opsi->id }}" @selected($b['bahan_utama_id'] == $opsi->id)>{{ $opsi->nama }} ({{ $opsi->satuan }})</option>
                        @endforeach
                    </select>
                </td>
                <td><input type="number" step="0.001" min="0.001" name="bahan[{{ $i }}][takaran]" value="{{ $b['takaran'] }}" required></td>
                <td><button type="button" class="hapus-baris">Hapus</button></td>
            </tr>
        @endforeach
    </table>

    <p><button type="button" id="tambah-baris">+ Tambah bahan</button></p>
    <button type="submit">Simpan resep</button>
    <a href="{{ route('manajer.resep.index') }}">Batal</a>
</form>

<template id="baris-baru">
    <tr>
        <td>
            <select name="bahan[__I__][bahan_utama_id]">
                @foreach ($bahan as $opsi)
                    <option value="{{ $opsi->id }}">{{ $opsi->nama }} ({{ $opsi->satuan }})</option>
                @endforeach
            </select>
        </td>
        <td><input type="number" step="0.001" min="0.001" name="bahan[__I__][takaran]" required></td>
        <td><button type="button" class="hapus-baris">Hapus</button></td>
    </tr>
</template>
@endsection

@push('skrip')
<script>
    const tabel = document.getElementById('tabel-resep');
    let nomor = parseInt(tabel.dataset.jumlah);

    document.getElementById('tambah-baris').addEventListener('click', () => {
        const html = document.getElementById('baris-baru').innerHTML.replaceAll('__I__', nomor++);
        tabel.insertAdjacentHTML('beforeend', html);
    });

    tabel.addEventListener('click', (e) => {
        if (e.target.classList.contains('hapus-baris')) {
            e.target.closest('tr').remove();
        }
    });
</script>
@endpush