@extends('app')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard')
@section('page_subtitle', $tanggal)

@push('styles')
<style>
    /* ===== Banner sambutan ===== */
    .welcome {
        position: relative; overflow: hidden;
        background: var(--barn); color: #F3F7F4;
        border-radius: 18px; padding: 24px 30px; margin-bottom: 22px;
        display: flex; align-items: center; justify-content: space-between; gap: 24px;
    }
    .welcome::after {
        content: ""; position: absolute; right: -60px; top: -70px;
        width: 260px; height: 320px; transform: rotate(20deg);
        border-radius: 50% 50% 50% 50% / 60% 60% 40% 40%;
        background: rgba(255,255,255,.08);
    }
    .welcome-text { position: relative; z-index: 1; }
    .welcome-text h2 { font-size: 22px; font-weight: 800; color: #fff; margin-bottom: 4px; }
    .welcome-text h2 span { color: var(--yolk); }
    .welcome-text p { font-size: 14px; opacity: .85; }

    /* ===== Kartu ringkasan ===== */
    .stats { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-bottom: 20px; }
    .stat {
        position: relative; overflow: hidden;
        background: #fff; border: 1px solid var(--border); border-radius: 16px;
        padding: 16px 18px 0; min-height: 132px;
        box-shadow: 0 6px 20px rgba(0,0,0,.04);
        container-type: inline-size;      /* ukuran angka mengikuti lebar kartu */
    }
    .stat-top { display: flex; gap: 12px; align-items: center; }
    .stat-top > div:last-child { min-width: 0; flex: 1; }
    .stat-icon {
        width: 46px; height: 46px; border-radius: 50%; flex-shrink: 0;
        background: var(--yolk-soft); color: var(--yolk-dark);
        display: grid; place-items: center; font-size: 20px;
    }
    .stat-judul { font-size: 13px; color: var(--muted); }
    .stat-nilai {
        font-size: 20px; font-size: clamp(16px, 8cqi, 22px);
        font-weight: 800; line-height: 1.25; overflow-wrap: anywhere;
    }
    .stat-nilai small { font-size: 13px; font-weight: 500; color: var(--muted); margin-left: 2px; }
    .stat-nilai .awalan { font-size: .65em; font-weight: 700; color: var(--muted); margin-right: 3px; }
    .stat-tren { font-size: 12px; font-weight: 700; display: inline-flex; align-items: center; flex-wrap: wrap; gap: 2px; margin-top: 2px; cursor: help; }
    .stat-tren small { font-weight: 500; color: var(--muted); margin-left: 4px; }
    .tren-baik   { color: var(--success); }
    .tren-buruk  { color: var(--danger); }
    .tren-netral { color: var(--muted); font-weight: 500; }
    .stat-spark { height: 44px; margin: 6px -18px 0; }

    /* ===== Panel ===== */
    .grid-2 { display: grid; grid-template-columns: 1.45fr 1fr; gap: 20px; margin-bottom: 20px; }
    .panel-head { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 16px; }
    .panel-head h3 { font-size: 17px; font-weight: 800; display: flex; align-items: center; gap: 10px; }
    .panel-head h3 i { color: var(--yolk-dark); }
    .panel-head a { font-size: 13px; font-weight: 700; display: inline-flex; align-items: center; gap: 4px; }
    .panel-head select {
        height: 34px; padding: 0 12px; border-radius: 999px; cursor: pointer;
        border: 1px solid var(--border); background: #fff; font: inherit; font-size: 13px; color: var(--text);
    }

    /* Legenda grafik */
    .legend { display: flex; gap: 16px; font-size: 12px; color: var(--muted); margin: -6px 0 8px; }
    .legend span { display: inline-flex; align-items: center; gap: 6px; }
    .legend .garis { width: 18px; height: 0; border-top: 2px solid var(--yolk-dark); }
    .legend .garis.putus { border-top: 2px dashed var(--muted); }
    .chart-box { position: relative; height: 240px; }
    .chart-kosong {
        position: absolute; inset: 0; display: grid; place-items: center;
        font-size: 13px; color: var(--muted); pointer-events: none;
    }

    /* Donat persediaan */
    .donat-wrap { display: flex; align-items: center; gap: 24px; }
    .donat { position: relative; width: 190px; height: 190px; flex-shrink: 0; }
    .donat-tengah {
        position: absolute; inset: 0; display: grid; place-content: center; text-align: center; pointer-events: none;
    }
    .donat-tengah strong { font-size: 24px; font-weight: 800; line-height: 1.1; }
    .donat-tengah span { font-size: 13px; color: var(--muted); }
    .donat-legend { list-style: none; flex: 1; display: grid; gap: 10px; }
    .donat-legend li { display: grid; grid-template-columns: 12px 1fr auto; gap: 10px; align-items: center; font-size: 14px; }
    .donat-legend .titik { width: 12px; height: 12px; border-radius: 50%; }
    .donat-legend .nilai { color: var(--muted); font-size: 13px; white-space: nowrap; }
    .donat-legend .nilai b { color: var(--text); }

    /* Aktivitas terbaru */
    .timeline { list-style: none; position: relative; padding-left: 26px; }
    .timeline::before { content: ""; position: absolute; left: 7px; top: 6px; bottom: 6px; width: 2px; background: var(--border); }
    .timeline li { position: relative; padding-bottom: 16px; }
    .timeline li:last-child { padding-bottom: 0; }
    .timeline li::before {
        content: ""; position: absolute; left: -25px; top: 4px;
        width: 12px; height: 12px; border-radius: 50%;
        background: var(--yolk-dark); box-shadow: 0 0 0 3px #fff;
    }
    .timeline .teks { font-size: 14px; font-weight: 600; }
    .timeline .waktu { font-size: 12px; color: var(--muted); }

    /* Akses cepat */
    .quick { display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px; }
    .quick a {
        display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 8px;
        min-height: 104px; padding: 12px; border-radius: 14px; text-align: center;
        background: var(--yolk-soft); font-size: 13px; font-weight: 600; transition: .15s;
    }
    .quick a i { font-size: 26px; color: var(--yolk-dark); }
    .quick a:hover { transform: translateY(-2px); box-shadow: 0 6px 16px rgba(0,0,0,.08); }
    .quick a.belum { opacity: .55; cursor: not-allowed; }

    .empty-mini { text-align: center; padding: 28px 10px; color: var(--muted); font-size: 14px; }
    .empty-mini i { display: block; font-size: 28px; color: var(--yolk-dark); margin-bottom: 6px; }

    @media (max-width: 1200px) {
        .stats { grid-template-columns: repeat(2, 1fr); }
        .grid-2 { grid-template-columns: 1fr; }
    }
    @media (max-width: 600px) {
        .stats { grid-template-columns: 1fr; }
        .donat-wrap { flex-direction: column; }
        .quick { grid-template-columns: repeat(2, 1fr); }
    }
</style>
@endpush

@section('content')
    @if (session('success'))
        <div class="alert alert-success"><i class="bi bi-check-circle-fill"></i> {{ session('success') }}</div>
    @endif

    {{-- ===== Sambutan ===== --}}
    <div class="welcome">
        <div class="welcome-text">
            <h2>{{ $sapaan }}, <span>{{ auth()->user()->nama }}</span> 👋</h2>
            <p>Berikut ringkasan peternakan F3 Family Farm hari ini.</p>
        </div>
    </div>

    {{-- ===== 4 Kartu ringkasan ===== --}}
    <div class="stats">
        @foreach ($kartu as $i => $k)
            <div class="stat">
                <div class="stat-top">
                    <div class="stat-icon"><i class="bi {{ $k['ikon'] }}"></i></div>
                    <div>
                        <div class="stat-judul">{{ $k['judul'] }}</div>
                        <div class="stat-nilai">@if (! empty($k['awalan']))<span class="awalan">{{ $k['awalan'] }}</span>@endif{{ $k['nilai'] }} @if ($k['satuan'])<small>{{ $k['satuan'] }}</small>@endif</div>
                        @if (! is_null($k['tren']))
                            @php
                                $naik = $k['tren'] >= 0;
                                $baik = $naik === $k['naikBaik'];
                            @endphp
                            <span class="stat-tren {{ $k['tren'] == 0 ? 'tren-netral' : ($baik ? 'tren-baik' : 'tren-buruk') }}"
                                  title="{{ $naik ? 'Naik' : 'Turun' }} {{ number_format(abs($k['tren']), 1, ',', '.') }}% dibanding nilai kemarin. {{ $k['naikBaik'] ? 'Naik berarti baik (hijau).' : 'Naik berarti kurang baik (merah).' }}">
                                <i class="bi {{ $naik ? 'bi-arrow-up' : 'bi-arrow-down' }}"></i>{{ number_format(abs($k['tren']), 1, ',', '.') }}%<small>dari kemarin</small>
                            </span>
                        @endif
                    </div>
                </div>


                @if ($k['spark']->isNotEmpty())
                    <div class="stat-spark"><canvas id="spark{{ $i }}" aria-label="Tren 7 hari {{ $k['judul'] }}"></canvas></div>
                @endif
            </div>
        @endforeach
    </div>

    {{-- ===== Grafik penjualan & persediaan per jenis ===== --}}
    <div class="grid-2">
        <div class="card">
            <div class="panel-head">
                <h3><i class="bi bi-graph-up"></i> Grafik Penjualan</h3>
                <form method="GET" action="{{ route('dashboard') }}">
                    <select name="rentang" onchange="this.form.submit()" aria-label="Rentang waktu">
                        @foreach ($pilihanRentang as $r)
                            <option value="{{ $r }}" @selected($rentang == $r)>{{ $r }} Hari Terakhir</option>
                        @endforeach
                    </select>
                </form>
            </div>
            <div class="legend">
                <span><i class="garis"></i> {{ $rentang }} hari terakhir</span>
                <span><i class="garis putus"></i> {{ $rentang }} hari sebelumnya</span>
            </div>
            <div class="chart-box">
                <canvas id="grafikPenjualan" aria-label="Grafik jumlah telur terjual per hari"></canvas>
                @unless ($adaPenjualan)
                    <div class="chart-kosong">Belum ada data penjualan</div>
                @endunless
            </div>
        </div>

        <div class="card">
            <div class="panel-head">
                <h3><i class="bi bi-pie-chart"></i> Persediaan Telur per Jenis</h3>
            </div>
            @if ($persediaanPerJenis->isEmpty())
                <div class="empty-mini"><i class="bi bi-egg"></i> Belum ada data jenis telur.</div>
            @else
                <div class="donat-wrap">
                    <div class="donat">
                        <canvas id="grafikPersediaan" aria-label="Persediaan telur per jenis"></canvas>
                        <div class="donat-tengah">
                            <strong>{{ number_format($totalPersediaan, 0, ',', '.') }}</strong>
                            <span>butir</span>
                        </div>
                    </div>
                    <ul class="donat-legend" id="legendPersediaan">
                        @foreach ($persediaanPerJenis as $j => $p)
                            <li>
                                <span class="titik" data-slot="{{ $j }}"></span>
                                <span>Telur {{ $p['jenis'] }}</span>
                                <span class="nilai">
                                    <b>{{ number_format($p['jumlah'], 0, ',', '.') }}</b>
                                    ({{ $totalPersediaan > 0 ? round($p['jumlah'] / $totalPersediaan * 100) : 0 }}%)
                                </span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
    </div>

    {{-- ===== Aktivitas terbaru & akses cepat ===== --}}
    <div class="grid-2">
        <div class="card">
            <div class="panel-head">
                <h3><i class="bi bi-clock-history"></i> Aktivitas Terbaru</h3>
            </div>
            @if ($aktivitas->isEmpty())
                <div class="empty-mini"><i class="bi bi-clock"></i> Belum ada aktivitas panen, penjualan, atau pembayaran.</div>
            @else
                <ul class="timeline">
                    @foreach ($aktivitas as $a)
                        <li>
                            <div class="teks">{{ $a['teks'] }}</div>
                            <div class="waktu">{{ $a['waktu'] }}</div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>

        <div class="card">
            <div class="panel-head">
                <h3><i class="bi bi-lightning-charge-fill"></i> Akses Cepat</h3>
            </div>
            @php
                $akses = [
                    ['route' => 'panen.create',       'ikon' => 'bi-egg-fill',          'teks' => 'Catat Panen Telur'],
                    ['route' => 'penjualan.create',   'ikon' => 'bi-cart3',             'teks' => 'Catat Penjualan'],
                    ['route' => 'persediaan.index',   'ikon' => 'bi-box-seam',          'teks' => 'Kelola Persediaan'],
                    ['route' => 'laporan.jurnal',     'ikon' => 'bi-file-earmark-text', 'teks' => 'Lihat Laporan'],
                ];
            @endphp
            <div class="quick">
                @foreach ($akses as $q)
                    @if (Route::has($q['route']))
                        <a href="{{ route($q['route']) }}"><i class="bi {{ $q['ikon'] }}"></i>{{ $q['teks'] }}</a>
                    @else
                        <a class="belum" title="Modul ini belum dibuat"><i class="bi {{ $q['ikon'] }}"></i>{{ $q['teks'] }}</a>
                    @endif
                @endforeach
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
(function () {
    const css     = getComputedStyle(document.documentElement);
    const utama   = (css.getPropertyValue('--yolk-dark') || '#0B7A55').trim();
    const redup   = (css.getPropertyValue('--muted') || '#66766E').trim();
    const garis   = (css.getPropertyValue('--border') || '#DEE6E2').trim();
    const teks    = (css.getPropertyValue('--text') || '#14261D').trim();
    const angka   = n => new Intl.NumberFormat('id-ID').format(n);

    Chart.defaults.font.family = getComputedStyle(document.body).fontFamily;
    Chart.defaults.color = redup;

    // Warna semi-transparan untuk area di bawah garis
    function isi(ctx, warna) {
        const { chart } = ctx;
        if (!chart.chartArea) return 'transparent';
        const g = chart.ctx.createLinearGradient(0, chart.chartArea.top, 0, chart.chartArea.bottom);
        g.addColorStop(0, warna + '33');
        g.addColorStop(1, warna + '00');
        return g;
    }

    // ---------- Sparkline di kartu ----------
    const spark = @json(collect($kartu)->pluck('spark'));
    spark.forEach((data, i) => {
        const el = document.getElementById('spark' + i);
        if (!el || !data.length) return;
        new Chart(el, {
            type: 'line',
            data: { labels: data.map((_, k) => k), datasets: [{
                data, borderColor: utama, borderWidth: 2, tension: .4,
                pointRadius: 0, pointHoverRadius: 0, fill: true,
                backgroundColor: ctx => isi(ctx, utama),
            }]},
            options: {
                responsive: true, maintainAspectRatio: false, animation: false,
                plugins: { legend: { display: false }, tooltip: { enabled: false } },
                scales: { x: { display: false }, y: { display: false, beginAtZero: true } },
                layout: { padding: { top: 4 } },
            },
        });
    });

    // ---------- Grafik penjualan ----------
    const label   = @json($labelGrafik);
    const ini     = @json($grafikIni);
    const sebelum = @json($grafikSebelum);
    new Chart(document.getElementById('grafikPenjualan'), {
        type: 'line',
        data: {
            labels: label,
            datasets: [
                {
                    label: '{{ $rentang }} hari terakhir', data: ini,
                    borderColor: utama, borderWidth: 2, tension: .35,
                    pointRadius: 0, pointHoverRadius: 5, pointHoverBorderWidth: 2,
                    pointHoverBackgroundColor: '#fff', pointHoverBorderColor: utama,
                    fill: true, backgroundColor: ctx => isi(ctx, utama),
                },
                {
                    label: '{{ $rentang }} hari sebelumnya', data: sebelum,
                    borderColor: redup, borderWidth: 2, borderDash: [5, 5], tension: .35,
                    pointRadius: 0, pointHoverRadius: 4, fill: false,
                },
            ],
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            interaction: { mode: 'index', intersect: false },
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: teks, padding: 10, cornerRadius: 8, displayColors: true, boxPadding: 4,
                    callbacks: { label: c => ` ${c.dataset.label}: ${angka(c.parsed.y)} butir` },
                },
            },
            scales: {
                x: { grid: { display: false }, border: { display: false } },
                y: {
                    beginAtZero: true, border: { display: false },
                    grid: { color: garis }, ticks: { callback: v => angka(v), maxTicksLimit: 5 },
                },
            },
        },
    });

    // ---------- Donat persediaan per jenis ----------
    const jenis = @json($persediaanPerJenis);
    const el = document.getElementById('grafikPersediaan');
    if (el && jenis.length) {
        // Urutan warna tetap (sudah dicek aman untuk buta warna)
        const palet = ['#0B7A55', '#F2A600', '#257DE0', '#F47230', '#6A4CE2', '#EE7FAC'];
        document.querySelectorAll('#legendPersediaan .titik').forEach(t => {
            t.style.background = palet[t.dataset.slot % palet.length];
        });
        const total = jenis.reduce((s, j) => s + j.jumlah, 0);
        new Chart(el, {
            type: 'doughnut',
            data: {
                labels: jenis.map(j => 'Telur ' + j.jenis),
                datasets: [{
                    data: total > 0 ? jenis.map(j => j.jumlah) : [1],
                    backgroundColor: total > 0 ? jenis.map((_, i) => palet[i % palet.length]) : [garis],
                    borderColor: '#fff', borderWidth: 2, hoverOffset: 4,
                }],
            },
            options: {
                responsive: true, maintainAspectRatio: false, cutout: '68%',
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        enabled: total > 0, backgroundColor: teks, padding: 10, cornerRadius: 8,
                        callbacks: { label: c => ` ${c.label}: ${angka(c.parsed)} butir (${Math.round(c.parsed / total * 100)}%)` },
                    },
                },
            },
        });
    }
})();
</script>
@endpush