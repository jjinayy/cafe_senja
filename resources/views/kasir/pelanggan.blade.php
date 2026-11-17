@extends('layouts.app')
@section('judul', 'Reset Password Pelanggan')
@section('isi')
<h1>Reset Password Pelanggan</h1>

@if (session('password_sementara'))
    <p style="border:2px solid green; padding:10px">
        Password sementara: <strong>{{ session('password_sementara') }}</strong><br>
        Sampaikan ke Pelanggan. Password ini hanya tampil sekali dan wajib diganti saat Pelanggan login.
    </p>
@endif

<form method="POST" action="{{ route('kasir.reset') }}">
    @csrf
    <p>
        <label>No. HP Pelanggan</label><br>
        <input type="text" name="no_hp" value="{{ old('no_hp') }}" placeholder="08..." required>
    </p>
    <button type="submit">Reset password</button>
</form>
@endsection