@extends('layouts.admin')

@section('title', 'Pesanan ' . $transaksi->kode_transaksi)
@section('judul_halaman', 'Detail Pesanan ' . $transaksi->kode_transaksi)

@section('content')
@php
    use App\Support\Format;
    use App\Support\StatusTransaksi;

    $waBersih = preg_replace('/\D+/', '', (string) $transaksi->no_whatsapp);
    if (str_starts_with($waBersih, '0')) {
        $waBersih = '62' . substr($waBersih, 1);
    } elseif (str_starts_with($waBersih, '8')) {
        $waBersih = '62' . $waBersih;
    }
    $linkWaPembeli = strlen($waBersih) >= 8
        ? 'https://wa.me/' . $waBersih . '?text=' . rawurlencode('Halo ' . ($transaksi->nama_pembeli ?: 'Kak') . ', ini informasi pesanan Haura Scents kode ' . $transaksi->kode_transaksi . '.')
        : null;
@endphp

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <a href="{{ route('admin.pesanan.index') }}" class="btn btn-sm btn-outline-haura">&larr; Kembali ke Daftar Pesanan</a>
    <div class="d-flex flex-wrap gap-2">
        @if ($transaksi->struk || in_array($transaksi->status, ['siap_diambil', 'selesai'], true))
            <a href="{{ route('admin.pesanan.struk', $transaksi) }}" target="_blank" class="btn btn-sm btn-haura">
                Lihat / Cetak Struk
            </a>
        @endif
        @if ($linkWaPembeli)
            <a href="{{ $linkWaPembeli }}" target="_blank" rel="noopener" class="btn btn-sm btn-wa">
                Hubungi Pembeli via WA
            </a>
        @endif
    </div>
</div>

<div class="row g-4">
    {{-- Kiri: Rincian Transaksi & Item --}}
    <div class="col-12 col-lg-7 d-flex flex-column gap-4">
        <div class="kartu-info p-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 pb-2 border-bottom">
                <div>
                    <div class="small text-muted">Kode Transaksi</div>
                    <h1 class="h4 fw-bold tabular-nums mb-0">{{ $transaksi->kode_transaksi }}</h1>
                </div>
                <div class="d-flex gap-2">
                    <span class="badge text-bg-light border">{{ strtoupper($transaksi->sumber) }}</span>
                    <span class="badge {{ StatusTransaksi::badge($transaksi->status) }}">
                        {{ StatusTransaksi::label($transaksi->status) }}
                    </span>
                </div>
            </div>

            <dl class="row small mb-0">
                <dt class="col-sm-4 text-muted">Nama Pembeli</dt>
                <dd class="col-sm-8">{{ $transaksi->nama_pembeli ?: 'Pembeli Toko' }}</dd>

                <dt class="col-sm-4 text-muted">No. WhatsApp</dt>
                <dd class="col-sm-8 tabular-nums">{{ $transaksi->no_whatsapp ?: '-' }}</dd>

                <dt class="col-sm-4 text-muted">Waktu Transaksi</dt>
                <dd class="col-sm-8 tabular-nums">{{ $transaksi->tanggal_transaksi?->format('d/m/Y H:i') }}</dd>

                <dt class="col-sm-4 text-muted">Perkiraan Ambil</dt>
                <dd class="col-sm-8 tabular-nums">{{ $transaksi->tanggal_ambil?->format('d/m/Y') ?? '-' }}</dd>

                <dt class="col-sm-4 text-muted">Catatan</dt>
                <dd class="col-sm-8">{{ $transaksi->catatan ?: '-' }}</dd>

                @if ($transaksi->struk)
                    <dt class="col-sm-4 text-muted mb-0">Nomor Struk</dt>
                    <dd class="col-sm-8 fw-semibold tabular-nums mb-0">{{ $transaksi->struk->nomor_struk }}</dd>
                @endif
            </dl>
        </div>

        <div class="kartu-info p-4">
            <h2 class="h6 fw-semibold mb-3">Rincian Item</h2>
            <div class="table-responsive">
                <table class="table table-sm align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Aroma</th>
                            <th>Jumlah</th>
                            <th>Botol</th>
                            <th class="text-end">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($transaksi->detail as $detail)
                            <tr>
                                <td>
                                    <div class="fw-semibold">{{ $detail->aroma->nama_aroma ?? 'Aroma' }}</div>
                                    <small class="text-muted tabular-nums">{{ Format::rupiah($detail->harga_per_ml) }}/ml</small>
                                </td>
                                <td class="tabular-nums">{{ $detail->jumlah_ml }} ml</td>
                                <td class="small">
                                    @if ($detail->jenis_botol === 'dari_toko')
                                        {{ $detail->botol->nama_botol ?? 'Botol toko' }}
                                        <span class="text-muted">({{ Format::rupiah($detail->harga_botol) }})</span>
                                    @else
                                        Bawa sendiri (Rp0)
                                    @endif
                                </td>
                                <td class="text-end fw-semibold tabular-nums">{{ Format::rupiah($detail->subtotal) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="3" class="text-end">Total</th>
                            <th class="text-end fs-5 tabular-nums">{{ Format::rupiah($transaksi->total_harga) }}</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    {{-- Kanan: Verifikasi Pembayaran & Ubah Status --}}
    <div class="col-12 col-lg-5 d-flex flex-column gap-4">
        @if ($pembayaran)
            <div class="kartu-info p-4">
                <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                    <h2 class="h6 fw-semibold mb-0">Pembayaran</h2>
                    <span class="badge {{ StatusTransaksi::badgeBayar($pembayaran->status_bayar) }}">
                        {{ StatusTransaksi::labelBayar($pembayaran->status_bayar) }}
                    </span>
                </div>

                <dl class="row small mb-3">
                    <dt class="col-5 text-muted">Metode</dt>
                    <dd class="col-7">{{ StatusTransaksi::labelMetode($pembayaran->metode) }}</dd>

                    <dt class="col-5 text-muted">Jumlah</dt>
                    <dd class="col-7 fw-semibold tabular-nums">{{ Format::rupiah($pembayaran->jumlah_bayar) }}</dd>

                    @if ($pembayaran->batas_waktu)
                        <dt class="col-5 text-muted">Batas Waktu</dt>
                        <dd class="col-7 tabular-nums">{{ $pembayaran->batas_waktu->format('d/m/Y H:i') }}</dd>
                    @endif

                    @if ($pembayaran->waktu_bayar)
                        <dt class="col-5 text-muted">Waktu Bayar</dt>
                        <dd class="col-7 tabular-nums">{{ $pembayaran->waktu_bayar->format('d/m/Y H:i') }}</dd>
                    @endif

                    @if ($pembayaran->adminVerifikasi)
                        <dt class="col-5 text-muted">Diverifikasi</dt>
                        <dd class="col-7">{{ $pembayaran->adminVerifikasi->nama }}</dd>
                    @endif
                </dl>

                @if ($pembayaran->bukti_bayar)
                    <div class="mb-3">
                        <div class="small fw-semibold mb-2">Bukti Pembayaran Pembeli</div>
                        <a href="{{ asset('storage/' . $pembayaran->bukti_bayar) }}" target="_blank" rel="noopener">
                            <img src="{{ asset('storage/' . $pembayaran->bukti_bayar) }}"
                                 alt="Bukti bayar {{ $transaksi->kode_transaksi }}"
                                 class="img-thumbnail gambar-qris">
                        </a>
                    </div>
                @elseif (in_array($pembayaran->metode, ['qris', 'transfer_bank'], true))
                    <p class="small text-muted mb-3">Pembeli belum mengunggah bukti pembayaran.</p>
                @endif

                @if ($pembayaran->status_bayar !== 'berhasil')
                    <div class="d-flex flex-wrap gap-2">
                        <form action="{{ route('admin.pesanan.verifikasi', $transaksi) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="aksi" value="berhasil">
                            <button type="submit" class="btn btn-success btn-sm">Verifikasi Pembayaran Berhasil</button>
                        </form>

                        @if ($pembayaran->status_bayar !== 'gagal')
                            <form action="{{ route('admin.pesanan.verifikasi', $transaksi) }}" method="POST"
                                  onsubmit="return confirm('Tandai pembayaran ini gagal?')">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="aksi" value="gagal">
                                <button type="submit" class="btn btn-outline-danger btn-sm">Tandai Gagal</button>
                            </form>
                        @endif
                    </div>
                @endif
            </div>
        @endif

        <div class="kartu-info p-4">
            <h2 class="h6 fw-semibold mb-3">Ubah Status Pesanan</h2>
            <form action="{{ route('admin.pesanan.status', $transaksi) }}" method="POST" class="d-flex flex-column gap-3">
                @csrf
                @method('PATCH')
                <div>
                    <label for="status" class="form-label small text-muted">Status saat ini</label>
                    <select id="status" name="status" class="form-select">
                        @foreach (StatusTransaksi::LABEL as $k => $v)
                            <option value="{{ $k }}" @selected($transaksi->status === $k)>{{ $v }}</option>
                        @endforeach
                    </select>
                </div>
                <p class="small text-muted mb-0">
                    Saat diubah ke <strong>Siap diambil</strong>, sistem otomatis menerbitkan struk resmi transaksi.
                </p>
                <button type="submit" class="btn btn-haura">Simpan Status</button>
            </form>
        </div>
    </div>
</div>
@endsection
