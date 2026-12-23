<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $table = 'transaksi';
    protected $primaryKey = 'id_transaksi';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = ['id_transaksi', 'tanggal', 'total'];

    protected function casts(): array
    {
        return ['tanggal' => 'date', 'total' => 'integer'];
    }

    public function jurnal()
    {
        return $this->hasMany(JurnalUmum::class, 'id_transaksi', 'id_transaksi');
    }

    public function penjualan()
    {
        return $this->hasOne(Penjualan::class, 'id_transaksi', 'id_transaksi');
    }

    public function pembayaran()
    {
        return $this->hasOne(PembayaranPiutang::class, 'id_transaksi', 'id_transaksi');
    }

    /**
     * Membuat id transaksi otomatis: TR0001, TR0002, ...
     */
    public static function generateId(): string
    {
        $prefix = 'TR';

        $nomorTerakhir = static::where('id_transaksi', 'like', $prefix . '%')
            ->pluck('id_transaksi')
            ->map(fn ($id) => (int) substr($id, strlen($prefix)))
            ->max() ?? 0;

        return $prefix . str_pad($nomorTerakhir + 1, 4, '0', STR_PAD_LEFT);
    }
}
