<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Kategori;

class KategoriSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    
public function run()
{
    $data = [
        'Elektronik',
        'Alat Berat',
        'Peralatan Kantor'
    ];

    foreach ($data as $k) {
        Kategori::create([
            'nama_kategori' => $k
        ]);
    }
}
}
