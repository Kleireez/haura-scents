@php
    use App\Support\Format;

    $kosong = $a->status_stok === 'kosong';
    $namaKat = $a->kategori->nama_kategori ?? 'Refill';
    $slugKat = mb_strtolower($namaKat);
    $kelasChip = match ($slugKat) {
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
    $gambar = $a->foto
        ? asset('storage/' . $a->foto)
        : asset($fotoFallback[($indexFoto ?? $a->id_aroma) % count($fotoFallback)]);

    $ketahananRingkas = 'Refill';
    if ($a->ketahanan) {
        if (preg_match('/\d+\s*[-–]\s*\d+\s*jam/i', $a->ketahanan, $m)) {
            $ketahananRingkas = ucfirst(strtolower(trim($m[0])));
        } else {
            $ketahananRingkas = \Illuminate\Support\Str::limit($a->ketahanan, 14, '');
        }
    }
@endphp

<article class="hs-product-card {{ $kosong ? 'opacity-75' : '' }}">
    <div class="d-flex flex-column gap-2">
        <a href="{{ route('aroma.show', $a) }}" class="hs-studio-tile">
            <img src="{{ $gambar }}" alt="Foto aroma {{ $a->nama_aroma }}" loading="lazy">
            @if ($a->populer)
                <span class="hs-badge-populer">Populer</span>
            @endif
        </a>

        <div class="d-flex align-items-center justify-content-between gap-1 mt-1">
            <span class="hs-cat-label">{{ $namaKat }}</span>
            @if ($kosong)
                <span class="hs-stock-empty">Stok Kosong</span>
            @else
                <span class="hs-stock-ready">Tersedia</span>
            @endif
        </div>

        <h2 class="hs-product-title mb-0">
            <a href="{{ route('aroma.show', $a) }}" class="text-decoration-none text-dark">{{ $a->nama_aroma }}</a>
        </h2>

        <div class="d-flex flex-wrap align-items-center justify-content-between gap-1">
            <span class="hs-price">{{ Format::rupiah($a->harga_per_ml) }} / ml</span>
            <span class="hs-badge-emerald">{{ $ketahananRingkas }}</span>
        </div>

        <div class="d-flex flex-wrap align-items-center gap-1">
            <span class="hs-chip-ml">{{ $ukuranMin ?? 15 }}&ndash;{{ $ukuranMaks ?? 100 }} ML</span>
            <span class="hs-chip-cat {{ $kelasChip }}">{{ $namaKat }}</span>
        </div>
    </div>

    <div class="pt-3 mt-1">
        @if ($kosong)
            <a href="{{ route('aroma.show', $a) }}" class="btn btn-outline-haura w-100 py-2 text-uppercase">
                Daftar Tunggu
            </a>
        @else
            <a href="{{ route('pesan.create', ['aroma' => $a->id_aroma]) }}" class="btn btn-haura w-100 py-2 text-uppercase">
                Pesan Refill
            </a>
        @endif
    </div>
</article>
