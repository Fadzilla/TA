<?php

namespace Database\Seeders;

use App\Models\Telur;
use Illuminate\Database\Seeder;

class TelurSeeder extends Seeder
{
    /**
     * Enam jenis telur. Jenis yang sudah ada tidak ditambah lagi.
     */
    public function run(): void
    {
        foreach (Telur::JENIS as $jenis) {
            if (Telur::where('jenis', $jenis)->exists()) {
                continue;
            }

            $nomor = (Telur::where('kode_telur', 'like', 'TL%')
                ->pluck('kode_telur')
                ->map(fn ($k) => (int) substr($k, 2))
                ->max() ?? 0) + 1;

            Telur::create([
                'kode_telur' => 'TL' . str_pad($nomor, 2, '0', STR_PAD_LEFT),
                'jenis'      => $jenis,
            ]);
        }
    }
}
