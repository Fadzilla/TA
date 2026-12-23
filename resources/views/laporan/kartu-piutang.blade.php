@extends('laporan.layout')

@section('judul', 'Kartu Piutang')

@section('filter_tambahan')
    <select name="pelanggan" onchange="this.form.submit()">
        <option value="">Semua pelanggan</option>
        @foreach ($semuaPelanggan as $p)
            <option value="{{ $p->kode_pelanggan }}" @selected($kodePelanggan == $p->kode_pelanggan)>{{ $p->nama }}</option>
        @endforeach
    </select>
@endsection

@php($rp = fn ($n) => number_format($n, 0, ',', '.'))

@section('isi')
    @forelse ($daftarKartu as $k)
        <div class="blok">
            <div class="blok-judul">Nama : {{ $k->pelanggan->nama }}</div>
            <div class="blok-sub">No HP : {{ $k->pelanggan->no_hp ?: '-' }}</div>
            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th style="width:110px">Tanggal</th>
                            <th>Keterangan</th>
                            <th style="width:90px">No. Akun</th>
                            <th style="width:140px">Debit</th>
                            <th style="width:140px">Kredit</th>
                            <th style="width:140px">Saldo</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if ($k->saldo_awal != 0)
                            <tr>
                                <td class="nowrap">{{ $periode['mulai']->format('d/m/Y') }}</td>
                                <td><em>Saldo awal</em></td>
                                <td></td><td></td><td></td>
                                <td class="num">{{ $rp($k->saldo_awal) }}</td>
                            </tr>
                        @endif
                        @forelse ($k->baris as $b)
                            <tr>
                                <td class="nowrap">{{ $b->tanggal->format('d/m/Y') }}</td>
                                <td>{{ $b->keterangan }}</td>
                                <td class="center">{{ $b->no_akun }}</td>
                                <td class="num">{{ $b->debit ? $rp($b->debit) : '' }}</td>
                                <td class="num">{{ $b->kredit ? $rp($b->kredit) : '' }}</td>
                                <td class="num">{{ $rp($b->saldo) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="kosong">Tidak ada mutasi piutang pada periode ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @empty
        <p class="kosong">Tidak ada piutang pelanggan pada periode ini.</p>
    @endforelse
@endsection
