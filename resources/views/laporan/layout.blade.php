{{--
    Kerangka bersama semua laporan.
    Section yang diisi tiap laporan: judul, filter_tambahan (opsional), isi.
    Variabel: $periode (dari LaporanController::periode)
--}}
@extends('app')

@section('title', $__env->yieldContent('judul'))
@section('page_title', 'Laporan')
@section('page_subtitle', $__env->yieldContent('judul') . ' periode ' . $periode['label'])

@push('styles')
<style>
    .filter-bar { display: flex; gap: 10px; flex-wrap: wrap; align-items: center; margin-bottom: 18px; }
    .filter-bar select {
        height: 42px; padding: 0 12px; font: inherit; font-size: 14px; color: var(--text);
        background: #fff; border: 1px solid var(--border); border-radius: 10px;
    }
    .filter-bar .spacer { flex: 1; }

    .laporan { max-width: 1100px; }
    .kop { text-align: center; margin-bottom: 20px; }
    .kop h2 { font-size: 20px; font-weight: 800; }
    .kop h3 { font-size: 17px; font-weight: 700; }
    .kop p { color: var(--muted); font-size: 14px; }

    .laporan .table th, .laporan .table td { border: 1px solid var(--border); padding: 9px 12px; }
    .laporan .table th { text-align: center; vertical-align: middle; }
    .laporan .num { text-align: right; white-space: nowrap; }
    .laporan .center { text-align: center; }
    .laporan .nowrap { white-space: nowrap; }
    .laporan .indent { padding-left: 40px !important; }
    .laporan .total td { font-weight: 800; background: var(--shell); }
    .laporan .kosong { text-align: center; color: var(--muted); padding: 30px; }
    .blok + .blok { margin-top: 28px; }
    .blok-judul { font-weight: 800; margin-bottom: 4px; }
    .blok-sub { color: var(--muted); font-size: 13px; margin-bottom: 8px; }
    .table-wrap { overflow-x: auto; }

    @media print {
        .laporan .table th, .laporan .table td { border-color: #999; padding: 5px 8px; }
        .blok { break-inside: avoid; }
    }
</style>
@endpush

@section('content')
    {{-- Laporan boleh punya form filter sendiri (contoh: Buku Besar memakai filter tanggal) --}}
    @hasSection('filter_utama')
        @yield('filter_utama')
    @else
    <form method="GET" class="filter-bar no-print">
        <select name="bulan" onchange="this.form.submit()">
            @foreach (range(1, 12) as $b)
                <option value="{{ $b }}" @selected($periode['bulan'] == $b)>
                    {{ \Carbon\Carbon::create(null, $b, 1)->locale('id')->translatedFormat('F') }}
                </option>
            @endforeach
        </select>
        <select name="tahun" onchange="this.form.submit()">
            @foreach (range(now()->year - 3, now()->year + 1) as $t)
                <option value="{{ $t }}" @selected($periode['tahun'] == $t)>{{ $t }}</option>
            @endforeach
        </select>
        @yield('filter_tambahan')
        <span class="spacer"></span>
        <button type="button" class="btn btn-light" onclick="window.print()"><i class="bi bi-printer"></i> Cetak</button>
    </form>
    @endif

    @if ($sudahFilter ?? true)
    <div class="card laporan">
        <div class="kop">
            <h2>F3 Family Farm</h2>
            <h3>@yield('judul')</h3>
            <p>Periode {{ $periode['label'] }}</p>
        </div>

        @yield('isi')
    </div>
    @else
    {{-- Belum memilih filter: tabel laporan belum ditampilkan --}}
    <div class="card laporan">
        <p class="kosong"><i class="bi bi-funnel"></i> Pilih tanggal dan akun terlebih dahulu, lalu klik <strong>Tampilkan</strong>.</p>
    </div>
    @endif
@endsection