<?php

namespace App\Http\Controllers;

use App\Models\JurnalUmum;
use App\Models\Pelanggan;
use App\Models\Penjualan;
use App\Models\PenjualanDetail;
use App\Models\Telur;
use App\Models\RiwayatHarga;
use App\Models\Transaksi;
use App\Services\Persediaan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PenjualanController extends Controller
{
    // Diskon hanya boleh diberikan jika total telur dalam satu penjualan minimal 3.000 butir (= 100 sak)
    public const MIN_BUTIR_DISKON = 3000;

    // Menampilkan data penjualan
    public function index(Request $request)
    {
        $cari   = $request->input('cari');
        $metode = $request->input('metode');      // tunai / kredit

        $daftarPenjualan = Penjualan::with(['transaksi', 'pelanggan', 'user', 'detail.telur'])
            ->join('transaksi', 'transaksi.id_transaksi', '=', 'penjualan.id_transaksi')
            ->select('penjualan.*')
            ->when($cari, function ($query) use ($cari) {
                $query->where(function ($q) use ($cari) {
                    $q->where('penjualan.kode_penjualan', 'like', "%{$cari}%")
                      ->orWhereHas('pelanggan', fn ($p) => $p->where('nama', 'like', "%{$cari}%"));
                });
            })
            ->when($metode === 'tunai', fn ($q) => $q->whereNull('penjualan.jatuh_tempo'))
            ->when($metode === 'kredit', fn ($q) => $q->whereNotNull('penjualan.jatuh_tempo'))
            ->orderByDesc('transaksi.tanggal')
            ->orderByDesc('transaksi.id_transaksi')
            ->paginate(10)
            ->withQueryString();

        return view('penjualan.index', compact('daftarPenjualan', 'cari', 'metode'));
    }

    // Form tambah penjualan
    public function create()
    {
        $daftarPelanggan = Pelanggan::orderBy('nama')->get();
        $daftarTelur     = Telur::orderBy('kode_telur')->get();
        $fakturOtomatis  = Penjualan::generateKode(now('Asia/Jakarta'));

        // Harga terakhir tiap jenis telur PER SATUAN, untuk mengisi harga otomatis di form
        // Kunci: "TL01|sak" atau "TL01|butir"
        $hargaTerakhir = PenjualanDetail::join('penjualan', 'penjualan.kode_penjualan', '=', 'penjualan_detail.kode_penjualan')
            ->join('transaksi', 'transaksi.id_transaksi', '=', 'penjualan.id_transaksi')
            ->orderBy('transaksi.tanggal')
            ->orderBy('transaksi.id_transaksi')
            ->get(['penjualan_detail.kode_telur', 'penjualan_detail.satuan', 'penjualan_detail.harga'])
            ->mapWithKeys(fn ($d) => [$d->kode_telur . '|' . $d->satuan => $d->harga]);

        $stok = Persediaan::stokPerKode();

        return view('penjualan.create', compact('daftarPelanggan', 'daftarTelur', 'fakturOtomatis', 'hargaTerakhir', 'stok'));
    }

    /**
     * Menyimpan penjualan + detail + jurnal otomatis.
     *
     * Tunai : Kas (D) [+ Diskon Penjualan (D)] pada Penjualan (K)
     * Kredit: Piutang (D) [+ Diskon Penjualan (D)] pada Penjualan (K)
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal'                => 'required|date|before_or_equal:today',
            'kode_pelanggan'         => 'required|exists:pelanggan,kode_pelanggan',
            'metode'                 => 'required|in:tunai,kredit',
            'jatuh_tempo'            => 'nullable|required_if:metode,kredit|date|after_or_equal:tanggal',
            'items'                  => 'required|array|min:1',
            'items.*.kode_telur'     => 'required|distinct|exists:telur,kode_telur',
            'items.*.satuan'         => 'required|in:' . implode(',', Persediaan::SATUAN),
            'items.*.jumlah'         => 'required|integer|min:1',
            'items.*.harga'          => 'required|integer|min:1',
            'diskon'                 => 'nullable|integer|min:0',
        ], [
            'kode_pelanggan.required'      => 'Pelanggan wajib dipilih.',
            'jatuh_tempo.required_if'      => 'Tanggal jatuh tempo wajib diisi untuk penjualan kredit.',
            'jatuh_tempo.after_or_equal'   => 'Jatuh tempo tidak boleh sebelum tanggal penjualan.',
            'items.required'               => 'Minimal satu jenis telur harus diisi.',
            'items.*.kode_telur.required'  => 'Jenis telur wajib dipilih.',
            'items.*.kode_telur.distinct'  => 'Jenis telur yang sama tidak boleh dipilih dua kali.',
            'items.*.satuan.required'      => 'Satuan wajib dipilih.',
            'items.*.satuan.in'            => 'Satuan harus butir atau sak.',
            'items.*.jumlah.min'           => 'Jumlah minimal 1.',
            'items.*.harga.min'            => 'Harga minimal 1.',
        ]);

        $tanggal = Carbon::parse($validated['tanggal']);
        $kredit  = $validated['metode'] === 'kredit';

        // Hitung total (harga = harga per satuan yang dipilih: per sak atau per butir)
        $bruto      = 0;
        $totalButir = 0;
        foreach ($validated['items'] as $item) {
            $bruto      += $item['jumlah'] * $item['harga'];
            $totalButir += Persediaan::keButir((int) $item['jumlah'], $item['satuan']);
        }

        // Diskon untuk keseluruhan penjualan (bukan per jenis telur)
        $diskon = (int) ($validated['diskon'] ?? 0);
        if ($diskon > 0 && $totalButir < self::MIN_BUTIR_DISKON) {
            throw ValidationException::withMessages([
                'diskon' => 'Diskon hanya untuk penjualan dengan total minimal 3.000 butir (100 sak).',
            ]);
        }
        if ($diskon > $bruto) {
            throw ValidationException::withMessages([
                'diskon' => 'Diskon tidak boleh lebih besar dari total harga.',
            ]);
        }
        $netto = $bruto - $diskon;

        // Cek stok real time (dalam butir): 1 sak = 30 butir
        $stok = Persediaan::stokPerKode();
        $namaJenis = Telur::pluck('jenis', 'kode_telur');
        foreach ($validated['items'] as $i => $item) {
            $tersedia = max(0, $stok[$item['kode_telur']] ?? 0);
            $butir    = Persediaan::keButir((int) $item['jumlah'], $item['satuan']);
            if ($butir > $tersedia) {
                throw ValidationException::withMessages([
                    "items.$i.jumlah" => 'Stok ' . ($namaJenis[$item['kode_telur']] ?? $item['kode_telur'])
                        . ' tidak cukup. Tersedia ' . number_format($tersedia, 0, ',', '.') . ' butir'
                        . ' (' . intdiv($tersedia, Persediaan::ISI_SAK) . ' sak).',
                ]);
            }
        }

        // Pastikan akun 111, 112, 411, 412 ada sebelum jurnal disimpan
        JurnalUmum::pastikanAkunAda();

        $faktur = DB::transaction(function () use ($validated, $tanggal, $kredit, $bruto, $diskon, $netto) {
            $idTransaksi = Transaksi::generateId();
            $faktur      = Penjualan::generateKode($tanggal);

            Transaksi::create([
                'id_transaksi' => $idTransaksi,
                'tanggal'      => $tanggal->toDateString(),
                'total'        => $netto,
            ]);

            Penjualan::create([
                'kode_penjualan' => $faktur,
                'id_transaksi'   => $idTransaksi,
                'kode_pelanggan' => $validated['kode_pelanggan'],
                'kode_user'      => auth()->user()->kode_user,
                'status'         => $kredit ? Penjualan::BELUM_LUNAS : Penjualan::LUNAS,
                'jatuh_tempo'    => $kredit ? $validated['jatuh_tempo'] : null,
            ]);

            foreach (array_values($validated['items']) as $urut => $item) {
                PenjualanDetail::create([
                    'kode_penjualan' => $faktur,
                    'kode_telur'     => $item['kode_telur'],
                    'jumlah'         => $item['jumlah'],
                    'satuan'         => $item['satuan'],
                    'harga'          => $item['harga'],
                    // Diskon keseluruhan disimpan sekali saja (di baris pertama) supaya total diskon tetap benar
                    'nominal_diskon' => $urut === 0 ? $diskon : 0,
                ]);

                // Catat harga ke riwayat harga telur (per jenis, per hari, per satuan)
                RiwayatHarga::catat($item['kode_telur'], $tanggal->toDateString(), $item['satuan'], (int) $item['harga']);
            }

            // Jurnal otomatis
            $jurnal = [
                [$kredit ? JurnalUmum::PIUTANG : JurnalUmum::KAS, $netto, 'Debit'],
            ];
            if ($diskon > 0) {
                $jurnal[] = [JurnalUmum::DISKON_PENJUALAN, $diskon, 'Debit'];
            }
            $jurnal[] = [JurnalUmum::PENJUALAN, $bruto, 'Kredit'];

            foreach ($jurnal as [$akun, $nominal, $posisi]) {
                JurnalUmum::create([
                    'id_transaksi' => $idTransaksi,
                    'kode_akun'    => $akun,
                    'nominal'      => $nominal,
                    'posisi_dr_cr' => $posisi,
                ]);
            }

            return $faktur;
        });

        return redirect()->route('penjualan.index')
            ->with('success', 'Penjualan dengan faktur ' . $faktur . ' berhasil disimpan.');
    }
}