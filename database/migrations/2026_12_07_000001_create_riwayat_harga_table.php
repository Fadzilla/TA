<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel riwayat harga telur.
     * Satu baris = harga satu jenis telur pada satu tanggal: harga per butir dan harga per sak.
     * Terisi otomatis setiap kali penjualan disimpan.
     */
    public function up(): void
    {
        Schema::create('riwayat_harga', function (Blueprint $table) {
            $table->string('kode_riwayat', 10)->primary();     // RH0001
            $table->string('kode_telur', 10);
            $table->date('tanggal');
            $table->unsignedBigInteger('harga_butir')->nullable(); // harga per butir (kosong = belum ada penjualan per butir hari itu)
            $table->unsignedBigInteger('harga_sak')->nullable();   // harga per sak

            $table->unique(['kode_telur', 'tanggal']);
            $table->foreign('kode_telur')->references('kode_telur')->on('telur')
                  ->cascadeOnUpdate()->restrictOnDelete();
        });

        // Isi dari data penjualan yang sudah ada (harga terakhir per jenis, per tanggal)
        $data = DB::table('penjualan_detail as d')
            ->join('penjualan as p', 'p.kode_penjualan', '=', 'd.kode_penjualan')
            ->join('transaksi as t', 't.id_transaksi', '=', 'p.id_transaksi')
            ->orderBy('t.tanggal')
            ->orderBy('t.id_transaksi')
            ->get(['d.kode_telur', 't.tanggal', 'd.satuan', 'd.harga']);

        $riwayat = [];
        foreach ($data as $d) {
            $tanggal = substr((string) $d->tanggal, 0, 10);
            $kunci   = "{$d->kode_telur}|{$tanggal}";
            $riwayat[$kunci] ??= ['kode_telur' => $d->kode_telur, 'tanggal' => $tanggal, 'harga_butir' => null, 'harga_sak' => null];
            // harga yang diinput paling akhir di hari itu yang dipakai
            $kolom = ($d->satuan === 'sak') ? 'harga_sak' : 'harga_butir';
            $riwayat[$kunci][$kolom] = $d->harga;
        }

        $no = 1;
        foreach ($riwayat as $r) {
            DB::table('riwayat_harga')->insert(
                ['kode_riwayat' => 'RH' . str_pad($no++, 4, '0', STR_PAD_LEFT)] + $r
            );
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_harga');
    }
};
