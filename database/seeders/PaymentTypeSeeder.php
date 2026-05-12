<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PaymentType;

class PaymentTypeSeeder extends Seeder
{
    public function run(): void
    {
        $types = [
            [
                'nama' => 'Syahriah',
                'kategori' => 'SYAHRIAH',
                'rule_group' => 'SYAHRIAH',
                'nominal_default' => 0, // determined by syahriah_category
                'butuh_bulan' => true,
                'bisa_cicil' => false,
                'kas_coa_id' => '1101',
                'income_coa_id' => '4101'
            ],
            [
                'nama' => 'Daftar Ulang',
                'kategori' => 'DAFTAR_ULANG',
                'rule_group' => 'DAFTAR_ULANG',
                'nominal_default' => 1500000,
                'butuh_bulan' => false,
                'bisa_cicil' => true,
                'kas_coa_id' => '1101',
                'income_coa_id' => '4102'
            ],
            [
                'nama' => 'Pendaftaran Siswa Baru',
                'kategori' => 'PSB',
                'rule_group' => 'PSB',
                'nominal_default' => 5000000,
                'butuh_bulan' => false,
                'bisa_cicil' => true,
                'kas_coa_id' => '1101',
                'income_coa_id' => '4103'
            ],
            [
                'nama' => 'Ujian Semester 1',
                'kategori' => 'UJIAN',
                'rule_group' => null,
                'nominal_default' => 15000,
                'butuh_bulan' => false,
                'bisa_cicil' => false,
                'kas_coa_id' => '1101',
                'income_coa_id' => '4107'
            ],
            [
                'nama' => 'Ujian Semester 2',
                'kategori' => 'UJIAN',
                'rule_group' => null,
                'nominal_default' => 15000,
                'butuh_bulan' => false,
                'bisa_cicil' => false,
                'kas_coa_id' => '1101',
                'income_coa_id' => '4107'
            ],
        ];

        foreach ($types as $type) {
            PaymentType::create($type);
        }
    }
}
