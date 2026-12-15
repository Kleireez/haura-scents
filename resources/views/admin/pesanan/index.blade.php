@extends('layouts.admin')

@section('title', 'Daftar Pesanan')
@section('judul_halaman', 'Pesanan & Transaksi')

@section('content')
@php
    use App\Support\Format;
    use App\Support\StatusTransaksi;
@endphp

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h1 class="h5 mb-0">Daftar Pesanan &amp; Penjualan</h1>
    <a href="{{ url('/admin/penjualan/baru') }}" class="btn btn-haura">+ Catat Penjualan Toko</a>
</div>

<form method="GET" action="{{ route('admin.pesanan.index') }}" class="row g-2 mb-3">
    <div class="col-12 col-md-4">
        <input type="search" name="q" value="{{ $kata }}" class="form-control" placeholder="Cari kode transaksi atau nama pembeli...">
    </div>
    <div class="col-6 col-md-3">
        <select name="status" class="form-select">
            <option value="">Semua status</option>
            @foreach (StatusTransaksi::LABEL as $k => $v)
                <option value="{{ $k }}" @selected($status === $k)>{{ $v }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-6 col-md-3">
        <select name="sumber" class="form-select">
            <option value="">Semua sumber</option>
            <option value="web" @selected($sumber === 'web')>Pesanan Web</option>
            <option value="toko" @selected($sumber === 'toko')>Penjualan Toko</option>
        </select>
    </div>
    <div class="col-12 col-md-2 d-flex gap-2">
        <button type="submit" class="btn btn-outline-haura flex-fill">Filter</button>
        @if ($kata !== '' || $status !== '' || $sumber !== '')
            <a href="{{ route('admin.pesanan.index') }}" class="btn btn-link btn-sm text-muted">Reset</a>
        @endif
    </div>
</form>

<div class="kartu-info p-0 overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Kode</th>
                    <th>Sumber</th>
                    <th>Pembeli</th>
                    <th>Metode / Bayar</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Waktu</th>
                    <th style="width:150px">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($daftarPesanan as $trx)
                    @php($bayar = $trx->pembayaran->sortByDesc('id_pembayaran')->first())
                    <tr>
                        <td class="fw-semibold tabular-nums">{{ $trx->kode_transaksi }}</td>
                        <td><span class="badge text-bg-light border">{{ strtoupper($trx->sumber) }}</span></td>
                        <td>
                            <div>{{ $trx->nama_pembeli ?: 'Pembeli Toko' }}</div>
                            @if ($trx->no_whatsapp)
                                <small class="text-muted tabular-nums">{{ $trx->no_whatsapp }}</small>
                            @endif
                        </td>
                        <td>
                            @if ($bayar)
                                <div class="small">{{ StatusTransaksi::labelMetode($bayar->metode) }}</div>
                                <span class="badge {{ StatusTransaksi::badgeBayar($bayar->status_bayar) }}">
                                    {{ StatusTransaksi::labelBayar($bayar->status_bayar) }}
                                </span>
                                @if ($bayar->bukti_bayar && $bayar->status_bayar === 'menunggu')
                                    <span class="badge text-bg-primary">Ada bukti</span>
                                @endif
                            @else
                                -
                            @endif
                        </td>
                        <td class="fw-semibold tabular-nums">{{ Format::rupiah($trx->total_harga) }}</td>
                        <td>
                            <span class="badge {{ StatusTransaksi::badge($trx->status) }}">
                                {{ StatusTransaksi::label($trx->status) }}
                            </span>
                        </td>
                        <td class="small text-muted tabular-nums">{{ $trx->tanggal_transaksi?->format('d/m/Y H:i') }}</td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('admin.pesanan.show', $trx) }}" class="btn btn-sm btn-haura">Detail</a>
                                @if ($trx->struk)
                                    <a href="{{ route('admin.pesanan.struk', $trx) }}" target="_blank" class="btn btn-sm btn-outline-haura">Struk</a>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">Belum ada pesanan yang sesuai.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $daftarPesanan->links('pagination::bootstrap-5') }}
</div>
@endsection
