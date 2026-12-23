<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penjualan', function (Blueprint $table) {
            $table->string('kode_penjualan', 20)->primary();   // nomor faktur, contoh 001/FF/10/2026
            $table->string('id_transaksi', 20)->unique();
            $table->string('kode_pelanggan', 20);
            $table->string('kode_user', 20);
            $table->string('status', 20);                     // Lunas / Belum Lunas
            $table->date('jatuh_tempo')->nullable();          // terisi = penjualan kredit

            $table->foreign('id_transaksi')->references('id_transaksi')->on('transaksi')->cascadeOnDelete();
            $table->foreign('kode_pelanggan')->references('kode_pelanggan')->on('pelanggan')->restrictOnDelete();
            $table->foreign('kode_user')->references('kode_user')->on('user')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penjualan');
    }
};
