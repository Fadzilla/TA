@extends('app')

@section('title', 'Tambah Penjualan')
@section('page_title', 'Transaksi Penjualan')
@section('page_subtitle', 'Penjualan telur tunai dan kredit')

@include('partials.form-style')

@push('styles')
<style>
    .items { width: 100%; border-collapse: collapse; margin-top: 6px; }
    .items th {
        text-align: left; font-size: 12px; text-transform: uppercase; letter-spacing: .05em;
        color: var(--muted); padding: 8px 6px; border-bottom: 1px solid var(--border);
    }
    .items td { padding: 8px 6px; vertical-align: top; }
    .items td.sub { text-align: right; font-weight: 700; padding-top: 20px; white-space: nowrap; }
    .items .field input, .items .field select { height: 42px; font-size: 14px; }
    .section-title { font-weight: 800; font-size: 16px; margin: 26px 0 6px; display: flex; justify-content: space-between; align-items: center; }

    .summary { margin-top: 18px; margin-left: auto; max-width: 360px; }
    .summary div { display: flex; justify-content: space-between; padding: 6px 0; font-size: 14px; }
    .summary .grand { border-top: 2px solid var(--border); margin-top: 6px; padding-top: 10px; font-size: 18px; font-weight: 800; color: var(--yolk-dark); }
    .jurnal-preview { margin-top: 18px; background: var(--shell); border-radius: 10px; padding: 14px 16px; font-size: 13px; }
    .jurnal-preview strong { display: block; margin-bottom: 6px; }
    .jurnal-preview table { width: 100%; }
    .jurnal-preview td { padding: 3px 0; }
    .jurnal-preview .indent { padding-left: 28px; }
    .jurnal-preview .num { text-align: right; }
</style>
@endpush

@section('content')
<div class="form-wrap">
    <div class="breadcrumb">
        <a href="{{ route('penjualan.index') }}">Penjualan</a> &nbsp;/&nbsp; Tambah Penjualan
    </div>

    <div class="page-heading">
        <div class="icon"><i class="bi bi-cart-plus-fill"></i></div>
        <div>
            <h2>Tambah Penjualan</h2>
            <p>Jurnal penjualan akan dibuat otomatis saat disimpan.</p>
        </div>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger"><i class="bi bi-exclamation-triangle-fill"></i> Periksa kembali isian yang ditandai merah.</div>
    @endif

    <div class="card">
        <form action="{{ route('penjualan.store') }}" method="POST" id="form-penjualan">
            @csrf

            <div class="form-grid">
                <div class="field">
                    <label class="lbl">Nomor Faktur</label>
                    <div class="kode-auto">
                        <i class="bi bi-lock-fill"></i>
                        <strong>{{ $fakturOtomatis }}</strong>
                        <span class="tag">Otomatis</span>
                    </div>
                    <div class="hint">Nomor mengikuti bulan tanggal penjualan.</div>
                </div>

                <div class="field">
                    <label class="lbl" for="tanggal">Tanggal <span class="req">*</span></label>
                    <input type="date" id="tanggal" name="tanggal" max="{{ now('Asia/Jakarta')->toDateString() }}"
                           value="{{ old('tanggal', now('Asia/Jakarta')->toDateString()) }}"
                           class="@error('tanggal') is-invalid @enderror">
                    @error('tanggal') <div class="error">{{ $message }}</div> @enderror
                </div>

                <div class="field">
                    <label class="lbl" for="kode_pelanggan">Pelanggan <span class="req">*</span></label>
                    <select id="kode_pelanggan" name="kode_pelanggan" class="@error('kode_pelanggan') is-invalid @enderror">
                        <option value="">-- Pilih pelanggan --</option>
                        @foreach ($daftarPelanggan as $p)
                            <option value="{{ $p->kode_pelanggan }}" @selected(old('kode_pelanggan') == $p->kode_pelanggan)>{{ $p->nama }}</option>
                        @endforeach
                    </select>
                    @error('kode_pelanggan') <div class="error">{{ $message }}</div> @enderror
                    @if ($daftarPelanggan->isEmpty())
                        <div class="hint">Belum ada pelanggan. <a href="{{ route('pelanggan.create') }}" style="color:var(--yolk-dark);font-weight:600">Tambah pelanggan</a> dulu.</div>
                    @endif
                </div>

                <div class="field">
                    <label class="lbl">Metode Pembayaran <span class="req">*</span></label>
                    <div class="radio-group">
                        <label><input type="radio" name="metode" value="tunai" @checked(old('metode', 'tunai') === 'tunai')> <i class="bi bi-cash"></i> Tunai</label>
                        <label><input type="radio" name="metode" value="kredit" @checked(old('metode') === 'kredit')> <i class="bi bi-calendar2-week"></i> Kredit</label>
                    </div>
                    @error('metode') <div class="error">{{ $message }}</div> @enderror
                </div>

                <div class="field" id="wrap-jatuh-tempo">
                    <label class="lbl" for="jatuh_tempo">Tanggal Jatuh Tempo <span class="req">*</span></label>
                    <input type="date" id="jatuh_tempo" name="jatuh_tempo" value="{{ old('jatuh_tempo') }}"
                           class="@error('jatuh_tempo') is-invalid @enderror">
                    @error('jatuh_tempo') <div class="error">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="section-title">
                <span>Detail Telur</span>
                <button type="button" class="btn btn-light btn-sm" id="tambah-baris"><i class="bi bi-plus-lg"></i> Tambah Baris</button>
            </div>
            @error('items') <div class="error">{{ $message }}</div> @enderror

            <div style="overflow-x:auto">
                <table class="items">
                    <thead>
                        <tr>
                            <th style="min-width:170px">Jenis Telur</th>
                            <th style="width:110px">Satuan</th>
                            <th style="width:100px">Jumlah</th>
                            <th style="width:150px">Harga / Satuan (Rp)</th>
                            <th style="width:140px; text-align:right">Subtotal (Rp)</th>
                            <th style="width:50px"></th>
                        </tr>
                    </thead>
                    <tbody id="baris-item"></tbody>
                </table>
            </div>

            <div class="summary">
                <div><span>Total Harga</span><span id="ringkas-bruto">0</span></div>
                {{-- Diskon untuk keseluruhan penjualan, hanya bisa diisi jika total telur >= 3.000 butir (100 sak) --}}
                <div>
                    <span>Diskon</span>
                    <span id="ringkas-diskon">0</span>
                    <input type="number" min="0" name="diskon" id="input-diskon" value="{{ old('diskon', 0) }}"
                           class="@error('diskon') is-invalid @enderror"
                           style="display:none; width:150px; height:36px; padding:0 10px; text-align:right; font:inherit; border:1px solid var(--border); border-radius:8px;">
                </div>
                @error('diskon') <div class="error">{{ $message }}</div> @enderror
                <div class="grand"><span>Total Bayar</span><span>Rp <span id="ringkas-netto">0</span></span></div>
            </div>

            <div class="jurnal-preview">
                <strong><i class="bi bi-journal-text"></i> Jurnal yang akan dibuat</strong>
                <table id="jurnal-preview"></table>
            </div>

            <div class="form-actions">
                <a href="{{ route('penjualan.index') }}" class="btn btn-light"><i class="bi bi-arrow-left"></i> Kembali</a>
                <button type="submit" class="btn btn-primary"><i class="bi bi-check2-circle"></i> Simpan Penjualan</button>
            </div>
        </form>
    </div>
</div>

<template id="tpl-baris">
    <tr>
        <td class="field">
            <select name="items[__i__][kode_telur]" class="pilih-telur">
                <option value="">-- Pilih --</option>
                @foreach ($daftarTelur as $t)
                    <option value="{{ $t->kode_telur }}">{{ $t->jenis }} (stok {{ number_format($stok[$t->kode_telur] ?? 0, 0, ',', '.') }} butir)</option>
                @endforeach
            </select>
            <div class="hint info-stok"></div>
            <div class="error err-kode_telur"></div>
        </td>
        <td class="field">
            <select name="items[__i__][satuan]" class="satuan">
                <option value="sak">Sak</option>
                <option value="butir">Butir</option>
            </select>
            <div class="hint info-satuan"></div>
            <div class="error err-satuan"></div>
        </td>
        <td class="field"><input type="number" min="1" name="items[__i__][jumlah]" class="jumlah"><div class="error err-jumlah"></div></td>
        <td class="field"><input type="number" min="1" name="items[__i__][harga]" class="harga" placeholder="per sak"><div class="error err-harga"></div></td>
        <td class="sub">0</td>
        <td><button type="button" class="btn btn-danger btn-sm hapus-baris" title="Hapus baris"><i class="bi bi-x-lg"></i></button></td>
    </tr>
</template>
@endsection

@push('scripts')
<script>
(function () {
    const hargaTerakhir = @json($hargaTerakhir);
    let stok            = @json($stok);          // dalam butir
    const ISI_SAK       = {{ \App\Services\Persediaan::ISI_SAK }};
    const MIN_DISKON    = {{ \App\Http\Controllers\PenjualanController::MIN_BUTIR_DISKON }};   // total butir
    const inputDiskon   = document.getElementById('input-diskon');
    const urlStok       = @json(route('persediaan.stok'));
    const dataLama      = @json((object) old('items', []));
    const errorLama     = @json($errors->getMessages());
    const tbody = document.getElementById('baris-item');
    const tpl   = document.getElementById('tpl-baris').innerHTML;
    const rp    = n => new Intl.NumberFormat('id-ID').format(n || 0);
    let indeks  = 0;

    function tambahBaris(data = {}, posisi = null) {
        const i = indeks++;
        tbody.insertAdjacentHTML('beforeend', tpl.replaceAll('__i__', i));
        const tr = tbody.lastElementChild;
        tr.querySelector('.pilih-telur').value = data.kode_telur ?? '';
        tr.querySelector('.satuan').value      = data.satuan ?? 'sak';
        tr.querySelector('.jumlah').value      = data.jumlah ?? '';
        tr.querySelector('.harga').value       = data.harga ?? '';

        // Tampilkan error validasi lama untuk baris ini
        if (posisi !== null) {
            ['kode_telur', 'satuan', 'jumlah', 'harga'].forEach(f => {
                const pesan = errorLama[`items.${posisi}.${f}`];
                if (pesan) {
                    tr.querySelector('.err-' + f).textContent = pesan[0];
                    tr.querySelector(`[name$="[${f}]"]`).classList.add('is-invalid');
                }
            });
        }
        hitung();
    }

    // Tampilkan stok tersedia & batasi jumlah per baris
    function tampilStok(tr) {
        const kode   = tr.querySelector('.pilih-telur').value;
        const satuan = tr.querySelector('.satuan').value;
        const info   = tr.querySelector('.info-stok');
        const jumlah = tr.querySelector('.jumlah');
        const harga  = tr.querySelector('.harga');
        const infoSatuan = tr.querySelector('.info-satuan');

        harga.placeholder = satuan === 'sak' ? 'per sak' : 'per butir';
        const n = +jumlah.value || 0;
        infoSatuan.textContent = satuan === 'sak' && n > 0 ? '= ' + rp(n * ISI_SAK) + ' butir' : '';

        if (!kode) { info.textContent = ''; jumlah.removeAttribute('max'); return; }
        const ada      = Math.max(0, stok[kode] ?? 0);                    // butir
        const maksimal = satuan === 'sak' ? Math.floor(ada / ISI_SAK) : ada;
        const butirJual = satuan === 'sak' ? n * ISI_SAK : n;
        info.textContent = 'Stok: ' + rp(ada) + ' butir (' + rp(Math.floor(ada / ISI_SAK)) + ' sak)';
        info.style.color = ada <= 0 || butirJual > ada ? 'var(--danger)' : '';
        jumlah.max = maksimal;
    }

    // Ambil stok terbaru dari server (real time)
    async function segarkanStok() {
        try {
            const res = await fetch(urlStok, { headers: { 'Accept': 'application/json' } });
            if (!res.ok) return;
            const data = await res.json();
            stok = Object.fromEntries(data.stok.map(s => [s.kode_telur, s.stok]));
            document.querySelectorAll('.pilih-telur option[value]').forEach(o => {
                if (!o.value) return;
                const jenis = o.textContent.replace(/ \(stok.*\)$/, '');
                o.textContent = `${jenis} (stok ${new Intl.NumberFormat('id-ID').format(stok[o.value] ?? 0)} butir)`;
            });
            hitung();
        } catch (e) { /* coba lagi nanti */ }
    }
    setInterval(segarkanStok, 15000);

    function hitung() {
        let bruto = 0, totalButir = 0;
        tbody.querySelectorAll('tr').forEach(tr => {
            tampilStok(tr);
            const n   = +tr.querySelector('.jumlah').value || 0;
            const sub = n * (+tr.querySelector('.harga').value || 0);
            tr.querySelector('.sub').textContent = rp(sub);
            bruto += sub;
            totalButir += tr.querySelector('.satuan').value === 'sak' ? n * ISI_SAK : n;
        });

        // Diskon hanya muncul jika total telur yang dibeli >= 3.000 butir (100 sak)
        const bolehDiskon = totalButir >= MIN_DISKON;
        if (!bolehDiskon) inputDiskon.value = 0;
        inputDiskon.disabled      = !bolehDiskon;
        inputDiskon.style.display = bolehDiskon ? '' : 'none';
        document.getElementById('ringkas-diskon').style.display = bolehDiskon ? 'none' : '';
        const diskon = bolehDiskon ? (+inputDiskon.value || 0) : 0;
        const netto  = bruto - diskon;
        const kredit = document.querySelector('input[name="metode"]:checked')?.value === 'kredit';

        document.getElementById('ringkas-bruto').textContent  = rp(bruto);
        document.getElementById('ringkas-diskon').textContent = rp(diskon);
        document.getElementById('ringkas-netto').textContent  = rp(netto);

        let jurnal = `<tr><td>${kredit ? '112 Piutang' : '111 Kas'}</td><td class="num">${rp(netto)}</td><td></td></tr>`;
        if (diskon > 0) jurnal += `<tr><td>412 Diskon Penjualan</td><td class="num">${rp(diskon)}</td><td></td></tr>`;
        jurnal += `<tr><td class="indent">411 Penjualan</td><td></td><td class="num">${rp(bruto)}</td></tr>`;
        document.getElementById('jurnal-preview').innerHTML = jurnal;

        document.getElementById('wrap-jatuh-tempo').style.display = kredit ? '' : 'none';
    }

    tbody.addEventListener('input', hitung);
    tbody.addEventListener('change', e => {
        // Isi harga otomatis dengan harga terakhir jenis telur + satuan ini
        const tr = e.target.closest('tr');
        if (e.target.classList.contains('pilih-telur') || e.target.classList.contains('satuan')) {
            const harga  = tr.querySelector('.harga');
            const kunci  = tr.querySelector('.pilih-telur').value + '|' + tr.querySelector('.satuan').value;
            // Ganti satuan = harga lama tidak berlaku lagi, jadi diisi ulang
            if (e.target.classList.contains('satuan')) harga.value = '';
            if (!harga.value && hargaTerakhir[kunci]) harga.value = hargaTerakhir[kunci];
            hitung();
        }
    });
    tbody.addEventListener('click', e => {
        const tombol = e.target.closest('.hapus-baris');
        if (tombol && tbody.children.length > 1) { tombol.closest('tr').remove(); hitung(); }
    });
    document.getElementById('tambah-baris').addEventListener('click', () => tambahBaris());
    document.querySelectorAll('input[name="metode"]').forEach(r => r.addEventListener('change', hitung));
    inputDiskon.addEventListener('input', hitung);

    const lama = Object.entries(dataLama);
    if (lama.length) lama.forEach(([i, d]) => tambahBaris(d, i));
    else tambahBaris();
})();
</script>
@endpush