<?php

namespace App\Services;

use App\Models\Telur;
use Illuminate\Support\Facades\DB;

/**
 * Persediaan telur dihitung langsung dari transaksi (real time), SELALU dalam BUTIR:
 *
 *   stok = total panen (panen_telur.jumlah, sudah dalam butir)
 *        - total terjual (penjualan_detail, dikonversi ke butir sesuai kolom satuan)
 *
 * 1 sak = 30 butir.
 */
class Persediaan
{
    public const ISI_SAK = 30;
    public const SATUAN  = ['butir', 'sak'];

    /**
     * Mengubah jumlah dalam satuan tertentu menjadi butir.
     * Contoh: keButir(2, 'sak') = 60, keButir(10, 'butir') = 10
     */
    public static function keButir(int $jumlah, string $satuan): int
    {
        return $satuan === 'sak' ? $jumlah * self::ISI_SAK : $jumlah;
    }

    /**
     * Potongan SQL untuk menghitung jumlah butir di tabel penjualan_detail.
     * $alias = nama/alias tabel penjualan_detail di query (misalnya 'd').
     */
    public static function ekspresiButir(string $alias = 'penjualan_detail'): string
    {
        return "CASE WHEN {$alias}.satuan = 'sak' THEN {$alias}.jumlah * " . self::ISI_SAK
             . " ELSE {$alias}.jumlah END";
    }

    /**
     * Stok saat ini per kode telur (dalam butir): [ 'TL01' => 450, ... ]
     */
    public static function stokPerKode(): array
    {
        $masuk = DB::table('panen_telur')
            ->groupBy('kode_telur')
            ->selectRaw('kode_telur, SUM(jumlah) as total')
            ->pluck('total', 'kode_telur');

        $keluar = DB::table('penjualan_detail')
            ->groupBy('kode_telur')
            ->selectRaw('kode_telur, SUM(' . self::ekspresiButir() . ') as total')
            ->pluck('total', 'kode_telur');

        return Telur::orderBy('kode_telur')->pluck('kode_telur')
            ->mapWithKeys(fn ($kode) => [
                $kode => (int) ($masuk[$kode] ?? 0) - (int) ($keluar[$kode] ?? 0),
            ])
            ->all();
    }

    /**
     * Daftar persediaan lengkap per jenis telur (dipakai halaman Persediaan & JSON stok).
     */
    public static function daftar(): array
    {
        $masuk = DB::table('panen_telur')
            ->groupBy('kode_telur')
            ->selectRaw('kode_telur, SUM(jumlah) as total')
            ->pluck('total', 'kode_telur');

        $keluar = DB::table('penjualan_detail')
            ->groupBy('kode_telur')
            ->selectRaw('kode_telur, SUM(' . self::ekspresiButir() . ') as total')
            ->pluck('total', 'kode_telur');

        return Telur::orderBy('kode_telur')->get()->map(function ($t) use ($masuk, $keluar) {
            $totalMasuk  = (int) ($masuk[$t->kode_telur] ?? 0);
            $totalKeluar = (int) ($keluar[$t->kode_telur] ?? 0);
            $stok        = $totalMasuk - $totalKeluar;

            return [
                'kode_telur' => $t->kode_telur,
                'jenis'      => $t->jenis,
                'masuk'      => $totalMasuk,                                // butir
                'keluar'     => $totalKeluar,                               // butir
                'stok'       => $stok,                                      // butir
                'stok_sak'   => intdiv(max(0, $stok), self::ISI_SAK),       // sak utuh
                'sisa_butir' => max(0, $stok) % self::ISI_SAK,              // sisa butir di luar sak
            ];
        })->values()->all();
    }
}