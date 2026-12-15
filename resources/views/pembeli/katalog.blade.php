@extends('layouts.app')

@section('title', 'Koleksi Aroma')

@section('content')
@php
    $adaFilter = $kata !== '' || $idKategori > 0 || $stok !== '' || $harga !== '' || $populer || $urut !== 'populer';
@endphp

<div class="container container-hs py-4 py-md-5">
    {{-- Header Putih Bersih (Tanpa Banner Gelap) --}}
    <div class="row g-3 align-items-end hs-page-header mb-4">
        <div class="col-12 col-md-7">
            <h1 class="h2 judul-seksi mb-1">Semua Koleksi</h1>
            <p class="text-muted mb-0">Harga dihitung per mililiter. Bawa botol sendiri (Rp0) atau pakai botol toko.</p>
        </div>
        <div class="col-12 col-md-5">
            <form method="GET" action="{{ route('aroma.index') }}" class="d-flex gap-2">
                @if ($idKategori > 0)<input type="hidden" name="kategori" value="{{ $idKategori }}">@endif
                @if ($stok !== '')<input type="hidden" name="stok" value="{{ $stok }}">@endif
                @if ($harga !== '')<input type="hidden" name="harga" value="{{ $harga }}">@endif
                @if ($populer)<input type="hidden" name="populer" value="1">@endif
                @if ($urut !== 'populer')<input type="hidden" name="urut" value="{{ $urut }}">@endif
                <label for="q" class="visually-hidden">Cari nama aroma</label>
                <input type="search" id="q" name="q" value="{{ $kata }}"
                       class="form-control" placeholder="Cari nama aroma..." maxlength="100">
                <button type="submit" class="btn btn-haura px-3">Cari</button>
            </form>
        </div>
    </div>

    <div class="row g-4 align-items-start">
        {{-- Sidebar Filter Kiri --}}
        <aside class="col-12 col-lg-3">
            <form method="GET" action="{{ route('aroma.index') }}" class="hs-filter-box">
                @if ($kata !== '')<input type="hidden" name="q" value="{{ $kata }}">@endif
                @if ($urut !== 'populer')<input type="hidden" name="urut" value="{{ $urut }}">@endif

                <div class="d-flex align-items-center justify-content-between pb-3 border-bottom">
                    <span class="fw-semibold">Filter</span>
                    @if ($adaFilter)
                        <a href="{{ route('aroma.index') }}" class="small text-muted text-decoration-none">Reset</a>
                    @endif
                </div>

                <details open class="hs-filter-group">
                    <summary>
                        <span>Kategori Aroma</span>
                        <span class="material-symbols-outlined hs-chevron">expand_more</span>
                    </summary>
                    <div class="pt-2 d-flex flex-column gap-2 small">
                        <label class="d-flex align-items-center gap-2">
                            <input type="radio" name="kategori" value="" class="form-check-input mt-0" @checked($idKategori === 0)>
                            <span>Semua Aroma</span>
                        </label>
                        @foreach ($daftarKategori as $kategori)
                            <label class="d-flex align-items-center justify-content-between gap-2 text-muted">
                                <span class="d-flex align-items-center gap-2">
                                    <input type="radio" name="kategori" value="{{ $kategori->id_kategori }}"
                                           class="form-check-input mt-0" @checked($idKategori === (int) $kategori->id_kategori)>
                                    <span>{{ $kategori->nama_kategori }}</span>
                                </span>
                                <span class="small">{{ $kategori->aroma_aktif_count }}</span>
                            </label>
                        @endforeach
                    </div>
                </details>

                <details open class="hs-filter-group">
                    <summary>
                        <span>Ketersediaan</span>
                        <span class="material-symbols-outlined hs-chevron">expand_more</span>
                    </summary>
                    <div class="pt-2 d-flex flex-column gap-2 small text-muted">
                        <label class="d-flex align-items-center gap-2">
                            <input type="radio" name="stok" value="" class="form-check-input mt-0" @checked($stok === '')>
                            <span>Semua</span>
                        </label>
                        <label class="d-flex align-items-center gap-2">
                            <input type="radio" name="stok" value="tersedia" class="form-check-input mt-0" @checked($stok === 'tersedia')>
                            <span>Tersedia</span>
                        </label>
                        <label class="d-flex align-items-center gap-2">
                            <input type="radio" name="stok" value="kosong" class="form-check-input mt-0" @checked($stok === 'kosong')>
                            <span>Stok Kosong</span>
                        </label>
                    </div>
                </details>

                <details open class="hs-filter-group">
                    <summary>
                        <span>Harga per ml</span>
                        <span class="material-symbols-outlined hs-chevron">expand_more</span>
                    </summary>
                    <div class="pt-2 d-flex flex-column gap-2 small text-muted">
                        <label class="d-flex align-items-center gap-2">
                            <input type="radio" name="harga" value="" class="form-check-input mt-0" @checked($harga === '')>
                            <span>Semua Harga</span>
                        </label>
                        <label class="d-flex align-items-center gap-2">
                            <input type="radio" name="harga" value="low" class="form-check-input mt-0" @checked($harga === 'low')>
                            <span class="tabular-nums">Rp2.500 &ndash; Rp3.500</span>
                        </label>
                        <label class="d-flex align-items-center gap-2">
                            <input type="radio" name="harga" value="high" class="form-check-input mt-0" @checked($harga === 'high')>
                            <span class="tabular-nums">&gt; Rp3.500</span>
                        </label>
                    </div>
                </details>

                <details open class="hs-filter-group">
                    <summary>
                        <span>Khusus</span>
                        <span class="material-symbols-outlined hs-chevron">expand_more</span>
                    </summary>
                    <div class="pt-2 small text-muted">
                        <label class="d-flex align-items-center gap-2">
                            <input type="checkbox" name="populer" value="1" class="form-check-input mt-0" @checked($populer)>
                            <span>Populer saja</span>
                        </label>
                    </div>
                </details>

                <button type="submit" class="btn btn-haura w-100 mt-3 py-2">Terapkan Filter</button>
            </form>
        </aside>

        {{-- Konten Kanan --}}
        <div class="col-12 col-lg-9">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('aroma.index', array_filter(['q' => $kata ?: null, 'urut' => $urut !== 'populer' ? $urut : null])) }}"
                       class="hs-pill text-decoration-none {{ ($idKategori === 0 && ! $populer) ? 'active' : '' }}">Semua</a>
                    <a href="{{ route('aroma.index', array_filter(['q' => $kata ?: null, 'populer' => 1, 'urut' => $urut !== 'populer' ? $urut : null])) }}"
                       class="hs-pill text-decoration-none {{ $populer ? 'active' : '' }}">Populer</a>
                    @foreach ($daftarKategori as $kategori)
                        <a href="{{ route('aroma.index', array_filter(['q' => $kata ?: null, 'kategori' => $kategori->id_kategori, 'urut' => $urut !== 'populer' ? $urut : null])) }}"
                           class="hs-pill text-decoration-none {{ $idKategori === (int) $kategori->id_kategori ? 'active' : '' }}">
                            {{ $kategori->nama_kategori }}
                        </a>
                    @endforeach
                </div>

                <form method="GET" action="{{ route('aroma.index') }}">
                    @if ($kata !== '')<input type="hidden" name="q" value="{{ $kata }}">@endif
                    @if ($idKategori > 0)<input type="hidden" name="kategori" value="{{ $idKategori }}">@endif
                    @if ($stok !== '')<input type="hidden" name="stok" value="{{ $stok }}">@endif
                    @if ($harga !== '')<input type="hidden" name="harga" value="{{ $harga }}">@endif
                    @if ($populer)<input type="hidden" name="populer" value="1">@endif
                    <label for="urut" class="visually-hidden">Urutkan</label>
                    <select id="urut" name="urut" class="form-select form-select-sm" onchange="this.form.submit()">
                        <option value="populer" @selected($urut === 'populer')>Urutkan: Populer</option>
                        <option value="termurah" @selected($urut === 'termurah')>Urutkan: Harga Terendah</option>
                        <option value="termahal" @selected($urut === 'termahal')>Urutkan: Harga Tertinggi</option>
                    </select>
                </form>
            </div>

            @if ($daftarAroma->count() > 0)
                <p class="small text-muted mb-3">
                    Menampilkan {{ $daftarAroma->firstItem() }}&ndash;{{ $daftarAroma->lastItem() }} dari {{ $daftarAroma->total() }} aroma
                </p>

                <div class="row g-3 g-md-4 row-cols-2 row-cols-md-3">
                    @foreach ($daftarAroma as $idx => $item)
                        <div class="col">
                            @include('pembeli.katalog-kartu', [
                                'a'          => $item,
                                'indexFoto'  => $idx,
                                'ukuranMin'  => $ukuranMin,
                                'ukuranMaks' => $ukuranMaks,
                            ])
                        </div>
                    @endforeach
                </div>

                <div class="mt-4">
                    {{ $daftarAroma->links('pagination::bootstrap-5') }}
                </div>
            @else
                <div class="hs-surface-strip p-5 text-center text-muted">
                    Aroma yang Anda cari tidak ditemukan. Coba kata lain atau reset filter.
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
