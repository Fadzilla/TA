<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jurnal_umum', function (Blueprint $table) {
            $table->string('id_transaksi', 20);
            $table->string('kode_akun', 20);
            $table->unsignedBigInteger('nominal');
            $table->string('posisi_dr_cr', 10);      // Debit / Kredit

            $table->primary(['id_transaksi', 'kode_akun']);
            $table->foreign('id_transaksi')->references('id_transaksi')->on('transaksi')->cascadeOnDelete();
            $table->foreign('kode_akun')->references('kode_akun')->on('akun')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jurnal_umum');
    }
};
