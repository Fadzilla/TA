<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PembayaranPiutang extends Model
{
    protected $table = 'pembayaran_piutang';
    protected $primaryKey = 'kode_pembayaran';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = ['kode_pembayaran', 'id_transaksi', 'kode_penjualan', 'keterangan'];

    public function transaksi()
    {
        return $this->belongsTo(Transaksi::class, 'id_transaksi', 'id_transaksi');
    }

    public function penjualan()
    {
        return $this->belongsTo(Penjualan::class, 'kode_penjualan', 'kode_penjualan');
    }

    /**
     * Kode pembayaran otomatis: PB0001, PB0002, ...
     */
    public static function generateKode(): string
    {
        $prefix = 'PB';

        $nomorTerakhir = static::where('kode_pembayaran', 'like', $prefix . '%')
            ->pluck('kode_pembayaran')
            ->map(fn ($kode) => (int) substr($kode, strlen($prefix)))
            ->max() ?? 0;

        return $prefix . str_pad($nomorTerakhir + 1, 4, '0', STR_PAD_LEFT);
    }
}
