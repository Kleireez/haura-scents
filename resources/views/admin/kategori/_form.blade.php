<div class="mb-3">
    <label for="nama_kategori" class="form-label small fw-semibold">Nama Kategori <span class="text-danger">*</span></label>
    <input type="text" id="nama_kategori" name="nama_kategori" required maxlength="50"
           class="form-control @error('nama_kategori') is-invalid @enderror"
           value="{{ old('nama_kategori', $kategori->nama_kategori ?? '') }}">
    @error('nama_kategori')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
<div class="d-flex gap-2">
    <button type="submit" class="btn btn-haura rounded-pill px-4">Simpan</button>
    <a href="{{ route('admin.kategori.index') }}" class="btn btn-outline-haura rounded-pill px-3">Batal</a>
</div>
