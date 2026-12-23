@extends('laporan.layout')

@section('judul', 'Laporan Penjualan Per Jenis Telur')

@php($rp = fn ($n) => number_format($n, 0, ',', '.'))

@section('isi')
<div class="table-wrap" style="max-width:640px; margin:0 auto">
    <table class="table">
        <thead>
            <tr>
                <th>Jenis Telur</th>
                <th>Jumlah Terjual ({{ \App\Models\PenjualanDetail::SATUAN }})</th>
                <th>Jumlah (Rp)</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($daftarJenis as $j)
                <tr>
                    <td>{{ $j->jenis }}</td>
                    <td class="num">{{ $j->jumlah ? $rp($j->jumlah) : '-' }}</td>
                    <td class="num">{{ $j->total ? $rp($j->total) : '-' }}</td>
                </tr>
            @empty
                <tr><td colspan="3" class="kosong">Belum ada data jenis telur.</td></tr>
            @endforelse
            <tr class="total">
                <td>Total</td>
                <td class="num">{{ $rp($daftarJenis->sum('jumlah')) }}</td>
                <td class="num">{{ $rp($daftarJenis->sum('total')) }}</td>
            </tr>
        </tbody>
    </table>
</div>
@endsection