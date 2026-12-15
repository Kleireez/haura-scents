<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Struk {{ $transaksi->struk->nomor_struk }} | {{ config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/haura.css') }}" rel="stylesheet">
    <style>
        @media print {
            .no-print { display: none !important; }
            body { background: #fff !important; }
            .struk-box { border: 0 !important; box-shadow: none !important; }
        }
    </style>
</head>
<body class="py-4 px-3">
@php
    use App\Support\Format;
    use App\Support\StatusTransaksi;

    $nilai = fn ($v) => (filled($v) && ! str_starts_with(trim((string) $v), '[')) ? trim((string) $v) : null;
    $namaToko = $nilai($toko?->nama_toko) ?? config('app.name');
    $alamat = $nilai($toko?->alamat);
    $noWa = $nilai($toko?->no_whatsapp);
@endphp

<div class="mx-auto" style="max-width: 440px;">
    <div class="d-flex justify-content-between gap-2 mb-3 no-print">
        <a href="{{ route('admin.pesanan.show', $transaksi) }}" class="btn btn-sm btn-outline-haura">&larr; Kembali</a>
        <button type="button" onclick="window.print()" class="btn btn-sm btn-haura">Cetak Struk</button>
    </div>

    <div class="kartu-info struk-box p-4 bg-white">
        <div class="text-center pb-3 mb-3 border-bottom">
            <div class="fw-bold fs-5">{{ strtoupper($namaToko) }}</div>
            @if ($alamat)<div class="small text-muted">{{ $alamat }}</div>@endif
            @if ($noWa)<div class="small text-muted">WA: {{ $noWa }}</div>@endif
        </div>

        <div class="small mb-3 pb-3 border-bottom d-flex flex-column gap-1">
            <div class="d-flex justify-content-between">
                <span class="text-muted">No. Struk</span>
                <strong class="tabular-nums">{{ $transaksi->struk->nomor_struk }}</strong>
            </div>
            <div class="d-flex justify-content-between">
                <span class="text-muted">Kode Transaksi</span>
                <span class="tabular-nums">{{ $transaksi->kode_transaksi }}</span>
            </div>
            <div class="d-flex justify-content-between">
                <span class="text-muted">Tanggal Terbit</span>
                <span class="tabular-nums">{{ $transaksi->struk->tanggal_terbit?->format('d/m/Y H:i') }}</span>
            </div>
            <div class="d-flex justify-content-between">
                <span class="text-muted">Pembeli</span>
                <span>{{ $transaksi->nama_pembeli ?: 'Pembeli Toko' }}</span>
            </div>
            <div class="d-flex justify-content-between">
                <span class="text-muted">Sumber</span>
                <span>{{ strtoupper($transaksi->sumber) }}</span>
            </div>
        </div>

        <div class="small mb-3 pb-3 border-bottom d-flex flex-column gap-2">
            @foreach ($transaksi->detail as $detail)
                <div>
                    <div class="d-flex justify-content-between">
                        <strong>{{ $detail->aroma->nama_aroma ?? 'Aroma' }}</strong>
                        <strong class="tabular-nums">{{ Format::rupiah($detail->subtotal) }}</strong>
                    </div>
                    <div class="text-muted tabular-nums">
                        {{ $detail->jumlah_ml }} ml &times; {{ Format::rupiah($detail->harga_per_ml) }}
                        @if ($detail->jenis_botol === 'dari_toko')
                            + {{ $detail->botol->nama_botol ?? 'Botol toko' }} ({{ Format::rupiah($detail->harga_botol) }})
                        @else
                            (botol sendiri)
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        <div class="d-flex justify-content-between align-items-baseline mb-2">
            <span class="fw-semibold">Total</span>
            <span class="fs-4 fw-bold tabular-nums">{{ Format::rupiah($transaksi->total_harga) }}</span>
        </div>

        @if ($pembayaran)
            <div class="small text-muted d-flex justify-content-between">
                <span>Pembayaran ({{ StatusTransaksi::labelMetode($pembayaran->metode) }})</span>
                <span>{{ StatusTransaksi::labelBayar($pembayaran->status_bayar) }}</span>
            </div>
        @endif

        <div class="text-center small text-muted mt-4 pt-3 border-top">
            Terima kasih telah berbelanja di {{ $namaToko }}.
        </div>
    </div>
</div>
</body>
</html>
