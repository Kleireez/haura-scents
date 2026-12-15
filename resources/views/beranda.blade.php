@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
@php
    use App\Support\Format;

    $nilai = fn ($v) => (filled($v) && ! str_starts_with(trim((string) $v), '[')) ? trim((string) $v) : null;
    $namaToko = $nilai($toko?->nama_toko) ?? config('app.name');
    $alamat   = $nilai($toko?->alamat);
    $jamBuka  = $nilai($toko?->jam_buka);
    $linkWa   = $toko?->linkWhatsapp('Halo, saya mau tanya rekomendasi aroma parfum refill.');
    $linkMaps = 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode($alamat ?? $namaToko);

    $fotoStudio = [
        'images/studio-3.jpg',
        'images/studio-4.jpg',
        'images/studio-1.png',
        'images/studio-2.png',
    ];

    $kelasChipKategori = function (?string $nama): string {
        return match (mb_strtolower((string) $nama)) {
            'fresh'  => 'hs-chip-fresh',
            'floral' => 'hs-chip-floral',
            'woody'  => 'hs-chip-woody',
            'manis'  => 'hs-chip-manis',
            default  => '',
        };
    };

    $ringkasKetahanan = function (?string $ketahanan): string {
        if (! $ketahanan) {
            return 'Refill';
        }
        if (preg_match('/\d+\s*[-–]\s*\d+\s*jam/i', $ketahanan, $m)) {
            return ucfirst(strtolower(trim($m[0])));
        }
        return \Illuminate\Support\Str::limit($ketahanan, 14, '');
    };
@endphp

{{-- ========== 1. HERO BANNER EDITORIAL (~280px, TANPA TOMBOL) ========== --}}
<section id="beranda" class="hs-hero">
    <img src="{{ asset('images/hero-banner.jpg') }}"
         alt="Botol parfum kristal berisi cairan amber hangat di atas batu gelap"
         class="hs-hero-img">
    <div class="hs-hero-scrim"></div>

    <div class="container container-hs position-relative py-5">
        <div style="max-width: 560px;">
            <h1 class="hs-hero-title mb-3">Koleksi Parfum Refill</h1>
            <p class="hs-hero-sub mb-0">
                Wangi pilihan per mililiter mulai {{ Format::rupiah($hargaMulai ?? 2500) }}/ml &mdash;
                bawa botol sendiri atau pakai botol toko, pesan online lalu ambil langsung di toko.
            </p>
        </div>
    </div>
</section>

{{-- ========== 2. KOLEKSI PILIHAN + SIDEBAR FILTER KIRI (ALA FRAGSTALK) ========== --}}
<section id="koleksi" class="py-5">
    <div class="container container-hs">
        <div class="row g-4 align-items-start">
            {{-- Sidebar Filter Kiri --}}
            <aside class="col-12 col-lg-3">
                <div class="hs-filter-box">
                    <div class="d-flex align-items-center justify-content-between pb-3 border-bottom">
                        <span class="fw-semibold">Filter</span>
                        <button type="button" id="hsResetFilter" class="btn btn-link btn-sm text-muted text-decoration-none p-0">
                            Reset
                        </button>
                    </div>

                    <details open class="hs-filter-group">
                        <summary>
                            <span>Kategori Aroma</span>
                            <span class="material-symbols-outlined hs-chevron">expand_more</span>
                        </summary>
                        <div class="pt-2 d-flex flex-column gap-2 small">
                            <label class="d-flex align-items-center gap-2">
                                <input type="radio" name="hs_kat" value="semua" checked class="form-check-input mt-0 js-side-kat">
                                <span>Semua Aroma</span>
                            </label>
                            @foreach ($daftarKategori as $kategori)
                                @php
                                    $slugKat = mb_strtolower($kategori->nama_kategori);
                                @endphp
                                <label class="d-flex align-items-center justify-content-between gap-2 text-muted">
                                    <span class="d-flex align-items-center gap-2">
                                        <input type="radio" name="hs_kat" value="{{ $slugKat }}" class="form-check-input mt-0 js-side-kat">
                                        <span>{{ $kategori->nama_kategori }}</span>
                                    </span>
                                    <span class="small">{{ $kategori->aroma_aktif_count }}</span>
                                </label>
                            @endforeach
                        </div>
                    </details>

                    <details open class="hs-filter-group">
                        <summary>
                            <span>Ketersediaan Stok</span>
                            <span class="material-symbols-outlined hs-chevron">expand_more</span>
                        </summary>
                        <div class="pt-2 d-flex flex-column gap-2 small">
                            <label class="d-flex align-items-center gap-2">
                                <input type="checkbox" id="hsStokTersedia" checked class="form-check-input mt-0 js-side-filter">
                                <span>Tersedia di Toko</span>
                            </label>
                            <label class="d-flex align-items-center gap-2 text-muted">
                                <input type="checkbox" id="hsStokKosong" checked class="form-check-input mt-0 js-side-filter">
                                <span>Stok Kosong</span>
                            </label>
                        </div>
                    </details>

                    <details open class="hs-filter-group">
                        <summary>
                            <span>Rentang Harga</span>
                            <span class="material-symbols-outlined hs-chevron">expand_more</span>
                        </summary>
                        <div class="pt-2 d-flex flex-column gap-2 small text-muted">
                            <label class="d-flex align-items-center gap-2">
                                <input type="checkbox" id="hsHargaLow" class="form-check-input mt-0 js-side-filter">
                                <span class="tabular-nums">Rp2.500 &ndash; Rp3.500 / ml</span>
                            </label>
                            <label class="d-flex align-items-center gap-2">
                                <input type="checkbox" id="hsHargaHigh" class="form-check-input mt-0 js-side-filter">
                                <span class="tabular-nums">&gt; Rp3.500 / ml</span>
                            </label>
                        </div>
                    </details>

                    <details open class="hs-filter-group">
                        <summary>
                            <span>Populer</span>
                            <span class="material-symbols-outlined hs-chevron">expand_more</span>
                        </summary>
                        <div class="pt-2 d-flex flex-column gap-2 small text-muted">
                            <label class="d-flex align-items-center gap-2">
                                <input type="checkbox" id="hsHanyaPopuler" class="form-check-input mt-0 js-side-filter">
                                <span>Hanya Koleksi Populer</span>
                            </label>
                        </div>
                    </details>
                </div>
            </aside>

            {{-- Konten Kanan: Header, Pills, Sort, Grid 3 Kolom --}}
            <div class="col-12 col-lg-9">
                <div class="d-flex align-items-baseline justify-content-between gap-2 mb-3">
                    <h2 class="h3 judul-seksi mb-0">Koleksi Pilihan</h2>
                    <a href="{{ route('aroma.index') }}" class="small fw-semibold text-decoration-none text-dark">
                        Lihat Semua &rarr;
                    </a>
                </div>

                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
                    <div class="d-flex flex-wrap gap-2" role="tablist" aria-label="Filter kategori aroma">
                        <button type="button" class="hs-pill active js-pill-kat" data-filter="semua">Semua</button>
                        <button type="button" class="hs-pill js-pill-kat" data-filter="populer">Populer</button>
                        @foreach ($daftarKategori as $kategori)
                            <button type="button" class="hs-pill js-pill-kat" data-filter="{{ mb_strtolower($kategori->nama_kategori) }}">
                                {{ $kategori->nama_kategori }}
                            </button>
                        @endforeach
                    </div>

                    <div>
                        <label for="hsSortSelect" class="visually-hidden">Urutkan produk</label>
                        <select id="hsSortSelect" class="form-select form-select-sm">
                            <option value="populer">Urutkan: Populer</option>
                            <option value="termurah">Urutkan: Harga Terendah</option>
                            <option value="termahal">Urutkan: Harga Tertinggi</option>
                        </select>
                    </div>
                </div>

                @if ($aromaPilihan->isEmpty())
                    <div class="hs-surface-strip p-5 text-center text-muted">
                        Belum ada aroma aktif di katalog.
                    </div>
                @else
                    <div class="row g-3 g-md-4 row-cols-2 row-cols-md-3" id="hsProductGrid">
                        @foreach ($aromaPilihan as $i => $aroma)
                            @php
                                $kosong = $aroma->status_stok === 'kosong';
                                $namaKat = $aroma->kategori->nama_kategori ?? 'Refill';
                                $slugKat = mb_strtolower($namaKat);
                                $gambar = $aroma->foto
                                    ? asset('storage/' . $aroma->foto)
                                    : asset($fotoStudio[$i % count($fotoStudio)]);
                            @endphp
                            <div class="col hs-grid-item"
                                 data-category="{{ $slugKat }}"
                                 data-popular="{{ $aroma->populer ? '1' : '0' }}"
                                 data-stock="{{ $kosong ? 'kosong' : 'tersedia' }}"
                                 data-price="{{ $aroma->harga_per_ml }}"
                                 data-order="{{ $i }}">
                                <article class="hs-product-card {{ $kosong ? 'opacity-75' : '' }}">
                                    <div class="d-flex flex-column gap-2">
                                        <a href="{{ route('aroma.show', $aroma) }}" class="hs-studio-tile">
                                            <img src="{{ $gambar }}" alt="Botol parfum {{ $aroma->nama_aroma }}" loading="lazy">
                                            @if ($aroma->populer)
                                                <span class="hs-badge-populer">Populer</span>
                                            @endif
                                        </a>

                                        <div class="d-flex align-items-center justify-content-between gap-1 mt-1">
                                            <span class="hs-cat-label">{{ $namaKat }}</span>
                                            @if ($kosong)
                                                <span class="hs-stock-empty">Stok Kosong</span>
                                            @else
                                                <span class="hs-stock-ready">Tersedia</span>
                                            @endif
                                        </div>

                                        <h3 class="hs-product-title mb-0">
                                            <a href="{{ route('aroma.show', $aroma) }}" class="text-decoration-none text-dark">
                                                {{ $aroma->nama_aroma }}
                                            </a>
                                        </h3>

                                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-1">
                                            <span class="hs-price">{{ Format::rupiah($aroma->harga_per_ml) }} / ml</span>
                                            <span class="hs-badge-emerald">{{ $ringkasKetahanan($aroma->ketahanan) }}</span>
                                        </div>

                                        <div class="d-flex flex-wrap align-items-center gap-1">
                                            <span class="hs-chip-ml">{{ $ukuranMin }}&ndash;{{ $ukuranMaks }} ML</span>
                                            <span class="hs-chip-cat {{ $kelasChipKategori($namaKat) }}">{{ $namaKat }}</span>
                                        </div>
                                    </div>

                                    <div class="pt-3 mt-1">
                                        @if ($kosong)
                                            <button type="button" class="btn btn-haura w-100 py-2 text-uppercase" disabled>
                                                Stok Kosong
                                            </button>
                                        @else
                                            <a href="{{ route('pesan.create', ['aroma' => $aroma->id_aroma]) }}"
                                               class="btn btn-haura w-100 py-2 text-uppercase">
                                                Pesan Refill
                                            </a>
                                        @endif
                                    </div>
                                </article>
                            </div>
                        @endforeach
                    </div>

                    <div id="hsEmptyFilter" class="hs-surface-strip p-4 text-center text-muted mt-3 d-none">
                        Tidak ada aroma yang cocok dengan filter yang dipilih.
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>

{{-- ========== 3. CARA MEMESAN REFILL (#FAFAFA STRIP) ========== --}}
<section id="cara-pesan" class="hs-strip-section py-5">
    <div class="container container-hs">
        <div class="d-flex flex-column flex-md-row align-items-md-end justify-content-between gap-2 mb-4">
            <div>
                <h2 class="h3 judul-seksi mb-1">Cara Memesan Refill</h2>
                <p class="text-muted mb-0">Tanpa perlu membuat akun. Pesan dari rumah dan ambil langsung di toko kami.</p>
            </div>
            <span class="hs-badge-emerald-soft align-self-start align-self-md-auto">Bawa Botol Rp0</span>
        </div>

        <div class="row g-3 g-lg-4">
            <div class="col-12 col-sm-6 col-lg-3">
                <article class="hs-step-card">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="small fw-semibold text-muted tabular-nums">01</span>
                        <span class="material-symbols-outlined">science</span>
                    </div>
                    <h3 class="h6 fw-semibold mb-2">Pilih Aroma &amp; ml</h3>
                    <p class="small text-muted mb-0">
                        Pilih parfum favorit Anda dan tentukan takaran mililiter sesuai kebutuhan ({{ $ukuranMin }}&ndash;{{ $ukuranMaks }} ml).
                    </p>
                </article>
            </div>

            <div class="col-12 col-sm-6 col-lg-3">
                <article class="hs-step-card">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="small fw-semibold text-muted tabular-nums">02</span>
                        <span class="material-symbols-outlined">recycling</span>
                    </div>
                    <h3 class="h6 fw-semibold mb-2">Bawa Botol Sendiri (Rp0) atau Botol Toko</h3>
                    <p class="small text-muted mb-0">
                        Gunakan botol parfum lama Anda tanpa biaya tambahan, atau pilih botol kaca baru dari toko.
                    </p>
                </article>
            </div>

            <div class="col-12 col-sm-6 col-lg-3">
                <article class="hs-step-card">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="small fw-semibold text-muted tabular-nums">03</span>
                        <span class="material-symbols-outlined">qr_code_2</span>
                    </div>
                    <h3 class="h6 fw-semibold mb-2">Bayar (QRIS / Transfer / Tunai)</h3>
                    <p class="small text-muted mb-0">
                        Selesaikan pembayaran secara praktis via QRIS, transfer bank, atau tunai saat pengambilan.
                    </p>
                </article>
            </div>

            <div class="col-12 col-sm-6 col-lg-3">
                <article class="hs-step-card">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <span class="small fw-semibold text-muted tabular-nums">04</span>
                        <span class="material-symbols-outlined">storefront</span>
                    </div>
                    <h3 class="h6 fw-semibold mb-2">Cek Kode Pesanan &amp; Ambil di Toko</h3>
                    <p class="small text-muted mb-0">
                        Pantau status dengan kode transaksi Anda, lalu ambil langsung di toko saat pesanan siap.
                    </p>
                </article>
            </div>
        </div>
    </div>
</section>

{{-- ========== 4. LOKASI TOKO & PETA INTERAKTIF ========== --}}
<section id="lokasi" class="py-5">
    <div class="container container-hs">
        <div class="row g-4 align-items-stretch">
            <div class="col-12 col-lg-5 d-flex flex-column justify-content-center gap-3">
                <div>
                    <h2 class="h3 judul-seksi mb-2">Lokasi Toko &amp; Jam Buka</h2>
                    <p class="text-muted mb-0">
                        Kunjungi {{ $namaToko }} untuk mencium tester secara langsung, konsultasi campuran (mix), atau mengambil pesanan refill Anda.
                    </p>
                </div>

                <div class="border-top border-bottom py-3 d-flex flex-column gap-3">
                    <div class="d-flex align-items-start gap-2">
                        <span class="material-symbols-outlined mt-1">location_on</span>
                        <div>
                            <div class="small fw-semibold">Alamat Toko</div>
                            <div class="small text-muted">
                                {{ $alamat ?? 'Alamat toko belum diisi oleh pemilik (atur lewat panel admin).' }}
                            </div>
                        </div>
                    </div>

                    <div class="d-flex align-items-start gap-2">
                        <span class="material-symbols-outlined mt-1">schedule</span>
                        <div>
                            <div class="small fw-semibold">Jam Operasional</div>
                            <div class="small text-muted">{{ $jamBuka ?? 'Jam buka belum diisi oleh pemilik toko.' }}</div>
                        </div>
                    </div>

                    <div class="d-flex align-items-start gap-2">
                        <span class="material-symbols-outlined mt-1">verified</span>
                        <div>
                            <div class="small fw-semibold mb-1">Layanan di Toko</div>
                            <div class="d-flex flex-wrap gap-1">
                                <span class="hs-chip-ml">Tester Langsung</span>
                                <span class="hs-chip-ml">Rekomendasi &amp; Mix Aroma</span>
                                <span class="hs-chip-ml">Pengambilan Pesanan Web</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ $linkMaps }}" target="_blank" rel="noopener"
                       class="btn btn-haura px-4 py-2 d-inline-flex align-items-center gap-2">
                        <span class="material-symbols-outlined fs-6">location_on</span>
                        <span>Buka Google Maps</span>
                    </a>
                    @if ($linkWa)
                        <a href="{{ $linkWa }}" target="_blank" rel="noopener"
                           class="btn btn-wa px-4 py-2 d-inline-flex align-items-center gap-2">
                            <span class="material-symbols-outlined fs-6">chat</span>
                            <span>Chat WhatsApp</span>
                        </a>
                    @endif
                </div>
            </div>

            <div class="col-12 col-lg-7">
                @include('partials.peta-toko', ['mapId' => 'petaBeranda'])
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
(() => {
    const grid = document.getElementById('hsProductGrid');
    if (!grid) return;

    const items = Array.from(grid.querySelectorAll('.hs-grid-item'));
    const pills = document.querySelectorAll('.js-pill-kat');
    const radios = document.querySelectorAll('.js-side-kat');
    const chkTersedia = document.getElementById('hsStokTersedia');
    const chkKosong = document.getElementById('hsStokKosong');
    const chkLow = document.getElementById('hsHargaLow');
    const chkHigh = document.getElementById('hsHargaHigh');
    const chkPopuler = document.getElementById('hsHanyaPopuler');
    const sortSelect = document.getElementById('hsSortSelect');
    const resetBtn = document.getElementById('hsResetFilter');
    const emptyState = document.getElementById('hsEmptyFilter');

    let activeCat = 'semua';

    const syncPills = (val) => {
        activeCat = val;
        pills.forEach((p) => p.classList.toggle('active', p.dataset.filter === val));
    };

    const applyFilter = () => {
        let count = 0;
        const allowReady = !chkTersedia || chkTersedia.checked;
        const allowEmpty = !chkKosong || chkKosong.checked;
        const fLow = chkLow && chkLow.checked;
        const fHigh = chkHigh && chkHigh.checked;
        const onlyPop = (chkPopuler && chkPopuler.checked) || activeCat === 'populer';

        items.forEach((el) => {
            const cat = el.dataset.category;
            const pop = el.dataset.popular === '1';
            const stock = el.dataset.stock;
            const price = Number(el.dataset.price || 0);

            const okCat = activeCat === 'semua' || activeCat === 'populer' || cat === activeCat;
            const okPop = !onlyPop || pop;
            const okStock = (stock === 'tersedia' && allowReady) || (stock === 'kosong' && allowEmpty);
            const okPrice = (!fLow && !fHigh) || (fLow && price <= 3500) || (fHigh && price > 3500);

            const show = okCat && okPop && okStock && okPrice;
            el.classList.toggle('d-none', !show);
            if (show) count++;
        });

        if (emptyState) emptyState.classList.toggle('d-none', count > 0);
    };

    pills.forEach((btn) => {
        btn.addEventListener('click', () => {
            const val = btn.dataset.filter || 'semua';
            syncPills(val);
            if (chkPopuler) chkPopuler.checked = (val === 'populer');
            radios.forEach((r) => { r.checked = (r.value === (val === 'populer' ? 'semua' : val)); });
            applyFilter();
        });
    });

    radios.forEach((radio) => {
        radio.addEventListener('change', () => {
            if (!radio.checked) return;
            syncPills(radio.value);
            if (chkPopuler) chkPopuler.checked = false;
            applyFilter();
        });
    });

    document.querySelectorAll('.js-side-filter').forEach((el) => el.addEventListener('change', applyFilter));

    if (resetBtn) {
        resetBtn.addEventListener('click', () => {
            syncPills('semua');
            radios.forEach((r) => { r.checked = (r.value === 'semua'); });
            if (chkTersedia) chkTersedia.checked = true;
            if (chkKosong) chkKosong.checked = true;
            if (chkLow) chkLow.checked = false;
            if (chkHigh) chkHigh.checked = false;
            if (chkPopuler) chkPopuler.checked = false;
            if (sortSelect) sortSelect.value = 'populer';
            items.sort((a, b) => Number(a.dataset.order) - Number(b.dataset.order));
            items.forEach((el) => grid.appendChild(el));
            applyFilter();
        });
    }

    if (sortSelect) {
        sortSelect.addEventListener('change', () => {
            const mode = sortSelect.value;
            items.sort((a, b) => {
                const pa = Number(a.dataset.price || 0);
                const pb = Number(b.dataset.price || 0);
                if (mode === 'termurah') return pa - pb;
                if (mode === 'termahal') return pb - pa;
                return Number(a.dataset.order) - Number(b.dataset.order);
            });
            items.forEach((el) => grid.appendChild(el));
        });
    }
})();
</script>
@endpush
