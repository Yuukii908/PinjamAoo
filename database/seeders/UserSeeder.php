<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
{
    // ADMIN
    User::create([
        'name' => 'Admin',
        'email' => 'admin@gmail.com',
        'password' => Hash::make('123456'),
        'role' => 'admin',
        'is_active' => true
    ]);

    // PETUGAS
    User::create([
        'name' => 'Petugas',
        'email' => 'petugas@gmail.com',
        'password' => Hash::make('123456'),
        'role' => 'petugas',
        'is_active' => true
    ]);

    // USER
    User::create([
        'name' => 'User',
        'email' => 'user@gmail.com',
        'password' => Hash::make('123456'),
        'role' => 'peminjam',
        'is_active' => true
    ]);
}
}
