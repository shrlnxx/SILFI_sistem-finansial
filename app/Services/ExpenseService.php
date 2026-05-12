<?php

namespace App\Services;

use App\Models\Bidang;
use App\Models\BidangTransaction;
use App\Models\Coa;
use App\Models\Expense;
use App\Models\TahunAjaran;
use Illuminate\Support\Facades\DB;

class ExpenseService
{
    public function __construct(protected JournalService $journal) {}

    /**
     * Process a bidang expense (Kepala Bidang).
     * Validates balance, reduces bidang saldo, creates journal.
     */
    public function processBidangExpense(array $data, ?string $notaPath = null): Expense
    {
        return DB::transaction(function () use ($data, $notaPath) {
            $bidang = Bidang::findOrFail($data['bidang_id']);
            $nominal = (float) $data['nominal'];
            $tahunAjaran = TahunAjaran::where('is_active', true)->firstOrFail();

            // Determine which COA to use for the expense (Debit)
            $expenseCoaId = $data['coa_id'] ?? $bidang->out_coa_id;

            if (!$expenseCoaId) {
                throw new \Exception(
                    "Bidang '" . $bidang->nama_bidang . "' belum memiliki pemetaan akun beban (COA). " .
                    "Silakan hubungi admin untuk melengkapi data bidang."
                );
            }

            if ($bidang->saldo < $nominal) {
                throw new \Exception(
                    'Saldo bidang ' . $bidang->nama_bidang . ' tidak mencukupi. ' .
                    'Saldo tersedia: Rp ' . number_format($bidang->saldo, 0, ',', '.')
                );
            }

            // Reduce bidang saldo
            $bidang->decrement('saldo', $nominal);

            // Create expense record
            $expense = Expense::create([
                'bidang_id'       => $bidang->id,
                'coa_id'          => $expenseCoaId,
                'nominal'         => $nominal,
                'keterangan'      => $data['keterangan'],
                'nota'            => $notaPath,
                'tahun_ajaran_id' => $tahunAjaran->id,
                'user_id'         => auth()->id(),
                'tanggal'         => $data['tanggal'] ?? now()->toDateString(),
                'type'            => 'bidang',
            ]);

            // BidangTransaction (KELUAR)
            BidangTransaction::create([
                'bidang_id'       => $bidang->id,
                'type'            => 'KELUAR',
                'nominal'         => $nominal,
                'keterangan'      => $data['keterangan'],
                'ref_type'        => 'Expense',
                'ref_id'          => $expense->id,
                'tahun_ajaran_id' => $tahunAjaran->id,
                'tanggal'         => $expense->tanggal,
            ]);

            $creditCoaId = $bidang->dana_coa_id ?? '1101';

            // Also decrement the actual COA saldo (since money is leaving)
            Coa::where('id', $creditCoaId)->decrement('saldo', $nominal);
            Coa::where('id', $expenseCoaId)->increment('saldo', $nominal);

            // Journal: Debit Beban, Credit Dana Bidang / Kas
            $this->journal->create(
                'Pengeluaran Bidang ' . $bidang->nama_bidang . ' - ' . $data['keterangan'],
                'Expense',
                $expense->id,
                $expenseCoaId,
                $creditCoaId,
                $nominal,
                $tahunAjaran->id
            );

            return $expense;
        });
    }

    /**
     * Process a general admin expense (from Kas Utama or specified Kas).
     */
    public function processAdminExpense(array $data): Expense
    {
        return DB::transaction(function () use ($data) {
            $kas = Coa::findOrFail($data['kas_coa_id'] ?? '1101');
            $nominal = (float) $data['nominal'];
            $tahunAjaran = TahunAjaran::where('is_active', true)->firstOrFail();

            if ($kas->saldo < $nominal) {
                throw new \Exception(
                    'Saldo kas tidak mencukupi. Saldo tersedia: Rp ' . number_format($kas->saldo, 0, ',', '.')
                );
            }

            Coa::where('id', $kas->id)->decrement('saldo', $nominal);
            Coa::where('id', $data['coa_id'])->increment('saldo', $nominal);

            $expense = Expense::create([
                'bidang_id'       => null,
                'coa_id'          => $data['coa_id'],
                'kas_coa_id'      => $kas->id,
                'nominal'         => $nominal,
                'keterangan'      => $data['keterangan'],
                'nota'            => null,
                'tahun_ajaran_id' => $tahunAjaran->id,
                'user_id'         => auth()->id(),
                'tanggal'         => $data['tanggal'] ?? now()->toDateString(),
                'type'            => 'umum',
            ]);

            // Journal: Debit Beban, Credit Kas
            $this->journal->create(
                'Pengeluaran Umum - ' . $data['keterangan'],
                'Expense',
                $expense->id,
                $data['coa_id'],  // Debit Beban
                $kas->id,         // Credit Kas
                $nominal,
                $tahunAjaran->id
            );

            return $expense;
        });
    }
}
