<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penjualan_detail', function (Blueprint $table) {
            $table->string('kode_penjualan', 20);
            $table->string('kode_telur', 20);
            $table->unsignedInteger('jumlah');                  // sesuai satuan yang dipilih
            $table->string('satuan', 10)->default('butir');     // 'butir' atau 'sak' (1 sak = 30 butir)
            $table->unsignedBigInteger('harga');                // harga per satuan yang dipilih
            $table->unsignedBigInteger('nominal_diskon')->default(0);

            $table->primary(['kode_penjualan', 'kode_telur']);
            $table->foreign('kode_penjualan')->references('kode_penjualan')->on('penjualan')->cascadeOnDelete();
            $table->foreign('kode_telur')->references('kode_telur')->on('telur')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penjualan_detail');
    }
};