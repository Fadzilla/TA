<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Akun extends Model
{
    protected $table = 'akun';               // bukan "akuns"
    protected $primaryKey = 'kode_akun';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;              // sesuai ERD, tidak ada created_at / updated_at

    protected $fillable = [
        'kode_akun',
        'nama_akun',
        'jenis_akun',
        'posisi_nominal',
    ];

    // Pilihan untuk form
    public const JENIS  = ['Aset', 'Kewajiban', 'Modal', 'Pendapatan', 'Beban'];

    public const HEADER = [
        'Harta'      => 1,
        'Kewajiban'  => 2,
        'Modal'      => 3,
        'Pendapatan' => 4,
        'Beban'      => 5,
    ];
    public const POSISI = ['Debit', 'Kredit'];
}