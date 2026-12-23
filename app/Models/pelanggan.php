<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class pelanggan extends Model
{
    protected $table = 'pelanggan';          // bukan "pelanggans"
    protected $primaryKey = 'kode_pelanggan';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;              // tabel tidak punya created_at / updated_at

    protected $fillable = [
        'kode_pelanggan',
        'nama',
        'no_hp',
    ];
}
