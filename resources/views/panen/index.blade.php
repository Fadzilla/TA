@extends('app')

@section('title', 'Panen Telur')
@section('page_title', 'Transaksi Panen Telur')
@section('page_subtitle', 'Catat hasil panen telur harian')

@include('partials.list-style')

@section('content')
    @include('partials.flash')

    <div class="toolbar">
        <form action="{{ route('panen.index') }}" method="GET" class="filters">
            <div class="search">
                <i class="bi bi-search"></i>
                <input type="text" name="cari" value="{{ $cari }}" placeholder="Cari kode panen atau jenis telur...">
            </div>
            <input type="date" name="tanggal" value="{{ $tanggal }}" onchange="this.form.submit()" title="Filter tanggal">
            @if ($cari || $tanggal)
                <a href="{{ route('panen.index') }}" class="btn btn-light">Reset</a>
            @endif
        </form>

        <a href="{{ route('panen.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Catat Panen
        </a>
    </div>

    <div class="card p0" style="max-width: 980px">
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th style="width:60px">No</th>
                        <th>Kode Panen</th>
                        <th>Tanggal</th>
                        <th>Jenis Telur</th>
                        <th class="num">Jumlah (Butir)</th>
                        <th>Dicatat Oleh</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($daftarPanen as $item)
                        <tr>
                            <td>{{ $daftarPanen->firstItem() + $loop->index }}</td>
                            <td class="kode">{{ $item->kode_panen }}</td>
                            <td class="nowrap">{{ $item->tanggal->format('d/m/Y') }}</td>
                            <td>{{ $item->telur?->jenis ?? $item->kode_telur }}</td>
                            <td class="num">{{ number_format($item->jumlah, 0, ',', '.') }}</td>
                            <td>{{ $item->user?->nama ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                <div class="empty">
                                    <i class="bi bi-basket"></i>
                                    {{ ($cari || $tanggal) ? 'Data panen tidak ditemukan.' : 'Belum ada data panen. Klik "Catat Panen" untuk memulai.' }}
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                @if ($daftarPanen->total() > 0)
                    <tfoot>
                        <tr>
                            <td colspan="4" style="font-weight:800; background:var(--shell)">
                                Jumlah Panen Telur
                                @if ($tanggal)
                                    tanggal {{ \Carbon\Carbon::parse($tanggal)->format('d/m/Y') }}
                                @elseif (! $cari)
                                    keseluruhan
                                @endif
                            </td>
                            <td class="num" style="font-weight:800; background:var(--shell)">
                                {{ number_format($totalPanen, 0, ',', '.') }}
                                <div style="font-size:12px; font-weight:500; color:var(--muted)">
                                    &asymp; {{ number_format(intdiv($totalPanen, \App\Services\Persediaan::ISI_SAK), 0, ',', '.') }} sak{{ $totalPanen % \App\Services\Persediaan::ISI_SAK ? ' + ' . ($totalPanen % \App\Services\Persediaan::ISI_SAK) . ' butir' : '' }}
                                </div>
                            </td>
                            <td style="background:var(--shell)"></td>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>

        @if ($daftarPanen->hasPages())
            <div class="pager">{{ $daftarPanen->links('pagination::default') }}</div>
        @endif
    </div>
@endsection
