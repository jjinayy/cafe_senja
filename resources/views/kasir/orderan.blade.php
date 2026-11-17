@extends('layouts.app')
@section('judul', 'Orderan')
@section('isi')
<h1>Buat Pesanan</h1>

<form method="POST" action="{{ route('kasir.orderan.simpan') }}">
    @csrf

    <p>
        <label>No. meja (1-10)</label><br>
        <input type="number" name="no_meja" min="1" max="10" value="{{ old('no_meja') }}" required>
    </p>
    <p>
        <label>Metode bayar</label><br>
        <select name="metode_bayar">
            <option value="tunai" @selected(old('metode_bayar') === 'tunai')>Tunai</option>
            <option value="qris" @selected(old('metode_bayar') === 'qris')>QRIS</option>
        </select>
    </p>

    <table border="1" cellpadding="6" id="tabel-item">
        <tr><th>Menu</th><th>Jumlah</th><th></th></tr>
    </table>
    <p><button type="button" id="tambah-item">+ Tambah menu</button></p>

    <button type="submit">Buat pesanan</button>
</form>

<template id="item-baru">
    <tr>
        <td>
            <select name="items[__I__][menu_id]">
                @foreach ($menu as $m)
                    <option value="{{ $m->id }}" @disabled($m->status_stok === 'habis')>
                        {{ $m->nama }} - Rp {{ number_format($m->harga_jual, 0, ',', '.') }}{{ $m->status_stok === 'habis' ? ' (Habis)' : '' }}
                    </option>
                @endforeach
            </select>
        </td>
        <td><input type="number" name="items[__I__][jumlah]" min="1" value="1" required></td>
        <td><button type="button" class="hapus-item">Hapus</button></td>
    </tr>
</template>

<h2>Daftar Orderan Terbaru</h2>
<table border="1" cellpadding="6">
    <tr><th>#</th><th>Waktu</th><th>Meja</th><th>Asal</th><th>Item</th><th>Total</th><th>Status</th><th>Aksi</th></tr>
    @forelse ($daftar as $o)
        <tr>
            <td>{{ $o->id }}</td>
            <td>{{ $o->created_at->format('d/m/Y H:i') }}</td>
            <td>{{ $o->no_meja }}</td>
            <td>{{ $o->asal }}</td>
            <td>
                @foreach ($o->detail as $d)
                    {{ $d->nama_menu }} x{{ $d->jumlah }}<br>
                @endforeach
            </td>
            <td>Rp {{ number_format($o->total, 0, ',', '.') }}</td>
            <td>{{ ucfirst($o->status) }}</td>
            <td>
                <a href="{{ route('kasir.struk', $o) }}">Struk</a>

                @if ($o->status === 'baru')
                    <form method="POST" action="{{ route('kasir.orderan.status', $o) }}" style="display:inline">
                        @csrf @method('PATCH')
                        <input type="hidden" name="status" value="diproses">
                        <button type="submit">Proses</button>
                    </form>
                    <form method="POST" action="{{ route('kasir.orderan.batal', $o) }}" style="display:inline"
                          onsubmit="return confirm('Batalkan pesanan ini?')">
                        @csrf
                        <button type="submit">Batalkan</button>
                    </form>
                @elseif ($o->status === 'diproses')
                    <form method="POST" action="{{ route('kasir.orderan.status', $o) }}" style="display:inline">
                        @csrf @method('PATCH')
                        <input type="hidden" name="status" value="selesai">
                        <button type="submit">Selesai</button>
                    </form>
                @endif
            </td>
        </tr>
    @empty
        <tr><td colspan="8">Belum ada orderan.</td></tr>
    @endforelse
</table>
@endsection

@push('skrip')
<script>
    const tabel = document.getElementById('tabel-item');
    let nomor = 0;

    const tambah = () => {
        const html = document.getElementById('item-baru').innerHTML.replaceAll('__I__', nomor++);
        tabel.insertAdjacentHTML('beforeend', html);
    };

    document.getElementById('tambah-item').addEventListener('click', tambah);
    tabel.addEventListener('click', (e) => {
        if (e.target.classList.contains('hapus-item')) {
            e.target.closest('tr').remove();
        }
    });

    tambah(); // mulai dengan satu baris kosong
</script>
@endpush