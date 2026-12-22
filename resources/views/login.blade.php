<!DOCTYPE html>
<html lang="id">
<head><meta charset="utf-8"><title>Login</title></head>
<body>
    <h1>Login</h1>
    @error('email') <p>{{ $message }}</p> @enderror

    <form method="POST" action="{{ route('login') }}">
        @csrf
        <p>Email: <input type="email" name="email" value="{{ old('email') }}"></p>
        <p>Password: <input type="password" name="password"></p>
        <button type="submit">Masuk</button>
    </form>
</body>
</html>