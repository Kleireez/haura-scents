@extends('layouts.app')

@section('title', $aroma->nama_aroma)

@section('content')
@php
    use App\Support\Format;

    $kosong = $aroma->status_stok === 'kosong';
    $namaKat = $aroma->kategori->nama_kategori ?? 'Refill';
    $kelasChip = match (mb_strtolower($namaKat)) {
        'fresh'  => 'hs-chip-fresh',
        'floral' => 'hs-chip-floral',
        'woody'  => 'hs-chip-woody',
        'manis'  => 'hs-chip-manis',
        default  => '',
    };

    $fotoFallback = [
        'images/studio-3.jpg',
        'images/studio-4.jpg',
        'images/studio-1.png',
        'images/studio-2.png',
    ];
    $gambar = $aroma->foto
        ? asset('storage/' . $aroma->foto)
        : asset($fotoFallback[$aroma->id_aroma % count($fotoFallback)]);

    $linkPesan = route('pesan.create', ['aroma' => $aroma->id_aroma]);

    $ketahananRingkas = null;
    if ($aroma->ketahanan) {
        if (preg_match('/\d+\s*[-–]\s*\d+\s*jam/i', $aroma->ketahanan, $m)) {
            $ketahananRingkas = trim($m[0]);
        } else {
            $ketahananRingkas = \Illuminate\Support\Str::limit($aroma->ketahanan, 18, '');
        }
    }

    $petaPemakaian = [
        'dior sauvage'                     => ['waktu' => 'Siang & Malam', 'ruang' => 'Dalam & Luar Ruangan'],
        'bvlgari aqua'                     => ['waktu' => 'Siang Hari', 'ruang' => 'Luar Ruangan & Aktivitas Harian'],
        'dunhill blue'                     => ['waktu' => 'Siang Hari', 'ruang' => 'Dalam & Luar Ruangan'],
        'jo malone english pear & freesia' => ['waktu' => 'Siang Hari', 'ruang' => 'Dalam Ruangan (Kantor / Kampus)'],
        "victoria's secret scandalous"     => ['waktu' => 'Sore & Malam', 'ruang' => 'Dalam Ruangan & Acara Santai'],
        "victoria's secret bombshell"      => ['waktu' => 'Siang Hari', 'ruang' => 'Dalam & Luar Ruangan'],
        'gucci bloom'                      => ['waktu' => 'Siang & Sore', 'ruang' => 'Dalam Ruangan (Ber-AC)'],
        'chanel coco mademoiselle'         => ['waktu' => 'Siang & Malam', 'ruang' => 'Dalam Ruangan & Acara Formal'],
        'creed aventus'                    => ['waktu' => 'Siang & Malam', 'ruang' => 'Dalam & Luar Ruangan'],
        'le labo santal 33'                => ['waktu' => 'Siang & Malam', 'ruang' => 'Dalam Ruangan (Ber-AC)'],
        'bvlgari extreme'                  => ['waktu' => 'Siang Hari', 'ruang' => 'Dalam Ruangan (Kantor / Kerja)'],
        'oud wood'                         => ['waktu' => 'Malam Hari', 'ruang' => 'Dalam Ruangan & Acara Khusus'],
        'baccarat rouge 540'               => ['waktu' => 'Malam Hari', 'ruang' => 'Dalam Ruangan (Ber-AC) & Acara Khusus'],
        'ysl black opium'                  => ['waktu' => 'Malam Hari', 'ruang' => 'Dalam Ruangan & Hangout Malam'],
        'vanilla cake'                     => ['waktu' => 'Siang & Malam', 'ruang' => 'Dalam Ruangan (Ber-AC)'],
        'nagita slavina (soft powdery)'    => ['waktu' => 'Siang Hari', 'ruang' => 'Dalam Ruangan (Harian / Kampus)'],
    ];

    $rekomendasiPakai = $petaPemakaian[mb_strtolower(trim($aroma->nama_aroma))] ?? match (mb_strtolower($namaKat)) {
        'fresh'  => ['waktu' => 'Siang Hari', 'ruang' => 'Dalam & Luar Ruangan'],
        'floral' => ['waktu' => 'Siang & Sore', 'ruang' => 'Dalam Ruangan'],
        'woody'  => ['waktu' => 'Sore & Malam', 'ruang' => 'Dalam Ruangan & Acara Formal'],
        'manis'  => ['waktu' => 'Malam Hari', 'ruang' => 'Dalam Ruangan (Ber-AC)'],
        default  => ['waktu' => 'Siang & Malam', 'ruang' => 'Dalam & Luar Ruangan'],
    };
@endphp

<div class="container container-hs py-4 py-md-5">
    <nav aria-label="Breadcrumb" class="small text-muted mb-4">
        <a href="{{ route('beranda') }}" class="text-muted text-decoration-none">Beranda</a>
        <span class="mx-1">&gt;</span>
        <a href="{{ route('aroma.index') }}" class="text-muted text-decoration-none">Koleksi Aroma</a>
        <span class="mx-1">&gt;</span>
        <span class="text-dark fw-medium">{{ $aroma->nama_aroma }}</span>
    </nav>

    <div class="row g-4 g-lg-5 align-items-start">
        {{-- Kiri: Foto Studio --}}
        <div class="col-12 col-lg-6">
            <div class="hs-studio-tile border">
                <img src="{{ $gambar }}" alt="Foto aroma {{ $aroma->nama_aroma }}">
                @if ($aroma->populer)
                    <span class="hs-badge-populer">Populer</span>
                @endif
            </div>
        </div>

        {{-- Kanan: Detail, Estimasi Cepat ml, WA, atau Daftar Tunggu --}}
        <div class="col-12 col-lg-6 d-flex flex-column gap-3">
            <div class="d-flex flex-wrap align-items-center gap-2">
                <span class="hs-chip-cat {{ $kelasChip }}">{{ $namaKat }}</span>
                @if ($kosong)
                    <span class="hs-stock-empty">Stok Kosong</span>
                @else
                    <span class="hs-badge-emerald-soft py-1 px-2">Tersedia</span>
                @endif
            </div>

            <h1 class="h2 judul-seksi mb-0">{{ $aroma->nama_aroma }}</h1>

            <div class="d-flex flex-wrap align-items-center gap-3">
                <span class="h3 hs-price mb-0">
                    {{ Format::rupiah($aroma->harga_per_ml) }}
                    <span class="fs-6 fw-normal text-muted">/ ml</span>
                </span>
                @if ($ketahananRingkas)
                    <span class="hs-badge-emerald">{{ $ketahananRingkas }}</span>
                @endif
            </div>

            {{-- Estimasi Cepat Harga --}}
            <div class="hs-surface-strip p-3">
                <div class="small fw-semibold mb-2">Estimasi Cepat Harga (bawa botol sendiri)</div>
                <div class="d-flex flex-wrap gap-2 mb-2" id="estimasiMlGroup">
                    @foreach ([15, 30, 50, 100] as $ml)
                        <button type="button"
                                class="btn btn-sm {{ $ml === 30 ? 'btn-haura' : 'btn-outline-haura' }} tabular-nums js-est-ml"
                                data-ml="{{ $ml }}">
                            {{ $ml }} ml
                        </button>
                    @endforeach
                </div>
                <div class="small text-muted">
                    Perkiraan isi <strong class="text-dark tabular-nums" id="estLabelMl">30 ml</strong>:
                    <strong class="text-dark tabular-nums" id="estHarga">{{ Format::rupiah($aroma->harga_per_ml * 30) }}</strong>
                    (Rp0 biaya botol)
                </div>
            </div>

            {{-- Informasi Terstruktur --}}
            <div class="kartu-info p-3 p-md-4 d-flex flex-column gap-3">
                <div>
                    <div class="small fw-semibold mb-1">Deskripsi &amp; Notes</div>
                    <p class="small text-muted mb-0">{!! nl2br(e($aroma->deskripsi ?: 'Belum ada deskripsi aroma.')) !!}</p>
                </div>

                <div class="border-top pt-3 row g-2 small">
                    <div class="col-5 text-muted">Cocok Dipakai</div>
                    <div class="col-7 fw-medium">{{ $rekomendasiPakai['waktu'] }}</div>

                    <div class="col-5 text-muted">Rekomendasi Tempat</div>
                    <div class="col-7 fw-medium">{{ $rekomendasiPakai['ruang'] }}</div>

                    <div class="col-5 text-muted">Asal Produk</div>
                    <div class="col-7 fw-medium">{{ $aroma->asal_produk ?: '-' }}</div>

                    <div class="col-5 text-muted">Perkiraan Ketahanan</div>
                    <div class="col-7 fw-medium">{{ $aroma->ketahanan ?: 'Tanyakan ke penjual' }}</div>
                </div>

                <p class="small text-muted fst-italic border-top pt-2 mb-0">
                    Ketahanan dapat berbeda tergantung campuran (mix) parfum dan pemakaian di kulit/baju.
                </p>
            </div>

            {{-- Tombol Aksi --}}
            <div class="d-flex flex-column gap-2 pt-1">
                @if ($kosong)
                    <button type="button" class="btn btn-haura w-100 py-3 text-uppercase" disabled>Stok Kosong</button>
                @else
                    <a href="{{ $linkPesan }}" class="btn btn-haura w-100 py-3 text-uppercase">Pesan Aroma Ini</a>
                @endif

                @if ($linkWa)
                    <a href="{{ $linkWa }}" target="_blank" rel="noopener"
                       class="btn btn-wa w-100 py-2 d-inline-flex align-items-center justify-content-center gap-2">
                        <span class="material-symbols-outlined fs-6">chat</span>
                        <span>Tanya Penjual / Request Mix via WhatsApp</span>
                    </a>
                @else
                    <button type="button" class="btn btn-outline-haura w-100 py-2" disabled>
                        WhatsApp toko belum tersedia
                    </button>
                @endif
            </div>

            {{-- Daftar Tunggu Stok (FR-08: muncul jika aroma kosong) --}}
            @if ($kosong)
                <section class="kartu-info p-3 p-md-4 mt-2">
                    <h2 class="h6 fw-semibold mb-1">Ingatkan Saya Saat Stok Tersedia</h2>
                    <p class="small text-muted mb-3">
                        Tinggalkan nama dan nomor WhatsApp Anda. Penjual akan mengabari saat {{ $aroma->nama_aroma }} tersedia kembali.
                    </p>

                    <form action="{{ route('tunggu.store', $aroma) }}" method="POST" class="d-flex flex-column gap-3">
                        @csrf
                        <div>
                            <label for="nama_pembeli" class="form-label small fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" id="nama_pembeli" name="nama_pembeli" maxlength="100" required
                                   value="{{ old('nama_pembeli') }}"
                                   class="form-control @error('nama_pembeli') is-invalid @enderror">
                            @error('nama_pembeli')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div>
                            <label for="no_whatsapp" class="form-label small fw-semibold">Nomor WhatsApp <span class="text-danger">*</span></label>
                            <input type="tel" id="no_whatsapp" name="no_whatsapp" maxlength="20" required
                                   value="{{ old('no_whatsapp') }}" placeholder="081234567890"
                                   class="form-control tabular-nums @error('no_whatsapp') is-invalid @enderror">
                            @error('no_whatsapp')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <button type="submit" class="btn btn-haura py-2">Daftar Tunggu Stok</button>
                    </form>
                </section>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(() => {
    const hargaPerMl = {{ (int) $aroma->harga_per_ml }};
    const tombolList = document.querySelectorAll('.js-est-ml');
    const elMl = document.getElementById('estLabelMl');
    const elHarga = document.getElementById('estHarga');
    if (!tombolList.length || !elMl || !elHarga) return;

    tombolList.forEach((btn) => {
        btn.addEventListener('click', () => {
            const ml = Number(btn.dataset.ml || 30);
            tombolList.forEach((b) => {
                const aktif = b === btn;
                b.classList.toggle('btn-haura', aktif);
                b.classList.toggle('btn-outline-haura', !aktif);
            });
            elMl.textContent = ml + ' ml';
            elHarga.textContent = 'Rp' + (ml * hargaPerMl).toLocaleString('id-ID');
        });
    });
})();
</script>
@endpush
