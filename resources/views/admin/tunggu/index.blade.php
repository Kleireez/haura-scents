@extends('layouts.admin')

@section('title', 'Daftar Tunggu Stok')
@section('judul_halaman', 'Daftar Tunggu Stok')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h1 class="h5 mb-0">Pembeli Menunggu Aroma Kosong</h1>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.tunggu.index') }}" class="btn btn-sm {{ $status === '' ? 'btn-haura' : 'btn-outline-haura' }}">Semua</a>
        <a href="{{ route('admin.tunggu.index', ['status' => 'menunggu']) }}" class="btn btn-sm {{ $status === 'menunggu' ? 'btn-haura' : 'btn-outline-haura' }}">Menunggu</a>
        <a href="{{ route('admin.tunggu.index', ['status' => 'sudah_dikabari']) }}" class="btn btn-sm {{ $status === 'sudah_dikabari' ? 'btn-haura' : 'btn-outline-haura' }}">Sudah Dikabari</a>
    </div>
</div>

<div class="kartu-info p-0 overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Aroma</th>
                    <th>Pembeli</th>
                    <th>WhatsApp</th>
                    <th>Tanggal Daftar</th>
                    <th>Status</th>
                    <th style="width:260px">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($daftarTunggu as $item)
                    @php
                        $digit = preg_replace('/\D+/', '', (string) $item->no_whatsapp);
                        if (str_starts_with($digit, '0')) {
                            $digit = '62' . substr($digit, 1);
                        } elseif (str_starts_with($digit, '8')) {
                            $digit = '62' . $digit;
                        }
                        $namaAroma = $item->aroma->nama_aroma ?? 'aroma pilihan Anda';
                        $teksWa = 'Halo ' . $item->nama_pembeli . ', kabar baik! Stok parfum ' . $namaAroma . ' di Haura Scents sudah tersedia kembali.';
                        $linkWa = strlen($digit) >= 8 ? 'https://wa.me/' . $digit . '?text=' . rawurlencode($teksWa) : null;
                    @endphp
                    <tr>
                        <td>
                            <div class="fw-semibold">{{ $item->aroma->nama_aroma ?? '-' }}</div>
                            @if ($item->aroma)
                                <span class="badge {{ $item->aroma->status_stok === 'tersedia' ? 'text-bg-success' : 'text-bg-secondary' }}">
                                    Stok: {{ $item->aroma->status_stok }}
                                </span>
                            @endif
                        </td>
                        <td>{{ $item->nama_pembeli }}</td>
                        <td class="tabular-nums">{{ $item->no_whatsapp }}</td>
                        <td class="small text-muted tabular-nums">{{ $item->tanggal_daftar?->format('d/m/Y H:i') }}</td>
                        <td>
                            @if ($item->status === 'sudah_dikabari')
                                <span class="badge text-bg-success">Sudah dikabari</span>
                            @else
                                <span class="badge text-bg-warning">Menunggu</span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex flex-wrap gap-1">
                                @if ($linkWa)
                                    <a href="{{ $linkWa }}" target="_blank" rel="noopener" class="btn btn-sm btn-wa">
                                        Kabari WA
                                    </a>
                                @endif
                                @if ($item->status !== 'sudah_dikabari')
                                    <form action="{{ route('admin.tunggu.kabari', $item) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-haura">Tandai Sudah Dikabari</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">Belum ada data daftar tunggu stok.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $daftarTunggu->links('pagination::bootstrap-5') }}
</div>
@endsection
