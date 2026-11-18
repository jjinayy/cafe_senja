<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk - Kedai Kopi Senja</title>
    @include('layouts.gaya')
</head>
<body class="flex min-h-screen items-center justify-center px-4">

<div class="w-full max-w-md overflow-hidden rounded-2xl border border-garis bg-susu shadow-sm">
    <div class="border-b border-garis bg-krim px-6 py-4">
        <h1 class="mb-0 border-0 pb-0 text-base">Masuk Staf</h1>
        <p class="mb-0 mt-1 text-xs text-mocha">Kedai Kopi Senja · Kasir dan Manajer</p>
    </div>

    <form method="POST" action="{{ url('/login') }}" class="space-y-5 px-6 py-6">
        @csrf

        @if ($errors->any())
            <div class="rounded-lg border border-red-300 bg-red-50 px-4 py-3 text-sm text-red-800">
                @foreach ($errors->all() as $pesan)
                    <div>{{ $pesan }}</div>
                @endforeach
            </div>
        @endif

        <div>
            <label for="username">Username</label>
            <input id="username" name="username" type="text" value="{{ old('username') }}"
                   placeholder="kasir01 atau manajer01" required autofocus class="max-w-none">
        </div>

        <div>
            <label for="password">Password</label>
            <input id="password" name="password" type="password" placeholder="••••••••" required class="max-w-none">
        </div>

        <button type="submit" class="w-full bg-kopi py-3 uppercase tracking-wide hover:bg-mocha-gelap">Masuk</button>
    </form>
</div>

</body>
</html>