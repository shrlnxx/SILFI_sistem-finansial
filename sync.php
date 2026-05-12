<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$coas = \App\Models\Coa::whereIn('group', ['INCOME', 'PENDAPATAN', 'EXPENSE', 'BEBAN'])->get();
foreach($coas as $coa) {
    $debit = \App\Models\Journal::where('debit_coa_id', $coa->id)->sum('amount');
    $credit = \App\Models\Journal::where('credit_coa_id', $coa->id)->sum('amount');
    if(in_array($coa->group, ['INCOME', 'PENDAPATAN'])) {
        $saldo = $credit - $debit;
    } else {
        $saldo = $debit - $credit;
    }
    $coa->update(['saldo' => $saldo]);
    echo "Updated {$coa->id} to {$saldo}\n";
}
echo "Done.\n";
