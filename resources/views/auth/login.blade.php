<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login Admin | {{ config('shop.name') }}</title>
  <style>
    body{margin:0;min-height:100vh;display:grid;place-items:center;background:#1a1a1a;color:#fafafa;font-family:sans-serif}
    form{width:min(90vw,20rem);display:grid;gap:.75rem}
    input[type=email],input[type=password],button{padding:.7rem;border-radius:.4rem;border:1px solid #404040}
    button{background:#22c55e;border:0;font-weight:700;cursor:pointer}
  </style>
</head>
<body>
  <form method="POST" action="{{ route('login.store') }}">
    @csrf
    <h1>{{ config('shop.name') }} Admin</h1>
    @error('email') <p role="alert">{{ $message }}</p> @enderror
    <input type="email" name="email" value="{{ old('email') }}" placeholder="Email" required autofocus>
    <input type="password" name="password" placeholder="Password" required>
    <label><input type="checkbox" name="remember"> Ingat saya</label>
    <button>Login</button>
    <a href="{{ route('shop.home') }}" style="color:#a3a3a3;text-align:center">← Kembali ke toko</a>
  </form>
</body>
</html>
