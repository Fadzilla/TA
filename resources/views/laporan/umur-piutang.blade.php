@extends('laporan.layout')

@section('judul', 'Daftar Umur Piutang')

@php($rp = fn ($n) => $n ? number_format($n, 0, ',', '.') : '-')
@php($kolom = ['belum', '1_30', '31_60', '61_90'])

@section('isi')
<p class="blok-sub" style="text-align:center">Umur dihitung per tanggal {{ $perTanggal->locale('id')->translatedFormat('d F Y') }}</p>
<div class="table-wrap">
    <table class="table">
        <thead>
            <tr>
                <th rowspan="2">Pelanggan</th>
                <th rowspan="2">Saldo</th>
                <th rowspan="2">Belum Jatuh Tempo</th>
                <th colspan="3">Lewat Jatuh Tempo</th>
            </tr>
            <tr>
                <th>1-30 hari</th>
                <th>31-60 hari</th>
                <th>61-90 hari</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($daftarUmur as $u)
                <tr>
                    <td>{{ $u->pelanggan->nama }}</td>
                    <td class="num">{{ $rp($u->saldo) }}</td>
                    @foreach ($kolom as $k)
                        <td class="num">{{ $rp($u->$k) }}</td>
                    @endforeach
                </tr>
            @empty
                <tr><td colspan="6" class="kosong">Tidak ada piutang yang belum lunas.</td></tr>
            @endforelse
            <tr class="total">
                <td>Total</td>
                <td class="num">{{ $rp($total['saldo']) }}</td>
                @foreach ($kolom as $k)
                    <td class="num">{{ $rp($total[$k]) }}</td>
                @endforeach
            </tr>
            <tr>
                <td>% Tidak Tertagih</td>
                <td></td>
                @foreach ($kolom as $k)
                    <td class="num">{{ $persen[$k] * 100 }}%</td>
                @endforeach
            </tr>
            <tr class="total">
                <td>Total Estimasi Piutang Tak Tertagih</td>
                <td class="num">{{ $rp(array_sum($estimasi)) }}</td>
                @foreach ($kolom as $k)
                    <td class="num">{{ $rp($estimasi[$k]) }}</td>
                @endforeach
            </tr>
        </tbody>
    </table>
</div>
<p class="blok-sub" style="margin-top:8px">Piutang yang lewat jatuh tempo lebih dari 90 hari ikut dimasukkan ke kolom 61-90 hari.</p>
@endsection
