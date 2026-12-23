<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penjualan extends Model
{
    protected $table = 'penjualan';
    protected $primaryKey = 'kode_penjualan';   // nomor faktur
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'kode_penjualan', 'id_transaksi', 'kode_pelanggan', 'kode_user', 'status', 'jatuh_tempo',
    ];

    public const LUNAS       = 'Lunas';
    public const BELUM_LUNAS = 'Belum Lunas';

    protected function casts(): array
    {
        return ['jatuh_tempo' => 'date'];
    }

    public function transaksi()
    {
        return $this->belongsTo(Transaksi::class, 'id_transaksi', 'id_transaksi');
    }

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class, 'kode_pelanggan', 'kode_pelanggan');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'kode_user', 'kode_user');
    }

    public function detail()
    {
        return $this->hasMany(PenjualanDetail::class, 'kode_penjualan', 'kode_penjualan');
    }

    public function pembayaran()
    {
        return $this->hasMany(PembayaranPiutang::class, 'kode_penjualan', 'kode_penjualan');
    }

    // Penjualan kredit = punya tanggal jatuh tempo
    public function getIsKreditAttribute(): bool
    {
        return $this->jatuh_tempo !== null;
    }

    // Total yang sudah dibayar lewat pembayaran piutang
    public function totalDibayar(): int
    {
        return (int) $this->pembayaran()
            ->join('transaksi', 'transaksi.id_transaksi', '=', 'pembayaran_piutang.id_transaksi')
            ->sum('transaksi.total');
    }

    public function sisaPiutang(): int
    {
        if (! $this->is_kredit) {
            return 0;
        }
        return max(0, (int) $this->transaksi->total - $this->totalDibayar());
    }

    /**
     * Nomor faktur otomatis per bulan: 001/FF/10/2026, 002/FF/10/2026, ...
     */
    public static function generateKode(\DateTimeInterface $tanggal): string
    {
        $akhiran = '/FF/' . $tanggal->format('m') . '/' . $tanggal->format('Y');

        $nomorTerakhir = static::where('kode_penjualan', 'like', '%' . $akhiran)
            ->pluck('kode_penjualan')
            ->map(fn ($kode) => (int) strtok($kode, '/'))
            ->max() ?? 0;

        return str_pad($nomorTerakhir + 1, 3, '0', STR_PAD_LEFT) . $akhiran;
    }
}
