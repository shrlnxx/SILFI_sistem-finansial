<?php

namespace Database\Seeders;

use App\Models\Coa;
use Illuminate\Database\Seeder;

class CoaSeeder extends Seeder
{
    public function run(): void
    {
        $coas = [
            ['id' => '1101', 'coa_name' => 'Kas Utama', 'group' => 'ASSET', 'type' => 'CASH', 'normal' => 'DEBIT'],
            
            // Income
            ['id' => '4101', 'coa_name' => 'Pendapatan Syahriah', 'group' => 'INCOME', 'type' => 'REVENUE', 'normal' => 'CREDIT'],
            ['id' => '4102', 'coa_name' => 'Pendapatan Daftar Ulang', 'group' => 'INCOME', 'type' => 'REVENUE', 'normal' => 'CREDIT'],
            ['id' => '4103', 'coa_name' => 'Pendapatan PSB', 'group' => 'INCOME', 'type' => 'REVENUE', 'normal' => 'CREDIT'],
            ['id' => '4104', 'coa_name' => 'Pendapatan Bantuan', 'group' => 'INCOME', 'type' => 'REVENUE', 'normal' => 'CREDIT'],
            ['id' => '4105', 'coa_name' => 'Pendapatan Penjualan Seragam', 'group' => 'INCOME', 'type' => 'REVENUE', 'normal' => 'CREDIT'],
            ['id' => '4106', 'coa_name' => 'Pendapatan Penjualan Kalender', 'group' => 'INCOME', 'type' => 'REVENUE', 'normal' => 'CREDIT'],
            ['id' => '4107', 'coa_name' => 'Pendapatan Ujian & Buku', 'group' => 'INCOME', 'type' => 'REVENUE', 'normal' => 'CREDIT'],
            
            // Expense
            ['id' => '5101', 'coa_name' => 'Beban Administrasi', 'group' => 'EXPENSE', 'type' => 'COST', 'normal' => 'DEBIT'],
            ['id' => '5102', 'coa_name' => 'Beban Perlengkapan', 'group' => 'EXPENSE', 'type' => 'COST', 'normal' => 'DEBIT'],
            ['id' => '5103', 'coa_name' => 'Beban Pendidikan', 'group' => 'EXPENSE', 'type' => 'COST', 'normal' => 'DEBIT'],
            ['id' => '5104', 'coa_name' => 'Beban Keamanan', 'group' => 'EXPENSE', 'type' => 'COST', 'normal' => 'DEBIT'],
            ['id' => '5105', 'coa_name' => 'Beban Media', 'group' => 'EXPENSE', 'type' => 'COST', 'normal' => 'DEBIT'],
            ['id' => '5106', 'coa_name' => 'Beban Humas', 'group' => 'EXPENSE', 'type' => 'COST', 'normal' => 'DEBIT'],
            ['id' => '5107', 'coa_name' => 'Beban Kesehatan', 'group' => 'EXPENSE', 'type' => 'COST', 'normal' => 'DEBIT'],
            ['id' => '5108', 'coa_name' => 'Beban Kebersihan', 'group' => 'EXPENSE', 'type' => 'COST', 'normal' => 'DEBIT'],
            ['id' => '5109', 'coa_name' => 'Beban Organisasi', 'group' => 'EXPENSE', 'type' => 'COST', 'normal' => 'DEBIT'],
            ['id' => '5110', 'coa_name' => 'Beban Operasional Pondok', 'group' => 'EXPENSE', 'type' => 'COST', 'normal' => 'DEBIT'],
            ['id' => '5111', 'coa_name' => 'HPP Seragam', 'group' => 'EXPENSE', 'type' => 'COST', 'normal' => 'DEBIT'],
            ['id' => '5112', 'coa_name' => 'HPP Kalender', 'group' => 'EXPENSE', 'type' => 'COST', 'normal' => 'DEBIT'],
            ['id' => '5113', 'coa_name' => 'Beban Madin', 'group' => 'EXPENSE', 'type' => 'COST', 'normal' => 'DEBIT'],
            ['id' => '5114', 'coa_name' => 'Beban Haflah', 'group' => 'EXPENSE', 'type' => 'COST', 'normal' => 'DEBIT'],
            ['id' => '5115', 'coa_name' => 'Beban Bantuan', 'group' => 'EXPENSE', 'type' => 'COST', 'normal' => 'DEBIT'],
            ['id' => '5116', 'coa_name' => 'Beban BPH', 'group' => 'EXPENSE', 'type' => 'COST', 'normal' => 'DEBIT'],
            ['id' => '5117', 'coa_name' => 'Beban Lain-lain', 'group' => 'EXPENSE', 'type' => 'COST', 'normal' => 'DEBIT'],
            ['id' => '5118', 'coa_name' => 'Beban Uang Gedung', 'group' => 'EXPENSE', 'type' => 'COST', 'normal' => 'DEBIT'],
            ['id' => '5119', 'coa_name' => 'Beban Kartu Makan', 'group' => 'EXPENSE', 'type' => 'COST', 'normal' => 'DEBIT'],
        ];

        foreach ($coas as $coa) {
            Coa::create($coa);
        }
    }
}
