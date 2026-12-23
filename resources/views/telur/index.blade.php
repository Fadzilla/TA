@extends('app')

@section('title', 'Data Telur')
@section('page_title', 'Master Data Telur')
@section('page_subtitle', 'Kelola jenis telur yang dihasilkan peternakan')

@push('styles')
<style>
    .toolbar { display: flex; justify-content: space-between; align-items: center; gap: 12px; margin-bottom: 18px; flex-wrap: wrap; }
    .search { position: relative; flex: 1; max-width: 360px; }
    .search i { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: var(--muted); }
    .search input {
        width: 100%; height: 42px; padding: 0 14px 0 40px;
        font: inherit; font-size: 14px; color: var(--text);
        background: #fff; border: 1px solid var(--border); border-radius: 10px;
    }
    .search input:focus { outline: none; border-color: var(--yolk); box-shadow: 0 0 0 4px rgba(244,166,42,.18); }

    .card.p0 { padding: 0; overflow: hidden; max-width: 820px; }
    .table-wrap { overflow-x: auto; }
    .kode { font-weight: 700; color: var(--yolk-dark); white-space: nowrap; }

    .jenis { display: flex; align-items: center; gap: 10px; font-weight: 600; }
    .jenis-icon {
        width: 34px; height: 34px; border-radius: 10px; flex-shrink: 0;
        background: var(--yolk-soft); color: var(--yolk-dark);
        display: grid; place-items: center; font-size: 16px;
    }

    .aksi { display: flex; gap: 6px; justify-content: center; }
    .aksi form { margin: 0; }

    .empty { text-align: center; padding: 48px 20px; color: var(--muted); }
    .empty i { font-size: 40px; color: var(--yolk); display: block; margin-bottom: 10px; }

    .pager { padding: 16px 20px; border-top: 1px solid var(--border); }
    .pager nav > div:first-child { display: none; }
    .pager .pagination, .pager nav ul { display: flex; gap: 6px; list-style: none; flex-wrap: wrap; }
    .pager li > a, .pager li > span {
        display: inline-flex; min-width: 36px; height: 36px; padding: 0 10px;
        align-items: center; justify-content: center;
        border: 1px solid var(--border); border-radius: 8px; font-size: 14px; background: #fff;
    }
    .pager li.active > span { background: var(--yolk); border-color: var(--yolk); color: var(--barn); font-weight: 700; }
    .pager li.disabled > span { color: #c9bfae; }
</style>
@endpush

@section('content')
    @if (session('success'))
        <div class="alert alert-success"><i class="bi bi-check-circle-fill"></i> {{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger"><i class="bi bi-exclamation-triangle-fill"></i> {{ session('error') }}</div>
    @endif

    <div class="toolbar">
        <form action="{{ route('telur.index') }}" method="GET" class="search">
            <i class="bi bi-search"></i>
            <input type="text" name="cari" value="{{ $cari }}" placeholder="Cari kode atau jenis telur...">
        </form>

        <a href="{{ route('telur.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Tambah Telur
        </a>
    </div>

    <div class="card p0">
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th style="width:60px">No</th>
                        <th style="width:160px">Kode Telur</th>
                        <th>Jenis</th>
                        <th style="text-align:center; width:170px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($daftarTelur as $item)
                        <tr>
                            <td>{{ $daftarTelur->firstItem() + $loop->index }}</td>
                            <td class="kode">{{ $item->kode_telur }}</td>
                            <td>
                                <div class="jenis">
                                    <div class="jenis-icon"><i class="bi bi-egg-fill"></i></div>
                                    {{ $item->jenis }}
                                </div>
                            </td>
                            <td>
                                <div class="aksi">
                                    <a href="{{ route('telur.riwayat-harga', $item->kode_telur) }}" class="btn btn-warning btn-sm" title="Lihat riwayat harga per hari">
                                        <i class="bi bi-clock-history"></i> Riwayat Harga
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4">
                                <div class="empty">
                                    <i class="bi bi-egg"></i>
                                    {{ $cari ? 'Data telur tidak ditemukan.' : 'Belum ada data telur. Klik "Tambah Telur" untuk memulai.' }}
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($daftarTelur->hasPages())
            <div class="pager">{{ $daftarTelur->links('pagination::default') }}</div>
        @endif
    </div>
@endsection