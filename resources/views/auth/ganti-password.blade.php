@extends('layouts.app')
@section('judul', 'Ganti Password')
@section('isi')
<h1>Ganti Password</h1>

<form method="POST" action="{{ url('/ganti-password') }}">
    @csrf
    <p>
        <label>Password lama</label><br>
        <input type="password" name="password_lama" required>
    </p>
    <p>
        <label>Password baru (minimal 8 karakter)</label><br>
        <input type="password" name="password_baru" minlength="8" required>
    </p>
    <button type="submit">Simpan</button>
</form>
@endsection