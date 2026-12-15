@extends('layouts.app')

@section('title', 'Pesan Parfum Refill')

@section('content')
@php
    use App\Support\Format;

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
    $fotoFallback = [
        'images/studio-3.jpg',
        'images/studio-4.jpg',
        'images/studio-1.png',
        'images/studio-2.png',
    ];
    $urlFotoAroma = fn ($a) => $a->foto
        ? asset('storage/' . $a->foto)
        : asset($fotoFallback[$a->id_aroma % count($fotoFallback)]);
@endphp

<div class="container container-hs py-4 py-md-5">
    <div class="hs-page-header mb-4">
        <h1 class="h2 judul-seksi mb-1">Pesan Parfum Refill</h1>
        <p class="text-muted mb-0">
            Pilih satu atau beberapa aroma, tentukan takaran ml dan botol, lalu ambil di toko.
        </p>
    </div>

    @if ($daftarAroma->isEmpty())
        <div class="hs-surface-strip p-5 text-center">
            <p class="text-muted mb-3">Saat ini belum ada aroma dengan stok tersedia untuk dipesan.</p>
            <a href="{{ route('aroma.index') }}" class="btn btn-haura px-4 py-2">Lihat Katalog Aroma</a>
        </div>
    @else
        <form action="{{ route('pesan.store') }}" method="POST" id="formPesan">
            @csrf

            <div class="row g-4 align-items-start">
                {{-- ========== KOLOM KIRI (8 COL): FORM ========== --}}
                <div class="col-12 col-lg-8 d-flex flex-column gap-4">
                    {{-- 1. Pilih Aroma --}}
                    <section class="kartu-info p-3 p-md-4">
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 pb-3 mb-3 border-bottom">
                            <h2 class="h5 judul-seksi mb-0">1. Pilih Aroma</h2>
                            <button type="button" class="btn btn-outline-haura btn-sm px-3" id="tombolTambahItem">
                                + Tambah Aroma
                            </button>
                        </div>

                        <div id="daftarItem" class="d-flex flex-column gap-3">
                            @foreach ($barisAwal as $i => $row)
                                @php($jenisBotol = $row['jenis_botol'] ?? 'bawa_sendiri')
                                <div class="border rounded-3 p-3 baris-item" data-index="{{ $i }}">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <span class="small fw-semibold text-muted text-uppercase nomor-item">Item #{{ $loop->iteration }}</span>
                                        <button type="button" class="btn btn-link btn-sm text-muted text-decoration-none p-0 tombol-hapus-item {{ count($barisAwal) === 1 ? 'd-none' : '' }}">
                                            Hapus
                                        </button>
                                    </div>

                                    <div class="d-flex flex-column flex-sm-row align-items-sm-center gap-3 p-3 mb-3 rounded-3 border pratinjau-aroma d-none" style="background: var(--hs-studio);">
                                        <img src="" alt="" class="rounded-3 flex-shrink-0 border foto-pratinjau-aroma" style="width: 112px; height: 112px; object-fit: cover; background: #fff;">
                                        <div class="min-w-0 flex-grow-1">
                                            <div class="fs-6 fw-semibold nama-pratinjau-aroma"></div>
                                            <div class="d-flex flex-wrap align-items-center gap-2 mt-1">
                                                <span class="hs-price small harga-pratinjau-aroma"></span>
                                                <span class="hs-badge-emerald ketahanan-pratinjau-aroma d-none"></span>
                                            </div>
                                            <p class="text-muted small mb-0 mt-2 deskripsi-pratinjau-aroma d-none"></p>
                                        </div>
                                    </div>

                                    <div class="row g-3">
                                        <div class="col-12 col-sm-8">
                                            <label class="form-label small fw-semibold">Aroma <span class="text-danger">*</span></label>
                                            <select name="item[{{ $i }}][id_aroma]" class="form-select pilih-aroma" required>
                                                <option value="">-- Pilih aroma --</option>
                                                @foreach ($daftarAroma as $aroma)
                                                    <option value="{{ $aroma->id_aroma }}"
                                                            data-nama="{{ $aroma->nama_aroma }}"
                                                            data-harga="{{ $aroma->harga_per_ml }}"
                                                            data-foto="{{ $urlFotoAroma($aroma) }}"
                                                            data-ketahanan="{{ $aroma->ketahanan ?? '' }}"
                                                            data-deskripsi="{{ \Illuminate\Support\Str::limit(strip_tags((string) $aroma->deskripsi), 110) }}"
                                                            @selected((string) ($row['id_aroma'] ?? '') === (string) $aroma->id_aroma)>
                                                        {{ $aroma->nama_aroma }} &mdash; {{ Format::rupiah($aroma->harga_per_ml) }}/ml
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="col-12 col-sm-4">
                                            <label class="form-label small fw-semibold">Jumlah (ml) <span class="text-danger">*</span></label>
                                            <input type="number" name="item[{{ $i }}][jumlah_ml]"
                                                   class="form-control tabular-nums input-ml" min="1" max="1000" required
                                                   value="{{ $row['jumlah_ml'] ?? 30 }}">
                                        </div>

                                        <div class="col-12">
                                            <span class="form-label small fw-semibold d-block">Jenis Botol <span class="text-danger">*</span></span>
                                            <div class="row g-2">
                                                <div class="col-12 col-sm-6">
                                                    <label class="hs-radio-card d-flex align-items-center gap-2 py-2 px-3 w-100">
                                                        <input type="radio" name="item[{{ $i }}][jenis_botol]" value="bawa_sendiri"
                                                               class="form-check-input mt-0 pilih-jenis-botol"
                                                               @checked($jenisBotol === 'bawa_sendiri') required>
                                                        <span class="small">Bawa botol sendiri &mdash; Rp0</span>
                                                    </label>
                                                </div>
                                                @if ($adaBotol)
                                                    <div class="col-12 col-sm-6">
                                                        <label class="hs-radio-card d-flex align-items-center gap-2 py-2 px-3 w-100">
                                                            <input type="radio" name="item[{{ $i }}][jenis_botol]" value="dari_toko"
                                                                   class="form-check-input mt-0 pilih-jenis-botol"
                                                                   @checked($jenisBotol === 'dari_toko')>
                                                            <span class="small">Botol dari toko</span>
                                                        </label>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="col-12 bungkus-botol {{ $jenisBotol === 'dari_toko' ? '' : 'd-none' }}">
                                            <label class="form-label small fw-semibold">Pilih Ukuran Botol Toko <span class="text-danger">*</span></label>
                                            <select name="item[{{ $i }}][id_botol]" class="form-select pilih-botol" {{ $jenisBotol === 'dari_toko' ? 'required' : 'disabled' }}>
                                                <option value="">-- Pilih botol --</option>
                                                @foreach ($daftarBotol as $botol)
                                                    <option value="{{ $botol->id_botol }}"
                                                            data-harga="{{ $botol->harga_botol }}"
                                                            @selected((string) ($row['id_botol'] ?? '') === (string) $botol->id_botol)>
                                                        {{ $botol->nama_botol }} ({{ $botol->ukuran_ml }} ml &mdash; {{ Format::rupiah($botol->harga_botol) }})
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="mt-3 pt-2 border-top d-flex justify-content-between align-items-center small">
                                        <span class="text-muted">Subtotal item</span>
                                        <strong class="hs-price subtotal-item">Rp0</strong>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </section>

                    {{-- 2. Data Pembeli & Catatan --}}
                    <section class="kartu-info p-3 p-md-4">
                        <div class="pb-3 mb-3 border-bottom">
                            <h2 class="h5 judul-seksi mb-0">2. Data Pembeli &amp; Catatan</h2>
                        </div>

                        <div class="row g-3">
                            <div class="col-12 col-sm-6">
                                <label for="nama_pembeli" class="form-label small fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text" id="nama_pembeli" name="nama_pembeli" maxlength="100" required
                                       class="form-control @error('nama_pembeli') is-invalid @enderror"
                                       value="{{ old('nama_pembeli') }}" placeholder="Contoh: Nadia Putri">
                                @error('nama_pembeli')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 col-sm-6">
                                <label for="no_whatsapp" class="form-label small fw-semibold">Nomor WhatsApp <span class="text-danger">*</span></label>
                                <input type="tel" id="no_whatsapp" name="no_whatsapp" maxlength="20" required
                                       class="form-control tabular-nums @error('no_whatsapp') is-invalid @enderror"
                                       value="{{ old('no_whatsapp') }}" placeholder="081234567890">
                                @error('no_whatsapp')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label for="tanggal_ambil" class="form-label small fw-semibold">Perkiraan Tanggal Ambil (opsional)</label>
                                <input type="date" id="tanggal_ambil" name="tanggal_ambil" min="{{ date('Y-m-d') }}"
                                       class="form-control tabular-nums @error('tanggal_ambil') is-invalid @enderror"
                                       value="{{ old('tanggal_ambil') }}">
                                @error('tanggal_ambil')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label for="catatan" class="form-label small fw-semibold">Catatan (opsional)</label>
                                <textarea id="catatan" name="catatan" rows="3" maxlength="1000"
                                          class="form-control @error('catatan') is-invalid @enderror"
                                          placeholder="Mis. permintaan campuran/mix, tingkat kepekatan aroma, atau catatan pengambilan.">{{ old('catatan') }}</textarea>
                                @error('catatan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </section>

                    {{-- 3. Metode Pembayaran --}}
                    <section class="kartu-info p-3 p-md-4">
                        <div class="pb-3 mb-3 border-bottom">
                            <h2 class="h5 judul-seksi mb-0">3. Metode Pembayaran</h2>
                        </div>

                        <div class="row g-3">
                            <div class="col-12 col-md-4">
                                <label class="hs-radio-card d-flex flex-column gap-1 h-100">
                                    <span class="d-flex justify-content-between align-items-center">
                                        <strong class="small">QRIS</strong>
                                        <input type="radio" name="metode_bayar" value="qris" class="form-check-input mt-0"
                                               @checked($metodeAwal === 'qris') required>
                                    </span>
                                    <span class="small text-muted">Batas pembayaran {{ \App\Services\TransaksiService::BATAS_BAYAR_JAM }} jam</span>
                                </label>
                            </div>

                            <div class="col-12 col-md-4">
                                <label class="hs-radio-card d-flex flex-column gap-1 h-100">
                                    <span class="d-flex justify-content-between align-items-center">
                                        <strong class="small">Transfer Bank</strong>
                                        <input type="radio" name="metode_bayar" value="transfer_bank" class="form-check-input mt-0"
                                               @checked($metodeAwal === 'transfer_bank')>
                                    </span>
                                    <span class="small text-muted">Batas pembayaran {{ \App\Services\TransaksiService::BATAS_BAYAR_JAM }} jam</span>
                                </label>
                            </div>

                            <div class="col-12 col-md-4">
                                <label class="hs-radio-card d-flex flex-column gap-1 h-100">
                                    <span class="d-flex justify-content-between align-items-center">
                                        <strong class="small">Tunai di Toko</strong>
                                        <input type="radio" name="metode_bayar" value="tunai" class="form-check-input mt-0"
                                               @checked($metodeAwal === 'tunai')>
                                    </span>
                                    <span class="small text-muted">Langsung diproses</span>
                                </label>
                            </div>
                        </div>
                    </section>
                </div>

                {{-- ========== KOLOM KANAN (4 COL): RINGKASAN STICKY ========== --}}
                <aside class="col-12 col-lg-4">
                    <div class="hs-surface-strip p-4 hs-sticky-side d-flex flex-column gap-3">
                        <div class="d-flex align-items-baseline justify-content-between pb-3 border-bottom">
                            <h2 class="h5 judul-seksi mb-0">Ringkasan Pesanan</h2>
                            <span class="small fw-semibold text-muted tabular-nums" id="ringkasanJumlahItem">1 aroma</span>
                        </div>

                        <div id="ringkasanBaris" class="d-flex flex-column gap-2 small"></div>

                        <div class="border-top pt-3">
                            <div class="d-flex align-items-baseline justify-content-between mb-1">
                                <span class="small fw-semibold">Total Pembayaran</span>
                                <span class="h4 hs-price mb-0" id="ringkasanTotal">Rp0</span>
                            </div>
                            <p class="small text-muted mb-0">Total resmi dihitung ulang di server.</p>
                        </div>

                        <button type="submit" class="btn btn-haura w-100 py-3 text-uppercase">Buat Pesanan</button>
                        <a href="{{ route('aroma.index') }}" class="btn btn-outline-haura w-100 py-2">
                            Kembali ke Katalog
                        </a>
                    </div>
                </aside>
            </div>
        </form>

        <template id="templateBarisItem">
            <div class="border rounded-3 p-3 baris-item" data-index="__INDEX__">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="small fw-semibold text-muted text-uppercase nomor-item">Item</span>
                    <button type="button" class="btn btn-link btn-sm text-muted text-decoration-none p-0 tombol-hapus-item">Hapus</button>
                </div>

                <div class="d-flex flex-column flex-sm-row align-items-sm-center gap-3 p-3 mb-3 rounded-3 border pratinjau-aroma d-none" style="background: var(--hs-studio);">
                    <img src="" alt="" class="rounded-3 flex-shrink-0 border foto-pratinjau-aroma" style="width: 112px; height: 112px; object-fit: cover; background: #fff;">
                    <div class="min-w-0 flex-grow-1">
                        <div class="fs-6 fw-semibold nama-pratinjau-aroma"></div>
                        <div class="d-flex flex-wrap align-items-center gap-2 mt-1">
                            <span class="hs-price small harga-pratinjau-aroma"></span>
                            <span class="hs-badge-emerald ketahanan-pratinjau-aroma d-none"></span>
                        </div>
                        <p class="text-muted small mb-0 mt-2 deskripsi-pratinjau-aroma d-none"></p>
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-12 col-sm-8">
                        <label class="form-label small fw-semibold">Aroma <span class="text-danger">*</span></label>
                        <select name="item[__INDEX__][id_aroma]" class="form-select pilih-aroma" required>
                            <option value="">-- Pilih aroma --</option>
                            @foreach ($daftarAroma as $aroma)
                                <option value="{{ $aroma->id_aroma }}"
                                        data-nama="{{ $aroma->nama_aroma }}"
                                        data-harga="{{ $aroma->harga_per_ml }}"
                                        data-foto="{{ $urlFotoAroma($aroma) }}"
                                        data-ketahanan="{{ $aroma->ketahanan ?? '' }}"
                                        data-deskripsi="{{ \Illuminate\Support\Str::limit(strip_tags((string) $aroma->deskripsi), 110) }}">
                                    {{ $aroma->nama_aroma }} &mdash; {{ Format::rupiah($aroma->harga_per_ml) }}/ml
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-12 col-sm-4">
                        <label class="form-label small fw-semibold">Jumlah (ml) <span class="text-danger">*</span></label>
                        <input type="number" name="item[__INDEX__][jumlah_ml]"
                               class="form-control tabular-nums input-ml" min="1" max="1000" value="30" required>
                    </div>

                    <div class="col-12">
                        <span class="form-label small fw-semibold d-block">Jenis Botol <span class="text-danger">*</span></span>
                        <div class="row g-2">
                            <div class="col-12 col-sm-6">
                                <label class="hs-radio-card d-flex align-items-center gap-2 py-2 px-3 w-100">
                                    <input type="radio" name="item[__INDEX__][jenis_botol]" value="bawa_sendiri"
                                           class="form-check-input mt-0 pilih-jenis-botol" checked required>
                                    <span class="small">Bawa botol sendiri &mdash; Rp0</span>
                                </label>
                            </div>
                            @if ($adaBotol)
                                <div class="col-12 col-sm-6">
                                    <label class="hs-radio-card d-flex align-items-center gap-2 py-2 px-3 w-100">
                                        <input type="radio" name="item[__INDEX__][jenis_botol]" value="dari_toko"
                                               class="form-check-input mt-0 pilih-jenis-botol">
                                        <span class="small">Botol dari toko</span>
                                    </label>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="col-12 bungkus-botol d-none">
                        <label class="form-label small fw-semibold">Pilih Ukuran Botol Toko <span class="text-danger">*</span></label>
                        <select name="item[__INDEX__][id_botol]" class="form-select pilih-botol" disabled>
                            <option value="">-- Pilih botol --</option>
                            @foreach ($daftarBotol as $botol)
                                <option value="{{ $botol->id_botol }}" data-harga="{{ $botol->harga_botol }}">
                                    {{ $botol->nama_botol }} ({{ $botol->ukuran_ml }} ml &mdash; {{ Format::rupiah($botol->harga_botol) }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="mt-3 pt-2 border-top d-flex justify-content-between align-items-center small">
                    <span class="text-muted">Subtotal item</span>
                    <strong class="hs-price subtotal-item">Rp0</strong>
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
    const elBaris = document.getElementById('ringkasanBaris');

    let nextIndex = {{ count($barisAwal) }};

    const formatRupiah = (angka) => 'Rp' + Math.max(0, Math.round(angka)).toLocaleString('id-ID');
    const esc = (s) => String(s || '').replace(/[&<>"']/g, (c) => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));

    const perbaruiSemua = () => {
        const barisList = daftar.querySelectorAll('.baris-item');
        let total = 0;
        let htmlRingkasan = '';

        barisList.forEach((baris, urutan) => {
            baris.querySelector('.nomor-item').textContent = 'Item #' + (urutan + 1);
            const tombolHapus = baris.querySelector('.tombol-hapus-item');
            tombolHapus.classList.toggle('d-none', barisList.length === 1);

            const selectAroma = baris.querySelector('.pilih-aroma');
            const inputMl = baris.querySelector('.input-ml');
            const radioAktif = baris.querySelector('.pilih-jenis-botol:checked');
            const bungkusBotol = baris.querySelector('.bungkus-botol');
            const selectBotol = baris.querySelector('.pilih-botol');

            const pakaiToko = radioAktif && radioAktif.value === 'dari_toko';
            bungkusBotol.classList.toggle('d-none', !pakaiToko);
            selectBotol.disabled = !pakaiToko;
            selectBotol.required = pakaiToko;
            if (!pakaiToko) selectBotol.value = '';

            const optAroma = selectAroma.selectedOptions[0];
            const namaAroma = optAroma?.dataset.nama || 'Aroma belum dipilih';
            const hargaPerMl = Number(optAroma?.dataset.harga || 0);
            const fotoAroma = optAroma?.dataset.foto || '';
            const ketahanan = optAroma?.dataset.ketahanan || '';
            const deskripsi = optAroma?.dataset.deskripsi || '';
            const ml = Math.max(0, parseInt(inputMl.value, 10) || 0);
            const hargaBotol = pakaiToko ? Number(selectBotol.selectedOptions[0]?.dataset.harga || 0) : 0;

            const pratinjau = baris.querySelector('.pratinjau-aroma');
            if (pratinjau) {
                if (fotoAroma) {
                    const img = pratinjau.querySelector('.foto-pratinjau-aroma');
                    img.src = fotoAroma;
                    img.alt = 'Foto ' + namaAroma;
                    pratinjau.querySelector('.nama-pratinjau-aroma').textContent = namaAroma;
                    pratinjau.querySelector('.harga-pratinjau-aroma').textContent = formatRupiah(hargaPerMl) + ' / ml';
                    const elKetahanan = pratinjau.querySelector('.ketahanan-pratinjau-aroma');
                    elKetahanan.textContent = ketahanan;
                    elKetahanan.classList.toggle('d-none', !ketahanan);
                    const elDesk = pratinjau.querySelector('.deskripsi-pratinjau-aroma');
                    elDesk.textContent = deskripsi;
                    elDesk.classList.toggle('d-none', !deskripsi);
                    pratinjau.classList.remove('d-none');
                } else {
                    pratinjau.classList.add('d-none');
                }
            }

            const subtotal = (hargaPerMl * ml) + hargaBotol;
            baris.querySelector('.subtotal-item').textContent = formatRupiah(subtotal);
            total += subtotal;

            const labelBotol = pakaiToko ? 'Botol Toko' : 'Botol Sendiri';
            const thumbHtml = fotoAroma
                ? '<img src="' + esc(fotoAroma) + '" alt="' + esc(namaAroma) + '" class="rounded-2 border flex-shrink-0" style="width:48px;height:48px;object-fit:cover;background:#fff;">'
                : '';
            htmlRingkasan += '<div class="d-flex align-items-center justify-content-between gap-2">'
                + '<div class="d-flex align-items-center gap-2 min-w-0">'
                + thumbHtml
                + '<span class="text-truncate">' + esc(namaAroma) + ' (' + ml + ' ml + ' + labelBotol + ')</span>'
                + '</div>'
                + '<strong class="hs-price flex-shrink-0">' + formatRupiah(subtotal) + '</strong>'
                + '</div>';
        });

        elBaris.innerHTML = htmlRingkasan;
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
        if (daftar.querySelectorAll('.baris-item').length <= 1) return;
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
