<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RiwayatHarga extends Model
{
    protected $table = 'riwayat_harga';
    protected $primaryKey = 'kode_riwayat';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = ['kode_riwayat', 'kode_telur', 'tanggal', 'harga_butir', 'harga_sak'];

    protected function casts(): array
    {
        return ['tanggal' => 'date:Y-m-d', 'harga_butir' => 'integer', 'harga_sak' => 'integer'];
    }

    public function telur()
    {
        return $this->belongsTo(Telur::class, 'kode_telur', 'kode_telur');
    }

    // Kode otomatis: RH0001, RH0002, ...
    public static function generateKode(): string
    {
        $terakhir = static::orderByDesc('kode_riwayat')->value('kode_riwayat');
        $nomor    = $terakhir ? ((int) substr($terakhir, 2)) + 1 : 1;

        return 'RH' . str_pad($nomor, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Mencatat harga telur pada suatu tanggal (dipanggil saat penjualan disimpan).
     * Satu jenis telur hanya punya satu baris per hari, berisi harga butir dan harga sak.
     * Kalau di hari yang sama harganya diinput lagi, harga hari itu diperbarui.
     */
    public static function catat(string $kodeTelur, string $tanggal, string $satuan, int $harga): void
    {
        $kolom = $satuan === 'sak' ? 'harga_sak' : 'harga_butir';

        $ada = static::where('kode_telur', $kodeTelur)
            ->whereDate('tanggal', $tanggal)
            ->first();

        if ($ada) {
            $ada->update([$kolom => $harga]);
            return;
        }

        static::create([
            'kode_riwayat' => static::generateKode(),
            'kode_telur'   => $kodeTelur,
            'tanggal'      => $tanggal,
            $kolom         => $harga,
        ]);
    }
}
