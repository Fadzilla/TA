<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('panen_telur', function (Blueprint $table) {
            $table->string('kode_panen', 20)->primary();
            $table->string('kode_user', 20);
            $table->string('kode_telur', 20);
            $table->date('tanggal');
            $table->unsignedInteger('jumlah');

            $table->foreign('kode_user')->references('kode_user')->on('user')->restrictOnDelete();
            $table->foreign('kode_telur')->references('kode_telur')->on('telur')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('panen_telur');
    }
};
