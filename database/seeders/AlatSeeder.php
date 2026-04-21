<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Alat;

class AlatSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
{
    Alat::create([
        'nama_alat' => 'Laptop',
        'kategori_id' => 1,
        'stok' => 5,
        'kondisi' => 'Baik'
    ]);

    Alat::create([
        'nama_alat' => 'Proyektor',
        'kategori_id' => 1,
        'stok' => 3,
        'kondisi' => 'Baik'
    ]);

    Alat::create([
        'nama_alat' => 'Printer',
        'kategori_id' => 3,
        'stok' => 4,
        'kondisi' => 'Baik'
    ]);
}
}
