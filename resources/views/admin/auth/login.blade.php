<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin | {{ config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/haura.css') }}" rel="stylesheet">
</head>
<body class="min-vh-100 d-flex align-items-center justify-content-center p-3">
    <div class="w-100" style="max-width: 400px;">
        <div class="kartu-info p-4">
            <div class="text-center mb-4">
                <div class="hs-brand-mark mx-auto mb-2" aria-hidden="true">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <rect x="9" y="2" width="6" height="4" rx="1"></rect>
                        <path d="M10 6v2h4V6"></path>
                        <rect x="6" y="8" width="12" height="14" rx="2.5"></rect>
                    </svg>
                </div>
                <h1 class="h4 judul-seksi mb-1">Panel Admin {{ config('app.name') }}</h1>
                <p class="small text-muted mb-0">Masuk dengan akun kasir atau pemilik toko.</p>
            </div>

            @if (session('sukses'))
                <div class="alert alert-success small">{{ session('sukses') }}</div>
            @endif
            @if ($errors->any())
                <div class="alert alert-danger small">{{ $errors->first() }}</div>
            @endif

            <form action="{{ route('admin.login.post') }}" method="POST" class="d-flex flex-column gap-3">
                @csrf
                <div>
                    <label for="username" class="form-label small fw-semibold">Username</label>
                    <input type="text" id="username" name="username" value="{{ old('username') }}"
                           class="form-control" required autofocus autocomplete="username">
                </div>
                <div>
                    <label for="password" class="form-label small fw-semibold">Password</label>
                    <input type="password" id="password" name="password"
                           class="form-control" required autocomplete="current-password">
                </div>
                <button type="submit" class="btn btn-haura w-100 py-2">Masuk</button>
            </form>

            <div class="text-center mt-3">
                <a href="{{ route('beranda') }}" class="small text-muted text-decoration-none">&larr; Kembali ke Website</a>
            </div>
        </div>
    </div>
</body>
</html>
