@extends('layouts.app')

@section('title', 'Info & Lokasi Toko')

@section('content')
@php
    $nilai = fn ($v) => (filled($v) && ! str_starts_with(trim((string) $v), '[')) ? trim((string) $v) : null;
    $namaToko  = $nilai($toko?->nama_toko) ?? config('app.name');
    $alamat    = $nilai($toko?->alamat);
    $jamBuka   = $nilai($toko?->jam_buka);
    $deskripsi = $nilai($toko?->deskripsi);
    $linkWa    = $toko?->linkWhatsapp('Halo, saya mau tanya soal aroma parfum refill.');
    $linkMaps  = 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode($alamat ?? $namaToko);
@endphp

<div class="container container-hs py-4 py-md-5">
    {{-- Header Putih Bersih (Tanpa Banner Gelap) --}}
    <div class="hs-page-header mb-4">
        <h1 class="h2 judul-seksi mb-1">Info &amp; Lokasi Toko</h1>
        <p class="text-muted mb-0">
            {{ $deskripsi ?? 'Mampir langsung ke toko kami untuk mencoba tester aroma gratis sebelum memilih takaran refill Anda.' }}
        </p>
    </div>

    {{-- 2 Kolom: Informasi Toko + Peta Interaktif Terang --}}
    <div class="row g-4 align-items-stretch mb-4" id="peta-toko">
        <div class="col-12 col-lg-5">
            <section class="kartu-info p-4 h-100 d-flex flex-column justify-content-between gap-4">
                <div>
                    <h2 class="h4 judul-seksi mb-1">{{ $namaToko }}</h2>
                    <p class="small text-muted mb-4">
                        Kunjungi meja tester kami untuk konsultasi aroma, permintaan campuran (mix), atau pengambilan pesanan web.
                    </p>

                    <div class="border-top border-bottom py-3 d-flex flex-column gap-3">
                        <div class="d-flex align-items-start gap-2">
                            <span class="material-symbols-outlined mt-1">location_on</span>
                            <div>
                                <div class="small fw-semibold">Alamat Toko</div>
                                <div class="small text-muted">
                                    {{ $alamat ?? ($toko->alamat ?? 'Belum diisi oleh pemilik toko.') }}
                                </div>
                            </div>
                        </div>

                        <div class="d-flex align-items-start gap-2">
                            <span class="material-symbols-outlined mt-1">schedule</span>
                            <div>
                                <div class="small fw-semibold">Jam Buka</div>
                                <div class="small text-muted">
                                    {{ $jamBuka ?? ($toko->jam_buka ?? 'Belum diisi oleh pemilik toko.') }}
                                </div>
                            </div>
                        </div>

                        <div class="d-flex align-items-start gap-2">
                            <span class="material-symbols-outlined mt-1">local_mall</span>
                            <div>
                                <div class="small fw-semibold mb-1">Layanan di Toko</div>
                                <ul class="list-unstyled small text-muted mb-0 d-flex flex-column gap-1">
                                    <li>&bull; Tester Langsung</li>
                                    <li>&bull; Rekomendasi &amp; Mix Aroma</li>
                                    <li>&bull; Pengambilan Pesanan Web</li>
                                </ul>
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
            </section>
        </div>

        <div class="col-12 col-lg-7">
            @include('partials.peta-toko', ['mapId' => 'petaInfoToko'])
        </div>
    </div>

    {{-- 2 Kartu Bawah: Asal Produk & Cara Pembayaran --}}
    <div class="row g-4 align-items-stretch">
        <div class="col-12 col-lg-6">
            <article class="kartu-info p-4 h-100 d-flex flex-column gap-3">
                <div class="d-flex align-items-center justify-content-between pb-2 border-bottom">
                    <h2 class="h5 judul-seksi mb-0">Asal Produk &amp; Keterangan Ketahanan</h2>
                    <span class="material-symbols-outlined text-muted">verified</span>
                </div>

                @if ($asalProduk->isNotEmpty())
                    <p class="small text-muted mb-0">
                        Sumber bibit parfum terdaftar di toko:
                        <strong class="text-dark">{{ $asalProduk->implode(', ') }}</strong>.
                    </p>
                @else
                    <p class="small text-muted mb-0">
                        Keterangan asal produk diambil dari data aroma aktif di katalog.
                    </p>
                @endif

                <ul class="list-unstyled small mb-0 d-flex flex-column gap-2">
                    <li class="d-flex align-items-start gap-2">
                        <span class="material-symbols-outlined text-success fs-6 mt-1">check_circle</span>
                        <span>Ketahanan dapat berbeda tergantung campuran (mix) parfum dan pemakaian di kulit/baju.</span>
                    </li>
                    <li class="d-flex align-items-start gap-2">
                        <span class="material-symbols-outlined text-success fs-6 mt-1">check_circle</span>
                        <span>Tester aroma langsung tersedia di toko sebelum meracik.</span>
                    </li>
                    <li class="d-flex align-items-start gap-2">
                        <span class="material-symbols-outlined text-success fs-6 mt-1">check_circle</span>
                        <span>Bawa botol sendiri tanpa biaya tambahan (Rp0).</span>
                    </li>
                </ul>
            </article>
        </div>

        <div class="col-12 col-lg-6">
            <article class="kartu-info p-4 h-100 d-flex flex-column gap-3">
                <div class="d-flex align-items-center justify-content-between pb-2 border-bottom">
                    <h2 class="h5 judul-seksi mb-0">Cara Pembayaran</h2>
                    <span class="material-symbols-outlined text-muted">payments</span>
                </div>

                <p class="small text-muted mb-0">
                    Pilih metode pembayaran yang paling nyaman sebelum mengambil pesanan Anda di toko.
                </p>

                <div class="row g-3">
                    <div class="col-12 col-sm-4">
                        <div class="hs-surface-strip p-3 h-100 d-flex flex-column gap-1">
                            <span class="material-symbols-outlined">qr_code_2</span>
                            <div class="small fw-semibold">QRIS</div>
                            @if ($toko?->gambar_qris)
                                <img src="{{ asset('storage/' . $toko->gambar_qris) }}"
                                     alt="QRIS {{ $namaToko }}"
                                     class="gambar-qris img-fluid border rounded mt-1">
                            @else
                                <div class="small text-muted">Batas bayar 24 jam via e-wallet &amp; m-banking.</div>
                            @endif
                        </div>
                    </div>

                    <div class="col-12 col-sm-4">
                        <div class="hs-surface-strip p-3 h-100 d-flex flex-column gap-1">
                            <span class="material-symbols-outlined">account_balance</span>
                            <div class="small fw-semibold">Transfer Bank</div>
                            @if ($toko?->no_rekening)
                                <div class="small text-muted tabular-nums">
                                    {{ $toko->nama_bank }}<br>
                                    <strong class="text-dark">{{ $toko->no_rekening }}</strong><br>
                                    a.n. {{ $toko->atas_nama }}
                                </div>
                            @else
                                <div class="small text-muted">Rekening bank diatur oleh admin toko.</div>
                            @endif
                        </div>
                    </div>

                    <div class="col-12 col-sm-4">
                        <div class="hs-surface-strip p-3 h-100 d-flex flex-column gap-1">
                            <span class="material-symbols-outlined">storefront</span>
                            <div class="small fw-semibold">Tunai di Toko</div>
                            <div class="small text-muted">Langsung diproses, bayar saat pengambilan.</div>
                        </div>
                    </div>
                </div>
            </article>
        </div>
    </div>
</div>
@endsection
