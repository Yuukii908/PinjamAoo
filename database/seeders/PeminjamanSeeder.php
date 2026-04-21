<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Peminjaman;
use Carbon\Carbon;


class PeminjamanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
{
    Peminjaman::create([
        'user_id' => 3,
        'alat_id' => 1,
        'tanggal_pinjam' => Carbon::now()->subDays(5),
        'tanggal_kembali' => Carbon::now()->subDays(1),
        'status' => 'disetujui'
    ]);

    Peminjaman::create([
        'user_id' => 3,
        'alat_id' => 2,
        'tanggal_pinjam' => Carbon::now(),
        'tanggal_kembali' => Carbon::now()->addDays(3),
        'status' => 'menunggu'
    ]);
}
}
