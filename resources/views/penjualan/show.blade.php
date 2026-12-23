@extends('app')

@section('title', 'Faktur ' . $penjualan->kode_penjualan)
@section('page_title', 'Transaksi Penjualan')
@section('page_subtitle', 'Detail faktur penjualan')

@include('partials.list-style')

@push('styles')
<style>
    .faktur { max-width: 900px; }
    .faktur-head { display: flex; justify-content: space-between; gap: 20px; flex-wrap: wrap; margin-bottom: 20px; }
    .faktur-head h2 { font-size: 22px; font-weight: 800; }
    .faktur-head .no { color: var(--yolk-dark); font-weight: 700; }
    .info { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 14px; margin-bottom: 22px; }
    .info div small { display: block; color: var(--muted); font-size: 12px; text-transform: uppercase; letter-spacing: .05em; }
    .info div strong { font-size: 15px; }
    .tfoot td { font-weight: 700; background: var(--shell); }
    .sub-title { font-weight: 800; margin: 26px 0 10px; }
    .top-actions { display: flex; gap: 10px; margin-bottom: 18px; flex-wrap: wrap; }
</style>
@endpush

@section('content')
    @include('partials.flash')

    <div class="top-actions no-print">
        <a href="{{ route('penjualan.index') }}" class="btn btn-light"><i class="bi bi-arrow-left"></i> Kembali</a>
        <button type="button" onclick="window.print()" class="btn btn-light"><i class="bi bi-printer"></i> Cetak Faktur</button>
        @if ($penjualan->is_kredit && $penjualan->status !== 'Lunas')
            <a href="{{ route('pembayaran.create', ['faktur' => $penjualan->kode_penjualan]) }}" class="btn btn-primary">
                <i class="bi bi-cash-coin"></i> Terima Pembayaran
            </a>
        @endif
    </div>

    <div class="card faktur">
        <div class="faktur-head">
            <div>
                <h2>F3 Family Farm</h2>
                <div class="no">Faktur {{ $penjualan->kode_penjualan }}</div>
            </div>
            <div style="text-align:right">
                <span class="badge {{ $penjualan->is_kredit ? 'badge-kredit' : 'badge-tunai' }}">{{ $penjualan->is_kredit ? 'Kredit' : 'Tunai' }}</span>
                <span class="badge {{ $penjualan->status === 'Lunas' ? 'badge-lunas' : 'badge-belum' }}">{{ $penjualan->status }}</span>
            </div>
        </div>

        <div class="info">
            <div><small>Tanggal</small><strong>{{ $penjualan->transaksi->tanggal->locale('id')->translatedFormat('d F Y') }}</strong></div>
            <div><small>Pelanggan</small><strong>{{ $penjualan->pelanggan?->nama }}</strong></div>
            <div><small>Jatuh Tempo</small><strong>{{ $penjualan->jatuh_tempo?->locale('id')->translatedFormat('d F Y') ?? '-' }}</strong></div>
            <div><small>Dicatat Oleh</small><strong>{{ $penjualan->user?->nama ?? '-' }}</strong></div>
        </div>

        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Jenis Telur</th>
                        <th class="num">Jumlah</th>
                        <th>Satuan</th>
                        <th class="num">Harga Satuan (Rp)</th>
                        <th class="num">Total Harga (Rp)</th>
                        <th class="num">Diskon (Rp)</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($penjualan->detail as $d)
                        <tr>
                            <td>{{ $d->telur?->jenis ?? $d->kode_telur }}</td>
                            <td class="num">{{ number_format($d->jumlah, 0, ',', '.') }}</td>
                            <td>{{ ucfirst($d->satuan ?? 'butir') }}</td>
                            <td class="num">{{ number_format($d->harga, 0, ',', '.') }}</td>
                            <td class="num">{{ number_format($d->subtotal, 0, ',', '.') }}</td>
                            <td class="num">{{ number_format($d->nominal_diskon, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                    <tr class="tfoot">
                        <td colspan="4">Total Bayar</td>
                        <td class="num" colspan="2">Rp {{ number_format($penjualan->transaksi->total, 0, ',', '.') }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        @if ($penjualan->is_kredit)
            <div class="sub-title">Pembayaran Piutang</div>
            <div class="table-wrap">
                <table class="table">
                    <thead><tr><th>Kode</th><th>Tanggal</th><th>Keterangan</th><th class="num">Nominal (Rp)</th></tr></thead>
                    <tbody>
                        @forelse ($penjualan->pembayaran as $b)
                            <tr>
                                <td class="kode">{{ $b->kode_pembayaran }}</td>
                                <td>{{ $b->transaksi->tanggal->format('d/m/Y') }}</td>
                                <td>{{ $b->keterangan ?? '-' }}</td>
                                <td class="num">{{ number_format($b->transaksi->total, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" style="color:var(--muted)">Belum ada pembayaran.</td></tr>
                        @endforelse
                        <tr class="tfoot">
                            <td colspan="3">Sisa Piutang</td>
                            <td class="num">Rp {{ number_format($penjualan->sisaPiutang(), 0, ',', '.') }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        @endif

        <div class="sub-title">Jurnal</div>
        <div class="table-wrap">
            <table class="table">
                <thead><tr><th>No Akun</th><th>Nama Akun</th><th class="num">Debit (Rp)</th><th class="num">Kredit (Rp)</th></tr></thead>
                <tbody>
                    @foreach ($penjualan->transaksi->jurnal->sortBy(fn ($j) => $j->posisi_dr_cr === 'Debit' ? 0 : 1) as $j)
                        <tr>
                            <td>{{ $j->kode_akun }}</td>
                            <td style="{{ $j->posisi_dr_cr === 'Kredit' ? 'padding-left:40px' : '' }}">{{ $j->akun?->nama_akun }}</td>
                            <td class="num">{{ $j->posisi_dr_cr === 'Debit' ? number_format($j->nominal, 0, ',', '.') : '' }}</td>
                            <td class="num">{{ $j->posisi_dr_cr === 'Kredit' ? number_format($j->nominal, 0, ',', '.') : '' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection