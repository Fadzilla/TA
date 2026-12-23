@extends('app')

@section('title', 'Data Akun')
@section('page_title', 'Master Data Akun')
@section('page_subtitle', 'Kelola daftar akun untuk pencatatan keuangan peternakan')

@push('styles')
<style>
    .toolbar { display: flex; justify-content: space-between; align-items: center; gap: 12px; margin-bottom: 18px; flex-wrap: wrap; }
    .filters { display: flex; gap: 10px; flex: 1; flex-wrap: wrap; }
    .search { position: relative; flex: 1; max-width: 340px; min-width: 220px; }
    .search i { position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: var(--muted); }
    .search input, .filters select {
        width: 100%; height: 42px; padding: 0 14px 0 40px;
        font: inherit; font-size: 14px; color: var(--text);
        background: #fff; border: 1px solid var(--border); border-radius: 10px;
    }
    .filters select { width: auto; padding: 0 14px; cursor: pointer; }
    .search input:focus, .filters select:focus { outline: none; border-color: var(--yolk); box-shadow: 0 0 0 4px rgba(244,166,42,.18); }

    .card.p0 { padding: 0; overflow: hidden; }
    .table-wrap { overflow-x: auto; }
    .kode { font-weight: 700; color: var(--yolk-dark); white-space: nowrap; }
    .nama { font-weight: 600; }

    .badge { display: inline-flex; align-items: center; gap: 5px; padding: 4px 10px; border-radius: 999px; font-size: 12px; font-weight: 700; white-space: nowrap; }
    .j-Harta      { background: #E6F0F8; color: #2A5D86; }
    .j-Kewajiban  { background: #FBE4E1; color: #B23A2F; }
    .j-Modal      { background: #F1ECF8; color: #5B3F8C; }
    .j-Pendapatan { background: #E9F3E3; color: #356A25; }
    .j-Beban      { background: #FFF0D1; color: #B86E00; }

    .p-Debit  { background: #E9F3E3; color: #356A25; }
    .p-Kredit { background: #FBE4E1; color: #B23A2F; }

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
        <form action="{{ route('akun.index') }}" method="GET" class="filters">
            <div class="search">
                <i class="bi bi-search"></i>
                <input type="text" name="cari" value="{{ $cari }}" placeholder="Cari kode atau nama akun...">
            </div>
            <select name="jenis" onchange="this.form.submit()">
                <option value="">Semua Jenis</option>
                @foreach (array_keys(\App\Models\Akun::HEADER) as $j)
                    <option value="{{ $j }}" @selected($jenis == $j)>{{ $j }}</option>
                @endforeach
            </select>
        </form>

        <a href="{{ route('akun.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg"></i> Tambah Akun
        </a>
    </div>

    <div class="card p0">
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th style="width:60px">No</th>
                        <th style="width:140px">Kode Akun</th>
                        <th>Nama Akun</th>
                        <th>Jenis Akun</th>
                        <th>Posisi Nominal</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($daftarAkun as $item)
                        <tr>
                            <td>{{ $daftarAkun->firstItem() + $loop->index }}</td>
                            <td class="kode">{{ $item->kode_akun }}</td>
                            <td class="nama">{{ $item->nama_akun }}</td>
                            <td><span class="badge j-{{ $item->jenis_akun }}">{{ $item->jenis_akun }}</span></td>
                            <td>
                                <span class="badge p-{{ $item->posisi_nominal }}">
                                    <i class="bi {{ $item->posisi_nominal == 'Debit' ? 'bi-arrow-down-left-circle' : 'bi-arrow-up-right-circle' }}"></i>
                                    {{ $item->posisi_nominal }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">
                                <div class="empty">
                                    <i class="bi bi-journal-text"></i>
                                    {{ ($cari || $jenis) ? 'Akun tidak ditemukan.' : 'Belum ada data akun. Klik "Tambah Akun" untuk memulai.' }}
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($daftarAkun->hasPages())
            <div class="pager">{{ $daftarAkun->links('pagination::default') }}</div>
        @endif
    </div>
@endsection