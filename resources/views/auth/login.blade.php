<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk | SI Rekrutmen</title>
    @include('partials.head')
</head>
<body>
<div class="login">
    <div class="login-art d-none d-lg-flex">
        <a href="{{ route('home') }}" class="brand text-decoration-none mb-4"><span class="brand-mark"><i class="bi bi-briefcase-fill"></i></span>SI Rekrutmen</a>
        <h1 class="login-h">Kelola rekrutmen dari satu tempat.</h1>
        <div class="mt-3">@include('home.scene')</div>
    </div>
    <div class="login-form">
        <div class="w-100" style="max-width:380px">
            <h2 class="mb-1">Masuk admin</h2>
            <p class="text-muted mb-4">Gunakan akun admin untuk membuka panel pengelolaan.</p>
            <form method="POST" action="{{ route('login') }}">
                @csrf
                <x-input name="email" type="email" label="Email" autofocus />
                <div class="mb-3">
                    <label class="form-label" for="password">Kata sandi</label>
                    <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror">
                    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-check mb-3"><input class="form-check-input" type="checkbox" name="remember" id="remember"><label class="form-check-label" for="remember">Ingat saya</label></div>
                <button class="btn btn-primary w-100 py-2">Masuk</button>
            </form>
            <a href="{{ route('home') }}" class="d-inline-block mt-3 small text-decoration-none">Kembali ke situs publik</a>
        </div>
    </div>
</div>
@include('partials.foot')
</body>
</html>
