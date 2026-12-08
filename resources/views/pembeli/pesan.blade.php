@extends('layouts.app')

@section('title', 'Pesan Parfum')

@section('content')
@php
    $barisAwal = old('item');
    if (! is_array($barisAwal) || $barisAwal === []) {
        $barisAwal = [[
            'id_aroma'    => $aromaDipilih ?? '',
            'jumlah_ml'   => 30,
            'jenis_botol' => 'bawa_sendiri',
            'id_botol'    => '',
        ]];
    }
    $metodeAwal = old('metode_bayar', 'qris');
    $adaBotol = $daftarBotol->isNotEmpty();
@endphp

<div class="container py-4">
    <div class="mb-4">
        <h1 class="h3 judul-seksi mb-1">Pesan Parfum Refill</h1>
        <p class="text-muted mb-0">
            Pilih satu atau beberapa aroma, tentukan jumlah ml dan botol, lalu ambil pesanan Anda di toko.
        </p>
    </div>

    @if ($daftarAroma->isEmpty())
        <div class="kartu-info p-4 text-center">
            <p class="mb-3">Saat ini belum ada aroma dengan stok tersedia untuk dipesan.</p>
            <a href="{{ route('aroma.index') }}" class="btn btn-haura">Lihat Katalog Aroma</a>
        </div>
    @else
        <form action="{{ route('pesan.store') }}" method="POST" id="formPesan">
            @csrf

            <div class="row g-4">
                {{-- ========== KOLOM KIRI: ITEM & DATA PEMBELI ========== --}}
                <div class="col-12 col-lg-8">
                    <div class="kartu-info p-3 p-md-4 mb-4">
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                            <h2 class="h5 mb-0">1. Pilih Aroma</h2>
                            <button type="button" class="btn btn-sm btn-outline-haura" id="tombolTambahItem">
                                + Tambah Aroma
                            </button>
                        </div>

                        <div id="daftarItem" class="d-flex flex-column gap-3">
                            @foreach ($barisAwal as $i => $row)
                                @php
                                    $jenisBotol = $row['jenis_botol'] ?? 'bawa_sendiri';
                                @endphp
                                <div class="border rounded p-3 bg-light-subtle baris-item" data-index="{{ $i }}">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="fw-semibold small text-muted nomor-item">Aroma #{{ $loop->iteration }}</span>
                                        <button type="button" class="btn btn-sm btn-outline-danger tombol-hapus-item {{ count($barisAwal) === 1 ? 'd-none' : '' }}">
                                            Hapus
                                        </button>
                                    </div>

                                    <div class="row g-3">
                                        <div class="col-12 col-md-7">
                                            <label class="form-label">Aroma <span class="text-danger">*</span></label>
                                            <select name="item[{{ $i }}][id_aroma]" class="form-select pilih-aroma" required>
                                                <option value="">-- Pilih aroma --</option>
                                                @foreach ($daftarAroma as $aroma)
                                                    <option value="{{ $aroma->id_aroma }}"
                                                            data-harga="{{ $aroma->harga_per_ml }}"
                                                            @selected((string) ($row['id_aroma'] ?? '') === (string) $aroma->id_aroma)>
                                                        {{ $aroma->nama_aroma }} ({{ \App\Support\Format::rupiah($aroma->harga_per_ml) }}/ml)
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="col-12 col-md-5">
                                            <label class="form-label">Jumlah (ml) <span class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <input type="number" name="item[{{ $i }}][jumlah_ml]"
                                                       class="form-control input-ml" min="1" max="1000" required
                                                       value="{{ $row['jumlah_ml'] ?? 30 }}">
                                                <span class="input-group-text">ml</span>
                                            </div>
                                        </div>

                                        <div class="col-12 col-md-6">
                                            <label class="form-label">Jenis Botol <span class="text-danger">*</span></label>
                                            <select name="item[{{ $i }}][jenis_botol]" class="form-select pilih-jenis-botol" required>
                                                <option value="bawa_sendiri" @selected($jenisBotol === 'bawa_sendiri')>
                                                    Bawa botol sendiri (Rp0)
                                                </option>
                                                @if ($adaBotol)
                                                    <option value="dari_toko" @selected($jenisBotol === 'dari_toko')>
                                                        Pakai botol dari toko
                                                    </option>
                                                @endif
                                            </select>
                                        </div>

                                        <div class="col-12 col-md-6 bungkus-botol {{ $jenisBotol === 'dari_toko' ? '' : 'd-none' }}">
                                            <label class="form-label">Pilih Botol Toko <span class="text-danger">*</span></label>
                                            <select name="item[{{ $i }}][id_botol]" class="form-select pilih-botol" {{ $jenisBotol === 'dari_toko' ? 'required' : 'disabled' }}>
                                                <option value="">-- Pilih botol --</option>
                                                @foreach ($daftarBotol as $botol)
                                                    <option value="{{ $botol->id_botol }}"
                                                            data-harga="{{ $botol->harga_botol }}"
                                                            @selected((string) ($row['id_botol'] ?? '') === (string) $botol->id_botol)>
                                                        {{ $botol->nama_botol }} ({{ $botol->ukuran_ml }} ml - {{ \App\Support\Format::rupiah($botol->harga_botol) }})
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="mt-3 pt-2 border-top d-flex justify-content-between align-items-center small">
                                        <span class="text-muted">Perkiraan subtotal item</span>
                                        <strong class="subtotal-item">Rp0</strong>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="kartu-info p-3 p-md-4 mb-4">
                        <h2 class="h5 mb-3">2. Data Pembeli & Catatan</h2>

                        <div class="row g-3">
                            <div class="col-12 col-md-6">
                                <label for="nama_pembeli" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text" id="nama_pembeli" name="nama_pembeli" maxlength="100" required
                                       class="form-control @error('nama_pembeli') is-invalid @enderror"
                                       value="{{ old('nama_pembeli') }}" placeholder="Contoh: Rina Putri">
                                @error('nama_pembeli')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 col-md-6">
                                <label for="no_whatsapp" class="form-label">Nomor WhatsApp <span class="text-danger">*</span></label>
                                <input type="tel" id="no_whatsapp" name="no_whatsapp" maxlength="20" required
                                       class="form-control @error('no_whatsapp') is-invalid @enderror"
                                       value="{{ old('no_whatsapp') }}" placeholder="Contoh: 081234567890">
                                <div class="form-text">Dipakai toko bila perlu konfirmasi pesanan Anda.</div>
                                @error('no_whatsapp')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 col-md-6">
                                <label for="tanggal_ambil" class="form-label">Perkiraan Tanggal Ambil (opsional)</label>
                                <input type="date" id="tanggal_ambil" name="tanggal_ambil" min="{{ date('Y-m-d') }}"
                                       class="form-control @error('tanggal_ambil') is-invalid @enderror"
                                       value="{{ old('tanggal_ambil') }}">
                                @error('tanggal_ambil')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label for="catatan" class="form-label">Catatan (opsional)</label>
                                <textarea id="catatan" name="catatan" rows="3" maxlength="1000"
                                          class="form-control @error('catatan') is-invalid @enderror"
                                          placeholder="Contoh: minta campuran (mix) lebih lembut, atau ambil sore hari">{{ old('catatan') }}</textarea>
                                @error('catatan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="kartu-info p-3 p-md-4">
                        <h2 class="h5 mb-3">3. Metode Pembayaran</h2>

                        <div class="d-flex flex-column gap-2">
                            <label class="border rounded p-3 d-flex align-items-start gap-2">
                                <input type="radio" name="metode_bayar" value="qris" class="form-check-input mt-1"
                                       @checked($metodeAwal === 'qris') required>
                                <span>
                                    <strong class="d-block">QRIS</strong>
                                    <span class="small text-muted">Scan QRIS toko dan unggah bukti pembayaran (batas {{ \App\Services\TransaksiService::BATAS_BAYAR_JAM }} jam).</span>
                                </span>
                            </label>

                            <label class="border rounded p-3 d-flex align-items-start gap-2">
                                <input type="radio" name="metode_bayar" value="transfer_bank" class="form-check-input mt-1"
                                       @checked($metodeAwal === 'transfer_bank')>
                                <span>
                                    <strong class="d-block">Transfer Bank</strong>
                                    <span class="small text-muted">Transfer ke rekening toko dan unggah bukti pembayaran (batas {{ \App\Services\TransaksiService::BATAS_BAYAR_JAM }} jam).</span>
                                </span>
                            </label>

                            <label class="border rounded p-3 d-flex align-items-start gap-2">
                                <input type="radio" name="metode_bayar" value="tunai" class="form-check-input mt-1"
                                       @checked($metodeAwal === 'tunai')>
                                <span>
                                    <strong class="d-block">Tunai di Toko</strong>
                                    <span class="small text-muted">Pesanan langsung diproses, bayar tunai saat mengambil di toko.</span>
                                </span>
                            </label>
                        </div>
                    </div>
                </div>

                {{-- ========== KOLOM KANAN: RINGKASAN HARGA ========== --}}
                <div class="col-12 col-lg-4">
                    <div class="kartu-info p-3 p-md-4 sticky-lg-top">
                        <h2 class="h5 mb-3">Ringkasan Pesanan</h2>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Jumlah item</span>
                            <span id="ringkasanJumlahItem">1 aroma</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between align-items-baseline mb-2">
                            <span class="fw-semibold">Perkiraan Total</span>
                            <span class="fs-4 harga-aroma" id="ringkasanTotal">Rp0</span>
                        </div>
                        <p class="small text-muted mb-3">
                            Total resmi dihitung ulang oleh server saat pesanan dikirim.
                        </p>

                        <button type="submit" class="btn btn-haura w-100 btn-lg">Buat Pesanan</button>
                        <a href="{{ route('aroma.index') }}" class="btn btn-outline-haura w-100 mt-2">
                            Kembali ke Katalog
                        </a>
                    </div>
                </div>
            </div>
        </form>

        {{-- Template baris item baru untuk tombol "+ Tambah Aroma" --}}
        <template id="templateBarisItem">
            <div class="border rounded p-3 bg-light-subtle baris-item" data-index="__INDEX__">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="fw-semibold small text-muted nomor-item">Aroma</span>
                    <button type="button" class="btn btn-sm btn-outline-danger tombol-hapus-item">Hapus</button>
                </div>

                <div class="row g-3">
                    <div class="col-12 col-md-7">
                        <label class="form-label">Aroma <span class="text-danger">*</span></label>
                        <select name="item[__INDEX__][id_aroma]" class="form-select pilih-aroma" required>
                            <option value="">-- Pilih aroma --</option>
                            @foreach ($daftarAroma as $aroma)
                                <option value="{{ $aroma->id_aroma }}" data-harga="{{ $aroma->harga_per_ml }}">
                                    {{ $aroma->nama_aroma }} ({{ \App\Support\Format::rupiah($aroma->harga_per_ml) }}/ml)
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-12 col-md-5">
                        <label class="form-label">Jumlah (ml) <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="number" name="item[__INDEX__][jumlah_ml]"
                                   class="form-control input-ml" min="1" max="1000" value="30" required>
                            <span class="input-group-text">ml</span>
                        </div>
                    </div>

                    <div class="col-12 col-md-6">
                        <label class="form-label">Jenis Botol <span class="text-danger">*</span></label>
                        <select name="item[__INDEX__][jenis_botol]" class="form-select pilih-jenis-botol" required>
                            <option value="bawa_sendiri">Bawa botol sendiri (Rp0)</option>
                            @if ($adaBotol)
                                <option value="dari_toko">Pakai botol dari toko</option>
                            @endif
                        </select>
                    </div>

                    <div class="col-12 col-md-6 bungkus-botol d-none">
                        <label class="form-label">Pilih Botol Toko <span class="text-danger">*</span></label>
                        <select name="item[__INDEX__][id_botol]" class="form-select pilih-botol" disabled>
                            <option value="">-- Pilih botol --</option>
                            @foreach ($daftarBotol as $botol)
                                <option value="{{ $botol->id_botol }}" data-harga="{{ $botol->harga_botol }}">
                                    {{ $botol->nama_botol }} ({{ $botol->ukuran_ml }} ml - {{ \App\Support\Format::rupiah($botol->harga_botol) }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="mt-3 pt-2 border-top d-flex justify-content-between align-items-center small">
                    <span class="text-muted">Perkiraan subtotal item</span>
                    <strong class="subtotal-item">Rp0</strong>
                </div>
            </div>
        </template>
    @endif
</div>
@endsection

@push('scripts')
@if ($daftarAroma->isNotEmpty())
<script>
(() => {
    const daftar = document.getElementById('daftarItem');
    const template = document.getElementById('templateBarisItem');
    const tombolTambah = document.getElementById('tombolTambahItem');
    const elTotal = document.getElementById('ringkasanTotal');
    const elJumlah = document.getElementById('ringkasanJumlahItem');

    let nextIndex = {{ count($barisAwal) }};

    const formatRupiah = (angka) => 'Rp' + Math.max(0, Math.round(angka)).toLocaleString('id-ID');

    const perbaruiSemua = () => {
        const barisList = daftar.querySelectorAll('.baris-item');
        let total = 0;

        barisList.forEach((baris, urutan) => {
            baris.querySelector('.nomor-item').textContent = 'Aroma #' + (urutan + 1);
            const tombolHapus = baris.querySelector('.tombol-hapus-item');
            tombolHapus.classList.toggle('d-none', barisList.length === 1);

            const selectAroma = baris.querySelector('.pilih-aroma');
            const inputMl = baris.querySelector('.input-ml');
            const selectJenis = baris.querySelector('.pilih-jenis-botol');
            const bungkusBotol = baris.querySelector('.bungkus-botol');
            const selectBotol = baris.querySelector('.pilih-botol');

            const pakaiToko = selectJenis.value === 'dari_toko';
            bungkusBotol.classList.toggle('d-none', !pakaiToko);
            selectBotol.disabled = !pakaiToko;
            selectBotol.required = pakaiToko;
            if (!pakaiToko) {
                selectBotol.value = '';
            }

            const hargaPerMl = Number(selectAroma.selectedOptions[0]?.dataset.harga || 0);
            const ml = Math.max(0, parseInt(inputMl.value, 10) || 0);
            const hargaBotol = pakaiToko ? Number(selectBotol.selectedOptions[0]?.dataset.harga || 0) : 0;

            const subtotal = (hargaPerMl * ml) + hargaBotol;
            baris.querySelector('.subtotal-item').textContent = formatRupiah(subtotal);
            total += subtotal;
        });

        elTotal.textContent = formatRupiah(total);
        elJumlah.textContent = barisList.length + ' aroma';
    };

    tombolTambah.addEventListener('click', () => {
        const html = template.innerHTML.replaceAll('__INDEX__', String(nextIndex++));
        daftar.insertAdjacentHTML('beforeend', html);
        perbaruiSemua();
    });

    daftar.addEventListener('click', (e) => {
        const tombol = e.target.closest('.tombol-hapus-item');
        if (!tombol) return;
        const barisList = daftar.querySelectorAll('.baris-item');
        if (barisList.length <= 1) return;
        tombol.closest('.baris-item').remove();
        perbaruiSemua();
    });

    daftar.addEventListener('change', perbaruiSemua);
    daftar.addEventListener('input', perbaruiSemua);

    perbaruiSemua();
})();
</script>
@endif
@endpush
