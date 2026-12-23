@extends('app')

@section('title', 'Persediaan Telur')
@section('page_title', 'Persediaan Telur')
@section('page_subtitle', 'Stok dihitung otomatis dari panen dan penjualan (1 sak = ' . \App\Services\Persediaan::ISI_SAK . ' butir)')

@push('styles')
<style>
    .toolbar { display: flex; justify-content: space-between; align-items: center; gap: 12px; margin-bottom: 18px; flex-wrap: wrap; }
    .info-segar { font-size: 13px; color: var(--muted); display: flex; align-items: center; gap: 6px; }
    .info-segar i { color: var(--yolk-dark); }

    .ringkas { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; margin-bottom: 20px; }
    .ringkas .card { padding: 18px 20px; }
    .ringkas .label { font-size: 13px; color: var(--muted); }
    .ringkas .angka { font-size: 24px; font-weight: 800; margin-top: 2px; }
    .ringkas .angka small { font-size: 13px; font-weight: 500; color: var(--muted); }

    .card.p0 { padding: 0; overflow: hidden; }
    .table-wrap { overflow-x: auto; }
    .table td.num, .table th.num { text-align: right; white-space: nowrap; }
    .kode { font-weight: 700; color: var(--yolk-dark); }
    .stok-utama { font-weight: 800; }
    .stok-habis { color: var(--danger); }
    .setara { font-size: 12px; color: var(--muted); }
    .empty { text-align: center; padding: 40px 20px; color: var(--muted); }

    @media (max-width: 800px) { .ringkas { grid-template-columns: 1fr; } }
</style>
@endpush

@section('content')
    @php
        $totalMasuk  = collect($daftarStok)->sum('masuk');
        $totalKeluar = collect($daftarStok)->sum('keluar');
        $totalStok   = collect($daftarStok)->sum('stok');
        $isiSak      = \App\Services\Persediaan::ISI_SAK;
    @endphp

    <div class="toolbar">
        <div class="info-segar"><i class="bi bi-arrow-repeat"></i> Diperbarui otomatis setiap 15 detik &middot; terakhir <span id="waktu-segar">{{ now('Asia/Jakarta')->format('H:i:s') }}</span></div>
    </div>

    <div class="ringkas">
        <div class="card">
            <div class="label">Total Panen (masuk)</div>
            <div class="angka"><span id="tot-masuk">{{ number_format($totalMasuk, 0, ',', '.') }}</span> <small>butir</small></div>
        </div>
        <div class="card">
            <div class="label">Total Terjual (keluar)</div>
            <div class="angka"><span id="tot-keluar">{{ number_format($totalKeluar, 0, ',', '.') }}</span> <small>butir</small></div>
        </div>
        <div class="card">
            <div class="label">Total Persediaan</div>
            <div class="angka"><span id="tot-stok">{{ number_format($totalStok, 0, ',', '.') }}</span> <small>butir</small></div>
            <div class="setara">&asymp; <span id="tot-sak">{{ number_format(intdiv(max(0, $totalStok), $isiSak), 0, ',', '.') }}</span> sak</div>
        </div>
    </div>

    <div class="card p0">
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th style="width:60px">No</th>
                        <th>Kode</th>
                        <th>Jenis Telur</th>
                        <th class="num">Masuk (butir)</th>
                        <th class="num">Keluar (butir)</th>
                        <th class="num">Persediaan</th>
                    </tr>
                </thead>
                <tbody id="isi-stok">
                    @forelse ($daftarStok as $i => $s)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td class="kode">{{ $s['kode_telur'] }}</td>
                            <td>{{ $s['jenis'] }}</td>
                            <td class="num">{{ number_format($s['masuk'], 0, ',', '.') }}</td>
                            <td class="num">{{ number_format($s['keluar'], 0, ',', '.') }}</td>
                            <td class="num">
                                <span class="stok-utama {{ $s['stok'] <= 0 ? 'stok-habis' : '' }}">{{ number_format($s['stok'], 0, ',', '.') }} butir</span>
                                <div class="setara">{{ $s['stok_sak'] }} sak{{ $s['sisa_butir'] ? ' + ' . $s['sisa_butir'] . ' butir' : '' }}</div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6"><div class="empty">Belum ada data jenis telur.</div></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

@push('scripts')
<script>
(function () {
    const url = @json(route('persediaan.stok'));
    const angka = n => new Intl.NumberFormat('id-ID').format(n || 0);
    const ISI_SAK = {{ \App\Services\Persediaan::ISI_SAK }};

    async function segarkan() {
        try {
            const res = await fetch(url, { headers: { 'Accept': 'application/json' } });
            if (!res.ok) return;
            const data = await res.json();
            const tbody = document.getElementById('isi-stok');
            if (!data.stok.length) return;

            tbody.innerHTML = data.stok.map((s, i) => `
                <tr>
                    <td>${i + 1}</td>
                    <td class="kode">${s.kode_telur}</td>
                    <td>${s.jenis}</td>
                    <td class="num">${angka(s.masuk)}</td>
                    <td class="num">${angka(s.keluar)}</td>
                    <td class="num">
                        <span class="stok-utama ${s.stok <= 0 ? 'stok-habis' : ''}">${angka(s.stok)} butir</span>
                        <div class="setara">${s.stok_sak} sak${s.sisa_butir ? ' + ' + s.sisa_butir + ' butir' : ''}</div>
                    </td>
                </tr>`).join('');

            const jumlah = k => data.stok.reduce((t, s) => t + s[k], 0);
            document.getElementById('tot-masuk').textContent  = angka(jumlah('masuk'));
            document.getElementById('tot-keluar').textContent = angka(jumlah('keluar'));
            document.getElementById('tot-stok').textContent   = angka(jumlah('stok'));
            document.getElementById('tot-sak').textContent    = angka(Math.floor(Math.max(0, jumlah('stok')) / ISI_SAK));
            document.getElementById('waktu-segar').textContent = data.waktu;
        } catch (e) { /* coba lagi nanti */ }
    }
    setInterval(segarkan, 15000);
})();
</script>
@endpush