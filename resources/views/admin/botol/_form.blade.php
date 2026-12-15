@php($item = $botol ?? null)

<div class="row g-3">
    <div class="col-12">
        <label for="nama_botol" class="form-label fw-semibold">Nama Botol <span class="text-danger">*</span></label>
        <input type="text" id="nama_botol" name="nama_botol" maxlength="100" required
               class="form-control @error('nama_botol') is-invalid @enderror"
               value="{{ old('nama_botol', $item?->nama_botol) }}" placeholder="Contoh: Botol Spray Kaca 30 ml">
        @error('nama_botol')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12 col-sm-6">
        <label for="ukuran_ml" class="form-label fw-semibold">Ukuran (ml) <span class="text-danger">*</span></label>
        <input type="number" id="ukuran_ml" name="ukuran_ml" min="1" max="5000" required
               class="form-control tabular-nums @error('ukuran_ml') is-invalid @enderror"
               value="{{ old('ukuran_ml', $item?->ukuran_ml ?? 30) }}">
        @error('ukuran_ml')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12 col-sm-6">
        <label for="harga_botol" class="form-label fw-semibold">Harga Botol (Rp) <span class="text-danger">*</span></label>
        <input type="number" id="harga_botol" name="harga_botol" min="0" required
               class="form-control tabular-nums @error('harga_botol') is-invalid @enderror"
               value="{{ old('harga_botol', $item?->harga_botol ?? 0) }}">
        @error('harga_botol')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="col-12">
        <label class="form-check">
            <input type="checkbox" name="aktif" value="1" class="form-check-input"
                   @checked(old('aktif', $item?->aktif ?? true))>
            <span class="form-check-label">Aktif (tampil pada pilihan pesanan)</span>
        </label>
    </div>
</div>
