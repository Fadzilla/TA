<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Telur extends Model
{
    protected $table = 'telur';          // bukan "telurs"
    protected $primaryKey = 'kode_telur';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;          // tabel tidak punya created_at / updated_at

    protected $fillable = [
        'kode_telur',
        'jenis',
    ];

    // Pilihan jenis telur
    public const JENIS = ['Super', 'Remban', 'Bujang', 'Putih', 'Retak', 'Pecah'];
}