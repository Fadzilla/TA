<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PanenTelur extends Model
{
    protected $table = 'panen_telur';
    protected $primaryKey = 'kode_panen';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = ['kode_panen', 'kode_user', 'kode_telur', 'tanggal', 'jumlah'];

    protected function casts(): array
    {
        return ['tanggal' => 'date', 'jumlah' => 'integer'];
    }

    public function telur()
    {
        return $this->belongsTo(Telur::class, 'kode_telur', 'kode_telur');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'kode_user', 'kode_user');
    }

    /**
     * Kode panen otomatis: PN0001, PN0002, ...
     */
    public static function generateKode(): string
    {
        $prefix = 'PN';

        $nomorTerakhir = static::where('kode_panen', 'like', $prefix . '%')
            ->pluck('kode_panen')
            ->map(fn ($kode) => (int) substr($kode, strlen($prefix)))
            ->max() ?? 0;

        return $prefix . str_pad($nomorTerakhir + 1, 4, '0', STR_PAD_LEFT);
    }
}
