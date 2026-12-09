<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Beranda') - {{ config('app.name') }}</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="d-flex flex-column min-vh-100">

<nav class="navbar navbar-expand-md bg-white border-bottom sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('home') }}">{{ config('app.name') }}</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Beranda</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#kelas">Kelas</a></li>
                <li class="nav-item"><a class="nav-link" href="#kontak">Kontak</a></li>
            </ul>
        </div>
    </div>
</nav>

<main class="flex-grow-1">
    @yield('content')
</main>

<footer id="kontak" class="bg-dark text-white py-5 mt-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-6">
                <h5>{{ config('app.name') }}</h5>
                <p class="text-white-50 mb-0">
                    Lembaga pelatihan teknologi dengan kelas online untuk semua level.
                </p>
            </div>
            <div class="col-md-6">
                <h5>Kontak</h5>
                <ul class="list-unstyled text-white-50 mb-0">
                    <li>Email: info@kelasonline.test</li>
                    <li>WhatsApp: 0812-0000-0000</li>
                    <li>Alamat: Jl. Contoh No. 1, Bukittinggi, Sumatera Barat</li>
                </ul>
            </div>
        </div>
        <hr class="border-secondary my-4">
        <p class="text-center text-white-50 small mb-0">
            &copy; {{ date('Y') }} {{ config('app.name') }}
        </p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>