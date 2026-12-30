<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Login</title>
</head>
<body>
    <h2>Login Admin</h2>

    @error('email')
        <p style="color:red">{{ $message }}</p>
    @enderror

    <form method="POST" action="/login">
        @csrf
        <p><input type="email" name="email" placeholder="Email" value="{{ old('email') }}" required></p>
        <p><input type="password" name="password" placeholder="Password" required></p>
        <button type="submit">Masuk</button>
    </form>
</body>
</html>