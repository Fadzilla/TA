<?php

namespace App\Http\Controllers;

use App\Models\Akun;
use App\Models\JurnalUmum;
use App\Models\Pelanggan;
use App\Models\PembayaranPiutang;
use App\Models\Penjualan;
use App\Models\PenjualanDetail;
use App\Models\Telur;
use App\Models\Transaksi;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Semua laporan mengikuti format pada file Excel perancangan:
 * Jurnal Umum, Buku Besar, Laporan Penjualan, Laporan Penjualan per Jenis Telur,
 * Laporan Piutang, Kartu Piutang, Daftar Umur Piutang.
 * Semua laporan difilter per periode (bulan & tahun).
 */
class LaporanController extends Controller
{
    // Persentase estimasi piutang tak tertagih (sesuai Excel)
    private const PERSEN_TAK_TERTAGIH = [
        'belum' => 0.02,
        '1_30'  => 0.05,
        '31_60' => 0.10,
        '61_90' => 0.20,
    ];

    /* =====================================================================
     |  Jurnal Umum
     * ===================================================================== */
    public function jurnal(Request $request)
    {
        $periode = $this->periode($request);

        $daftarTransaksi = Transaksi::with(['jurnal.akun', 'penjualan', 'pembayaran'])
            ->whereBetween('tanggal', [$periode['mulai'], $periode['akhir']])
            ->orderBy('tanggal')
            ->orderBy('id_transaksi')
            ->get()
            ->each(function ($t) {
                // Debit ditulis dulu, baru kredit
                $t->setRelation('jurnal', $t->jurnal->sortBy(fn ($j) => [$j->posisi_dr_cr === 'Debit' ? 0 : 1, $j->kode_akun])->values());
            });

        $totalDebit  = $daftarTransaksi->flatMap->jurnal->where('posisi_dr_cr', 'Debit')->sum('nominal');
        $totalKredit = $daftarTransaksi->flatMap->jurnal->where('posisi_dr_cr', 'Kredit')->sum('nominal');

        return view('laporan.jurnal', compact('periode', 'daftarTransaksi', 'totalDebit', 'totalKredit'));
    }

    /* =====================================================================
     |  Buku Besar
     * ===================================================================== */
    public function bukuBesar(Request $request)
    {
        $semuaAkun = Akun::orderBy('kode_akun')->get();
        $kodeAkun  = $request->input('akun');

        // Nilai awal form filter: tanggal 1 bulan ini s/d hari ini
        $sekarang = now('Asia/Jakarta');
        $dari     = $request->input('dari', $sekarang->copy()->startOfMonth()->toDateString());
        $sampai   = $request->input('sampai', $sekarang->toDateString());

        // Tabel baru ditampilkan setelah filter tanggal & akun diterapkan (tombol Tampilkan).
        // Akun wajib dipilih (tidak ada pilihan semua akun).
        $sudahFilter = $request->filled('dari') && $request->filled('sampai')
            && $kodeAkun && $semuaAkun->contains('kode_akun', $kodeAkun);
        if (! $sudahFilter) {
            $periode = ['label' => 'belum dipilih'];
            return view('laporan.buku-besar', compact('periode', 'semuaAkun', 'kodeAkun', 'dari', 'sampai', 'sudahFilter'));
        }

        try {
            $mulai = Carbon::parse($dari)->locale('id')->startOfDay();
            $akhir = Carbon::parse($sampai)->locale('id')->endOfDay();
        } catch (\Throwable $e) {
            $mulai = $sekarang->copy()->startOfMonth()->startOfDay();
            $akhir = $sekarang->copy()->endOfDay();
        }
        if ($mulai->gt($akhir)) {
            [$mulai, $akhir] = [$akhir->copy()->startOfDay(), $mulai->copy()->endOfDay()];
        }
        $dari   = $mulai->toDateString();
        $sampai = $akhir->toDateString();

        $periode = [
            'mulai' => $mulai,
            'akhir' => $akhir,
            'label' => $mulai->format('d/m/Y') . ' s/d ' . $akhir->format('d/m/Y'),
        ];

        $daftarAkun = $semuaAkun->when($kodeAkun, fn ($c) => $c->where('kode_akun', $kodeAkun))->keyBy('kode_akun');

        // Saldo awal tiap akun = mutasi sebelum periode (debit - kredit)
        $saldo = JurnalUmum::join('transaksi', 'transaksi.id_transaksi', '=', 'jurnal_umum.id_transaksi')
            ->whereIn('jurnal_umum.kode_akun', $daftarAkun->keys())
            ->where('transaksi.tanggal', '<', $periode['mulai'])
            ->groupBy('jurnal_umum.kode_akun')
            ->selectRaw("jurnal_umum.kode_akun, SUM(CASE WHEN jurnal_umum.posisi_dr_cr = 'Debit' THEN jurnal_umum.nominal ELSE -jurnal_umum.nominal END) as saldo")
            ->pluck('saldo', 'kode_akun')
            ->map(fn ($n) => (int) $n)
            ->all();

        // Semua mutasi dalam periode, digabung jadi satu daftar urut tanggal (tidak dikelompokkan per akun)
        $mutasi = JurnalUmum::with(['akun', 'transaksi.jurnal.akun'])
            ->join('transaksi', 'transaksi.id_transaksi', '=', 'jurnal_umum.id_transaksi')
            ->whereIn('jurnal_umum.kode_akun', $daftarAkun->keys())
            ->whereBetween('transaksi.tanggal', [$periode['mulai'], $periode['akhir']])
            ->orderBy('transaksi.tanggal')
            ->orderBy('transaksi.id_transaksi')
            ->orderByRaw("CASE WHEN jurnal_umum.posisi_dr_cr = 'Debit' THEN 0 ELSE 1 END")
            ->orderBy('jurnal_umum.kode_akun')
            ->select('jurnal_umum.*', 'transaksi.tanggal')
            ->get();

        // Tanpa filter akun: saldo awal hanya untuk akun yang punya saldo / mutasi
        $akunTampil = $daftarAkun->filter(fn ($a) => $kodeAkun
            || ($saldo[$a->kode_akun] ?? 0) != 0
            || $mutasi->contains('kode_akun', $a->kode_akun));

        // Baris saldo awal pada tanggal tertentu:
        // semua akun = satu baris saldo awal keseluruhan, filter akun = saldo awal akun tersebut
        $barisSaldoAwal = function (Carbon $tanggal, string $label) use ($akunTampil, &$saldo) {
            return collect([(object) [
                'saldo_awal' => true,
                'tanggal'    => $tanggal->copy(),
                'keterangan' => $label,
                'ref'        => '',
                'debit'      => 0,
                'kredit'     => 0,
                'saldo'      => $akunTampil->sum(fn ($a) => $saldo[$a->kode_akun] ?? 0),
            ]]);
        };

        // Nama baris saldo awal: awal tahun, awal bulan, atau per tanggal tertentu
        $namaSaldoAwal = function (Carbon $tgl) {
            if ($tgl->day === 1 && $tgl->month === 1) {
                return 'Saldo awal tahun ' . $tgl->year;
            }
            return $tgl->day === 1
                ? 'Saldo awal ' . $tgl->translatedFormat('F Y')
                : 'Saldo awal per ' . $tgl->format('d/m/Y');
        };

        // Baris pertama: saldo awal pada tanggal mulai filter
        $baris = $barisSaldoAwal($periode['mulai'], $namaSaldoAwal($periode['mulai']));

        $bulanBerjalan = $periode['mulai']->format('Y-m');
        foreach ($mutasi as $j) {
            $tanggal = Carbon::parse($j->tanggal)->locale('id');

            // Rentang tanggal lebih dari sebulan: setiap ganti bulan tampilkan saldo awal bulan
            // (bulan Januari = saldo awal tahun)
            if ($tanggal->format('Y-m') !== $bulanBerjalan) {
                $bulanBerjalan = $tanggal->format('Y-m');
                $awalBulan = $tanggal->copy()->startOfMonth();
                $baris = $baris->concat($barisSaldoAwal($awalBulan, $namaSaldoAwal($awalBulan)));
            }

            $debit  = $j->posisi_dr_cr === 'Debit' ? $j->nominal : 0;
            $kredit = $j->posisi_dr_cr === 'Kredit' ? $j->nominal : 0;
            $saldo[$j->kode_akun] = ($saldo[$j->kode_akun] ?? 0) + $debit - $kredit;

            // Keterangan: filter satu akun = akun lawan; semua akun = nama akun baris ini
            $lawan = $j->transaksi->jurnal->where('posisi_dr_cr', '!=', $j->posisi_dr_cr)->sortBy('kode_akun');
            $keterangan = $kodeAkun
                ? $lawan->map(fn ($l) => $l->akun?->nama_akun)->implode(', ')
                : ($j->akun?->nama_akun ?? $j->kode_akun);

            $baris->push((object) [
                'saldo_awal' => false,
                'tanggal'    => $tanggal,
                'keterangan' => $keterangan,
                // Ref = kode transaksi (TR0001, TR0002, ...)
                'ref'        => $j->id_transaksi,
                'debit'      => $debit,
                'kredit'     => $kredit,
                // Saldo berjalan akun pada baris ini
                'saldo'      => $saldo[$j->kode_akun],
            ]);
        }

        $adaMutasi = $mutasi->isNotEmpty();

        return view('laporan.buku-besar', compact('periode', 'semuaAkun', 'kodeAkun', 'dari', 'sampai', 'sudahFilter', 'baris', 'adaMutasi'));
    }

    /* =====================================================================
     |  Laporan Penjualan
     * ===================================================================== */
    public function penjualan(Request $request)
    {
        $periode = $this->periode($request);
        $daftarPenjualan = $this->penjualanPeriode($periode);

        $ringkasan = [
            'tunai'  => $daftarPenjualan->filter(fn ($p) => ! $p->is_kredit)->sum(fn ($p) => $p->transaksi->total),
            'kredit' => $daftarPenjualan->filter(fn ($p) => $p->is_kredit)->sum(fn ($p) => $p->transaksi->total),
            'kotor'  => $daftarPenjualan->sum(fn ($p) => $p->detail->sum('subtotal')),
            'diskon' => $daftarPenjualan->sum(fn ($p) => $p->detail->sum('nominal_diskon')),
        ];
        $ringkasan['bersih'] = $ringkasan['tunai'] + $ringkasan['kredit'];

        return view('laporan.penjualan', compact('periode', 'daftarPenjualan', 'ringkasan'));
    }

    /* =====================================================================
     |  Laporan Penjualan per Jenis Telur (sortiran)
     * ===================================================================== */
    public function penjualanJenis(Request $request)
    {
        $periode = $this->periode($request);

        $terjual = PenjualanDetail::join('penjualan', 'penjualan.kode_penjualan', '=', 'penjualan_detail.kode_penjualan')
            ->join('transaksi', 'transaksi.id_transaksi', '=', 'penjualan.id_transaksi')
            ->whereBetween('transaksi.tanggal', [$periode['mulai'], $periode['akhir']])
            ->groupBy('penjualan_detail.kode_telur')
            ->selectRaw('penjualan_detail.kode_telur, SUM(penjualan_detail.jumlah) as jumlah, SUM(penjualan_detail.jumlah * penjualan_detail.harga) as total')
            ->get()
            ->keyBy('kode_telur');

        // Urutan jenis sesuai Excel
        $urutan = ['Remban', 'Super', 'Bujang', 'Putih', 'Retak', 'Pecah'];

        $daftarJenis = Telur::get()
            ->sortBy(fn ($t) => [array_search($t->jenis, $urutan) === false ? 99 : array_search($t->jenis, $urutan), $t->kode_telur])
            ->map(fn ($t) => (object) [
                'jenis'  => $t->jenis,
                'jumlah' => (int) ($terjual[$t->kode_telur]->jumlah ?? 0),
                'total'  => (int) ($terjual[$t->kode_telur]->total ?? 0),
            ])
            ->values();

        return view('laporan.penjualan-jenis', compact('periode', 'daftarJenis'));
    }

    /* =====================================================================
     |  Laporan Piutang
     * ===================================================================== */
    public function piutang(Request $request)
    {
        $periode = $this->periode($request);

        $daftarPiutang = $this->penjualanPeriode($periode)
            ->filter(fn ($p) => $p->is_kredit)
            ->map(function ($p) {
                $p->dibayar = $p->totalDibayar();
                $p->sisa    = max(0, $p->transaksi->total - $p->dibayar);
                return $p;
            })
            ->values();

        return view('laporan.piutang', compact('periode', 'daftarPiutang'));
    }

    /* =====================================================================
     |  Kartu Piutang (per pelanggan)
     * ===================================================================== */
    public function kartuPiutang(Request $request)
    {
        $periode        = $this->periode($request);
        $kodePelanggan  = $request->input('pelanggan');
        $semuaPelanggan = Pelanggan::orderBy('nama')->get();

        $daftarKartu = $semuaPelanggan
            ->when($kodePelanggan, fn ($c) => $c->where('kode_pelanggan', $kodePelanggan))
            ->map(function ($pelanggan) use ($periode) {
                $mutasi = $this->mutasiPiutang($pelanggan->kode_pelanggan);

                $saldoAwal = $mutasi->filter(fn ($m) => $m->tanggal->lt($periode['mulai']))
                    ->sum(fn ($m) => $m->debit - $m->kredit);

                $saldo = $saldoAwal;
                $baris = $mutasi->filter(fn ($m) => $m->tanggal->between($periode['mulai'], $periode['akhir']))
                    ->map(function ($m) use (&$saldo) {
                        $saldo += $m->debit - $m->kredit;
                        $m->saldo = $saldo;
                        return $m;
                    })
                    ->values();

                return (object) [
                    'pelanggan'  => $pelanggan,
                    'saldo_awal' => $saldoAwal,
                    'baris'      => $baris,
                    'saldo'      => $saldo,
                ];
            })
            ->when(! $kodePelanggan, fn ($c) => $c->filter(fn ($k) => $k->baris->isNotEmpty() || $k->saldo_awal != 0))
            ->values();

        return view('laporan.kartu-piutang', compact('periode', 'semuaPelanggan', 'kodePelanggan', 'daftarKartu'));
    }

    /* =====================================================================
     |  Daftar Umur Piutang
     * ===================================================================== */
    public function umurPiutang(Request $request)
    {
        $periode = $this->periode($request);

        // Umur dihitung per akhir periode (atau hari ini kalau periode berjalan)
        $hariIni = now('Asia/Jakarta')->startOfDay();
        $perTanggal = $periode['akhir']->copy()->startOfDay()->min($hariIni);
        if ($perTanggal->lt($periode['mulai'])) {
            $perTanggal = $periode['akhir']->copy()->startOfDay();
        }

        $kolom = array_keys(self::PERSEN_TAK_TERTAGIH);

        $daftarUmur = Penjualan::with(['transaksi', 'pelanggan', 'pembayaran.transaksi'])
            ->whereNotNull('jatuh_tempo')
            ->whereHas('transaksi', fn ($q) => $q->where('tanggal', '<=', $perTanggal->toDateString()))
            ->get()
            ->map(function ($p) use ($perTanggal) {
                $dibayar = $p->pembayaran
                    ->filter(fn ($b) => $b->transaksi->tanggal->lte($perTanggal))
                    ->sum(fn ($b) => $b->transaksi->total);
                $sisa = max(0, $p->transaksi->total - $dibayar);

                $telat = (int) $p->jatuh_tempo->copy()->startOfDay()->diffInDays($perTanggal, false);
                $p->sisa   = $sisa;
                $p->kolom  = match (true) {
                    $telat <= 0  => 'belum',
                    $telat <= 30 => '1_30',
                    $telat <= 60 => '31_60',
                    default      => '61_90',     // termasuk lebih dari 90 hari
                };
                return $p;
            })
            ->filter(fn ($p) => $p->sisa > 0)
            ->groupBy('kode_pelanggan')
            ->map(function ($faktur) use ($kolom) {
                $baris = ['pelanggan' => $faktur->first()->pelanggan, 'saldo' => $faktur->sum('sisa')];
                foreach ($kolom as $k) {
                    $baris[$k] = $faktur->where('kolom', $k)->sum('sisa');
                }
                return (object) $baris;
            })
            ->sortBy(fn ($b) => $b->pelanggan->nama)
            ->values();

        $total = ['saldo' => $daftarUmur->sum('saldo')];
        $estimasi = [];
        foreach ($kolom as $k) {
            $total[$k]    = $daftarUmur->sum($k);
            $estimasi[$k] = (int) round($total[$k] * self::PERSEN_TAK_TERTAGIH[$k]);
        }
        $persen = self::PERSEN_TAK_TERTAGIH;

        return view('laporan.umur-piutang', compact('periode', 'perTanggal', 'daftarUmur', 'total', 'estimasi', 'persen'));
    }

    /* =====================================================================
     |  Helper
     * ===================================================================== */

    // Periode dari ?bulan=10&tahun=2026, default bulan berjalan
    private function periode(Request $request): array
    {
        $sekarang = now('Asia/Jakarta');
        $bulan = (int) $request->input('bulan', $sekarang->month);
        $tahun = (int) $request->input('tahun', $sekarang->year);
        if ($bulan < 1 || $bulan > 12) {
            $bulan = $sekarang->month;
        }
        if ($tahun < 2000 || $tahun > 2100) {
            $tahun = $sekarang->year;
        }

        $mulai = Carbon::create($tahun, $bulan, 1)->locale('id');

        return [
            'bulan' => $bulan,
            'tahun' => $tahun,
            'mulai' => $mulai->copy()->startOfMonth(),
            'akhir' => $mulai->copy()->endOfMonth(),
            'label' => $mulai->translatedFormat('F Y'),
        ];
    }

    // Penjualan dalam periode, urut tanggal
    private function penjualanPeriode(array $periode)
    {
        return Penjualan::with(['transaksi', 'pelanggan', 'detail.telur'])
            ->join('transaksi', 'transaksi.id_transaksi', '=', 'penjualan.id_transaksi')
            ->whereBetween('transaksi.tanggal', [$periode['mulai'], $periode['akhir']])
            ->orderBy('transaksi.tanggal')
            ->orderBy('penjualan.kode_penjualan')
            ->select('penjualan.*')
            ->get();
    }

    // Semua mutasi piutang satu pelanggan: penjualan kredit (debit) & pembayaran (kredit)
    private function mutasiPiutang(string $kodePelanggan)
    {
        $kredit = Penjualan::with('transaksi')
            ->where('kode_pelanggan', $kodePelanggan)
            ->whereNotNull('jatuh_tempo')
            ->get()
            ->map(fn ($p) => (object) [
                'tanggal'    => $p->transaksi->tanggal,
                'urut'       => $p->id_transaksi,
                'keterangan' => $p->kode_penjualan,
                'no_akun'    => JurnalUmum::PIUTANG,
                'debit'      => $p->transaksi->total,
                'kredit'     => 0,
            ]);

        $bayar = PembayaranPiutang::with('transaksi')
            ->whereHas('penjualan', fn ($q) => $q->where('kode_pelanggan', $kodePelanggan))
            ->get()
            ->map(fn ($b) => (object) [
                'tanggal'    => $b->transaksi->tanggal,
                'urut'       => $b->id_transaksi,
                'keterangan' => $b->kode_penjualan,
                'no_akun'    => JurnalUmum::KAS,
                'debit'      => 0,
                'kredit'     => $b->transaksi->total,
            ]);

        return $kredit->concat($bayar)
            ->sortBy(fn ($m) => [$m->tanggal->toDateString(), $m->urut])
            ->values();
    }
}