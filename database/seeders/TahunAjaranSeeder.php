<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TahunAjaranSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\TahunAjaran::create([
            'nama' => '2025/2026',
            'mulai' => '2025-07-01',
            'akhir' => '2026-06-30',
            'is_active' => true
        ]);
        
        \App\Models\TahunAjaran::create([
            'nama' => '2024/2025',
            'mulai' => '2024-07-01',
            'akhir' => '2025-06-30',
            'is_active' => false
        ]);
    }
}
