@extends('app')

@section('title', 'Terima Pembayaran')
@section('page_title', 'Transaksi Pembayaran Piutang')
@section('page_subtitle', 'Penerimaan pelunasan piutang dari pelanggan')

@include('partials.form-style')

@push('styles')
<style>
    .info-faktur { background: var(--shell); border-radius: 10px; padding: 14px 16px; font-size: 14px; display: none; }
    .info-faktur div { display: flex; justify-content: space-between; padding: 3px 0; }
    .info-faktur .sisa { font-weight: 800; color: var(--yolk-dark); font-size: 16px; }
</style>
@endpush

@section('content')
<div class="form-wrap" style="max-width: 760px">
    <div class="breadcrumb">
        <a href="{{ route('pembayaran.index') }}">Pembayaran Piutang</a> &nbsp;/&nbsp; Terima Pembayaran
    </div>

    <div class="page-heading">
        <div class="icon"><i class="bi bi-cash-coin"></i></div>
        <div>
            <h2>Terima Pembayaran Piutang</h2>
            <p>Jurnal Kas (D) pada Piutang (K) dibuat otomatis saat disimpan.</p>
        </div>
    </div>

    <div class="card">
        @if ($daftarFaktur->isEmpty())
            <div class="alert alert-success" style="margin:0"><i class="bi bi-check-circle-fill"></i> Tidak ada piutang yang belum lunas.</div>
        @else
        <form action="{{ route('pembayaran.store') }}" method="POST">
            @csrf
            <div class="form-grid">
                <div class="field">
                    <label class="lbl">Kode Pembayaran</label>
                    <div class="kode-auto">
                        <i class="bi bi-lock-fill"></i>
                        <strong>{{ $kodeOtomatis }}</strong>
                        <span class="tag">Otomatis</span>
                    </div>
                </div>

                <div class="field">
                    <label class="lbl" for="tanggal">Tanggal Bayar <span class="req">*</span></label>
                    <input type="date" id="tanggal" name="tanggal" max="{{ now('Asia/Jakarta')->toDateString() }}"
                           value="{{ old('tanggal', now('Asia/Jakarta')->toDateString()) }}"
                           class="@error('tanggal') is-invalid @enderror">
                    @error('tanggal') <div class="error">{{ $message }}</div> @enderror
                </div>

                <div class="field full">
                    <label class="lbl" for="kode_penjualan">Nomor Faktur <span class="req">*</span></label>
                    <select id="kode_penjualan" name="kode_penjualan" class="@error('kode_penjualan') is-invalid @enderror">
                        <option value="">-- Pilih faktur kredit yang belum lunas --</option>
                        @foreach ($daftarFaktur as $f)
                            <option value="{{ $f->kode_penjualan }}"
                                    data-pelanggan="{{ $f->pelanggan?->nama }}"
                                    data-tanggal="{{ $f->transaksi->tanggal->format('d/m/Y') }}"
                                    data-jatuh-tempo="{{ $f->jatuh_tempo->format('d/m/Y') }}"
                                    data-total="{{ $f->transaksi->total }}"
                                    data-sisa="{{ $f->sisa }}"
                                    @selected(old('kode_penjualan', $dipilih) == $f->kode_penjualan)>
                                {{ $f->kode_penjualan }} - {{ $f->pelanggan?->nama }} (sisa Rp {{ number_format($f->sisa, 0, ',', '.') }})
                            </option>
                        @endforeach
                    </select>
                    @error('kode_penjualan') <div class="error">{{ $message }}</div> @enderror
                </div>

                <div class="field full">
                    <div class="info-faktur" id="info-faktur">
                        <div><span>Pelanggan</span><strong id="i-pelanggan"></strong></div>
                        <div><span>Tanggal Penjualan</span><span id="i-tanggal"></span></div>
                        <div><span>Jatuh Tempo</span><span id="i-jatuh-tempo"></span></div>
                        <div><span>Total Faktur</span><span id="i-total"></span></div>
                        <div><span>Sisa Piutang</span><span class="sisa" id="i-sisa"></span></div>
                    </div>
                </div>

                <div class="field">
                    <label class="lbl" for="nominal">Nominal Pembayaran (Rp) <span class="req">*</span></label>
                    <input type="number" id="nominal" name="nominal" min="1" value="{{ old('nominal') }}"
                           class="@error('nominal') is-invalid @enderror">
                    <div class="hint">Otomatis diisi sisa piutang (pelunasan). Bisa diubah untuk cicilan.</div>
                    @error('nominal') <div class="error">{{ $message }}</div> @enderror
                </div>

                <div class="field">
                    <label class="lbl" for="keterangan">Keterangan</label>
                    <input type="text" id="keterangan" name="keterangan" maxlength="255" value="{{ old('keterangan') }}" placeholder="Contoh: Pelunasan faktur">
                    @error('keterangan') <div class="error">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="form-actions">
                <a href="{{ route('pembayaran.index') }}" class="btn btn-light"><i class="bi bi-arrow-left"></i> Kembali</a>
                <button type="submit" class="btn btn-primary"><i class="bi bi-check2-circle"></i> Simpan Pembayaran</button>
            </div>
        </form>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    const pilih = document.getElementById('kode_penjualan');
    if (!pilih) return;
    const rp = n => 'Rp ' + new Intl.NumberFormat('id-ID').format(n || 0);
    const nominal = document.getElementById('nominal');

    function tampil(isiNominal) {
        const o = pilih.selectedOptions[0];
        const box = document.getElementById('info-faktur');
        if (!o || !o.value) { box.style.display = 'none'; return; }
        box.style.display = 'block';
        document.getElementById('i-pelanggan').textContent   = o.dataset.pelanggan;
        document.getElementById('i-tanggal').textContent     = o.dataset.tanggal;
        document.getElementById('i-jatuh-tempo').textContent = o.dataset.jatuhTempo;
        document.getElementById('i-total').textContent       = rp(o.dataset.total);
        document.getElementById('i-sisa').textContent        = rp(o.dataset.sisa);
        nominal.max = o.dataset.sisa;
        if (isiNominal) nominal.value = o.dataset.sisa;
    }
    pilih.addEventListener('change', () => tampil(true));
    tampil(!nominal.value);
})();
</script>
@endpush
