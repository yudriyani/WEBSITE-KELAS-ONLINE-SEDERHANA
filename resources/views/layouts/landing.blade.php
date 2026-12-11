<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Beranda') - {{ config('app.name') }}</title>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2290%22>🎓</text></svg>">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

    <style>
        :root { --brand: #4f46e5; --brand-dark: #4338ca; --ink: #0f172a; --muted: #64748b; --line: #e2e8f0; }
        html { scroll-behavior: smooth; }
        [id] { scroll-margin-top: 90px; }
        body { font-family: 'Inter', system-ui, sans-serif; color: var(--ink); background: #f8fafc; }

        .btn-primary {
            --bs-btn-bg: var(--brand); --bs-btn-border-color: var(--brand);
            --bs-btn-hover-bg: var(--brand-dark); --bs-btn-hover-border-color: var(--brand-dark);
            --bs-btn-active-bg: var(--brand-dark); --bs-btn-active-border-color: var(--brand-dark);
            --bs-btn-disabled-bg: var(--brand); --bs-btn-disabled-border-color: var(--brand);
        }
        .btn-outline-primary {
            --bs-btn-color: var(--brand); --bs-btn-border-color: var(--brand);
            --bs-btn-hover-bg: var(--brand); --bs-btn-hover-border-color: var(--brand);
            --bs-btn-active-bg: var(--brand); --bs-btn-active-border-color: var(--brand);
        }
        .form-control:focus, .form-select:focus { border-color: var(--brand); box-shadow: 0 0 0 .2rem rgba(79,70,229,.15); }
        .page-link { color: var(--brand); }
        .page-item.active .page-link { background: var(--brand); border-color: var(--brand); }

        .site-nav { background: rgba(255,255,255,.9); backdrop-filter: blur(8px); border-bottom: 1px solid var(--line); }
        .brand-dot { display: inline-block; width: 12px; height: 12px; border-radius: 50%; background: var(--brand); margin-right: 8px; }
        .nav-link { font-weight: 500; color: var(--muted); }
        .nav-link:hover { color: var(--brand); }

        .hero {
            color: #fff; padding: 88px 0 72px;
            background:
                radial-gradient(circle at 15% 20%, rgba(99,102,241,.9) 0, transparent 42%),
                radial-gradient(circle at 85% 25%, rgba(168,85,247,.7) 0, transparent 38%),
                linear-gradient(135deg, #1e1b4b, #4338ca);
        }
        .hero-pill { display: inline-block; padding: 6px 14px; border-radius: 999px; background: rgba(255,255,255,.15); font-size: .85rem; font-weight: 500; }
        .hero h1 { font-weight: 800; letter-spacing: -.02em; }
        .hero-search { background: #fff; border-radius: 14px; padding: 8px; box-shadow: 0 20px 40px rgba(15,23,42,.25); }
        .hero-search input { border: 0; box-shadow: none !important; }
        .hero-stat strong { display: block; font-size: 1.6rem; font-weight: 800; }
        .hero-stat span { font-size: .85rem; opacity: .8; }

        .chip { display: inline-block; padding: 7px 16px; border-radius: 999px; border: 1px solid var(--line); background: #fff;
                color: var(--muted); font-size: .9rem; font-weight: 500; text-decoration: none; white-space: nowrap; transition: .15s; }
        .chip:hover { border-color: var(--brand); color: var(--brand); }
        .chip.active { background: var(--brand); border-color: var(--brand); color: #fff; }
        .chip-scroll { display: flex; gap: 8px; overflow-x: auto; padding-bottom: 6px; }

        .course-card { background: #fff; border: 1px solid var(--line); border-radius: 16px; overflow: hidden; transition: .2s; }
        .course-card:hover { transform: translateY(-4px); box-shadow: 0 16px 32px rgba(15,23,42,.1); border-color: #c7d2fe; }
        .thumb { position: relative; aspect-ratio: 16 / 10; background: #e2e8f0; }
        .thumb img { width: 100%; height: 100%; object-fit: cover; }
        .thumb-fallback { width: 100%; height: 100%; display: flex; align-items: center; justify-content: center;
                          font-size: 3.2rem; font-weight: 800; color: rgba(255,255,255,.92); }
        .badge-cat { position: absolute; top: 12px; left: 12px; background: rgba(255,255,255,.95); color: var(--ink);
                     font-size: .75rem; font-weight: 600; padding: 4px 10px; border-radius: 999px; }
        .avatar { width: 28px; height: 28px; border-radius: 50%; background: #e0e7ff; color: var(--brand);
                  display: inline-flex; align-items: center; justify-content: center; font-size: .8rem; font-weight: 700; }
        .price { font-weight: 800; font-size: 1.05rem; }
        .price.free { color: #16a34a; }
        .clamp-3 { display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; }

        .detail-cover { border-radius: 16px; overflow: hidden; aspect-ratio: 16 / 8; background: #e2e8f0; }
        .detail-cover img { width: 100%; height: 100%; object-fit: cover; }
        .sticky-card { position: sticky; top: 90px; border: 1px solid var(--line); border-radius: 16px; background: #fff;
                       box-shadow: 0 10px 30px rgba(15,23,42,.06); }
        
        .crumbs { display: flex; flex-wrap: wrap; align-items: center; gap: 8px; margin-bottom: 20px; font-size: .9rem; color: var(--muted); }
        .crumbs a { color: var(--muted); text-decoration: none; font-weight: 500; }
        .crumbs a:hover { color: var(--brand); }
        .crumbs .sep { color: #cbd5e1; }
        .crumbs .current { color: var(--ink); font-weight: 600; min-width: 0; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }

        .site-footer { background: #0f172a; color: #cbd5e1; }
        .site-footer h6 { color: #fff; }
        .site-footer a { color: #cbd5e1; text-decoration: none; }
        .site-footer a:hover { color: #fff; }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">

<nav class="navbar navbar-expand-md site-nav sticky-top py-3">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('home') }}">
            <span class="brand-dot"></span>{{ config('app.name') }}
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-label="Menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav ms-auto align-items-md-center gap-md-2">
                <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Beranda</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#kelas">Kelas</a></li>
                <li class="nav-item"><a class="nav-link" href="#kontak">Kontak</a></li>
                <li class="nav-item ms-md-2">
                    <a class="btn btn-primary btn-sm px-3" href="{{ route('home') }}#kelas">Lihat Kelas</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<main class="flex-grow-1">
    @yield('content')
</main>

<footer id="kontak" class="site-footer pt-5 pb-4 mt-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-5">
                <h6 class="fw-bold fs-5"><span class="brand-dot"></span>{{ config('app.name') }}</h6>
                <p class="mb-0">Lembaga pelatihan teknologi dengan kelas online untuk berbagai level, dari pemula sampai lanjutan.</p>
            </div>
            <div class="col-6 col-md-3">
                <h6 class="fw-semibold">Menu</h6>
                <ul class="list-unstyled mb-0">
                    <li><a href="{{ route('home') }}">Beranda</a></li>
                    <li><a href="{{ route('home') }}#kelas">Daftar Kelas</a></li>
                </ul>
            </div>
            <div class="col-6 col-md-4">
                <h6 class="fw-semibold">Kontak</h6>
                <ul class="list-unstyled mb-0">
                    <li>Email: info@kelasonline.test</li>
                    <li>WhatsApp: 0812-0000-0000</li>
                    <li>Jl. Contoh No. 1, Bukittinggi, Sumatera Barat</li>
                </ul>
            </div>
        </div>
        <hr class="border-secondary my-4">
        <p class="text-center small mb-0">&copy; {{ date('Y') }} {{ config('app.name') }}. Semua hak dilindungi.</p>
    </div>
</footer>

<button id="toTop" type="button" aria-label="Kembali ke atas"
        class="btn btn-primary rounded-circle position-fixed d-none"
        style="right: 20px; bottom: 20px; width: 44px; height: 44px; z-index: 1030;">&uarr;</button>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const toTop = document.getElementById('toTop');
    window.addEventListener('scroll', () => toTop.classList.toggle('d-none', window.scrollY < 400));
    toTop.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));

    document.querySelectorAll('form[method="POST"]').forEach(form => {
        form.addEventListener('submit', e => {
            if (e.defaultPrevented) return;
            const btn = form.querySelector('button:not([type]), button[type="submit"]');
            if (!btn) return;
            setTimeout(() => { btn.disabled = true; btn.textContent = 'Memproses...'; }, 0);
        });
    });
    window.addEventListener('pageshow', e => { if (e.persisted) location.reload(); });
</script>
@stack('scripts')
</body>
</html>