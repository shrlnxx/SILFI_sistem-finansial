<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Santri;

class SantriSeeder extends Seeder
{
    public function run(): void
    {
        $santris = [
            [
                'nis' => 'S2025001',
                'nama' => 'Ahmad Fulan',
                'tipe_santri' => 'Mukim',
                'kategori_piutang' => 'Mukim',
                'angkatan' => '2025/2026',
                'tanggal_masuk' => '2025-07-15',
                'bulan_hijri_masuk' => 'Muharram',
                'tahun_hijri_masuk' => '1447',
                'kamar' => 'A1',
                'status' => 'aktif',
                'telepon' => '08123456789',
            ],
            [
                'nis' => 'S2025002',
                'nama' => 'Budi Santoso',
                'tipe_santri' => 'Non Mukim',
                'kategori_piutang' => 'Non Mukim',
                'angkatan' => '2025/2026',
                'tanggal_masuk' => '2025-07-15',
                'bulan_hijri_masuk' => 'Muharram',
                'tahun_hijri_masuk' => '1447',
                'kamar' => 'A2',
                'status' => 'aktif',
                'telepon' => '08129876543',
            ],
            [
                'nis' => 'S2025003',
                'nama' => 'Cahya Gumilang',
                'tipe_santri' => 'Mukim',
                'kategori_piutang' => 'Abdi 2',
                'angkatan' => '2025/2026',
                'tanggal_masuk' => '2025-07-15',
                'bulan_hijri_masuk' => 'Safar',
                'tahun_hijri_masuk' => '1447',
                'kamar' => 'B1',
                'status' => 'aktif',
                'telepon' => '081312341234',
            ],
        ];

        foreach ($santris as $santri) {
            Santri::create($santri);
        }
    }
}
