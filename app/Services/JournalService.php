<?php

namespace App\Services;

use App\Models\Journal;
use App\Models\TahunAjaran;

class JournalService
{
    /**
     * Create a double-entry journal record.
     *
     * @param string $description
     * @param string $refType  e.g. 'Payment', 'Distribution', 'Expense', 'Sale', 'Income'
     * @param int    $refId
     * @param string $debitCoaId
     * @param string $creditCoaId
     * @param float  $amount
     * @param int|null $tahunAjaranId
     */
    public function create(
        string $description,
        string $refType,
        int $refId,
        $debitCoaId,
        $creditCoaId,
        float $amount,
        ?int $tahunAjaranId = null
    ): Journal {
        if (!$tahunAjaranId) {
            $tahunAjaranId = TahunAjaran::where('is_active', true)->value('id');
        }

        return Journal::create([
            'keterangan'      => $description,
            'ref_type'        => $refType,
            'ref_id'          => $refId,
            'debit_coa_id'    => $debitCoaId,
            'credit_coa_id'   => $creditCoaId,
            'amount'          => $amount,
            'tahun_ajaran_id' => $tahunAjaranId,
            'tanggal'         => now()->toDateString(),
        ]);
    }
}
