<?php

namespace Database\Seeders;

use App\Models\SyahriahCategory;
use Illuminate\Database\Seeder;

class SyahriahCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['nama' => 'Abdi 1', 'nominal' => 0],
            ['nama' => 'Abdi 2', 'nominal' => 100000],
            ['nama' => 'Abdi 3', 'nominal' => 150000],
            ['nama' => 'Bersaudara', 'nominal' => 100000],
            ['nama' => 'Non Mukim', 'nominal' => 250000],
            ['nama' => 'Khusus 1', 'nominal' => 175000],
            ['nama' => 'Mukim', 'nominal' => 115000],
        ];

        foreach ($categories as $cat) {
            SyahriahCategory::create($cat);
        }
    }
}
