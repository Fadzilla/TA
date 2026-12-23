<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PenjualanDetail extends Model
{
    protected $table = 'penjualan_detail';
    protected $primaryKey = null;          // primary key gabungan (kode_penjualan + kode_telur)
    public $incrementing = false;
    public $timestamps = false;

    // 'satuan' harus ada di sini supaya pilihan butir/sak dari form ikut tersimpan
    protected $fillable = ['kode_penjualan', 'kode_telur', 'jumlah', 'satuan', 'harga', 'nominal_diskon'];

    // Satuan penjualan telur
    public const SATUAN = 'Sak';

    protected function casts(): array
    {
        return ['jumlah' => 'integer', 'harga' => 'integer', 'nominal_diskon' => 'integer'];
    }

    public function telur()
    {
        return $this->belongsTo(Telur::class, 'kode_telur', 'kode_telur');
    }

    public function penjualan()
    {
        return $this->belongsTo(Penjualan::class, 'kode_penjualan', 'kode_penjualan');
    }

    public function getSubtotalAttribute(): int
    {
        return $this->jumlah * $this->harga;
    }
}