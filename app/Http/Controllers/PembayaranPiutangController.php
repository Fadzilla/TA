<?php

namespace App\Http\Controllers;

use App\Models\JurnalUmum;
use App\Models\PembayaranPiutang;
use App\Models\Penjualan;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PembayaranPiutangController extends Controller
{
    // Menampilkan data pembayaran piutang
    public function index(Request $request)
    {
        $cari  = $request->input('cari');
        $bulan = (int) $request->input('bulan');     // 1-12, kosong = semua bulan
        $tahun = (int) $request->input('tahun');     // kosong = semua tahun

        $daftarPembayaran = PembayaranPiutang::with(['transaksi', 'penjualan.pelanggan'])
            ->join('transaksi', 'transaksi.id_transaksi', '=', 'pembayaran_piutang.id_transaksi')
            ->select('pembayaran_piutang.*')
            ->when($cari, function ($query) use ($cari) {
                $query->where(function ($q) use ($cari) {
                    $q->where('pembayaran_piutang.kode_pembayaran', 'like', "%{$cari}%")
                      ->orWhere('pembayaran_piutang.kode_penjualan', 'like', "%{$cari}%")
                      ->orWhereHas('penjualan.pelanggan', fn ($p) => $p->where('nama', 'like', "%{$cari}%"));
                });
            })
            ->when($bulan >= 1 && $bulan <= 12, fn ($q) => $q->whereMonth('transaksi.tanggal', $bulan))
            ->when($tahun, fn ($q) => $q->whereYear('transaksi.tanggal', $tahun))
            ->orderByDesc('transaksi.tanggal')
            ->orderByDesc('pembayaran_piutang.kode_pembayaran')
            ->paginate(10)
            ->withQueryString();

        // Pilihan tahun: dari tahun pembayaran paling awal sampai tahun ini
        $tanggalAwal = Transaksi::whereHas('pembayaran')->min('tanggal');
        $tahunAwal   = $tanggalAwal ? (int) substr($tanggalAwal, 0, 4) : now()->year;
        $daftarTahun = range(now()->year, min($tahunAwal, now()->year));

        return view('pembayaran.index', compact('daftarPembayaran', 'cari', 'bulan', 'tahun', 'daftarTahun'));
    }

    // Form tambah pembayaran
    public function create(Request $request)
    {
        $kodeOtomatis = PembayaranPiutang::generateKode();

        // Hanya faktur kredit yang belum lunas
        $daftarFaktur = Penjualan::with(['transaksi', 'pelanggan'])
            ->whereNotNull('jatuh_tempo')
            ->where('status', Penjualan::BELUM_LUNAS)
            ->orderBy('jatuh_tempo')
            ->get()
            ->map(function ($p) {
                $p->sisa = $p->sisaPiutang();
                return $p;
            })
            ->filter(fn ($p) => $p->sisa > 0)
            ->values();

        $dipilih = $request->input('faktur');

        return view('pembayaran.create', compact('kodeOtomatis', 'daftarFaktur', 'dipilih'));
    }

    /**
     * Menyimpan pembayaran piutang + jurnal otomatis:
     * Kas (D) pada Piutang (K)
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_penjualan' => 'required|exists:penjualan,kode_penjualan',
            'tanggal'        => 'required|date|before_or_equal:today',
            'nominal'        => 'required|integer|min:1',
            'keterangan'     => 'nullable|string|max:255',
        ], [
            'kode_penjualan.required' => 'Nomor faktur wajib dipilih.',
            'nominal.min'             => 'Nominal pembayaran minimal 1.',
        ]);

        $penjualan = Penjualan::with('transaksi')->findOrFail($validated['kode_penjualan']);
        $sisa      = $penjualan->sisaPiutang();

        if (! $penjualan->is_kredit || $sisa <= 0) {
            throw ValidationException::withMessages(['kode_penjualan' => 'Faktur ini tidak punya sisa piutang.']);
        }
        if ($validated['nominal'] > $sisa) {
            throw ValidationException::withMessages([
                'nominal' => 'Nominal melebihi sisa piutang (Rp ' . number_format($sisa, 0, ',', '.') . ').',
            ]);
        }
        if ($validated['tanggal'] < $penjualan->transaksi->tanggal->toDateString()) {
            throw ValidationException::withMessages(['tanggal' => 'Tanggal pembayaran tidak boleh sebelum tanggal penjualan.']);
        }

        // Pastikan akun 111, 112, 411, 412 ada sebelum jurnal disimpan
        JurnalUmum::pastikanAkunAda();

        $kode = DB::transaction(function () use ($validated, $penjualan, $sisa) {
            $idTransaksi = Transaksi::generateId();
            $kode        = PembayaranPiutang::generateKode();

            Transaksi::create([
                'id_transaksi' => $idTransaksi,
                'tanggal'      => $validated['tanggal'],
                'total'        => $validated['nominal'],
            ]);

            PembayaranPiutang::create([
                'kode_pembayaran' => $kode,
                'id_transaksi'    => $idTransaksi,
                'kode_penjualan'  => $penjualan->kode_penjualan,
                'keterangan'      => $validated['keterangan'] ?? null,
            ]);

            JurnalUmum::create(['id_transaksi' => $idTransaksi, 'kode_akun' => JurnalUmum::KAS,     'nominal' => $validated['nominal'], 'posisi_dr_cr' => 'Debit']);
            JurnalUmum::create(['id_transaksi' => $idTransaksi, 'kode_akun' => JurnalUmum::PIUTANG, 'nominal' => $validated['nominal'], 'posisi_dr_cr' => 'Kredit']);

            if ($validated['nominal'] >= $sisa) {
                $penjualan->update(['status' => Penjualan::LUNAS]);
            }

            return $kode;
        });

        return redirect()->route('pembayaran.index')
            ->with('success', 'Pembayaran ' . $kode . ' untuk faktur ' . $penjualan->kode_penjualan . ' berhasil disimpan.');
    }

}