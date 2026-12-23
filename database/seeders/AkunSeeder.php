<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\JurnalUmum;

class AkunSeeder extends Seeder
{
    /**
     * Akun sesuai COA perancangan. Dipakai jurnal otomatis penjualan & pembayaran.
     * Akun yang sudah ada tidak ditimpa.
     */
    public function run(): void
    {
        JurnalUmum::pastikanAkunAda();
    }
}
