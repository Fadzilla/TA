@extends('laporan.layout')

@section('judul', 'Jurnal Umum')

@section('isi')
<div class="table-wrap">
    <table class="table">
        <thead>
            <tr>
                <th style="width:110px">Tanggal</th>
                <th>Keterangan</th>
                <th style="width:90px">No Akun</th>
                <th style="width:150px">Debit</th>
                <th style="width:150px">Kredit</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($daftarTransaksi as $t)
                @foreach ($t->jurnal as $j)
                    <tr>
                        <td class="nowrap">{{ $loop->first ? $t->tanggal->format('d/m/Y') : '' }}</td>
                        <td class="{{ $j->posisi_dr_cr === 'Kredit' ? 'indent' : '' }}">{{ $j->akun?->nama_akun ?? $j->kode_akun }}</td>
                        <td class="center">{{ $j->kode_akun }}</td>
                        <td class="num">{{ $j->posisi_dr_cr === 'Debit' ? number_format($j->nominal, 0, ',', '.') : '' }}</td>
                        <td class="num">{{ $j->posisi_dr_cr === 'Kredit' ? number_format($j->nominal, 0, ',', '.') : '' }}</td>
                    </tr>
                @endforeach
            @empty
                <tr><td colspan="5" class="kosong">Tidak ada transaksi pada periode ini.</td></tr>
            @endforelse
            @if ($daftarTransaksi->isNotEmpty())
                <tr class="total">
                    <td colspan="3">Total</td>
                    <td class="num">{{ number_format($totalDebit, 0, ',', '.') }}</td>
                    <td class="num">{{ number_format($totalKredit, 0, ',', '.') }}</td>
                </tr>
            @endif
        </tbody>
    </table>
</div>
@endsection
