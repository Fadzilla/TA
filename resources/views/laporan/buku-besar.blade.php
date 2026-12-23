@extends('laporan.layout')

@section('judul', 'Buku Besar')

{{-- Filter tanggal & akun; tabel buku besar muncul setelah klik Tampilkan --}}
@section('filter_utama')
    <form method="GET" class="filter-bar no-print">
        <label class="lbl-filter" for="dari">Dari</label>
        <input type="date" id="dari" name="dari" value="{{ $dari }}" required>
        <label class="lbl-filter" for="sampai">Sampai</label>
        <input type="date" id="sampai" name="sampai" value="{{ $sampai }}" required>
        <select name="akun" required>
            <option value="" disabled @selected(! $kodeAkun)>-- Pilih akun --</option>
            @foreach ($semuaAkun as $a)
                <option value="{{ $a->kode_akun }}" @selected($kodeAkun == $a->kode_akun)>{{ $a->kode_akun }} - {{ $a->nama_akun }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i> Tampilkan</button>
        <span class="spacer"></span>
        @if ($sudahFilter)
            <button type="button" class="btn btn-light" onclick="window.print()"><i class="bi bi-printer"></i> Cetak</button>
        @endif
    </form>
@endsection

@push('styles')
<style>
    .laporan .saldo-awal td { font-style: italic; background: var(--shell); }
    .filter-bar input[type="date"] {
        height: 42px; padding: 0 12px; font: inherit; font-size: 14px; color: var(--text);
        background: #fff; border: 1px solid var(--border); border-radius: 10px;
    }
    .filter-bar .lbl-filter { font-size: 14px; font-weight: 600; color: var(--muted); }
</style>
@endpush

@php($rp = fn ($n) => number_format(abs($n), 0, ',', '.'))

@section('isi')
@if ($sudahFilter)
<div class="table-wrap">
    <table class="table">
        <thead>
            <tr>
                <th rowspan="2" style="width:110px">Tanggal</th>
                <th rowspan="2">Keterangan</th>
                <th rowspan="2" style="width:110px">Ref</th>
                <th rowspan="2" style="width:130px">Debit</th>
                <th rowspan="2" style="width:130px">Kredit</th>
                <th colspan="2">Saldo</th>
            </tr>
            <tr>
                <th style="width:130px">Debit</th>
                <th style="width:130px">Kredit</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($baris as $b)
                <tr class="{{ $b->saldo_awal ? 'saldo-awal' : '' }}">
                    <td class="nowrap">{{ $b->tanggal->format('d/m/Y') }}</td>
                    <td>{{ $b->keterangan }}</td>
                    <td class="center nowrap">{{ $b->ref }}</td>
                    <td class="num">{{ $b->debit ? $rp($b->debit) : '' }}</td>
                    <td class="num">{{ $b->kredit ? $rp($b->kredit) : '' }}</td>
                    <td class="num">{{ $b->saldo > 0 || ($b->saldo == 0 && $b->saldo_awal) ? $rp($b->saldo) : '' }}</td>
                    <td class="num">{{ $b->saldo < 0 ? $rp($b->saldo) : '' }}</td>
                </tr>
            @endforeach
            @if (! $adaMutasi)
                <tr><td colspan="7" class="kosong">Tidak ada mutasi pada periode ini.</td></tr>
            @endif
        </tbody>
    </table>
</div>
@endif
@endsection