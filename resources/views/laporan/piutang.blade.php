@extends('laporan.layout')

@section('judul', 'Laporan Piutang')

@php($rp = fn ($n) => number_format($n, 0, ',', '.'))

@section('isi')
<div class="table-wrap">
    <table class="table">
        <thead>
            <tr>
                <th style="width:50px">No</th>
                <th>Nama</th>
                <th>No Faktur</th>
                <th>Tanggal Pembelian</th>
                <th>Jumlah (Rp)</th>
                <th>Dibayar (Rp)</th>
                <th>Sisa (Rp)</th>
                <th>Tanggal Jatuh Tempo</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($daftarPiutang as $p)
                <tr>
                    <td class="center">{{ $loop->iteration }}</td>
                    <td>{{ $p->pelanggan?->nama }}</td>
                    <td class="nowrap">{{ $p->kode_penjualan }}</td>
                    <td class="center">{{ $p->transaksi->tanggal->format('d/m/Y') }}</td>
                    <td class="num">{{ $rp($p->transaksi->total) }}</td>
                    <td class="num">{{ $rp($p->dibayar) }}</td>
                    <td class="num">{{ $rp($p->sisa) }}</td>
                    <td class="center">{{ $p->jatuh_tempo->format('d/m/Y') }}</td>
                    <td class="center">{{ $p->sisa > 0 ? 'Belum Lunas' : 'Lunas' }}</td>
                </tr>
            @empty
                <tr><td colspan="9" class="kosong">Tidak ada penjualan kredit pada periode ini.</td></tr>
            @endforelse
            @if ($daftarPiutang->isNotEmpty())
                <tr class="total">
                    <td colspan="4">Total</td>
                    <td class="num">{{ $rp($daftarPiutang->sum(fn ($p) => $p->transaksi->total)) }}</td>
                    <td class="num">{{ $rp($daftarPiutang->sum('dibayar')) }}</td>
                    <td class="num">{{ $rp($daftarPiutang->sum('sisa')) }}</td>
                    <td colspan="2"></td>
                </tr>
            @endif
        </tbody>
    </table>
</div>
@endsection
