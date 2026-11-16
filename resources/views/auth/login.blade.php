<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk - Kedai Kopi Senja</title>
</head>
<body>
<h1>Kedai Kopi Senja</h1>

<form method="POST" action="{{ url('/login') }}">
    @csrf

    <p>
        <label for="username">Username</label><br>
        <input id="username" name="username" type="text" value="{{ old('username') }}" required autofocus>
        @error('username')
            <br><small style="color:red">{{ $message }}</small>
        @enderror
    </p>

    <p>
        <label for="password">Password</label><br>
        <input id="password" name="password" type="password" required>
        @error('password')
            <br><small style="color:red">{{ $message }}</small>
        @enderror
    </p>

    <button type="submit">Masuk</button>
</form>
</body>
</html>