<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Gelombang;

class GelombangSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Gelombang::create([
            'kuota' => 20,
            'tanggal_tutup' => '2027-01-16',
        ]);

        Gelombang::create([
            'kuota' => 15,
            'tanggal_tutup' => '2027-02-16',
        ]);
    }
}
