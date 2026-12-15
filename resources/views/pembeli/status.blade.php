@extends('layouts.app')

@section('title', $transaksi ? 'Status Pesanan ' . $transaksi->kode_transaksi : 'Cek Status Pesanan')

@section('content')
@php
    use App\Support\Format;
    use App\Support\StatusTransaksi;

    $nilai = fn ($v) => (filled($v) && ! str_starts_with(trim((string) $v), '[')) ? trim((string) $v) : null;
    $alamatToko = $nilai($toko?->alamat);
    $jamToko = $nilai($toko?->jam_buka);

    $urutanStatus = [
        'menunggu_pembayaran' => 1,
        'diproses'            => 2,
        'siap_diambil'        => 3,
        'selesai'             => 4,
    ];
    $tahapAktif = $transaksi ? ($urutanStatus[$transaksi->status] ?? 0) : 0;
    $dibatalkan = $transaksi?->status === 'dibatalkan';
@endphp

<div class="container py-4 py-md-5" style="max-width: 900px;">
    <div class="text-center mb-4">
        <h1 class="h2 judul-seksi mb-1">Cek Status Pesanan</h1>
        <p class="text-muted mb-0">Pantau proses racikan parfum refill Anda hingga siap diambil di toko.</p>
    </div>

    {{-- Form Cari Kode Transaksi --}}
    <section class="kartu-info p-3 p-md-4 mb-4">
        <form action="{{ route('pesanan.cari') }}" method="POST" class="d-flex flex-column flex-sm-row gap-2">
            @csrf
            <label for="kode_transaksi" class="visually-hidden">Masukkan kode transaksi</label>
            <input type="text" id="kode_transaksi" name="kode_transaksi"
                   value="{{ $kodeInput }}"
                   placeholder="Masukkan kode transaksi (contoh: HS-9T2TWM)"
                   maxlength="20" required
                   class="form-control form-control-lg text-uppercase tabular-nums @error('kode_transaksi') is-invalid @enderror">
            <button type="submit" class="btn btn-haura px-4 py-3 text-uppercase flex-shrink-0">Cek Status</button>
        </form>
    </section>

    @if ($transaksi)
        <section class="kartu-info p-3 p-md-4 d-flex flex-column gap-4">
            {{-- Header Kode & Status --}}
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 pb-3 border-bottom">
                <div>
                    <div class="small fw-semibold text-muted text-uppercase">Kode Transaksi</div>
                    <div class="h4 fw-bold tabular-nums mb-0">{{ $transaksi->kode_transaksi }}</div>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <span class="{{ $dibatalkan ? 'hs-stock-empty px-3 py-1' : 'hs-badge-bronze' }}">
                        {{ StatusTransaksi::label($transaksi->status) }}
                    </span>
                    @if ($pembayaran)
                        <span class="hs-pay-chip rounded-pill px-3 py-1">
                            Bayar: {{ StatusTransaksi::labelBayar($pembayaran->status_bayar) }}
                        </span>
                    @endif
                </div>
            </div>

            {{-- Stepper 4 Tahap (atau pemberitahuan dibatalkan) --}}
            @if ($dibatalkan)
                <div class="hs-surface-strip p-3 text-center">
                    <strong class="d-block mb-1">Pesanan Dibatalkan</strong>
                    <span class="small text-muted">Silakan buat pesanan baru atau hubungi penjual via WhatsApp jika ada pertanyaan.</span>
                </div>
            @else
                @php
                    $langkah = [
                        1 => ['judul' => 'Menunggu Pembayaran', 'sub' => $pembayaran ? StatusTransaksi::labelMetode($pembayaran->metode) : 'Konfirmasi bayar'],
                        2 => ['judul' => 'Diproses', 'sub' => 'Sedang diracik di toko'],
                        3 => ['judul' => 'Siap Diambil', 'sub' => 'Siap diambil di kasir'],
                        4 => ['judul' => 'Selesai', 'sub' => 'Pesanan sudah diambil'],
                    ];
                @endphp
                <div class="row g-3">
                    @foreach ($langkah as $no => $step)
                        @php
                            $selesai = $tahapAktif > $no || $tahapAktif === 4;
                            $aktif = $tahapAktif === $no && $tahapAktif < 4;
                        @endphp
                        <div class="col-6 col-md-3">
                            <div class="d-flex align-items-center gap-2 mb-2">
                                <span class="d-inline-flex align-items-center justify-content-center rounded-circle fw-semibold small tabular-nums flex-shrink-0"
                                      style="width:32px;height:32px;background:{{ $selesai ? 'var(--hs-emerald)' : ($aktif ? 'var(--hs-bronze)' : 'var(--hs-studio)') }};color:{{ ($selesai || $aktif) ? '#fff' : 'var(--hs-muted)' }};">
                                    @if ($selesai)
                                        <span class="material-symbols-outlined fs-6">check</span>
                                    @else
                                        {{ $no }}
                                    @endif
                                </span>
                                @if ($no < 4)
                                    <div class="flex-grow-1 d-none d-md-block" style="height:2px;background:{{ $selesai ? 'var(--hs-emerald)' : 'var(--hs-border)' }};"></div>
                                @endif
                            </div>
                            <div class="small fw-semibold {{ ($selesai || $aktif) ? 'text-dark' : 'text-muted' }}">{{ $step['judul'] }}</div>
                            <div class="small text-muted">{{ $step['sub'] }}</div>
                        </div>
                    @endforeach
                </div>
            @endif

            {{-- Rincian Item --}}
            <div class="hs-surface-strip p-3 p-md-4">
                <h2 class="h6 fw-semibold mb-3">Rincian Item</h2>
                <div class="d-flex flex-column gap-2 small">
                    @foreach ($transaksi->detail as $detail)
                        <div class="d-flex justify-content-between gap-2">
                            <span>
                                <strong>{{ $detail->aroma->nama_aroma ?? 'Aroma' }}</strong>
                                <span class="text-muted tabular-nums">
                                    ({{ $detail->jumlah_ml }} ml &times; {{ Format::rupiah($detail->harga_per_ml) }}/ml
                                    @if ($detail->jenis_botol === 'dari_toko')
                                        + {{ $detail->botol->nama_botol ?? 'Botol toko' }} {{ Format::rupiah($detail->harga_botol) }}
                                    @else
                                        &bull; Bawa botol sendiri
                                    @endif)
                                </span>
                            </span>
                            <strong class="hs-price flex-shrink-0">{{ Format::rupiah($detail->subtotal) }}</strong>
                        </div>
                    @endforeach

                    <div class="d-flex justify-content-between align-items-baseline pt-2 mt-2 border-top">
                        <span class="fw-semibold">Total Pembayaran</span>
                        <span class="h5 hs-price mb-0">{{ Format::rupiah($transaksi->total_harga) }}</span>
                    </div>
                </div>
            </div>

            {{-- Info Pengambilan + Tombol Aksi --}}
            <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3">
                <div class="small">
                    <div class="fw-semibold">Lokasi Pengambilan</div>
                    <div class="text-muted">
                        {{ $alamatToko ?? 'Toko Haura Scents' }}
                        @if ($jamToko) ({{ $jamToko }}) @endif
                    </div>
                </div>

                <div class="d-flex flex-wrap gap-2">
                    @if ($transaksi->status === 'menunggu_pembayaran')
                        <a href="{{ route('pesanan.bayar', $transaksi->kode_transaksi) }}" class="btn btn-haura px-4 py-2 text-uppercase">
                            Bayar / Unggah Bukti
                        </a>
                    @endif

                    @if ($transaksi->struk)
                        <button type="button" class="btn btn-haura px-4 py-2 text-uppercase d-inline-flex align-items-center gap-1"
                                data-bs-toggle="modal" data-bs-target="#modalStrukPembeli">
                            <span class="material-symbols-outlined fs-6">receipt_long</span>
                            <span>Lihat / Cetak Struk</span>
                        </button>
                    @endif
                </div>
            </div>
        </section>

        {{-- Modal Struk Pembeli (muncul jika struk sudah terbit) --}}
        @if ($transaksi->struk)
            <div class="modal fade" id="modalStrukPembeli" tabindex="-1" aria-labelledby="judulStrukPembeli" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <div class="modal-header">
                            <div>
                                <h2 class="h5 judul-seksi modal-title mb-0" id="judulStrukPembeli">Struk Pengambilan</h2>
                                <div class="small text-muted tabular-nums">
                                    No: {{ $transaksi->struk->nomor_struk }} &bull; Kode: {{ $transaksi->kode_transaksi }}
                                </div>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                        </div>
                        <div class="modal-body small d-flex flex-column gap-2">
                            @foreach ($transaksi->detail as $detail)
                                <div class="d-flex justify-content-between">
                                    <span>{{ $detail->aroma->nama_aroma ?? 'Aroma' }} ({{ $detail->jumlah_ml }} ml)</span>
                                    <span class="tabular-nums">{{ Format::rupiah($detail->subtotal) }}</span>
                                </div>
                            @endforeach
                            <div class="d-flex justify-content-between fw-bold pt-2 border-top">
                                <span>Total ({{ $pembayaran ? StatusTransaksi::labelMetode($pembayaran->metode) : '-' }})</span>
                                <span class="tabular-nums">{{ Format::rupiah($transaksi->total_harga) }}</span>
                            </div>
                            <p class="text-muted mb-0 mt-2">
                                Tunjukkan kode <strong>{{ $transaksi->kode_transaksi }}</strong> kepada staf di kasir untuk pengambilan pesanan.
                            </p>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-outline-haura btn-sm" data-bs-dismiss="modal">Tutup</button>
                            <button type="button" class="btn btn-haura btn-sm" onclick="window.print()">Cetak Struk</button>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    @endif
</div>
@endsection
