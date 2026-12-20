<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Beranda') | {{ config('app.name') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,400..600,0..1,0" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/haura.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body class="tema-haura d-flex flex-column min-vh-100">
    @php
        $nilaiToko = fn ($v) => (filled($v) && ! str_starts_with(trim((string) $v), '[')) ? trim((string) $v) : null;
        $namaTokoNav = $nilaiToko($toko?->nama_toko) ?? config('app.name');
        $alamatFooter = $nilaiToko($toko?->alamat);
        $jamFooter = $nilaiToko($toko?->jam_buka);
        $deskripsiFooter = $nilaiToko($toko?->deskripsi)
            ?? 'Butik parfum refill pilihan per mililiter. Pesan online tanpa akun, bawa botol sendiri tanpa biaya tambahan, lalu ambil langsung di toko.';
        $linkWaNav = $toko?->linkWhatsapp('Halo, saya mau tanya soal aroma parfum refill.');
    @endphp

    {{-- ========== NAVBAR PUTIH BERSIH (STICKY) ========== --}}
    <header class="hs-header sticky-top">
        <nav class="navbar navbar-expand-lg navbar-haura">
            <div class="container container-hs">
                {{-- Brand Emblem + Wordmark --}}
                <a class="navbar-brand d-flex align-items-center gap-2 text-decoration-none" href="{{ route('beranda') }}">
                    <span class="hs-brand-mark" aria-hidden="true">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="9" y="2" width="6" height="4" rx="1"></rect>
                            <path d="M10 6v2h4V6"></path>
                            <rect x="6" y="8" width="12" height="14" rx="2.5"></rect>
                            <path d="M9 13h6"></path>
                        </svg>
                    </span>
                    <span class="hs-brand-text">{{ strtoupper($namaTokoNav) }}</span>
                </a>

                {{-- Aksi kanan mobile + tombol menu --}}
                <div class="d-flex align-items-center gap-2 d-lg-none">
                    @if ($linkWaNav)
                        <a href="{{ $linkWaNav }}" target="_blank" rel="noopener" class="hs-icon-wa" aria-label="Tanya Penjual via WhatsApp">
                            <span class="material-symbols-outlined">chat</span>
                        </a>
                    @endif
                    <button type="button" class="hs-icon-btn js-toggle-search" aria-label="Cari aroma parfum">
                        <span class="material-symbols-outlined">search</span>
                    </button>
                    <button class="navbar-toggler hs-toggler" type="button" data-bs-toggle="collapse"
                            data-bs-target="#menuUtama" aria-controls="menuUtama"
                            aria-expanded="false" aria-label="Buka menu navigasi">
                        <span class="material-symbols-outlined">menu</span>
                    </button>
                </div>

                {{-- Menu Tengah + Aksi Kanan Desktop --}}
                <div class="collapse navbar-collapse" id="menuUtama">
                    <ul class="navbar-nav mx-auto gap-lg-3 my-3 my-lg-0">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('beranda') ? 'active' : '' }}" href="{{ route('beranda') }}">Beranda</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('aroma*') ? 'active' : '' }}" href="{{ url('/aroma') }}">Koleksi Aroma</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('beranda') }}#cara-pesan">Cara Pesan</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->is('cek-pesanan*', 'pesanan*') ? 'active' : '' }}" href="{{ url('/cek-pesanan') }}">Cek Pesanan</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('toko') ? 'active' : '' }}" href="{{ route('toko') }}">Info &amp; Lokasi</a>
                        </li>
                    </ul>

                    <div class="d-flex align-items-center gap-2 pb-2 pb-lg-0">
                        @if ($linkWaNav)
                            <a href="{{ $linkWaNav }}" target="_blank" rel="noopener"
                               class="hs-icon-wa d-none d-lg-inline-flex"
                               title="Tanya Penjual via WhatsApp" aria-label="Tanya Penjual via WhatsApp">
                                <span class="material-symbols-outlined">chat</span>
                            </a>
                        @endif

                        <button type="button" class="hs-icon-btn d-none d-lg-inline-flex js-toggle-search"
                                title="Cari aroma" aria-label="Cari aroma parfum">
                            <span class="material-symbols-outlined">search</span>
                        </button>

                        <a href="{{ url('/pesan') }}" class="btn btn-haura px-3 py-2 w-100 w-lg-auto">
                            Pesan Refill
                        </a>
                    </div>
                </div>
            </div>
        </nav>

        {{-- Panel Pencarian Expandable --}}
        <div id="hsSearchPanel" class="hs-search-panel d-none">
            <div class="container container-hs py-2">
                <form action="{{ url('/aroma') }}" method="GET" class="d-flex align-items-center gap-2">
                    <span class="material-symbols-outlined text-muted" aria-hidden="true">search</span>
                    <input type="search" name="q" id="hsSearchInput" class="form-control border-0 shadow-none px-1"
                           placeholder="Cari nama parfum (mis. Baccarat, Sauvage, Vanilla)..." maxlength="100">
                    <button type="submit" class="btn btn-haura btn-sm px-3">Cari</button>
                    <button type="button" class="btn btn-sm text-muted js-close-search">Tutup</button>
                </form>
            </div>
        </div>
    </header>

    {{-- ========== ISI HALAMAN ========== --}}
    <main class="flex-grow-1">
        @include('partials.alert')
        @yield('content')
    </main>

    {{-- ========== FOOTER MINIMALIS (#F8F8F8) ========== --}}
    <footer class="footer-haura mt-auto">
        <div class="container container-hs py-5">
            <div class="row g-4">
                <div class="col-12 col-sm-6 col-lg-4">
                    <div class="hs-brand-text mb-2">{{ strtoupper($namaTokoNav) }}</div>
                    <p class="small text-muted mb-0">{{ $deskripsiFooter }}</p>
                </div>

                <div class="col-6 col-lg-3">
                    <h2 class="hs-footer-title mb-2">Navigasi</h2>
                    <ul class="list-unstyled d-flex flex-column gap-1 small mb-0">
                        <li><a href="{{ route('beranda') }}">Beranda</a></li>
                        <li><a href="{{ url('/aroma') }}">Koleksi Aroma</a></li>
                        <li><a href="{{ route('beranda') }}#cara-pesan">Cara Pesan</a></li>
                        <li><a href="{{ url('/cek-pesanan') }}">Cek Pesanan</a></li>
                        <li><a href="{{ route('toko') }}">Info &amp; Lokasi</a></li>
                    </ul>
                </div>

                <div class="col-6 col-lg-3">
                    <h2 class="hs-footer-title mb-2">Alamat &amp; Jam Buka</h2>
                    <p class="small text-muted mb-2">{{ $alamatFooter ?? 'Alamat toko diatur oleh pemilik melalui panel admin.' }}</p>
                    <p class="small text-muted mb-0">
                        {{ $jamFooter ? 'Buka: ' . $jamFooter : 'Jam buka lihat Info Toko' }}
                    </p>
                </div>

                <div class="col-12 col-sm-6 col-lg-2">
                    <h2 class="hs-footer-title mb-2">Metode Pembayaran</h2>
                    <div class="d-flex flex-wrap gap-2">
                        <span class="hs-pay-chip">QRIS</span>
                        <span class="hs-pay-chip">Transfer Bank</span>
                        <span class="hs-pay-chip">Tunai di Toko</span>
                    </div>
                </div>
            </div>

            <div class="hs-footer-bottom mt-4 pt-3 d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2 small text-muted">
                <span>&copy; {{ date('Y') }} {{ $namaTokoNav }}. Semua hak dilindungi.</span>
                <span class="d-flex align-items-center gap-3">
                    <span>Khusus pengambilan di toko</span>
                    <span aria-hidden="true">&middot;</span>
                    <a href="{{ route('admin.login') }}" class="text-muted text-decoration-none">Login Admin</a>
                </span>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    (() => {
        const panel = document.getElementById('hsSearchPanel');
        const input = document.getElementById('hsSearchInput');
        if (!panel) return;

        document.querySelectorAll('.js-toggle-search').forEach((btn) => {
            btn.addEventListener('click', () => {
                panel.classList.toggle('d-none');
                if (!panel.classList.contains('d-none') && input) input.focus();
            });
        });

        document.querySelectorAll('.js-close-search').forEach((btn) => {
            btn.addEventListener('click', () => panel.classList.add('d-none'));
        });
    })();
    </script>
    @stack('scripts')
</body>
</html>
