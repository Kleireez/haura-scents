@extends('layouts.admin')

@section('title', 'Info Toko')
@section('judul_halaman', 'Kelola Info Toko & Pembayaran')

@section('content')
<div class="kartu-info p-4" style="max-width: 860px;">
    <form action="{{ route('admin.toko.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <h2 class="h6 fw-semibold mb-3">Profil Toko</h2>
        <div class="row g-3 mb-4">
            <div class="col-12 col-md-6">
                <label for="nama_toko" class="form-label small fw-semibold">Nama Toko <span class="text-danger">*</span></label>
                <input type="text" id="nama_toko" name="nama_toko" maxlength="100" required
                       class="form-control @error('nama_toko') is-invalid @enderror"
                       value="{{ old('nama_toko', $infoToko->nama_toko) }}">
                @error('nama_toko')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="col-12 col-md-6">
                <label for="no_whatsapp" class="form-label small fw-semibold">Nomor WhatsApp</label>
                <input type="text" id="no_whatsapp" name="no_whatsapp" maxlength="20"
                       class="form-control tabular-nums" placeholder="Contoh: 081234567890"
                       value="{{ old('no_whatsapp', $infoToko->no_whatsapp) }}">
            </div>

            <div class="col-12 col-md-6">
                <label for="jam_buka" class="form-label small fw-semibold">Jam Buka</label>
                <input type="text" id="jam_buka" name="jam_buka" maxlength="100"
                       class="form-control" placeholder="Contoh: Setiap hari, 09.00 - 21.00 WIB"
                       value="{{ old('jam_buka', $infoToko->jam_buka) }}">
            </div>

            <div class="col-12">
                <label for="alamat" class="form-label small fw-semibold">Alamat Lengkap (juga dipakai titik peta)</label>
                <textarea id="alamat" name="alamat" rows="2" maxlength="1000"
                          class="form-control">{{ old('alamat', $infoToko->alamat) }}</textarea>
            </div>

            <div class="col-12">
                <label for="deskripsi" class="form-label small fw-semibold">Deskripsi Singkat Toko</label>
                <textarea id="deskripsi" name="deskripsi" rows="3" maxlength="2000"
                          class="form-control">{{ old('deskripsi', $infoToko->deskripsi) }}</textarea>
            </div>
        </div>

        <h2 class="h6 fw-semibold mb-3 pt-3 border-top">Tujuan Pembayaran (Transfer Bank &amp; QRIS)</h2>
        <div class="row g-3">
            <div class="col-12 col-md-4">
                <label for="nama_bank" class="form-label small fw-semibold">Nama Bank</label>
                <input type="text" id="nama_bank" name="nama_bank" maxlength="30"
                       class="form-control" placeholder="Contoh: BCA / BRI / Mandiri"
                       value="{{ old('nama_bank', $infoToko->nama_bank) }}">
            </div>

            <div class="col-12 col-md-4">
                <label for="no_rekening" class="form-label small fw-semibold">Nomor Rekening</label>
                <input type="text" id="no_rekening" name="no_rekening" maxlength="30"
                       class="form-control tabular-nums"
                       value="{{ old('no_rekening', $infoToko->no_rekening) }}">
            </div>

            <div class="col-12 col-md-4">
                <label for="atas_nama" class="form-label small fw-semibold">Atas Nama</label>
                <input type="text" id="atas_nama" name="atas_nama" maxlength="100"
                       class="form-control"
                       value="{{ old('atas_nama', $infoToko->atas_nama) }}">
            </div>

            <div class="col-12">
                <label for="gambar_qris" class="form-label small fw-semibold">Gambar QRIS Toko (JPG/PNG maks 2 MB)</label>
                <input type="file" id="gambar_qris" name="gambar_qris" accept=".jpg,.jpeg,.png"
                       class="form-control @error('gambar_qris') is-invalid @enderror">
                @error('gambar_qris')<div class="invalid-feedback">{{ $message }}</div>@enderror

                @if ($infoToko->gambar_qris)
                    <div class="d-flex align-items-center gap-3 mt-3">
                        <img src="{{ asset('storage/' . $infoToko->gambar_qris) }}" alt="QRIS Toko"
                             class="img-thumbnail" style="max-width: 140px;">
                        <label class="form-check-label small">
                            <input type="checkbox" name="hapus_qris" value="1" class="form-check-input me-1">
                            Hapus gambar QRIS saat ini
                        </label>
                    </div>
                @endif
            </div>
        </div>

        <div class="mt-4">
            <button type="submit" class="btn btn-haura px-4">Simpan Info Toko</button>
        </div>
    </form>
</div>
@endsection
