<?php

namespace Database\Seeders;

use App\Models\JurnalUmum;
use App\Models\PembayaranPiutang;
use App\Models\Penjualan;
use App\Models\PenjualanDetail;
use App\Models\Telur;
use App\Models\Transaksi;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Data contoh sesuai soal transaksi di file Excel (Oktober 2026).
 * Jalankan: php artisan db:seed --class=ContohTransaksiSeeder
 */
class ContohTransaksiSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([AkunSeeder::class, TelurSeeder::class]);

        if (Penjualan::where('kode_penjualan', '001/FF/10/2026')->exists()) {
            $this->command?->warn('Data contoh Oktober 2026 sudah ada, dilewati.');
            return;
        }

        $user = DB::table('user')->value('kode_user');
        if (! $user) {
            $this->command?->error('Belum ada user. Register dulu lewat halaman /register.');
            return;
        }

        $pelanggan = [];
        foreach (['Ibu Sari', 'Agen Pak Rudi', 'Bu Nur', 'Agen Toko Barokah'] as $nama) {
            $kode = DB::table('pelanggan')->where('nama', $nama)->value('kode_pelanggan');
            if (! $kode) {
                $nomor = (DB::table('pelanggan')->where('kode_pelanggan', 'like', 'PL%')->pluck('kode_pelanggan')
                    ->map(fn ($k) => (int) substr($k, 2))->max() ?? 0) + 1;
                $kode = 'PL' . str_pad($nomor, 4, '0', STR_PAD_LEFT);
                DB::table('pelanggan')->insert(['kode_pelanggan' => $kode, 'nama' => $nama, 'no_hp' => '-']);
            }
            $pelanggan[$nama] = $kode;
        }

        $telur = Telur::pluck('kode_telur', 'jenis');

        DB::transaction(function () use ($user, $pelanggan, $telur) {
            // [tanggal, pelanggan, jatuh tempo, [[jenis, jumlah, harga, diskon]]]
            $penjualan = [
                ['2026-10-02', 'Ibu Sari', null, [['Super', 2, 57000, 0], ['Retak', 1, 47000, 0]]],
                ['2026-10-05', 'Agen Pak Rudi', '2026-10-13', [['Bujang', 20, 52000, 0], ['Remban', 10, 55000, 0]]],
                ['2026-10-09', 'Bu Nur', null, [['Bujang', 50, 52000, 300000]]],
                ['2026-10-12', 'Agen Toko Barokah', '2026-10-18', [['Super', 8, 57000, 0], ['Remban', 7, 55000, 0], ['Bujang', 10, 52000, 0]]],
            ];

            foreach ($penjualan as [$tanggal, $nama, $jatuhTempo, $items]) {
                $id     = Transaksi::generateId();
                $faktur = Penjualan::generateKode(new \DateTime($tanggal));
                $bruto  = array_sum(array_map(fn ($i) => $i[1] * $i[2], $items));
                $diskon = array_sum(array_column($items, 3));

                Transaksi::create(['id_transaksi' => $id, 'tanggal' => $tanggal, 'total' => $bruto - $diskon]);
                Penjualan::create([
                    'kode_penjualan' => $faktur, 'id_transaksi' => $id,
                    'kode_pelanggan' => $pelanggan[$nama], 'kode_user' => $user,
                    'status' => $jatuhTempo ? Penjualan::BELUM_LUNAS : Penjualan::LUNAS,
                    'jatuh_tempo' => $jatuhTempo,
                ]);
                foreach ($items as [$jenis, $jumlah, $harga, $dsk]) {
                    PenjualanDetail::create([
                        'kode_penjualan' => $faktur, 'kode_telur' => $telur[$jenis],
                        'jumlah' => $jumlah, 'harga' => $harga, 'nominal_diskon' => $dsk,
                    ]);
                }

                JurnalUmum::create(['id_transaksi' => $id, 'kode_akun' => $jatuhTempo ? JurnalUmum::PIUTANG : JurnalUmum::KAS, 'nominal' => $bruto - $diskon, 'posisi_dr_cr' => 'Debit']);
                if ($diskon > 0) {
                    JurnalUmum::create(['id_transaksi' => $id, 'kode_akun' => JurnalUmum::DISKON_PENJUALAN, 'nominal' => $diskon, 'posisi_dr_cr' => 'Debit']);
                }
                JurnalUmum::create(['id_transaksi' => $id, 'kode_akun' => JurnalUmum::PENJUALAN, 'nominal' => $bruto, 'posisi_dr_cr' => 'Kredit']);
            }

            // 13 Oktober 2026: pelunasan faktur 002/FF/10/2026 dari Agen Pak Rudi
            $id = Transaksi::generateId();
            Transaksi::create(['id_transaksi' => $id, 'tanggal' => '2026-10-13', 'total' => 1590000]);
            PembayaranPiutang::create([
                'kode_pembayaran' => PembayaranPiutang::generateKode(), 'id_transaksi' => $id,
                'kode_penjualan' => '002/FF/10/2026', 'keterangan' => 'Pelunasan faktur 002/FF/10/2026',
            ]);
            JurnalUmum::create(['id_transaksi' => $id, 'kode_akun' => JurnalUmum::KAS, 'nominal' => 1590000, 'posisi_dr_cr' => 'Debit']);
            JurnalUmum::create(['id_transaksi' => $id, 'kode_akun' => JurnalUmum::PIUTANG, 'nominal' => 1590000, 'posisi_dr_cr' => 'Kredit']);
            Penjualan::where('kode_penjualan', '002/FF/10/2026')->update(['status' => Penjualan::LUNAS]);
        });

        $this->command?->info('Data contoh Oktober 2026 berhasil dibuat.');
    }
}
