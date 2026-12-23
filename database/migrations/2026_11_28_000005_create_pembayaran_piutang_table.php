<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembayaran_piutang', function (Blueprint $table) {
            $table->string('kode_pembayaran', 20)->primary();
            $table->string('id_transaksi', 20)->unique();
            $table->string('kode_penjualan', 20);
            $table->string('keterangan', 255)->nullable();

            $table->foreign('id_transaksi')->references('id_transaksi')->on('transaksi')->cascadeOnDelete();
            $table->foreign('kode_penjualan')->references('kode_penjualan')->on('penjualan')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayaran_piutang');
    }
};
