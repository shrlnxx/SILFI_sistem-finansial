<?php

namespace Database\Seeders;

use App\Models\Bidang;
use Illuminate\Database\Seeder;

class BidangSeeder extends Seeder
{
    public function run(): void
    {
        $bidangs = [
            ['id' => 1, 'nama_bidang' => 'Syahriah', 'type' => 'REVENUE', 'in_coa_id' => '4101', 'out_coa_id' => '4101'],
            ['id' => 2, 'nama_bidang' => 'Daftar Ulang', 'type' => 'MIX', 'in_coa_id' => '4102', 'out_coa_id' => null],
            ['id' => 3, 'nama_bidang' => 'PSB', 'type' => 'MIX', 'in_coa_id' => '4103', 'out_coa_id' => null],
            ['id' => 4, 'nama_bidang' => 'Bantuan', 'type' => 'MIX', 'in_coa_id' => '4104', 'out_coa_id' => '5115'],
            ['id' => 5, 'nama_bidang' => 'Penjualan Seragam', 'type' => 'MIX', 'in_coa_id' => '4105', 'out_coa_id' => '5111'],
            ['id' => 6, 'nama_bidang' => 'Penjualan Kalender', 'type' => 'MIX', 'in_coa_id' => '4106', 'out_coa_id' => '5112'],
            ['id' => 7, 'nama_bidang' => 'Ujian & Buku', 'type' => 'MIX', 'in_coa_id' => '4107', 'out_coa_id' => null],
            ['id' => 8, 'nama_bidang' => 'Administrasi', 'type' => 'COST', 'in_coa_id' => null, 'out_coa_id' => '5101'],
            ['id' => 9, 'nama_bidang' => 'Perlengkapan', 'type' => 'COST', 'in_coa_id' => null, 'out_coa_id' => '5102'],
            ['id' => 10, 'nama_bidang' => 'Pendidikan', 'type' => 'COST', 'in_coa_id' => null, 'out_coa_id' => '5103'],
            ['id' => 11, 'nama_bidang' => 'Keamanan', 'type' => 'COST', 'in_coa_id' => null, 'out_coa_id' => '5104'],
            ['id' => 12, 'nama_bidang' => 'Media', 'type' => 'COST', 'in_coa_id' => null, 'out_coa_id' => '5105'],
            ['id' => 13, 'nama_bidang' => 'Humas', 'type' => 'COST', 'in_coa_id' => null, 'out_coa_id' => '5106'],
            ['id' => 14, 'nama_bidang' => 'Kesehatan', 'type' => 'COST', 'in_coa_id' => null, 'out_coa_id' => '5107'],
            ['id' => 15, 'nama_bidang' => 'Kebersihan', 'type' => 'COST', 'in_coa_id' => null, 'out_coa_id' => '5108'],
            ['id' => 16, 'nama_bidang' => 'Organisasi', 'type' => 'COST', 'in_coa_id' => null, 'out_coa_id' => '5109'],
            ['id' => 17, 'nama_bidang' => 'Operasional Pondok', 'type' => 'COST', 'in_coa_id' => null, 'out_coa_id' => '5110'],
            ['id' => 18, 'nama_bidang' => 'Madin', 'type' => 'COST', 'in_coa_id' => null, 'out_coa_id' => '5113'],
            ['id' => 19, 'nama_bidang' => 'Haflah', 'type' => 'COST', 'in_coa_id' => null, 'out_coa_id' => '5114'],
            ['id' => 20, 'nama_bidang' => 'BPH', 'type' => 'COST', 'in_coa_id' => null, 'out_coa_id' => '5116'],
            ['id' => 21, 'nama_bidang' => 'Lain-lain', 'type' => 'COST', 'in_coa_id' => null, 'out_coa_id' => '5117'],
            ['id' => 22, 'nama_bidang' => 'Uang Gedung', 'type' => 'COST', 'in_coa_id' => null, 'out_coa_id' => '5118'],
            ['id' => 23, 'nama_bidang' => 'Kartu Makan', 'type' => 'COST', 'in_coa_id' => null, 'out_coa_id' => '5119'],
        ];

        foreach ($bidangs as $bidang) {
            Bidang::create($bidang);
        }
    }
}
