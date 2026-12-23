<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class JurnalUmum extends Model
{
    protected $table = 'jurnal_umum';
    protected $primaryKey = null;          // primary key gabungan (id_transaksi + kode_akun)
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = ['id_transaksi', 'kode_akun', 'nominal', 'posisi_dr_cr'];

    // Kode akun yang dipakai jurnal otomatis (sesuai COA)
    public const KAS               = '111';
    public const PIUTANG           = '112';
    public const PENJUALAN         = '411';
    public const DISKON_PENJUALAN  = '412';

    // Data akun yang wajib ada agar jurnal otomatis bisa disimpan (sesuai COA)
    public const AKUN_WAJIB = [
        ['kode_akun' => '111', 'nama_akun' => 'Kas',              'jenis_akun' => 'Harta',      'posisi_nominal' => 'Debit'],
        ['kode_akun' => '112', 'nama_akun' => 'Piutang',          'jenis_akun' => 'Harta',      'posisi_nominal' => 'Debit'],
        ['kode_akun' => '411', 'nama_akun' => 'Penjualan',        'jenis_akun' => 'Pendapatan', 'posisi_nominal' => 'Kredit'],
        ['kode_akun' => '412', 'nama_akun' => 'Diskon Penjualan', 'jenis_akun' => 'Pendapatan', 'posisi_nominal' => 'Debit'],
    ];

    /**
     * Menambahkan akun COA yang belum ada di tabel akun (akun yang sudah ada tidak diubah).
     * Dipanggil sebelum menyimpan jurnal supaya tidak gagal karena foreign key.
     */
    public static function pastikanAkunAda(): void
    {
        DB::table('akun')->insertOrIgnore(self::AKUN_WAJIB);
    }

    protected function casts(): array
    {
        return ['nominal' => 'integer'];
    }

    public function akun()
    {
        return $this->belongsTo(Akun::class, 'kode_akun', 'kode_akun');
    }

    public function transaksi()
    {
        return $this->belongsTo(Transaksi::class, 'id_transaksi', 'id_transaksi');
    }
}
