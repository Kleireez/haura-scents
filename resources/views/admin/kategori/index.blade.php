@extends('layouts.admin')

@section('title', 'Kategori Aroma')
@section('judul_halaman', 'Kategori Aroma')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h1 class="h5 fw-semibold mb-0">Daftar Kategori</h1>
    <a href="{{ route('admin.kategori.create') }}" class="btn btn-haura rounded-pill px-3">+ Tambah Kategori</a>
</div>

<div class="admin-card overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th style="width:64px">No</th>
                    <th>Nama Kategori</th>
                    <th style="width:140px">Jumlah Aroma</th>
                    <th style="width:180px">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($daftarKategori as $kategori)
                    <tr>
                        <td class="text-muted tabular-nums">{{ $loop->iteration }}</td>
                        <td class="fw-semibold">{{ $kategori->nama_kategori }}</td>
                        <td>
                            <span class="badge rounded-pill text-bg-light border tabular-nums">{{ $kategori->aroma_count }} aroma</span>
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('admin.kategori.edit', $kategori) }}" class="btn btn-sm btn-outline-haura">Ubah</a>
                                <form action="{{ route('admin.kategori.destroy', $kategori) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Hapus kategori ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted py-4">Belum ada kategori.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
