@extends('laporan.layout')

@section('judul', 'Laporan Penjualan')

@php($rp = fn ($n) => number_format($n, 0, ',', '.'))

@section('isi')
<div class="table-wrap">
    <table class="table">
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Nomor Faktur</th>
                <th>Total (Rp)</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($daftarPenjualan as $p)
                <tr>
                    <td class="nowrap">{{ $p->transaksi->tanggal->format('d/m/Y') }}</td>
                    <td class="nowrap">{{ $p->kode_penjualan }}</td>
                    <td class="num">{{ $rp($p->transaksi->total) }}</td>
                </tr>
            @empty
                <tr><td colspan="3" class="kosong">Tidak ada penjualan pada periode ini.</td></tr>
            @endforelse
            @if ($daftarPenjualan->isNotEmpty())
                <tr class="total">
                    <td colspan="2">Total</td>
                    <td class="num">{{ $rp($ringkasan['bersih']) }}</td>
                </tr>
            @endif
        </tbody>
    </table>
</div>

<div class="blok" style="max-width:420px; margin-left:auto">
    <table class="table">
        <tbody>
            <tr><td>Penjualan Tunai</td><td class="num">Rp {{ $rp($ringkasan['tunai']) }}</td></tr>
            <tr><td>Penjualan Kredit</td><td class="num">Rp {{ $rp($ringkasan['kredit']) }}</td></tr>
            <tr class="total"><td>Total Penjualan</td><td class="num">Rp {{ $rp($ringkasan['bersih']) }}</td></tr>
        </tbody>
    </table>
    @if ($ringkasan['diskon'] > 0)
        <p class="blok-sub" style="margin-top:6px">
            Total harga Rp {{ $rp($ringkasan['kotor']) }} dikurangi diskon penjualan Rp {{ $rp($ringkasan['diskon']) }}.
        </p>
    @endif
</div>
@endsection