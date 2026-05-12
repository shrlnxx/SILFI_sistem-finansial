<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\User::create([
            'name' => 'Administrator',
            'email' => 'admin@silfi.com',
            'password' => bcrypt('password'),
            'role' => 'admin'
        ]);

        \App\Models\User::create([
            'name' => 'Bendahara Pusat',
            'email' => 'bendahara@silfi.com',
            'password' => bcrypt('password'),
            'role' => 'bendahara'
        ]);

        \App\Models\User::create([
            'name' => 'Kasir Utama',
            'email' => 'kasir@silfi.com',
            'password' => bcrypt('password'),
            'role' => 'kasir'
        ]);

        \App\Models\User::create([
            'name' => 'Kepala Pendidikan',
            'email' => 'pendidikan@silfi.com',
            'password' => bcrypt('password'),
            'role' => 'kepala_bidang',
            'bidang_id' => 10
        ]);
    }
}
