@extends('layouts.admin')

@section('title', 'Kelola Botol')
@section('judul_halaman', 'Kelola Botol')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h5 mb-0">Daftar Botol Toko</h1>
    <a href="{{ route('admin.botol.create') }}" class="btn btn-haura">+ Tambah Botol</a>
</div>

<div class="kartu-info p-0 overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Nama Botol</th>
                    <th>Ukuran</th>
                    <th>Harga Botol</th>
                    <th>Status</th>
                    <th style="width:230px">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($daftarBotol as $botol)
                    <tr class="{{ $botol->aktif ? '' : 'table-secondary' }}">
                        <td class="fw-semibold">{{ $botol->nama_botol }}</td>
                        <td class="tabular-nums">{{ $botol->ukuran_ml }} ml</td>
                        <td class="tabular-nums">{{ \App\Support\Format::rupiah($botol->harga_botol) }}</td>
                        <td>
                            @if ($botol->aktif)
                                <span class="badge text-bg-success">Aktif</span>
                            @else
                                <span class="badge text-bg-dark">Disembunyikan</span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex flex-wrap gap-1">
                                <a href="{{ route('admin.botol.edit', $botol) }}" class="btn btn-sm btn-outline-haura">Ubah</a>
                                <form action="{{ route('admin.botol.aktif', $botol) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm btn-outline-secondary">
                                        {{ $botol->aktif ? 'Sembunyikan' : 'Aktifkan' }}
                                    </button>
                                </form>
                                <form action="{{ route('admin.botol.destroy', $botol) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Hapus botol ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">Belum ada data botol.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
