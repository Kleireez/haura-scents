@extends('layouts.admin')

@section('title', 'Dashboard')
@section('judul_halaman', 'Dashboard')
@section('sembunyikan_topbar', true)

@section('content')
@php
    use App\Support\Format;
    use App\Support\StatusTransaksi;

    $adminAktif = auth('admin')->user();
    $hariIndo = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
    $bulanIndo = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    $sekarang = now();
    $tanggalTeks = $hariIndo[$sekarang->dayOfWeek] . ', ' . $sekarang->day . ' ' . $bulanIndo[$sekarang->month] . ' ' . $sekarang->year;

    $ringkasItem = function ($trx) {
        $itemPertama = $trx->detail->first();
        if (! $itemPertama) {
            return 'Pesanan refill';
        }
        $namaAroma = $itemPertama->aroma->nama_aroma ?? 'Aroma';
        $teks = $itemPertama->jumlah_ml . ' ml ' . $namaAroma;
        $sisa = $trx->detail->count() - 1;
        return $sisa > 0 ? $teks . ' (+' . $sisa . ' lainnya)' : $teks;
    };

    $labelMetode = function ($trx) {
        $bayar = $trx->pembayaran->sortByDesc('id_pembayaran')->first();
        return $bayar ? StatusTransaksi::labelMetode($bayar->metode) : '-';
    };

    $formatLinkWa = function (?string $nomor, string $namaAroma) {
        $angka = preg_replace('/\D+/', '', (string) $nomor);
        if (str_starts_with($angka, '0')) {
            $angka = '62' . substr($angka, 1);
        }
        $pesan = urlencode('Halo, stok aroma ' . $namaAroma . ' di Haura Scents sudah tersedia kembali.');
        return 'https://wa.me/' . $angka . '?text=' . $pesan;
    };
@endphp

{{-- ========== HEADER SAPAAN & AKSI CEPAT ========== --}}
<section class="mb-4 pt-lg-2">
    <div class="small text-muted mb-1">{{ $tanggalTeks }}</div>
    <div class="d-flex flex-column flex-xl-row align-items-xl-end justify-content-between gap-3">
        <div>
            <h1 class="h3 fw-semibold mb-1">Halo, {{ $adminAktif->nama ?? 'Admin' }}</h1>
            <div class="h4 fw-semibold admin-subtitle-accent mb-0">Ringkasan toko hari ini</div>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('admin.penjualan.create') }}" class="admin-pill-btn admin-pill-btn-primary">
                <span class="material-symbols-outlined" style="font-size: 1rem;" aria-hidden="true">add</span>
                <span>Catat Penjualan Toko</span>
            </a>
            <a href="{{ route('admin.pesanan.index') }}" class="admin-pill-btn">Lihat Pesanan</a>
            <a href="{{ route('admin.aroma.create') }}" class="admin-pill-btn">+ Tambah Aroma</a>
            <a href="{{ route('admin.toko.edit') }}" class="admin-pill-btn">Info Toko</a>
        </div>
    </div>
</section>

{{-- ========== BENTO GRID 2 KOLOM ========== --}}
<div class="row g-4">

    {{-- KOLOM KIRI (Pesanan Terbaru + Ringkasan Operasional) --}}
    <div class="col-12 col-xl-7 d-flex flex-column gap-4">

        {{-- KARTU: PESANAN TERBARU --}}
        <section class="admin-card p-3 p-md-4">
            <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
                <h2 class="h6 fw-semibold mb-0">Pesanan Terbaru</h2>
                <a href="{{ route('admin.pesanan.index') }}" class="small fw-medium text-decoration-none" style="color: var(--hs-bronze);">
                    Kelola semua &rarr;
                </a>
            </div>

            <div class="d-flex flex-column gap-3">
                {{-- Grup: Menunggu Pembayaran --}}
                <details class="admin-group" open>
                    <summary>
                        <span class="material-symbols-outlined admin-group-chevron" aria-hidden="true">chevron_right</span>
                        <span class="badge rounded-pill admin-pill-amber fw-semibold px-2 py-1">MENUNGGU PEMBAYARAN</span>
                        <span class="small text-muted tabular-nums">{{ $pesananMenunggu->count() }} pesanan</span>
                    </summary>
                    <div class="mt-2 d-flex flex-column gap-1">
                        @forelse ($pesananMenunggu as $trx)
                            <a href="{{ route('admin.pesanan.show', $trx) }}" class="admin-order-row border-top">
                                <div class="min-w-0">
                                    <div class="small fw-semibold tabular-nums text-truncate">
                                        {{ $trx->kode_transaksi }}
                                        <span class="fw-normal text-muted">&bull; {{ $trx->nama_pembeli ?: 'Pembeli Toko' }}</span>
                                    </div>
                                    <div class="text-muted text-truncate" style="font-size: 0.78rem;">
                                        {{ $ringkasItem($trx) }}
                                    </div>
                                </div>
                                <div class="text-end flex-shrink-0">
                                    <div class="small fw-semibold tabular-nums">{{ Format::rupiah($trx->total_harga) }}</div>
                                    <div class="text-muted" style="font-size: 0.74rem;">{{ $labelMetode($trx) }}</div>
                                </div>
                            </a>
                        @empty
                            <div class="small text-muted px-2 py-2">Tidak ada pesanan menunggu pembayaran.</div>
                        @endforelse
                    </div>
                </details>

                {{-- Grup: Diproses --}}
                <details class="admin-group" {{ $pesananDiproses->isNotEmpty() ? 'open' : '' }}>
                    <summary>
                        <span class="material-symbols-outlined admin-group-chevron" aria-hidden="true">chevron_right</span>
                        <span class="badge rounded-pill admin-pill-sky fw-semibold px-2 py-1">DIPROSES</span>
                        <span class="small text-muted tabular-nums">{{ $pesananDiproses->count() }} pesanan</span>
                    </summary>
                    <div class="mt-2 d-flex flex-column gap-1">
                        @forelse ($pesananDiproses as $trx)
                            <a href="{{ route('admin.pesanan.show', $trx) }}" class="admin-order-row border-top">
                                <div class="min-w-0">
                                    <div class="small fw-semibold tabular-nums text-truncate">
                                        {{ $trx->kode_transaksi }}
                                        <span class="fw-normal text-muted">&bull; {{ $trx->nama_pembeli ?: 'Pembeli Toko' }}</span>
                                    </div>
                                    <div class="text-muted text-truncate" style="font-size: 0.78rem;">
                                        {{ $ringkasItem($trx) }}
                                    </div>
                                </div>
                                <div class="text-end flex-shrink-0">
                                    <div class="small fw-semibold tabular-nums">{{ Format::rupiah($trx->total_harga) }}</div>
                                    <div class="text-muted" style="font-size: 0.74rem;">{{ $labelMetode($trx) }}</div>
                                </div>
                            </a>
                        @empty
                            <div class="small text-muted px-2 py-2">Belum ada pesanan yang sedang diracik.</div>
                        @endforelse
                    </div>
                </details>

                {{-- Grup: Siap Diambil --}}
                <details class="admin-group" open>
                    <summary>
                        <span class="material-symbols-outlined admin-group-chevron" aria-hidden="true">chevron_right</span>
                        <span class="badge rounded-pill admin-pill-mint fw-semibold px-2 py-1">SIAP DIAMBIL</span>
                        <span class="small text-muted tabular-nums">{{ $pesananSiap->count() }} pesanan</span>
                    </summary>
                    <div class="mt-2 d-flex flex-column gap-1">
                        @forelse ($pesananSiap as $trx)
                            <a href="{{ route('admin.pesanan.show', $trx) }}" class="admin-order-row border-top">
                                <div class="min-w-0">
                                    <div class="small fw-semibold tabular-nums text-truncate">
                                        {{ $trx->kode_transaksi }}
                                        <span class="fw-normal text-muted">&bull; {{ $trx->nama_pembeli ?: 'Pembeli Toko' }}</span>
                                    </div>
                                    <div class="text-muted text-truncate" style="font-size: 0.78rem;">
                                        {{ $ringkasItem($trx) }}
                                    </div>
                                </div>
                                <div class="text-end flex-shrink-0">
                                    <div class="small fw-semibold tabular-nums">{{ Format::rupiah($trx->total_harga) }}</div>
                                    <div class="text-muted" style="font-size: 0.74rem;">{{ $labelMetode($trx) }}</div>
                                </div>
                            </a>
                        @empty
                            <div class="small text-muted px-2 py-2">Belum ada pesanan siap diambil.</div>
                        @endforelse
                    </div>
                </details>
            </div>
        </section>

        {{-- KARTU: RINGKASAN OPERASIONAL HARI INI --}}
        <section class="admin-card p-3 p-md-4">
            <h2 class="h6 fw-semibold mb-3">Ringkasan Operasional Hari Ini</h2>
            <div class="row g-3">
                <div class="col-12 col-sm-6">
                    <div class="border rounded-3 p-3 h-100 d-flex align-items-center gap-3">
                        <span class="admin-icon-circle admin-pill-amber" aria-hidden="true">
                            <span class="material-symbols-outlined">hourglass_top</span>
                        </span>
                        <div>
                            <div class="small text-muted">Menunggu Pembayaran</div>
                            <div class="h5 fw-bold tabular-nums mb-0">{{ $menungguVerifikasi }}</div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-6">
                    <div class="border rounded-3 p-3 h-100 d-flex align-items-center gap-3">
                        <span class="admin-icon-circle admin-tile-sky" aria-hidden="true">
                            <span class="material-symbols-outlined">shopping_bag</span>
                        </span>
                        <div>
                            <div class="small text-muted">Transaksi Hari Ini</div>
                            <div class="h5 fw-bold tabular-nums mb-0">{{ $pesananHariIni }}</div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-6">
                    <div class="border rounded-3 p-3 h-100 d-flex align-items-center gap-3">
                        <span class="admin-icon-circle admin-tile-emerald" aria-hidden="true">
                            <span class="material-symbols-outlined">payments</span>
                        </span>
                        <div>
                            <div class="small text-muted">Total Penjualan Hari Ini</div>
                            <div class="h5 fw-bold tabular-nums mb-0">{{ Format::rupiah($totalHariIni) }}</div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-6">
                    <div class="border rounded-3 p-3 h-100 d-flex align-items-center gap-3">
                        <span class="admin-icon-circle admin-tile-rose" aria-hidden="true">
                            <span class="material-symbols-outlined">inventory_2</span>
                        </span>
                        <div>
                            <div class="small text-muted">Stok Kosong / Tunggu</div>
                            <div class="h5 fw-bold tabular-nums mb-0">
                                {{ $aromaKosong }} <span class="fs-6 fw-normal text-muted">/ {{ $menungguTunggu }} tunggu</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    {{-- KOLOM KANAN (Pintasan Katalog + Pesanan Siap Diambil + Pengingat Stok) --}}
    <div class="col-12 col-xl-5 d-flex flex-column gap-4">

        {{-- KARTU: PINTASAN KATALOG --}}
        <section class="admin-card p-3 p-md-4">
            <h2 class="h6 fw-semibold mb-3">Pintasan Katalog</h2>
            <div class="row g-2">
                <div class="col-6">
                    <a href="{{ route('admin.aroma.create') }}" class="admin-shortcut-tile admin-shortcut-dashed">
                        <span class="admin-icon-circle bg-light text-dark" aria-hidden="true">
                            <span class="material-symbols-outlined">add</span>
                        </span>
                        <span class="small fw-semibold">Tambah Aroma</span>
                    </a>
                </div>
                <div class="col-6">
                    <a href="{{ route('admin.aroma.index') }}" class="admin-shortcut-tile">
                        <span class="admin-icon-circle admin-tile-bronze" aria-hidden="true">
                            <span class="material-symbols-outlined">spa</span>
                        </span>
                        <div>
                            <div class="small fw-semibold">Aroma</div>
                            <div class="text-muted tabular-nums" style="font-size: 0.78rem;">{{ $jumlahAromaAktif }} aktif</div>
                        </div>
                    </a>
                </div>
                <div class="col-6">
                    <a href="{{ route('admin.kategori.index') }}" class="admin-shortcut-tile">
                        <span class="admin-icon-circle admin-tile-emerald" aria-hidden="true">
                            <span class="material-symbols-outlined">category</span>
                        </span>
                        <div>
                            <div class="small fw-semibold">Kategori</div>
                            <div class="text-muted tabular-nums" style="font-size: 0.78rem;">{{ $jumlahKategori }} kategori</div>
                        </div>
                    </a>
                </div>
                <div class="col-6">
                    <a href="{{ route('admin.botol.index') }}" class="admin-shortcut-tile">
                        <span class="admin-icon-circle admin-tile-charcoal" aria-hidden="true">
                            <span class="material-symbols-outlined">science</span>
                        </span>
                        <div>
                            <div class="small fw-semibold">Botol Toko</div>
                            <div class="text-muted tabular-nums" style="font-size: 0.78rem;">{{ $jumlahBotolAktif }} ukuran</div>
                        </div>
                    </a>
                </div>
            </div>
        </section>

        {{-- KARTU: PESANAN SIAP DIAMBIL (pengganti kalender mingguan) --}}
        <section class="admin-card p-3 p-md-4">
            <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
                <h2 class="h6 fw-semibold mb-0">Pesanan Siap Diambil</h2>
                <span class="badge rounded-pill admin-pill-mint fw-semibold tabular-nums">{{ $pesananSiap->count() }} siap</span>
            </div>

            <div class="d-flex flex-column gap-2">
                @forelse ($pesananSiap as $trx)
                    @php
                        $bayarTerakhir = $trx->pembayaran->sortByDesc('id_pembayaran')->first();
                        $perluTagihTunai = $bayarTerakhir && $bayarTerakhir->metode === 'tunai' && $bayarTerakhir->status_bayar !== 'berhasil';
                        $infoAmbil = $trx->tanggal_ambil
                            ? 'Rencana ambil: ' . $trx->tanggal_ambil->format('d/m/Y')
                            : 'Ambil kapan saja saat jam buka';
                    @endphp
                    <div class="admin-pickup-item">
                        <div class="d-flex align-items-start justify-content-between gap-2">
                            <div class="min-w-0">
                                <div class="small fw-semibold tabular-nums">
                                    {{ $trx->kode_transaksi }}
                                    <span class="fw-normal text-muted">&bull; {{ $trx->nama_pembeli ?: 'Pembeli Toko' }}</span>
                                </div>
                                <div class="text-muted text-truncate" style="font-size: 0.78rem;">
                                    {{ $ringkasItem($trx) }}
                                </div>
                                <div class="text-muted mt-1" style="font-size: 0.74rem;">
                                    {{ $infoAmbil }}
                                </div>
                            </div>
                            <span class="badge rounded-pill {{ $perluTagihTunai ? 'admin-pill-amber' : 'admin-pill-mint' }} flex-shrink-0">
                                {{ $perluTagihTunai ? 'Bayar tunai di toko' : 'Lunas' }}
                            </span>
                        </div>
                        <div class="d-flex align-items-center justify-content-between gap-2 mt-2 pt-2 border-top">
                            <span class="small fw-semibold tabular-nums">{{ Format::rupiah($trx->total_harga) }}</span>
                            <div class="d-flex gap-2">
                                <a href="{{ route('admin.pesanan.show', $trx) }}" class="btn btn-outline-haura btn-sm py-0 px-2 rounded-pill" style="font-size: 0.75rem;">
                                    Detail
                                </a>
                                @if ($trx->struk)
                                    <a href="{{ route('admin.pesanan.struk', $trx) }}" target="_blank" rel="noopener" class="btn btn-haura btn-sm py-0 px-2 rounded-pill" style="font-size: 0.75rem;">
                                        Struk
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="admin-pickup-item text-center text-muted small py-3">
                        Belum ada pesanan berstatus siap diambil.
                    </div>
                @endforelse
            </div>
        </section>

        {{-- KARTU: PENGINGAT STOK & DAFTAR TUNGGU --}}
        <section class="admin-card p-3 p-md-4">
            <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
                <h2 class="h6 fw-semibold mb-0">Pengingat Stok &amp; Daftar Tunggu</h2>
                <a href="{{ route('admin.tunggu.index') }}" class="small fw-medium text-decoration-none" style="color: var(--hs-bronze);">
                    Lihat semua &rarr;
                </a>
            </div>

            <div class="d-flex flex-column gap-2">
                @forelse ($daftarAromaKosong as $aroma)
                    @php
                        $jumlahMenungguAroma = $aroma->daftarTunggu->count();
                        $penungguPertama = $aroma->daftarTunggu->first();
                    @endphp
                    <div class="admin-pickup-item d-flex align-items-center justify-content-between gap-2">
                        <div class="min-w-0">
                            <div class="small fw-semibold text-truncate">{{ $aroma->nama_aroma }}</div>
                            <div class="d-flex flex-wrap align-items-center gap-1 mt-1">
                                <span class="badge rounded-pill admin-pill-rose">Stok kosong</span>
                                <span class="text-muted" style="font-size: 0.76rem;">
                                    {{ $jumlahMenungguAroma > 0 ? '(' . $jumlahMenungguAroma . ' pembeli menunggu)' : 'Belum ada daftar tunggu' }}
                                </span>
                            </div>
                        </div>
                        @if ($penungguPertama && $penungguPertama->no_whatsapp)
                            <a href="{{ $formatLinkWa($penungguPertama->no_whatsapp, $aroma->nama_aroma) }}"
                               target="_blank" rel="noopener"
                               class="admin-icon-circle border bg-white text-success text-decoration-none"
                               title="Hubungi {{ $penungguPertama->nama_pembeli }} via WhatsApp">
                                <span class="material-symbols-outlined">chat</span>
                            </a>
                        @else
                            <a href="{{ route('admin.aroma.edit', $aroma) }}"
                               class="btn btn-outline-haura btn-sm py-0 px-2 rounded-pill flex-shrink-0" style="font-size: 0.75rem;">
                                Ubah
                            </a>
                        @endif
                    </div>
                @empty
                    <div class="admin-pickup-item text-center text-muted small py-3">
                        Semua aroma aktif sedang tersedia.
                    </div>
                @endforelse
            </div>
        </section>

    </div>
</div>
@endsection
