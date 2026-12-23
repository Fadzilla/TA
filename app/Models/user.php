<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;

class user extends Authenticatable
{
    protected $table = 'user';               // bukan "users"
    protected $primaryKey = 'kode_user';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;              // sesuai ERD, tidak ada created_at / updated_at

    // Tabel tidak punya kolom remember_token
    protected $rememberTokenName = '';

    protected $fillable = [
        'kode_user',
        'nama',
        'username',
        'password',
    ];

    protected $hidden = [
        'password',
    ];

    // Password otomatis di-hash (dienkripsi) saat disimpan
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }
}
