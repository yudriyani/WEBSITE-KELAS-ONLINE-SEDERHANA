<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') - {{ config('app.name') }}</title>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2290%22>🎓</text></svg>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/core@1.0.0/dist/css/tabler.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@3.19.0/dist/tabler-icons.min.css">
    <style>
        /* Navbar */
        .admin-nav { background: #fff; border-bottom: 1px solid #e6e8ec; box-shadow: 0 1px 2px rgba(16, 24, 40, .04); padding: .6rem 0; }
        .brand-mark {
            width: 38px; height: 38px; border-radius: 10px; margin-right: 10px;
            display: inline-flex; align-items: center; justify-content: center; color: #fff; font-size: 1.3rem;
            background: linear-gradient(135deg, #206bc4, #4299e1);
            box-shadow: 0 4px 10px rgba(32, 107, 196, .3);
        }
        .brand-name { font-weight: 700; font-size: 1.1rem; letter-spacing: -.01em; }

        /* Menu */
        .admin-menu { gap: 4px; }
        .admin-menu .nav-link {
            display: flex; align-items: center; gap: 6px; padding: 8px 14px; border-radius: 10px;
            color: #475467; font-weight: 500; transition: background .15s, color .15s;
        }
        .admin-menu .nav-link:hover { background: #f2f4f7; color: #1d2939; }
        .admin-menu .nav-link.active { background: #e8f1fb; color: #206bc4; font-weight: 600; }
        .admin-menu .nav-link .ti { font-size: 1.15rem; }

        /* Tombol Lihat Situs */
        .btn-site {
            display: inline-flex; align-items: center; gap: 6px; border-radius: 10px; font-weight: 500;
            border: 1px solid #d0d5dd; color: #344054; background: #fff; padding: 7px 14px;
        }
        .btn-site:hover { background: #f9fafb; color: #206bc4; border-color: #206bc4; }

        /* Menu pengguna */
        .user-toggle {
            display: inline-flex; align-items: center; gap: 10px; padding: 4px 10px 4px 4px; border-radius: 999px;
            background: #f2f4f7; border: 1px solid transparent; color: #1d2939; text-decoration: none; transition: .15s;
        }
        .user-toggle:hover, .user-toggle.show { background: #e8f1fb; border-color: #bcd6f1; color: #1d2939; }
        .user-avatar {
            width: 32px; height: 32px; border-radius: 50%; color: #fff; font-weight: 700; font-size: .85rem;
            display: inline-flex; align-items: center; justify-content: center;
            background: linear-gradient(135deg, #206bc4, #4299e1);
        }
        .user-name { font-weight: 600; font-size: .9rem; line-height: 1.1; }
        .user-role { font-size: .72rem; color: #667085; line-height: 1.1; }
        .user-menu { min-width: 230px; border: 1px solid #e6e8ec; border-radius: 12px; padding: 8px; box-shadow: 0 12px 28px rgba(16, 24, 40, .12); }
        .user-menu .dropdown-item { border-radius: 8px; display: flex; align-items: center; gap: 8px; padding: 8px 10px; }
        .user-menu .dropdown-item.logout { color: #d92d20; font-weight: 500; }
        .user-menu .dropdown-item.logout:hover { background: #fef3f2; color: #d92d20; }

        @media (max-width: 767.98px) {
            .nav-right { padding-top: 12px; margin-top: 12px; border-top: 1px solid #eef0f3; flex-wrap: wrap; }
        }

        /* Tombol aksi di tabel */
        .action-group { display: inline-flex; align-items: center; gap: 6px; }
        .action-group form { margin: 0; }
        .btn-action {
            min-width: 34px; height: 34px; padding: 0 9px; display: inline-flex; align-items: center; justify-content: center; gap: 6px;
            border-radius: 8px; border: 1px solid #e4e7ec; background: #fff; color: #475467;
            font-size: .85rem; font-weight: 600; text-decoration: none; cursor: pointer; transition: .15s;
        }
        .btn-action .ti { font-size: 1.1rem; }
        .btn-action:hover { background: #f9fafb; color: #1d2939; }
        .btn-action.view:hover   { background: #ecfdf3; color: #067647; border-color: #abefc6; }
        .btn-action.edit:hover   { background: #e8f1fb; color: #206bc4; border-color: #bcd6f1; }
        .btn-action.delete:hover { background: #fef3f2; color: #d92d20; border-color: #fecdca; }

        /* Tabel */
        .table thead th { font-size: .72rem; letter-spacing: .04em; color: #667085; background: #f9fafb; }
        .thumb-sm { width: 56px; height: 40px; border-radius: 8px; object-fit: cover; border: 1px solid #e4e7ec; }
        .thumb-empty { width: 56px; height: 40px; border-radius: 8px; background: #f2f4f7; color: #98a2b3;
                    display: inline-flex; align-items: center; justify-content: center; }
        .cell-avatar { width: 28px; height: 28px; border-radius: 50%; background: #e8f1fb; color: #206bc4; font-size: .75rem; font-weight: 700;
                    display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0; }

        /* Umum */
        .table-hover tbody tr:hover { background: rgba(32, 107, 196, .04); }
        .auto-hide { transition: opacity .4s; }
    </style>
</head>
<body>
@php
    $menu = [
        ['Dashboard', 'admin.dashboard',        'ti-layout-dashboard', 'admin.dashboard'],
        ['Kategori',  'admin.categories.index', 'ti-tags',             'admin.categories.*'],
        ['Kelas',     'admin.courses.index',    'ti-school',           'admin.courses.*'],
    ];
    $adminName = auth()->user()->name;
    $initial = \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($adminName, 0, 1));
@endphp

<div class="page">
    <header class="navbar navbar-expand-md admin-nav d-print-none sticky-top">
        <div class="container-xl">
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu" aria-label="Menu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <a class="navbar-brand d-flex align-items-center" href="{{ route('admin.dashboard') }}">
                <span class="brand-mark"><i class="ti ti-school"></i></span>
                <span class="brand-name">{{ config('app.name') }}</span>
            </a>

            <div class="collapse navbar-collapse" id="navMenu">
                <ul class="navbar-nav admin-menu me-auto ms-md-4">
                    @foreach ($menu as [$label, $route, $icon, $pattern])
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs($pattern) ? 'active' : '' }}" href="{{ route($route) }}">
                                <i class="ti {{ $icon }}"></i>{{ $label }}
                            </a>
                        </li>
                    @endforeach
                </ul>

                <div class="nav-right d-flex align-items-center gap-3">
                    <a href="{{ route('home') }}" target="_blank" class="btn-site">
                        <i class="ti ti-external-link"></i>Lihat Situs
                    </a>

                    <div class="dropdown">
                        <a href="#" class="user-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                            <span class="user-avatar">{{ $initial }}</span>
                            <span class="d-none d-lg-block">
                                <span class="user-name d-block">{{ $adminName }}</span>
                                <span class="user-role d-block">Administrator</span>
                            </span>
                            <i class="ti ti-chevron-down text-muted"></i>
                        </a>

                        <div class="dropdown-menu dropdown-menu-end user-menu">
                            <div class="px-2 py-2">
                                <div class="fw-semibold">{{ $adminName }}</div>
                                <div class="text-muted small">{{ auth()->user()->email }}</div>
                            </div>
                            <div class="dropdown-divider"></div>
                            
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button class="dropdown-item logout w-100 text-start">
                                    <i class="ti ti-logout"></i>Keluar
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <div class="page-wrapper">
        <div class="container-xl py-4">
            <x-alert />
            @yield('content')
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/@tabler/core@1.0.0/dist/js/tabler.min.js"></script>
<script>
    // Pesan sukses hilang sendiri setelah 5 detik
    document.querySelectorAll('.auto-hide').forEach(el => {
        setTimeout(() => { el.style.opacity = 0; setTimeout(() => el.remove(), 400); }, 5000);
    });

    // Cegah tombol diklik dua kali saat form dikirim
    document.querySelectorAll('form[method="POST"]').forEach(form => {
        form.addEventListener('submit', e => {
            if (e.defaultPrevented) return;
            const btn = form.querySelector('button:not([type]), button[type="submit"]');
           if (!btn || btn.hasAttribute('data-no-lock')) return;
            setTimeout(() => { btn.disabled = true; btn.textContent = 'Memproses...'; }, 0);
        });
    });
    window.addEventListener('pageshow', e => { if (e.persisted) location.reload(); });
</script>
@stack('scripts')
</body>
</html>