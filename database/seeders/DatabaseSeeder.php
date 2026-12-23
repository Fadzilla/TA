<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     * Data contoh transaksi Oktober 2026 dijalankan terpisah:
     *   php artisan db:seed --class=ContohTransaksiSeeder
     */
    public function run(): void
    {
        $this->call([
            AkunSeeder::class,
            TelurSeeder::class,
        ]);
    }
}
