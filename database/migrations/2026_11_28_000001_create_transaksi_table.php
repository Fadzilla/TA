<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Induk semua transaksi yang menghasilkan jurnal (penjualan & pembayaran piutang)
        Schema::create('transaksi', function (Blueprint $table) {
            $table->string('id_transaksi', 20)->primary();
            $table->date('tanggal');
            $table->unsignedBigInteger('total')->default(0);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaksi');
    }
};
