<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk Admin - {{ config('app.name') }}</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/core@1.0.0/dist/css/tabler.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@3.19.0/dist/tabler-icons.min.css">
</head>
<body class="d-flex flex-column bg-light">
<div class="page page-center">
    <div class="container container-tight py-4">
        <div class="text-center mb-4">
            <a href="{{ route('home') }}" class="navbar-brand">
                <i class="ti ti-school fs-1 text-primary me-2"></i>{{ config('app.name') }}
            </a>
        </div>

        <div class="card card-md shadow-sm">
            <div class="card-body">
                <h2 class="h2 text-center mb-1">Masuk ke Dashboard</h2>
                <p class="text-muted text-center mb-4">Khusus untuk admin pengelola.</p>

                <form method="POST" action="{{ route('login.attempt') }}" novalidate>
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" autocomplete="username" autofocus
                               class="form-control @error('email') is-invalid @enderror" placeholder="admin@kelasonline.test">
                        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <div class="input-group input-group-flat">
                            <input type="password" name="password" id="password" autocomplete="current-password"
                                   class="form-control @error('password') is-invalid @enderror" placeholder="Password">
                            <button type="button" class="btn btn-outline-secondary" id="togglePassword">
                                <i class="ti ti-eye"></i>
                            </button>
                            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <button class="btn btn-primary w-100" id="loginButton">Masuk</button>
                </form>
            </div>
        </div>

        <div class="text-center mt-3">
            <a href="{{ route('home') }}" class="text-muted"><i class="ti ti-arrow-left me-1"></i>Kembali ke beranda</a>
        </div>
    </div>
</div>

<script>
    const input = document.getElementById('password');
    const toggle = document.getElementById('togglePassword');
    toggle.addEventListener('click', () => {
        const show = input.type === 'password';
        input.type = show ? 'text' : 'password';
        toggle.innerHTML = show ? '<i class="ti ti-eye-off"></i>' : '<i class="ti ti-eye"></i>';
    });

    document.querySelector('form').addEventListener('submit', () => {
        const b = document.getElementById('loginButton');
        setTimeout(() => { b.disabled = true; b.textContent = 'Memproses...'; }, 0);
    });
    window.addEventListener('pageshow', e => { if (e.persisted) location.reload(); });
</script>
</body>
</html>