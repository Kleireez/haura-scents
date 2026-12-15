@extends('layouts.admin')

@section('title', 'Kelola Aroma')
@section('judul_halaman', 'Kelola Aroma')

@section('content')
@php
    $format = \App\Support\Format::class;
    $fotoFallback = [
        'images/studio-3.jpg',
        'images/studio-4.jpg',
        'images/studio-1.png',
        'images/studio-2.png',
    ];
@endphp

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h1 class="h5 fw-semibold mb-0">Daftar Aroma Parfum</h1>
    <a href="{{ route('admin.aroma.create') }}" class="btn btn-haura rounded-pill px-3">+ Tambah Aroma</a>
</div>

<form method="GET" action="{{ route('admin.aroma.index') }}" class="row g-2 mb-3">
    <div class="col-12 col-md-4">
        <input type="search" name="q" value="{{ $kata }}" class="form-control" placeholder="Cari nama aroma...">
    </div>
    <div class="col-6 col-md-3">
        <select name="kategori" class="form-select">
            <option value="">Semua kategori</option>
            @foreach ($daftarKategori as $k)
                <option value="{{ $k->id_kategori }}" @selected($idKategori === (int) $k->id_kategori)>{{ $k->nama_kategori }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-6 col-md-3">
        <select name="stok" class="form-select">
            <option value="">Semua stok</option>
            <option value="tersedia" @selected($stok === 'tersedia')>Tersedia</option>
            <option value="kosong" @selected($stok === 'kosong')>Kosong</option>
        </select>
    </div>
    <div class="col-12 col-md-2 d-flex gap-2">
        <button type="submit" class="btn btn-outline-haura flex-fill">Filter</button>
        @if ($kata !== '' || $idKategori > 0 || $stok !== '')
            <a href="{{ route('admin.aroma.index') }}" class="btn btn-link btn-sm text-muted">Reset</a>
        @endif
    </div>
</form>

<div class="admin-card overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th style="width:72px">Foto</th>
                    <th>Nama Aroma</th>
                    <th>Kategori</th>
                    <th>Harga / ml</th>
                    <th>Stok</th>
                    <th>Status</th>
                    <th style="width:240px">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($daftarAroma as $aroma)
                    @php
                        $gambarAroma = $aroma->foto
                            ? asset('storage/' . $aroma->foto)
                            : asset($fotoFallback[$aroma->id_aroma % count($fotoFallback)]);
                    @endphp
                    <tr class="{{ $aroma->aktif ? '' : 'table-secondary' }}">
                        <td>
                            <img src="{{ $gambarAroma }}" alt="{{ $aroma->nama_aroma }}"
                                 class="rounded-3 border object-fit-cover" style="width:52px;height:52px;background:#f4f4f4;">
                        </td>
                        <td>
                            <div class="fw-semibold">{{ $aroma->nama_aroma }}</div>
                            @if ($aroma->populer)
                                <span class="badge rounded-pill admin-pill-amber">Populer</span>
                            @endif
                        </td>
                        <td>{{ $aroma->kategori->nama_kategori ?? '-' }}</td>
                        <td class="tabular-nums fw-medium">{{ $format::rupiah($aroma->harga_per_ml) }}</td>
                        <td>
                            @if ($aroma->status_stok === 'kosong')
                                <span class="badge rounded-pill admin-pill-rose">Kosong</span>
                            @else
                                <span class="badge rounded-pill admin-pill-mint">Tersedia</span>
                            @endif
                        </td>
                        <td>
                            @if ($aroma->aktif)
                                <span class="badge rounded-pill text-bg-light border">Tampil</span>
                            @else
                                <span class="badge rounded-pill text-bg-dark">Disembunyikan</span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex flex-wrap gap-1">
                                <a href="{{ route('admin.aroma.edit', $aroma) }}" class="btn btn-sm btn-outline-haura">Ubah</a>
                                <form action="{{ route('admin.aroma.aktif', $aroma) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm btn-outline-secondary">
                                        {{ $aroma->aktif ? 'Sembunyikan' : 'Tampilkan' }}
                                    </button>
                                </form>
                                <form action="{{ route('admin.aroma.destroy', $aroma) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Hapus aroma ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Belum ada data aroma.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $daftarAroma->links('pagination::bootstrap-5') }}
</div>
@endsection
