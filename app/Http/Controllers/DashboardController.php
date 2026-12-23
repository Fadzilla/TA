<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use App\Models\Telur;
use App\Services\Persediaan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Dashboard F3 Family Farm.
 *
 * Semua jumlah telur dihitung dalam BUTIR (penjualan satuan sak dikali 30, lihat App\Services\Persediaan).
 * Data panen, penjualan, dan piutang diambil dari tabel transaksi
 * (panen_telur, penjualan, penjualan_detail, transaksi, pembayaran_piutang).
 * Selama tabel-tabel itu BELUM dibuat, dashboard tetap tampil dengan angka 0
 * dan tidak error.
 */
class DashboardController extends Controller
{
    private const RENTANG = [7, 14, 30];

    public function index(Request $request)
    {
        $sekarang = now('Asia/Jakarta')->locale('id');
        $hariIni  = $sekarang->copy()->startOfDay();

        // Rentang grafik: 7 / 14 / 30 hari terakhir
        $rentang = (int) $request->input('rentang', 7);
        if (! in_array($rentang, self::RENTANG, true)) {
            $rentang = 7;
        }

        // Sapaan sesuai jam
        $jam = (int) $sekarang->format('H');
        $sapaan = match (true) {
            $jam < 11 => 'Selamat pagi',
            $jam < 15 => 'Selamat siang',
            $jam < 18 => 'Selamat sore',
            default   => 'Selamat malam',
        };

        // ---------- Deret tanggal ----------
        $hariSekarang   = $this->deretTanggal($hariIni, $rentang);                       // periode ini
        $hariSebelumnya = $this->deretTanggal($hariIni->copy()->subDays($rentang), $rentang); // periode sebelumnya
        $sparkHari      = $this->deretTanggal($hariIni, 7);                              // sparkline kartu

        // ---------- Penjualan (butir per hari) ----------
        $penjualanHarian = $this->penjualanPerHari(
            $hariIni->copy()->subDays($rentang * 2 - 1), $hariIni
        );
        $grafikIni      = $hariSekarang->map(fn ($t) => (int) ($penjualanHarian[$t] ?? 0));
        $grafikSebelum  = $hariSebelumnya->map(fn ($t) => (int) ($penjualanHarian[$t] ?? 0));

        $penjualanHariIni   = (int) ($penjualanHarian[$hariIni->toDateString()] ?? 0);
        $penjualanKemarin   = (int) ($penjualanHarian[$hariIni->copy()->subDay()->toDateString()] ?? 0);
        $sparkPenjualan     = $sparkHari->map(fn ($t) => (int) ($penjualanHarian[$t] ?? 0));

        // ---------- Persediaan telur ----------
        $persediaanPerJenis = $this->persediaanPerJenis();
        $totalPersediaan    = $persediaanPerJenis->sum('jumlah');
        $sparkPersediaan    = $this->persediaanPerHari($sparkHari);
        $persediaanKemarin  = $sparkPersediaan->count() > 1 ? $sparkPersediaan[$sparkPersediaan->count() - 2] : 0;

        // ---------- Piutang ----------
        $sparkPiutang   = $this->piutangPerHari($sparkHari);
        $totalPiutang   = (int) ($sparkPiutang->last() ?? 0);
        $piutangKemarin = $sparkPiutang->count() > 1 ? $sparkPiutang[$sparkPiutang->count() - 2] : 0;

        // ---------- Kartu ringkasan ----------
        $kartu = [
            [
                'judul'  => 'Total Persediaan Telur',
                'ikon'   => 'bi-egg-fill',
                'nilai'  => number_format($totalPersediaan, 0, ',', '.'),
                'satuan' => 'butir',
                'tren'   => $this->persen($totalPersediaan, $persediaanKemarin),
                'naikBaik' => true,
                'spark'  => $sparkPersediaan->values(),
            ],
            [
                'judul'  => 'Total Penjualan Hari Ini',
                'ikon'   => 'bi-cart3',
                'nilai'  => number_format($penjualanHariIni, 0, ',', '.'),
                'satuan' => 'butir',
                'tren'   => $this->persen($penjualanHariIni, $penjualanKemarin),
                'naikBaik' => true,
                'spark'  => $sparkPenjualan->values(),
            ],
            [
                'judul'  => 'Total Piutang',
                'ikon'   => 'bi-wallet2',
                'nilai'  => 'Rp ' . number_format($totalPiutang, 0, ',', '.'),
                'satuan' => '',
                'tren'   => $this->persen($totalPiutang, $piutangKemarin),
                'naikBaik' => false,      // piutang naik = kurang baik
                'spark'  => $sparkPiutang->values(),
            ],
            [
                'judul'  => 'Jumlah Pelanggan',
                'ikon'   => 'bi-people-fill',
                'nilai'  => number_format(Pelanggan::count(), 0, ',', '.'),
                'satuan' => 'orang',
                'tren'   => null,         // tabel pelanggan tidak punya tanggal
                'naikBaik' => true,
                'spark'  => collect(),
            ],
        ];

        return view('dashboard', [
            'sapaan'             => $sapaan,
            'tanggal'            => $sekarang->translatedFormat('l, d F Y'),
            'kartu'              => $kartu,
            'rentang'            => $rentang,
            'pilihanRentang'     => self::RENTANG,
            'labelGrafik'        => $hariSekarang->map(fn ($t) => $this->labelHari($t, $rentang))->values(),
            'grafikIni'          => $grafikIni->values(),
            'grafikSebelum'      => $grafikSebelum->values(),
            'adaPenjualan'       => $grafikIni->sum() + $grafikSebelum->sum() > 0,
            'persediaanPerJenis' => $persediaanPerJenis->values(),
            'totalPersediaan'    => $totalPersediaan,
            'aktivitas'          => $this->aktivitasTerbaru($hariIni),
        ]);
    }

    /* =====================================================================
     |  Helper
     * ===================================================================== */

    // Daftar tanggal (Y-m-d) sebanyak $jumlah hari, berakhir di $akhir
    private function deretTanggal(Carbon $akhir, int $jumlah)
    {
        return collect(range($jumlah - 1, 0))
            ->map(fn ($mundur) => $akhir->copy()->subDays($mundur)->toDateString());
    }

    private function labelHari(string $tanggal, int $rentang): string
    {
        $c = Carbon::parse($tanggal)->locale('id');
        return $rentang <= 7 ? $c->translatedFormat('D') : $c->translatedFormat('d M');
    }

    // Persentase perubahan; null kalau pembandingnya 0 (tidak bisa dihitung)
    private function persen(float $sekarang, float $sebelum): ?float
    {
        if ($sebelum == 0) {
            return null;
        }
        return round(($sekarang - $sebelum) / $sebelum * 100, 1);
    }

    private function adaTabel(string ...$tabel): bool
    {
        foreach ($tabel as $t) {
            if (! Schema::hasTable($t)) {
                return false;
            }
        }
        return true;
    }

    // Jumlah butir terjual per tanggal: [ 'Y-m-d' => jumlah ]
    private function penjualanPerHari(Carbon $mulai, Carbon $akhir)
    {
        return rescue(function () use ($mulai, $akhir) {
            if (! $this->adaTabel('penjualan', 'penjualan_detail', 'transaksi')) {
                return collect();
            }
            return DB::table('penjualan_detail as d')
                ->join('penjualan as p', 'p.kode_penjualan', '=', 'd.kode_penjualan')
                ->join('transaksi as t', 't.id_transaksi', '=', 'p.id_transaksi')
                ->whereBetween(DB::raw('DATE(t.tanggal)'), [$mulai->toDateString(), $akhir->toDateString()])
                ->groupBy(DB::raw('DATE(t.tanggal)'))
                ->selectRaw('DATE(t.tanggal) as tgl, SUM(' . Persediaan::ekspresiButir('d') . ') as total')
                ->pluck('total', 'tgl');
        }, collect(), false);
    }

    // Stok sekarang per jenis telur = total panen - total terjual
    private function persediaanPerJenis()
    {
        $panen = rescue(fn () => $this->adaTabel('panen_telur')
            ? DB::table('panen_telur')->groupBy('kode_telur')->selectRaw('kode_telur, SUM(jumlah) as total')->pluck('total', 'kode_telur')
            : collect(), collect(), false);

        $terjual = rescue(fn () => $this->adaTabel('penjualan_detail')
            ? DB::table('penjualan_detail')->groupBy('kode_telur')->selectRaw('kode_telur, SUM(' . Persediaan::ekspresiButir() . ') as total')->pluck('total', 'kode_telur')
            : collect(), collect(), false);

        return Telur::orderBy('kode_telur')->get()->map(fn ($t) => [
            'jenis'  => $t->jenis,
            'jumlah' => max(0, (int) ($panen[$t->kode_telur] ?? 0) - (int) ($terjual[$t->kode_telur] ?? 0)),
        ]);
    }

    // Total stok di akhir setiap tanggal (untuk sparkline & tren)
    private function persediaanPerHari($tanggal)
    {
        return rescue(function () use ($tanggal) {
            if (! $this->adaTabel('panen_telur')) {
                return $tanggal->map(fn () => 0);
            }
            $adaJual = $this->adaTabel('penjualan', 'penjualan_detail', 'transaksi');

            return $tanggal->map(function ($tgl) use ($adaJual) {
                $masuk = (int) DB::table('panen_telur')->whereDate('tanggal', '<=', $tgl)->sum('jumlah');
                $keluar = $adaJual
                    ? (int) DB::table('penjualan_detail as d')
                        ->join('penjualan as p', 'p.kode_penjualan', '=', 'd.kode_penjualan')
                        ->join('transaksi as t', 't.id_transaksi', '=', 'p.id_transaksi')
                        ->whereDate('t.tanggal', '<=', $tgl)
                        ->sum(DB::raw(Persediaan::ekspresiButir('d')))
                    : 0;
                return max(0, $masuk - $keluar);
            });
        }, $tanggal->map(fn () => 0), false);
    }

    /**
     * Sisa piutang di akhir setiap tanggal.
     * Penjualan kredit = penjualan yang punya jatuh_tempo.
     * Sisa piutang = total penjualan kredit s.d. tanggal itu - total pembayaran s.d. tanggal itu.
     */
    private function piutangPerHari($tanggal)
    {
        return rescue(function () use ($tanggal) {
            if (! $this->adaTabel('penjualan', 'penjualan_detail', 'transaksi')) {
                return $tanggal->map(fn () => 0);
            }
            $adaBayar = $this->adaTabel('pembayaran_piutang');

            return $tanggal->map(function ($tgl) use ($adaBayar) {
                $kredit = (int) DB::table('penjualan_detail as d')
                    ->join('penjualan as p', 'p.kode_penjualan', '=', 'd.kode_penjualan')
                    ->join('transaksi as t', 't.id_transaksi', '=', 'p.id_transaksi')
                    ->whereNotNull('p.jatuh_tempo')
                    ->whereDate('t.tanggal', '<=', $tgl)
                    ->sum(DB::raw('d.jumlah * d.harga - COALESCE(d.nominal_diskon, 0)'));

                $bayar = $adaBayar
                    ? (int) DB::table('pembayaran_piutang as b')
                        ->join('transaksi as t', 't.id_transaksi', '=', 'b.id_transaksi')
                        ->whereDate('t.tanggal', '<=', $tgl)
                        ->sum('t.total')
                    : 0;

                return max(0, $kredit - $bayar);
            });
        }, $tanggal->map(fn () => 0), false);
    }

    // Gabungan 5 aktivitas terbaru: penjualan, panen, pembayaran piutang
    private function aktivitasTerbaru(Carbon $hariIni)
    {
        $semua = collect();

        $semua = $semua->merge(rescue(fn () => $this->adaTabel('penjualan', 'penjualan_detail', 'transaksi', 'pelanggan')
            ? DB::table('penjualan as p')
                ->join('transaksi as t', 't.id_transaksi', '=', 'p.id_transaksi')
                ->leftJoin('pelanggan as pl', 'pl.kode_pelanggan', '=', 'p.kode_pelanggan')
                ->leftJoin('penjualan_detail as d', 'd.kode_penjualan', '=', 'p.kode_penjualan')
                ->groupBy('p.kode_penjualan', 't.tanggal', 'pl.nama')
                ->selectRaw('t.tanggal, pl.nama, SUM(' . Persediaan::ekspresiButir('d') . ') as jumlah')
                ->orderByDesc('t.tanggal')->limit(5)->get()
                ->map(fn ($r) => [
                    'tanggal' => $r->tanggal,
                    'ikon'    => 'bi-cart3',
                    'teks'    => 'Penjualan telur ' . number_format($r->jumlah, 0, ',', '.') . ' butir kepada ' . ($r->nama ?? '-'),
                ])
            : collect(), collect(), false));

        $semua = $semua->merge(rescue(fn () => $this->adaTabel('panen_telur')
            ? DB::table('panen_telur as pt')
                ->leftJoin('telur as tl', 'tl.kode_telur', '=', 'pt.kode_telur')
                ->select('pt.tanggal', 'pt.jumlah', 'tl.jenis')
                ->orderByDesc('pt.tanggal')->limit(5)->get()
                ->map(fn ($r) => [
                    'tanggal' => $r->tanggal,
                    'ikon'    => 'bi-basket',
                    'teks'    => 'Pencatatan panen telur ' . ($r->jenis ?? '') . ' ' . number_format($r->jumlah, 0, ',', '.') . ' butir',
                ])
            : collect(), collect(), false));

        $semua = $semua->merge(rescue(fn () => $this->adaTabel('pembayaran_piutang', 'penjualan', 'transaksi', 'pelanggan')
            ? DB::table('pembayaran_piutang as b')
                ->join('transaksi as t', 't.id_transaksi', '=', 'b.id_transaksi')
                ->leftJoin('penjualan as p', 'p.kode_penjualan', '=', 'b.kode_penjualan')
                ->leftJoin('pelanggan as pl', 'pl.kode_pelanggan', '=', 'p.kode_pelanggan')
                ->select('t.tanggal', 'pl.nama')
                ->orderByDesc('t.tanggal')->limit(5)->get()
                ->map(fn ($r) => [
                    'tanggal' => $r->tanggal,
                    'ikon'    => 'bi-cash-coin',
                    'teks'    => 'Pembayaran piutang dari ' . ($r->nama ?? '-'),
                ])
            : collect(), collect(), false));

        return $semua->sortByDesc('tanggal')->take(5)->map(function ($a) use ($hariIni) {
            $tgl = Carbon::parse($a['tanggal'])->locale('id');
            $a['waktu'] = match ($tgl->toDateString()) {
                $hariIni->toDateString()                 => 'Hari ini',
                $hariIni->copy()->subDay()->toDateString() => 'Kemarin',
                default                                  => $tgl->translatedFormat('d F Y'),
            };
            return $a;
        })->values();
    }
}