<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') | Admin {{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Material+Symbols+Outlined:wght@400&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/haura.css') }}" rel="stylesheet">
</head>
<body class="tema-admin">
@php
    $adminAktif = auth('admin')->user();
    $inisialAdmin = $adminAktif ? strtoupper(substr(trim($adminAktif->nama), 0, 1)) : 'A';
@endphp
<div class="d-lg-flex admin-shell">

    {{-- ========== SIDEBAR PUTIH BERSIH (tetap di laptop, offcanvas di HP) ========== --}}
    <aside class="admin-sidebar">
        <div class="offcanvas-lg offcanvas-start" tabindex="-1" id="menuAdmin" aria-labelledby="judulMenuAdmin">
            <div class="offcanvas-header border-bottom d-lg-none">
                <h5 class="offcanvas-title fw-semibold" id="judulMenuAdmin">{{ config('app.name') }}</h5>
                <button type="button" class="btn-close"
                        data-bs-dismiss="offcanvas" data-bs-target="#menuAdmin" aria-label="Tutup"></button>
            </div>
            <div class="offcanvas-body">
                @if ($adminAktif)
                    <div class="d-flex align-items-center gap-2 pb-3 mb-2 border-bottom">
                        <div class="admin-avatar">
                            {{ $inisialAdmin }}
                            <span class="admin-online-dot" aria-hidden="true"></span>
                        </div>
                        <div class="min-w-0">
                            <div class="fw-semibold small text-truncate">{{ $adminAktif->nama }}</div>
                            <div class="text-muted" style="font-size: 0.75rem;">{{ ucfirst($adminAktif->peran) }}</div>
                        </div>
                    </div>
                @endif

                <nav class="nav flex-column gap-1" aria-label="Menu admin">
                    <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                        <span class="material-symbols-outlined" aria-hidden="true">dashboard</span>
                        <span>Dashboard</span>
                    </a>
                    <a class="nav-link {{ request()->is('admin/pesanan*') ? 'active' : '' }}" href="{{ url('/admin/pesanan') }}">
                        <span class="material-symbols-outlined" aria-hidden="true">receipt_long</span>
                        <span>Pesanan</span>
                    </a>
                    <a class="nav-link {{ request()->is('admin/penjualan*') ? 'active' : '' }}" href="{{ url('/admin/penjualan/baru') }}">
                        <span class="material-symbols-outlined" aria-hidden="true">point_of_sale</span>
                        <span>Catat Penjualan</span>
                    </a>
                    <a class="nav-link {{ request()->is('admin/tunggu*') ? 'active' : '' }}" href="{{ url('/admin/tunggu') }}">
                        <span class="material-symbols-outlined" aria-hidden="true">notifications_active</span>
                        <span>Daftar Tunggu</span>
                    </a>

                    <div class="admin-nav-section">Kelola Katalog</div>
                    <a class="nav-link {{ request()->is('admin/aroma*') ? 'active' : '' }}" href="{{ route('admin.aroma.index') }}">
                        <span class="material-symbols-outlined" aria-hidden="true">spa</span>
                        <span>Aroma</span>
                    </a>
                    <a class="nav-link {{ request()->is('admin/kategori*') ? 'active' : '' }}" href="{{ route('admin.kategori.index') }}">
                        <span class="material-symbols-outlined" aria-hidden="true">category</span>
                        <span>Kategori</span>
                    </a>
                    <a class="nav-link {{ request()->is('admin/botol*') ? 'active' : '' }}" href="{{ route('admin.botol.index') }}">
                        <span class="material-symbols-outlined" aria-hidden="true">science</span>
                        <span>Botol</span>
                    </a>

                    <div class="admin-nav-section">Pengaturan</div>
                    <a class="nav-link {{ request()->is('admin/toko*') ? 'active' : '' }}" href="{{ url('/admin/toko') }}">
                        <span class="material-symbols-outlined" aria-hidden="true">storefront</span>
                        <span>Info Toko</span>
                    </a>
                </nav>

                <div class="admin-promo-box mt-4">
                    <div class="fw-semibold small">{{ config('app.name') }}</div>
                    <p class="text-muted mb-2 mt-1" style="font-size: 0.76rem;">
                        Pantau tampilan katalog dan formulir pesan pembeli secara langsung.
                    </p>
                    <a class="btn btn-outline-haura btn-sm w-100 rounded-pill mb-2" href="{{ route('beranda') }}" target="_blank" rel="noopener">
                        Lihat Website
                    </a>
                    <form action="{{ route('admin.logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-link btn-sm text-muted text-decoration-none w-100 p-0">
                            Keluar
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </aside>

    {{-- ========== ISI HALAMAN ADMIN ========== --}}
    <div class="admin-konten d-flex flex-column">
        <header class="admin-topbar d-flex align-items-center justify-content-between gap-2 px-3 px-lg-4 py-2 @if(View::hasSection('sembunyikan_topbar')) d-lg-none @endif">
            <div class="d-flex align-items-center gap-2">
                <button class="btn btn-outline-haura btn-sm d-lg-none d-inline-flex align-items-center gap-1" type="button"
                        data-bs-toggle="offcanvas" data-bs-target="#menuAdmin" aria-controls="menuAdmin">
                    <span class="material-symbols-outlined" style="font-size: 1.1rem;" aria-hidden="true">menu</span>
                    <span>Menu</span>
                </button>
                <span class="fw-semibold">@yield('judul_halaman', 'Panel Admin')</span>
            </div>
            @if ($adminAktif)
                <span class="small text-muted d-none d-sm-inline">
                    {{ $adminAktif->nama }} ({{ ucfirst($adminAktif->peran) }})
                </span>
            @endif
        </header>

        <div class="px-3 px-lg-4 pt-3">
            @include('partials.alert')
        </div>

        <main class="container-fluid px-3 px-lg-4 pb-4 pt-2 flex-grow-1" style="max-width: 1320px;">
            @yield('content')
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
