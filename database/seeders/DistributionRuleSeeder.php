<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\DistributionRule;

class DistributionRuleSeeder extends Seeder
{
    public function run(): void
    {
        // For SYAHRIAH group, incoming funds go to Syahriah Bidang (1)
        // Distributions from Syahriah (1) to others
        // Priority: 1 (highest)
        $rules = [
            [
                'rule_group' => 'SYAHRIAH', 
                'source_bidang_id' => 1, 
                'target_bidang_id' => 10, // Pendidikan
                'mode' => 'PERCENT', 
                'value' => 50,
                'priority' => 1
            ],
            [
                'rule_group' => 'SYAHRIAH', 
                'source_bidang_id' => 1, 
                'target_bidang_id' => 8, // Administrasi
                'mode' => 'PERCENT', 
                'value' => 20,
                'priority' => 2
            ],
            [
                'rule_group' => 'SYAHRIAH', 
                'source_bidang_id' => 1, 
                'target_bidang_id' => 11, // Keamanan
                'mode' => 'PERCENT', 
                'value' => 15,
                'priority' => 3
            ],
            [
                'rule_group' => 'SYAHRIAH', 
                'source_bidang_id' => 1, 
                'target_bidang_id' => 15, // Kebersihan
                'mode' => 'PERCENT', 
                'value' => 15,
                'priority' => 4
            ],
        ];

        foreach ($rules as $rule) {
            DistributionRule::create($rule);
        }
    }
}
