@extends('layouts.app')

@section('title', 'Pembayaran ' . $transaksi->kode_transaksi)

@section('content')
@php
    use App\Support\Format;
    use App\Support\StatusTransaksi;

    $metode = $pembayaran?->metode;
    $statusBayar = $pembayaran?->status_bayar;
    $linkWa = $toko?->linkWhatsapp('Halo, saya ingin konfirmasi pesanan dengan kode ' . $transaksi->kode_transaksi . '.');
    $linkStatus = \Illuminate\Support\Facades\Route::has('pesanan.show')
        ? route('pesanan.show', $transaksi->kode_transaksi)
        : url('/cek-pesanan');
@endphp

<div class="container container-hs py-4 py-md-5">
    {{-- Header Kode Transaksi + Salin Kode + Status Pills --}}
    <div class="hs-page-header d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3 mb-4">
        <div class="d-flex flex-wrap align-items-center gap-3">
            <div>
                <div class="small fw-semibold text-muted text-uppercase">Kode Transaksi</div>
                <h1 class="h2 fw-bold tabular-nums mb-0" id="kodeTransaksi">{{ $transaksi->kode_transaksi }}</h1>
            </div>

            <button type="button" class="btn btn-outline-haura btn-sm d-inline-flex align-items-center gap-1 px-3 py-2" id="tombolSalinKode">
                <span class="material-symbols-outlined fs-6">content_copy</span>
                <span id="labelSalinKode">Salin Kode</span>
            </button>
        </div>

        <div class="d-flex flex-wrap gap-2">
            <span class="hs-badge-bronze">{{ StatusTransaksi::label($transaksi->status) }}</span>
            @if ($pembayaran)
                <span class="hs-pay-chip rounded-pill px-3 py-1">
                    Bayar: {{ StatusTransaksi::labelBayar($statusBayar) }}
                </span>
            @endif
        </div>
    </div>

    <div class="row g-4 align-items-start">
        {{-- ========== KOLOM KIRI (7 COL): PEMBAYARAN & UNGGAH BUKTI ========== --}}
        <div class="col-12 col-lg-7">
            <section class="kartu-info p-3 p-md-4 d-flex flex-column gap-4">
                <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-2 pb-3 border-bottom">
                    <div>
                        <div class="small text-muted">Total Pembayaran</div>
                        <div class="h3 hs-price mb-0">{{ Format::rupiah($transaksi->total_harga) }}</div>
                    </div>
                    @if ($pembayaran?->batas_waktu && in_array($metode, ['qris', 'transfer_bank'], true))
                        <span class="hs-pay-chip rounded-pill px-3 py-1 {{ $statusBayar === 'kedaluwarsa' ? 'text-danger' : '' }}">
                            Batas bayar: {{ $pembayaran->batas_waktu->format('d/m/Y H:i') }} WIB
                        </span>
                    @endif
                </div>

                {{-- Detail Metode Pembayaran --}}
                @if ($metode === 'tunai')
                    <div class="hs-surface-strip p-4">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <span class="material-symbols-outlined">storefront</span>
                            <strong class="small">Tunai di Toko</strong>
                        </div>
                        <p class="small text-muted mb-0">
                            Pesanan Anda langsung <strong class="text-dark">diproses</strong>. Silakan bayar tunai sebesar
                            <strong class="text-dark tabular-nums">{{ Format::rupiah($transaksi->total_harga) }}</strong>
                            saat mengambil pesanan di toko.
                            @if ($toko?->alamat && ! str_starts_with(trim($toko->alamat), '['))
                                <br>Alamat toko: {{ $toko->alamat }}
                            @endif
                        </p>
                    </div>
                @elseif ($metode === 'qris')
                    <div class="hs-surface-strip p-4 text-center">
                        @if ($toko?->gambar_qris)
                            <div class="bg-white border rounded-3 d-inline-block p-2 mb-3">
                                <img src="{{ asset('storage/' . $toko->gambar_qris) }}"
                                     alt="Kode QRIS {{ $toko->nama_toko ?? config('app.name') }}"
                                     class="gambar-qris img-fluid">
                            </div>
                            <div class="small fw-semibold">QRIS &mdash; {{ $toko->nama_toko ?? config('app.name') }}</div>
                            <p class="small text-muted mb-0">Pindai menggunakan aplikasi mobile banking atau e-wallet Anda.</p>
                        @else
                            <p class="small text-muted mb-0">
                                Gambar QRIS toko belum diatur oleh admin. Silakan hubungi penjual via WhatsApp untuk mendapatkan QRIS.
                            </p>
                        @endif
                    </div>
                @elseif ($metode === 'transfer_bank')
                    <div class="hs-surface-strip p-4">
                        @if ($toko?->nama_bank || $toko?->no_rekening)
                            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-2">
                                <div>
                                    <div class="small fw-semibold text-muted text-uppercase">{{ $toko->nama_bank ?: 'Bank Tujuan' }}</div>
                                    <div class="h4 hs-price mb-0" id="nomorRekening">{{ $toko->no_rekening ?: '-' }}</div>
                                    <div class="small text-muted">a.n. {{ $toko->atas_nama ?: '-' }}</div>
                                </div>
                                @if ($toko->no_rekening)
                                    <button type="button" class="btn btn-outline-haura btn-sm d-inline-flex align-items-center gap-1" id="tombolSalinRek">
                                        <span class="material-symbols-outlined fs-6">content_copy</span>
                                        <span id="labelSalinRek">Salin Rekening</span>
                                    </button>
                                @endif
                            </div>
                            <p class="small text-muted mb-0">
                                Transfer tepat sebesar <strong class="text-dark tabular-nums">{{ Format::rupiah($transaksi->total_harga) }}</strong> agar verifikasi berjalan cepat.
                            </p>
                        @else
                            <p class="small text-muted mb-0">
                                Data rekening bank toko belum diatur oleh admin. Silakan hubungi penjual via WhatsApp.
                            </p>
                        @endif
                    </div>
                @endif

                {{-- Bagian Bukti Pembayaran (khusus QRIS & Transfer Bank) --}}
                @if (in_array($metode, ['qris', 'transfer_bank'], true))
                    <div class="d-flex flex-column gap-3">
                        <div class="small fw-semibold">Bukti Pembayaran</div>

                        @if ($pembayaran->bukti_bayar)
                            <div class="border rounded-3 p-3 d-flex align-items-center gap-3">
                                <a href="{{ asset('storage/' . $pembayaran->bukti_bayar) }}" target="_blank" rel="noopener">
                                    <img src="{{ asset('storage/' . $pembayaran->bukti_bayar) }}"
                                         alt="Bukti pembayaran {{ $transaksi->kode_transaksi }}"
                                         class="rounded object-fit-cover" style="width: 68px; height: 68px;">
                                </a>
                                <div>
                                    <div class="small fw-semibold text-success">Bukti pembayaran sudah diunggah</div>
                                    <div class="small text-muted">
                                        @if ($statusBayar === 'menunggu')
                                            Menunggu verifikasi admin.
                                        @elseif ($statusBayar === 'berhasil')
                                            Pembayaran telah diverifikasi.
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endif

                        @if ($statusBayar === 'kedaluwarsa')
                            <div class="hs-surface-strip p-3 small text-muted">
                                Batas waktu pembayaran sudah terlewat. Silakan buat pesanan baru atau hubungi penjual via WhatsApp.
                            </div>
                        @elseif ($statusBayar === 'berhasil')
                            <div class="hs-badge-emerald-soft justify-content-center py-2">
                                Pembayaran sudah diverifikasi oleh admin.
                            </div>
                        @elseif ($bisaUnggah)
                            <form action="{{ route('pesanan.bukti', $transaksi->kode_transaksi) }}" method="POST" enctype="multipart/form-data" class="d-flex flex-column gap-3">
                                @csrf
                                <label for="bukti_bayar" class="hs-upload-zone d-flex flex-column align-items-center gap-1">
                                    <span class="material-symbols-outlined text-muted fs-2">cloud_upload</span>
                                    <span class="small fw-semibold text-dark">
                                        {{ $pembayaran->bukti_bayar ? 'Ganti Bukti Pembayaran' : 'Unggah Bukti Pembayaran' }} &mdash; JPG/PNG maks 2 MB
                                    </span>
                                    <span class="small text-muted" id="namaFileBukti">Klik untuk memilih gambar struk atau screenshot transfer</span>
                                    <input type="file" id="bukti_bayar" name="bukti_bayar"
                                           accept=".jpg,.jpeg,.png,image/jpeg,image/png" required
                                           class="visually-hidden @error('bukti_bayar') is-invalid @enderror">
                                </label>
                                @error('bukti_bayar')
                                    <div class="small text-danger">{{ $message }}</div>
                                @enderror

                                <div id="pratinjauBuktiBaru" class="border rounded-3 p-2 d-none align-items-center gap-3">
                                    <img id="imgPratinjauBukti" src="" alt="Pratinjau bukti baru" class="rounded object-fit-cover" style="width: 56px; height: 56px;">
                                    <div class="small">
                                        <div class="fw-semibold">Bukti siap diunggah</div>
                                        <div class="text-muted">Pastikan nominal {{ Format::rupiah($transaksi->total_harga) }} terlihat jelas.</div>
                                    </div>
                                </div>

                                <button type="submit" class="btn btn-haura w-100 py-3 text-uppercase">
                                    {{ $pembayaran->bukti_bayar ? 'Unggah Ulang Bukti' : 'Unggah Bukti' }}
                                </button>
                            </form>
                        @else
                            <div class="hs-surface-strip p-3 small text-muted">
                                Unggah bukti tidak tersedia untuk status pesanan saat ini.
                            </div>
                        @endif
                    </div>
                @endif
            </section>
        </div>

        {{-- ========== KOLOM KANAN (5 COL): RINCIAN PESANAN ========== --}}
        <aside class="col-12 col-lg-5">
            <div class="kartu-info p-3 p-md-4 d-flex flex-column gap-3">
                <div class="pb-3 border-bottom">
                    <h2 class="h5 judul-seksi mb-0">Rincian Pesanan</h2>
                </div>

                <div class="d-flex flex-column gap-3">
                    @foreach ($transaksi->detail as $detail)
                        <div class="d-flex justify-content-between align-items-start gap-2">
                            <div>
                                <div class="small fw-semibold">{{ $detail->aroma->nama_aroma ?? 'Aroma' }}</div>
                                <div class="small text-muted tabular-nums">
                                    {{ $detail->jumlah_ml }} ml &times; {{ Format::rupiah($detail->harga_per_ml) }}/ml
                                    @if ($detail->jenis_botol === 'dari_toko')
                                        &bull; {{ $detail->botol->nama_botol ?? 'Botol toko' }} ({{ Format::rupiah($detail->harga_botol) }})
                                    @else
                                        &bull; Bawa botol sendiri
                                    @endif
                                </div>
                            </div>
                            <span class="small hs-price flex-shrink-0">{{ Format::rupiah($detail->subtotal) }}</span>
                        </div>
                    @endforeach
                </div>

                <div class="border-top pt-3 d-flex flex-column gap-2 small">
                    <div class="d-flex justify-content-between">
                        <span class="text-muted">Nama Pembeli</span>
                        <span class="fw-semibold">{{ $transaksi->nama_pembeli ?: '-' }}</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-muted">No. WhatsApp</span>
                        <span class="fw-semibold tabular-nums">{{ $transaksi->no_whatsapp ?: '-' }}</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-muted">Metode Pembayaran</span>
                        <span class="fw-semibold">{{ StatusTransaksi::labelMetode($metode) }}</span>
                    </div>
                    @if ($transaksi->tanggal_ambil)
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Perkiraan Ambil</span>
                            <span class="fw-semibold tabular-nums">{{ $transaksi->tanggal_ambil->format('d/m/Y') }}</span>
                        </div>
                    @endif
                    @if ($transaksi->catatan)
                        <div class="d-flex justify-content-between gap-2">
                            <span class="text-muted">Catatan</span>
                            <span class="text-end">{{ $transaksi->catatan }}</span>
                        </div>
                    @endif

                    <div class="d-flex justify-content-between align-items-baseline pt-2 mt-1 border-top">
                        <span class="fw-semibold">Total</span>
                        <span class="h4 hs-price mb-0">{{ Format::rupiah($transaksi->total_harga) }}</span>
                    </div>
                </div>

                <div class="d-flex flex-column gap-2 pt-1">
                    @if ($linkWa)
                        <a href="{{ $linkWa }}" target="_blank" rel="noopener"
                           class="btn btn-wa w-100 py-2 d-inline-flex align-items-center justify-content-center gap-2">
                            <span class="material-symbols-outlined fs-6">chat</span>
                            <span>Konfirmasi via WhatsApp</span>
                        </a>
                    @endif
                    <a href="{{ $linkStatus }}" class="btn btn-outline-haura w-100 py-2">
                        Cek Status Pesanan
                    </a>
                </div>
            </div>
        </aside>
    </div>
</div>
@endsection

@push('scripts')
<script>
(() => {
    const salin = (btnId, labelId, teks, labelAwal) => {
        const btn = document.getElementById(btnId);
        const lbl = document.getElementById(labelId);
        if (!btn || !lbl || !teks || !navigator.clipboard) return;
        btn.addEventListener('click', async () => {
            try {
                await navigator.clipboard.writeText(teks);
                lbl.textContent = 'Tersalin!';
                setTimeout(() => { lbl.textContent = labelAwal; }, 1600);
            } catch (_) {}
        });
    };

    salin('tombolSalinKode', 'labelSalinKode', document.getElementById('kodeTransaksi')?.textContent?.trim(), 'Salin Kode');
    salin('tombolSalinRek', 'labelSalinRek', document.getElementById('nomorRekening')?.textContent?.trim(), 'Salin Rekening');

    const inputFile = document.getElementById('bukti_bayar');
    const namaEl = document.getElementById('namaFileBukti');
    const previewBox = document.getElementById('pratinjauBuktiBaru');
    const previewImg = document.getElementById('imgPratinjauBukti');

    if (inputFile) {
        inputFile.addEventListener('change', () => {
            const file = inputFile.files?.[0];
            if (!file) return;
            if (namaEl) namaEl.textContent = file.name;
            if (previewBox && previewImg) {
                const reader = new FileReader();
                reader.onload = (ev) => {
                    previewImg.src = ev.target.result;
                    previewBox.classList.remove('d-none');
                    previewBox.classList.add('d-flex');
                };
                reader.readAsDataURL(file);
            }
        });
    }
})();
</script>
@endpush
