@php($item = $aroma ?? null)

<div class="row g-3">
    <div class="col-12 col-md-6">
        <label for="nama_aroma" class="form-label fw-semibold">Nama Aroma <span class="text-danger">*</span></label>
        <input type="text" id="nama_aroma" name="nama_aroma" maxlength="100" required
               class="form-control @error('nama_aroma') is-invalid @enderror"
               value="{{ old('nama_aroma', $item?->nama_aroma) }}">
        @error('nama_aroma')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12 col-md-6">
        <label for="id_kategori" class="form-label fw-semibold">Kategori <span class="text-danger">*</span></label>
        <select id="id_kategori" name="id_kategori" required
                class="form-select @error('id_kategori') is-invalid @enderror">
            <option value="">-- Pilih kategori --</option>
            @foreach ($daftarKategori as $k)
                <option value="{{ $k->id_kategori }}"
                    @selected((string) old('id_kategori', $item?->id_kategori) === (string) $k->id_kategori)>
                    {{ $k->nama_kategori }}
                </option>
            @endforeach
        </select>
        @error('id_kategori')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12 col-md-4">
        <label for="harga_per_ml" class="form-label fw-semibold">Harga per ml (Rp) <span class="text-danger">*</span></label>
        <input type="number" id="harga_per_ml" name="harga_per_ml" min="1" required
               class="form-control tabular-nums @error('harga_per_ml') is-invalid @enderror"
               value="{{ old('harga_per_ml', $item?->harga_per_ml ?? 3000) }}">
        @error('harga_per_ml')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12 col-md-4">
        <label for="status_stok" class="form-label fw-semibold">Status Stok <span class="text-danger">*</span></label>
        <select id="status_stok" name="status_stok" required class="form-select">
            <option value="tersedia" @selected(old('status_stok', $item?->status_stok ?? 'tersedia') === 'tersedia')>Tersedia</option>
            <option value="kosong" @selected(old('status_stok', $item?->status_stok) === 'kosong')>Kosong</option>
        </select>
    </div>

    <div class="col-12 col-md-4">
        <label for="ketahanan" class="form-label fw-semibold">Keterangan Ketahanan</label>
        <input type="text" id="ketahanan" name="ketahanan" maxlength="100"
               class="form-control" placeholder="Mis. 6-8 jam (tergantung campuran)"
               value="{{ old('ketahanan', $item?->ketahanan) }}">
    </div>

    <div class="col-12 col-md-6">
        <label for="asal_produk" class="form-label fw-semibold">Asal Produk</label>
        <input type="text" id="asal_produk" name="asal_produk" maxlength="100"
               class="form-control" placeholder="Mis. Diimpor dari Bandung"
               value="{{ old('asal_produk', $item?->asal_produk ?? 'Diimpor dari Bandung') }}">
    </div>

    <div class="col-12 col-md-6">
        <label for="foto" class="form-label fw-semibold">Foto Aroma (JPG/PNG maks 2 MB)</label>
        <input type="file" id="foto" name="foto" accept=".jpg,.jpeg,.png"
               class="form-control @error('foto') is-invalid @enderror">
        @error('foto')<div class="invalid-feedback">{{ $message }}</div>@enderror
        @if ($item?->foto)
            <div class="d-flex align-items-center gap-3 mt-2">
                <img src="{{ asset('storage/' . $item->foto) }}" alt="{{ $item->nama_aroma }}"
                     class="rounded border object-fit-cover" style="width:56px;height:56px;">
                <label class="form-check-label small">
                    <input type="checkbox" name="hapus_foto" value="1" class="form-check-input me-1">
                    Hapus foto saat ini
                </label>
            </div>
        @endif
    </div>

    <div class="col-12">
        <label for="deskripsi" class="form-label fw-semibold">Deskripsi (Notes &amp; Kesan Aroma)</label>
        <textarea id="deskripsi" name="deskripsi" rows="3" maxlength="2000"
                  class="form-control">{{ old('deskripsi', $item?->deskripsi) }}</textarea>
    </div>

    <div class="col-12 d-flex flex-wrap gap-4">
        <label class="form-check">
            <input type="checkbox" name="populer" value="1" class="form-check-input"
                   @checked(old('populer', $item?->populer ?? false))>
            <span class="form-check-label">Tandai sebagai aroma Populer</span>
        </label>

        <label class="form-check">
            <input type="checkbox" name="aktif" value="1" class="form-check-input"
                   @checked(old('aktif', $item?->aktif ?? true))>
            <span class="form-check-label">Tampilkan di katalog pembeli (Aktif)</span>
        </label>
    </div>
</div>
