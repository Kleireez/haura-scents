@extends('layouts.admin')

@section('title', 'Dashboard')
@section('judul_halaman', 'Dashboard')

@section('content')
@php
    use App\Support\Format;
    use App\Support\StatusTransaksi;
@endphp

<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="kartu-info p-3 h-100">
            <div class="small text-muted">Menunggu Pembayaran</div>
            <div class="h3 fw-bold tabular-nums mb-0 mt-1">{{ $menungguVerifikasi }}</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="kartu-info p-3 h-100">
            <div class="small text-muted">Transaksi Hari Ini</div>
            <div class="h3 fw-bold tabular-nums mb-0 mt-1">{{ $pesananHariIni }}</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="kartu-info p-3 h-100">
            <div class="small text-muted">Total Penjualan Hari Ini</div>
            <div class="h4 fw-bold tabular-nums mb-0 mt-1">{{ Format::rupiah($totalHariIni) }}</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="kartu-info p-3 h-100">
            <div class="small text-muted">Stok Kosong / Tunggu</div>
            <div class="h3 fw-bold tabular-nums mb-0 mt-1">{{ $aromaKosong }} <span class="fs-6 fw-normal text-muted">/ {{ $menungguTunggu }} tunggu</span></div>
        </div>
    </div>
</div>

<div class="d-flex flex-wrap gap-2 mb-4">
    <a href="{{ url('/admin/penjualan/baru') }}" class="btn btn-haura">Catat Penjualan di Toko</a>
    <a href="{{ url('/admin/pesanan') }}" class="btn btn-outline-haura">Lihat Semua Pesanan</a>
    <a href="{{ route('admin.aroma.create') }}" class="btn btn-outline-haura">+ Tambah Aroma</a>
</div>

<div class="kartu-info p-3">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h6 fw-semibold mb-0">Transaksi Terbaru</h2>
        <a href="{{ url('/admin/pesanan') }}" class="small">Kelola pesanan &rarr;</a>
    </div>

    <div class="table-responsive">
        <table class="table table-sm align-middle mb-0">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Sumber</th>
                    <th>Pembeli</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Waktu</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pesananTerbaru as $trx)
                    <tr>
                        <td class="fw-semibold tabular-nums">{{ $trx->kode_transaksi }}</td>
                        <td><span class="badge text-bg-light border">{{ strtoupper($trx->sumber) }}</span></td>
                        <td>{{ $trx->nama_pembeli ?: 'Pembeli Toko' }}</td>
                        <td class="tabular-nums">{{ Format::rupiah($trx->total_harga) }}</td>
                        <td>
                            <span class="badge {{ StatusTransaksi::badge($trx->status) }}">
                                {{ StatusTransaksi::label($trx->status) }}
                            </span>
                        </td>
                        <td class="small text-muted tabular-nums">{{ $trx->tanggal_transaksi?->format('d/m/Y H:i') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-3">Belum ada transaksi tercatat.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
