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

<div class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <p class="small text-muted mb-1">Kode Transaksi (simpan untuk cek status)</p>
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <h1 class="h3 judul-seksi mb-0" id="kodeTransaksi">{{ $transaksi->kode_transaksi }}</h1>
                <button type="button" class="btn btn-sm btn-outline-haura" id="tombolSalinKode">Salin Kode</button>
            </div>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <span class="badge fs-6 {{ StatusTransaksi::badge($transaksi->status) }}">
                Pesanan: {{ StatusTransaksi::label($transaksi->status) }}
            </span>
            @if ($pembayaran)
                <span class="badge fs-6 {{ StatusTransaksi::badgeBayar($statusBayar) }}">
                    Bayar: {{ StatusTransaksi::labelBayar($statusBayar) }}
                </span>
            @endif
        </div>
    </div>

    <div class="row g-4">
        {{-- ========== KOLOM KIRI: INSTRUKSI BAYAR & UNGGAH BUKTI ========== --}}
        <div class="col-12 col-lg-7">
            <div class="kartu-info p-3 p-md-4 mb-4">
                <h2 class="h5 mb-3">
                    Pembayaran: {{ StatusTransaksi::labelMetode($metode) }}
                </h2>

                <p class="mb-2">
                    Total yang harus dibayar:
                    <strong class="fs-4 harga-aroma ms-1">{{ Format::rupiah($transaksi->total_harga) }}</strong>
                </p>

                @if ($pembayaran?->batas_waktu && in_array($metode, ['qris', 'transfer_bank'], true))
                    <p class="small {{ $statusBayar === 'kedaluwarsa' ? 'text-danger fw-semibold' : 'text-muted' }} mb-3">
                        Batas waktu pembayaran: {{ $pembayaran->batas_waktu->format('d/m/Y H:i') }} WIB
                    </p>
                @endif

                @if ($metode === 'tunai')
                    <div class="alert alert-info mb-0">
                        Pesanan Anda langsung <strong>diproses</strong>. Silakan bayar tunai sebesar
                        <strong>{{ Format::rupiah($transaksi->total_harga) }}</strong> saat mengambil pesanan di toko.
                        @if ($toko?->alamat)
                            <div class="mt-2 small"><strong>Alamat toko:</strong> {{ $toko->alamat }}</div>
                        @endif
                    </div>
                @elseif ($metode === 'qris')
                    @if ($toko?->gambar_qris)
                        <div class="text-center border rounded p-3 bg-light-subtle mb-3">
                            <img src="{{ asset('storage/' . $toko->gambar_qris) }}"
                                 alt="Kode QRIS {{ $toko->nama_toko ?? config('app.name') }}"
                                 class="gambar-qris img-fluid rounded">
                            <p class="small text-muted mt-2 mb-0">
                                Scan QRIS di atas dengan aplikasi e-wallet atau mobile banking Anda.
                            </p>
                        </div>
                    @else
                        <div class="alert alert-warning mb-3">
                            Gambar QRIS toko belum diatur oleh admin. Silakan hubungi penjual via WhatsApp untuk mendapatkan QRIS.
                        </div>
                    @endif
                @elseif ($metode === 'transfer_bank')
                    @if ($toko?->nama_bank || $toko?->no_rekening)
                        <div class="border rounded p-3 bg-light-subtle mb-3">
                            <dl class="row mb-0">
                                <dt class="col-sm-4">Bank</dt>
                                <dd class="col-sm-8">{{ $toko->nama_bank ?: '-' }}</dd>

                                <dt class="col-sm-4">No. Rekening</dt>
                                <dd class="col-sm-8 fw-semibold">{{ $toko->no_rekening ?: '-' }}</dd>

                                <dt class="col-sm-4 mb-0">Atas Nama</dt>
                                <dd class="col-sm-8 mb-0">{{ $toko->atas_nama ?: '-' }}</dd>
                            </dl>
                        </div>
                    @else
                        <div class="alert alert-warning mb-3">
                            Data rekening bank toko belum diatur oleh admin. Silakan hubungi penjual via WhatsApp.
                        </div>
                    @endif
                @endif

                {{-- ========== STATUS & FORM UNGGAH BUKTI ========== --}}
                @if (in_array($metode, ['qris', 'transfer_bank'], true))
                    <hr class="my-4">
                    <h3 class="h6 mb-3">Bukti Pembayaran</h3>

                    @if ($pembayaran->bukti_bayar)
                        <div class="mb-3">
                            <p class="small text-success fw-semibold mb-2">
                                Bukti pembayaran sudah diunggah.
                                @if ($statusBayar === 'menunggu')
                                    Menunggu verifikasi admin.
                                @elseif ($statusBayar === 'berhasil')
                                    Pembayaran telah diverifikasi.
                                @endif
                            </p>
                            <a href="{{ asset('storage/' . $pembayaran->bukti_bayar) }}" target="_blank" rel="noopener">
                                <img src="{{ asset('storage/' . $pembayaran->bukti_bayar) }}"
                                     alt="Bukti pembayaran {{ $transaksi->kode_transaksi }}"
                                     class="img-thumbnail gambar-qris">
                            </a>
                        </div>
                    @endif

                    @if ($statusBayar === 'kedaluwarsa')
                        <div class="alert alert-secondary mb-0">
                            Batas waktu pembayaran sudah terlewat. Silakan buat pesanan baru atau hubungi penjual via WhatsApp.
                        </div>
                    @elseif ($statusBayar === 'berhasil')
                        <div class="alert alert-success mb-0">
                            Pembayaran sudah diverifikasi oleh admin.
                        </div>
                    @elseif ($bisaUnggah)
                        <form action="{{ route('pesanan.bukti', $transaksi->kode_transaksi) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="mb-3">
                                <label for="bukti_bayar" class="form-label">
                                    {{ $pembayaran->bukti_bayar ? 'Ganti file bukti pembayaran' : 'Unggah bukti pembayaran' }}
                                    <span class="text-danger">*</span>
                                </label>
                                <input type="file" id="bukti_bayar" name="bukti_bayar"
                                       accept=".jpg,.jpeg,.png,image/jpeg,image/png" required
                                       class="form-control @error('bukti_bayar') is-invalid @enderror">
                                <div class="form-text">Hanya file gambar JPG, JPEG, atau PNG (maksimal 2 MB).</div>
                                @error('bukti_bayar')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <button type="submit" class="btn btn-haura">
                                {{ $pembayaran->bukti_bayar ? 'Unggah Ulang Bukti' : 'Unggah Bukti Pembayaran' }}
                            </button>
                        </form>
                    @else
                        <div class="alert alert-secondary mb-0">
                            Unggah bukti tidak tersedia untuk status pesanan saat ini.
                        </div>
                    @endif
                @endif
            </div>

            <div class="d-flex flex-wrap gap-2">
                <a href="{{ $linkStatus }}" class="btn btn-outline-haura">Cek Status Pesanan</a>
                @if ($linkWa)
                    <a href="{{ $linkWa }}" target="_blank" rel="noopener" class="btn btn-wa">
                        Hubungi Penjual via WhatsApp
                    </a>
                @endif
            </div>
        </div>

        {{-- ========== KOLOM KANAN: RINCIAN PESANAN ========== --}}
        <div class="col-12 col-lg-5">
            <div class="kartu-info p-3 p-md-4">
                <h2 class="h5 mb-3">Rincian Pesanan</h2>

                <dl class="row small mb-3">
                    <dt class="col-5 text-muted">Nama Pembeli</dt>
                    <dd class="col-7">{{ $transaksi->nama_pembeli ?: '-' }}</dd>

                    <dt class="col-5 text-muted">No. WhatsApp</dt>
                    <dd class="col-7">{{ $transaksi->no_whatsapp ?: '-' }}</dd>

                    <dt class="col-5 text-muted">Tanggal Pesan</dt>
                    <dd class="col-7">{{ $transaksi->tanggal_transaksi?->format('d/m/Y H:i') ?? '-' }}</dd>

                    @if ($transaksi->tanggal_ambil)
                        <dt class="col-5 text-muted">Perkiraan Ambil</dt>
                        <dd class="col-7">{{ $transaksi->tanggal_ambil->format('d/m/Y') }}</dd>
                    @endif

                    @if ($transaksi->catatan)
                        <dt class="col-5 text-muted">Catatan</dt>
                        <dd class="col-7">{{ $transaksi->catatan }}</dd>
                    @endif
                </dl>

                <hr>

                <ul class="list-unstyled mb-3">
                    @foreach ($transaksi->detail as $detail)
                        <li class="py-2 border-bottom">
                            <div class="d-flex justify-content-between gap-2">
                                <strong>{{ $detail->aroma->nama_aroma ?? 'Aroma' }}</strong>
                                <strong>{{ Format::rupiah($detail->subtotal) }}</strong>
                            </div>
                            <div class="small text-muted">
                                {{ $detail->jumlah_ml }} ml &times; {{ Format::rupiah($detail->harga_per_ml) }}/ml
                                @if ($detail->jenis_botol === 'dari_toko')
                                    + Botol {{ $detail->botol->nama_botol ?? 'toko' }} ({{ Format::rupiah($detail->harga_botol) }})
                                @else
                                    (bawa botol sendiri)
                                @endif
                            </div>
                        </li>
                    @endforeach
                </ul>

                <div class="d-flex justify-content-between align-items-baseline">
                    <span class="fw-semibold">Total</span>
                    <span class="fs-5 harga-aroma">{{ Format::rupiah($transaksi->total_harga) }}</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(() => {
    const tombol = document.getElementById('tombolSalinKode');
    const kode = document.getElementById('kodeTransaksi')?.textContent?.trim();
    if (!tombol || !kode || !navigator.clipboard) return;

    tombol.addEventListener('click', async () => {
        try {
            await navigator.clipboard.writeText(kode);
            tombol.textContent = 'Tersalin!';
            setTimeout(() => { tombol.textContent = 'Salin Kode'; }, 1500);
        } catch (_) {}
    });
})();
</script>
@endpush
