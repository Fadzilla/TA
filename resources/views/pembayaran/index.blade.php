@extends('app')

@section('title', 'Pembayaran Piutang')
@section('page_title', 'Transaksi Pembayaran Piutang')
@section('page_subtitle', 'Penerimaan pelunasan piutang dari pelanggan')

@include('partials.list-style')

@section('content')
    @include('partials.flash')

    <div class="toolbar">
        <form action="{{ route('pembayaran.index') }}" method="GET" class="filters">
            <div class="search">
                <i class="bi bi-search"></i>
                <input type="text" name="cari" value="{{ $cari }}" placeholder="Cari kode, nomor faktur, atau pelanggan...">
            </div>
            {{-- Filter bulan & tahun pembayaran --}}
            <select name="bulan" onchange="this.form.submit()">
                <option value="">Semua bulan</option>
                @foreach (range(1, 12) as $b)
                    <option value="{{ $b }}" @selected($bulan === $b)>{{ \Carbon\Carbon::create(null, $b, 1)->locale('id')->translatedFormat('F') }}</option>
                @endforeach
            </select>
            <select name="tahun" onchange="this.form.submit()">
                <option value="">Semua tahun</option>
                @foreach ($daftarTahun as $t)
                    <option value="{{ $t }}" @selected($tahun === $t)>{{ $t }}</option>
                @endforeach
            </select>
        </form>

        <a href="{{ route('pembayaran.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Terima Pembayaran
        </a>
    </div>

    <div class="card p0">
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th style="width:60px">No</th>
                        <th>Kode</th>
                        <th>Tanggal</th>
                        <th>Pelanggan</th>
                        <th>No Faktur</th>
                        <th class="num">Nominal (Rp)</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($daftarPembayaran as $item)
                        <tr>
                            <td>{{ $daftarPembayaran->firstItem() + $loop->index }}</td>
                            <td class="kode">{{ $item->kode_pembayaran }}</td>
                            <td class="nowrap">{{ $item->transaksi->tanggal->format('d/m/Y') }}</td>
                            <td>{{ $item->penjualan?->pelanggan?->nama ?? '-' }}</td>
                            <td class="nowrap">
                                {{ $item->kode_penjualan }}
                            </td>
                            <td class="num">{{ number_format($item->transaksi->total, 0, ',', '.') }}</td>
                            <td>{{ $item->keterangan ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                <div class="empty">
                                    <i class="bi bi-cash-coin"></i>
                                    {{ ($cari || $bulan || $tahun) ? 'Pembayaran tidak ditemukan.' : 'Belum ada pembayaran piutang.' }}
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($daftarPembayaran->hasPages())
            <div class="pager">{{ $daftarPembayaran->links('pagination::default') }}</div>
        @endif
    </div>
@endsection