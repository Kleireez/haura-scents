@extends('layouts.admin')

@section('title', 'Catat Penjualan di Toko')
@section('judul_halaman', 'Catat Penjualan di Toko')

@section('content')
@php
    use App\Support\Format;

    $barisAwal = old('item');
    if (! is_array($barisAwal) || $barisAwal === []) {
        $barisAwal = [[
            'id_aroma'    => '',
            'jumlah_ml'   => 30,
            'jenis_botol' => 'bawa_sendiri',
            'id_botol'    => '',
        ]];
    }
    $metodeAwal = old('metode_bayar', 'tunai');
    $adaBotol = $daftarBotol->isNotEmpty();
@endphp

@if ($daftarAroma->isEmpty())
    <div class="alert alert-warning">
        Belum ada aroma dengan stok tersedia. Tambahkan atau aktifkan aroma terlebih dahulu di menu Aroma.
    </div>
@else
    <form action="{{ route('admin.penjualan.store') }}" method="POST">
        @csrf
        <div class="row g-4 align-items-start">
            <div class="col-12 col-lg-8 d-flex flex-column gap-4">
                <section class="kartu-info p-4">
                    <div class="d-flex justify-content-between align-items-center pb-3 mb-3 border-bottom">
                        <h2 class="h6 fw-semibold mb-0">Item Penjualan</h2>
                        <button type="button" id="kasirTambahItem" class="btn btn-sm btn-outline-haura">+ Tambah Item</button>
                    </div>

                    <div id="kasirDaftarItem" class="d-flex flex-column gap-3">
                        @foreach ($barisAwal as $i => $row)
                            @php
                                $jenisBotol = $row['jenis_botol'] ?? 'bawa_sendiri';
                            @endphp
                            <div class="border rounded-3 p-3 kasir-baris">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="small fw-semibold text-muted kasir-no">Item #{{ $loop->iteration }}</span>
                                    <button type="button" class="btn btn-link btn-sm text-danger p-0 kasir-hapus {{ count($barisAwal) === 1 ? 'd-none' : '' }}">Hapus</button>
                                </div>

                                <div class="row g-3">
                                    <div class="col-12 col-md-6">
                                        <label class="form-label small fw-semibold">Aroma <span class="text-danger">*</span></label>
                                        <select name="item[{{ $i }}][id_aroma]" class="form-select kasir-aroma" required>
                                            <option value="">-- Pilih aroma --</option>
                                            @foreach ($daftarAroma as $a)
                                                <option value="{{ $a->id_aroma }}" data-harga="{{ $a->harga_per_ml }}"
                                                    @selected((string) ($row['id_aroma'] ?? '') === (string) $a->id_aroma)>
                                                    {{ $a->nama_aroma }} ({{ Format::rupiah($a->harga_per_ml) }}/ml)
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="col-6 col-md-3">
                                        <label class="form-label small fw-semibold">Jumlah (ml) <span class="text-danger">*</span></label>
                                        <input type="number" name="item[{{ $i }}][jumlah_ml]" min="1" max="1000" required
                                               class="form-control tabular-nums kasir-ml" value="{{ $row['jumlah_ml'] ?? 30 }}">
                                    </div>

                                    <div class="col-6 col-md-3">
                                        <label class="form-label small fw-semibold">Jenis Botol</label>
                                        <select name="item[{{ $i }}][jenis_botol]" class="form-select kasir-jenis">
                                            <option value="bawa_sendiri" @selected($jenisBotol === 'bawa_sendiri')>Bawa sendiri</option>
                                            @if ($adaBotol)
                                                <option value="dari_toko" @selected($jenisBotol === 'dari_toko')>Botol toko</option>
                                            @endif
                                        </select>
                                    </div>

                                    <div class="col-12 kasir-bungkus-botol {{ $jenisBotol === 'dari_toko' ? '' : 'd-none' }}">
                                        <label class="form-label small fw-semibold">Pilih Botol Toko <span class="text-danger">*</span></label>
                                        <select name="item[{{ $i }}][id_botol]" class="form-select kasir-botol" {{ $jenisBotol === 'dari_toko' ? 'required' : 'disabled' }}>
                                            <option value="">-- Pilih botol --</option>
                                            @foreach ($daftarBotol as $b)
                                                <option value="{{ $b->id_botol }}" data-harga="{{ $b->harga_botol }}"
                                                    @selected((string) ($row['id_botol'] ?? '') === (string) $b->id_botol)>
                                                    {{ $b->nama_botol }} ({{ $b->ukuran_ml }} ml - {{ Format::rupiah($b->harga_botol) }})
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="mt-2 pt-2 border-top d-flex justify-content-between small">
                                    <span class="text-muted">Subtotal</span>
                                    <strong class="tabular-nums kasir-sub">Rp0</strong>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </section>

                <section class="kartu-info p-4">
                    <h2 class="h6 fw-semibold mb-3">Data Pembeli (Opsional) &amp; Catatan</h2>
                    <div class="row g-3">
                        <div class="col-12 col-sm-6">
                            <label for="nama_pembeli" class="form-label small fw-semibold">Nama Pembeli</label>
                            <input type="text" id="nama_pembeli" name="nama_pembeli" maxlength="100"
                                   value="{{ old('nama_pembeli') }}" class="form-control" placeholder="Boleh dikosongkan">
                        </div>
                        <div class="col-12 col-sm-6">
                            <label for="no_whatsapp" class="form-label small fw-semibold">No. WhatsApp</label>
                            <input type="tel" id="no_whatsapp" name="no_whatsapp" maxlength="20"
                                   value="{{ old('no_whatsapp') }}" class="form-control tabular-nums" placeholder="Boleh dikosongkan">
                        </div>
                        <div class="col-12">
                            <label for="catatan" class="form-label small fw-semibold">Catatan (mis. mix)</label>
                            <input type="text" id="catatan" name="catatan" maxlength="1000"
                                   value="{{ old('catatan') }}" class="form-control">
                        </div>
                    </div>
                </section>
            </div>

            <aside class="col-12 col-lg-4">
                <div class="kartu-info p-4 d-flex flex-column gap-3">
                    <h2 class="h6 fw-semibold mb-0 pb-2 border-bottom">Pembayaran &amp; Ringkasan</h2>

                    <div class="d-flex flex-column gap-2">
                        @foreach (['tunai' => 'Tunai di Toko', 'qris' => 'QRIS', 'transfer_bank' => 'Transfer Bank'] as $val => $lbl)
                            <label class="hs-radio-card d-flex align-items-center gap-2 py-2 px-3">
                                <input type="radio" name="metode_bayar" value="{{ $val }}" class="form-check-input mt-0"
                                       @checked($metodeAwal === $val) required>
                                <span class="small fw-semibold">{{ $lbl }}</span>
                            </label>
                        @endforeach
                    </div>

                    <div class="border-top pt-3 d-flex justify-content-between align-items-baseline">
                        <span class="fw-semibold">Perkiraan Total</span>
                        <span class="h4 fw-bold tabular-nums mb-0" id="kasirTotal">Rp0</span>
                    </div>

                    <p class="small text-muted mb-0">
                        Penjualan di toko langsung berstatus <strong>Selesai</strong> dan menerbitkan struk.
                    </p>

                    <button type="submit" class="btn btn-haura w-100 py-3 text-uppercase">Simpan &amp; Terbitkan Struk</button>
                </div>
            </aside>
        </div>
    </form>

    <template id="kasirTemplate">
        <div class="border rounded-3 p-3 kasir-baris">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="small fw-semibold text-muted kasir-no">Item</span>
                <button type="button" class="btn btn-link btn-sm text-danger p-0 kasir-hapus">Hapus</button>
            </div>
            <div class="row g-3">
                <div class="col-12 col-md-6">
                    <label class="form-label small fw-semibold">Aroma <span class="text-danger">*</span></label>
                    <select name="item[__IDX__][id_aroma]" class="form-select kasir-aroma" required>
                        <option value="">-- Pilih aroma --</option>
                        @foreach ($daftarAroma as $a)
                            <option value="{{ $a->id_aroma }}" data-harga="{{ $a->harga_per_ml }}">
                                {{ $a->nama_aroma }} ({{ Format::rupiah($a->harga_per_ml) }}/ml)
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-md-3">
                    <label class="form-label small fw-semibold">Jumlah (ml) <span class="text-danger">*</span></label>
                    <input type="number" name="item[__IDX__][jumlah_ml]" min="1" max="1000" value="30" required class="form-control tabular-nums kasir-ml">
                </div>
                <div class="col-6 col-md-3">
                    <label class="form-label small fw-semibold">Jenis Botol</label>
                    <select name="item[__IDX__][jenis_botol]" class="form-select kasir-jenis">
                        <option value="bawa_sendiri">Bawa sendiri</option>
                        @if ($adaBotol)
                            <option value="dari_toko">Botol toko</option>
                        @endif
                    </select>
                </div>
                <div class="col-12 kasir-bungkus-botol d-none">
                    <label class="form-label small fw-semibold">Pilih Botol Toko <span class="text-danger">*</span></label>
                    <select name="item[__IDX__][id_botol]" class="form-select kasir-botol" disabled>
                        <option value="">-- Pilih botol --</option>
                        @foreach ($daftarBotol as $b)
                            <option value="{{ $b->id_botol }}" data-harga="{{ $b->harga_botol }}">
                                {{ $b->nama_botol }} ({{ $b->ukuran_ml }} ml - {{ Format::rupiah($b->harga_botol) }})
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="mt-2 pt-2 border-top d-flex justify-content-between small">
                <span class="text-muted">Subtotal</span>
                <strong class="tabular-nums kasir-sub">Rp0</strong>
            </div>
        </div>
    </template>
@endif
@endsection

@push('scripts')
@if ($daftarAroma->isNotEmpty())
<script>
(() => {
    const daftar = document.getElementById('kasirDaftarItem');
    const tpl = document.getElementById('kasirTemplate');
    const btnTambah = document.getElementById('kasirTambahItem');
    const elTotal = document.getElementById('kasirTotal');
    let nextIdx = {{ count($barisAwal) }};

    const rp = (n) => 'Rp' + Math.max(0, Math.round(n)).toLocaleString('id-ID');

    const hitung = () => {
        const rows = daftar.querySelectorAll('.kasir-baris');
        let total = 0;
        rows.forEach((row, i) => {
            row.querySelector('.kasir-no').textContent = 'Item #' + (i + 1);
            row.querySelector('.kasir-hapus').classList.toggle('d-none', rows.length === 1);

            const sAroma = row.querySelector('.kasir-aroma');
            const iMl = row.querySelector('.kasir-ml');
            const sJenis = row.querySelector('.kasir-jenis');
            const wrap = row.querySelector('.kasir-bungkus-botol');
            const sBotol = row.querySelector('.kasir-botol');

            const toko = sJenis.value === 'dari_toko';
            wrap.classList.toggle('d-none', !toko);
            sBotol.disabled = !toko;
            sBotol.required = toko;
            if (!toko) sBotol.value = '';

            const hMl = Number(sAroma.selectedOptions[0]?.dataset.harga || 0);
            const ml = Math.max(0, parseInt(iMl.value, 10) || 0);
            const hBotol = toko ? Number(sBotol.selectedOptions[0]?.dataset.harga || 0) : 0;
            const sub = (hMl * ml) + hBotol;
            row.querySelector('.kasir-sub').textContent = rp(sub);
            total += sub;
        });
        elTotal.textContent = rp(total);
    };

    btnTambah.addEventListener('click', () => {
        daftar.insertAdjacentHTML('beforeend', tpl.innerHTML.replaceAll('__IDX__', String(nextIdx++)));
        hitung();
    });

    daftar.addEventListener('click', (e) => {
        const b = e.target.closest('.kasir-hapus');
        if (!b || daftar.querySelectorAll('.kasir-baris').length <= 1) return;
        b.closest('.kasir-baris').remove();
        hitung();
    });
    daftar.addEventListener('change', hitung);
    daftar.addEventListener('input', hitung);
    hitung();
})();
</script>
@endif
@endpush
