@extends('app')

@section('title', 'Riwayat Harga Telur ' . $telur->jenis)
@section('page_title', 'Riwayat Harga Telur')
@section('page_subtitle', 'Harga tercatat otomatis setiap kali penjualan disimpan')

@include('partials.list-style')

@push('styles')
<style>
    .filters select { padding: 0 12px; }
    .judul-telur { display: flex; align-items: center; gap: 12px; margin-bottom: 18px; }
    .judul-telur .ikon { width: 44px; height: 44px; border-radius: 12px; background: var(--yolk-soft); color: var(--yolk-dark); display: grid; place-items: center; font-size: 20px; }
    .judul-telur h3 { font-size: 20px; font-weight: 800; }
    .judul-telur small { color: var(--muted); }
    .kosong { color: var(--muted); }
</style>
@endpush

@section('content')
    <div class="judul-telur">
        <div class="ikon"><i class="bi bi-egg-fill"></i></div>
        <div>
            <h3>Telur {{ $telur->jenis }}</h3>
            <small>{{ $telur->kode_telur }}</small>
        </div>
    </div>

    <div class="toolbar">
        <div></div>

        <a href="{{ route('telur.index') }}" class="btn btn-light">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="card p0" style="max-width: 820px">
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th style="width:60px">No</th>
                        <th>Tanggal</th>
                        <th class="num" style="text-align:right">Harga Butir (Rp)</th>
                        <th class="num" style="text-align:right">Harga Sak (Rp)</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($daftarRiwayat as $r)
                        <tr>
                            <td>{{ $daftarRiwayat->firstItem() + $loop->index }}</td>
                            <td class="nowrap">{{ $r->tanggal->locale('id')->translatedFormat('d F Y') }}</td>
                            <td class="num">{!! $r->harga_butir ? number_format($r->harga_butir, 0, ',', '.') : '<span class="kosong">-</span>' !!}</td>
                            <td class="num">{!! $r->harga_sak ? number_format($r->harga_sak, 0, ',', '.') : '<span class="kosong">-</span>' !!}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4">
                                <div class="empty">
                                    <i class="bi bi-clock-history"></i>
                                    Belum ada riwayat harga untuk telur {{ $telur->jenis }}. Harga akan tercatat otomatis saat penjualan disimpan.
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($daftarRiwayat->hasPages())
            <div class="pager">{{ $daftarRiwayat->links('pagination::default') }}</div>
        @endif
    </div>
@endsection
