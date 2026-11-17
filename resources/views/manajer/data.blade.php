@extends('layouts.app')
@section('judul', 'Data Awal dan Harga')
@section('isi')
<h1>Data Awal dan Harga Bahan</h1>

<h2>Impor CSV</h2>
<form method="POST" action="{{ route('manajer.data.impor') }}" enctype="multipart/form-data">
    @csrf
    <p><label>bahan.csv</label><br><input type="file" name="bahan" accept=".csv,.txt" required></p>
    <p><label>menu.csv</label><br><input type="file" name="menu" accept=".csv,.txt" required></p>
    <p><label>resep.csv</label><br><input type="file" name="resep" accept=".csv,.txt" required></p>
    <button type="submit">Impor</button>
</form>

@if (session('hasil_impor'))
    @php $h = session('hasil_impor'); @endphp
    <h3>Hasil impor</h3>
    <ul>
        <li>Bahan masuk: {{ $h['bahan'] }} (dilewati karena sudah ada: {{ $h['bahan_dilewati'] }})</li>
        <li>Menu: {{ $h['menu'] }}</li>
        <li>Resep: {{ $h['resep'] }}</li>
    </ul>
    @if (count($h['tidak_diimpor']))
        <p>Tidak bisa diimpor:</p>
        <ul>
            @foreach ($h['tidak_diimpor'] as $alasan)
                <li>{{ $alasan }}</li>
            @endforeach
        </ul>
    @endif
@endif

<h2>Harga bahan</h2>
<form method="POST" action="{{ route('manajer.data.sinkron') }}">
    @csrf
    <button type="submit">Perbarui harga dari Supplier</button>
</form>

<table border="1" cellpadding="6">
    <tr><th>Bahan</th><th>Harga per satuan dasar</th><th>Diperbarui</th></tr>
    @foreach ($bahan as $b)
        <tr>
            <td>{{ $b->nama }}</td>
            <td>{{ $b->harga_per_satuan === null ? 'Belum ada harga' : $b->harga_per_satuan + 0 }} {{ $b->harga_per_satuan !== null ? '/ '.$b->satuan : '' }}</td>
            <td>{{ $b->harga_diperbarui_pada ? $b->harga_diperbarui_pada->format('d/m/Y H:i') : '-' }}</td>
        </tr>
    @endforeach
</table>
@endsection