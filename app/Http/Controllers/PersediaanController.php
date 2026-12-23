<?php

namespace App\Http\Controllers;

use App\Services\Persediaan;

/**
 * Persediaan telur tidak disimpan di tabel tersendiri (tidak ada di ERD),
 * tetapi dihitung langsung dari transaksi (real time):
 *   stok = total panen (panen_telur) - total terjual (penjualan_detail)
 */
class PersediaanController extends Controller
{
    // Tabel jenis telur & jumlah persediaan yang tersedia
    public function index()
    {
        $daftarStok = Persediaan::daftar();

        return view('persediaan.index', compact('daftarStok'));
    }

    // Stok saat ini dalam JSON (dipakai form penjualan & tabel persediaan agar angka selalu terbaru)
    public function stok()
    {
        return response()->json([
            'waktu' => now('Asia/Jakarta')->format('H:i:s'),
            'stok'  => Persediaan::daftar(),
        ]);
    }
}
