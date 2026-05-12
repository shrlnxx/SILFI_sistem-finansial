<?php

namespace App\Services;

use App\Models\Bidang;
use App\Models\BidangTransaction;
use App\Models\Coa;
use App\Models\Distribution;
use App\Models\DistributionRule;
use App\Models\TahunAjaran;
use App\Models\Payment;
use App\Models\PaymentType;
use Illuminate\Support\Facades\DB;

class DistributionService
{
    public function __construct(protected JournalService $journal) {}

    /**
     * Distribute funds automatically based on DistributionRules.
     */
    public function autoDistribute(Payment $payment, PaymentType $paymentType, TahunAjaran $tahunAjaran): void
    {
        if (!$paymentType->rule_group) return;

        $rules = DistributionRule::where('rule_group', $paymentType->rule_group)
            ->orderBy('priority')
            ->get();
            
        if ($rules->isEmpty()) return;

        $totalNominal = $payment->nominal;

        foreach ($rules as $rule) {
            $nominal = $rule->mode === 'PERCENT'
                ? round($totalNominal * $rule->value / 100, 2)
                : $rule->value;

            if ($nominal <= 0) continue;

            try {
                $this->doTransfer(
                    sourceBidangId:  $rule->source_bidang_id,
                    targetBidangId:  $rule->target_bidang_id,
                    nominal:         $nominal,
                    keterangan:      'Auto-distribusi ' . $paymentType->rule_group . ' - Payment #' . $payment->id,
                    refType:         'Payment',
                    refId:           $payment->id,
                    mode:            'auto',
                    tahunAjaranId:   $tahunAjaran->id
                );
            } catch (\Exception $e) {
                \Log::error("Distribution failed for Rule #{$rule->id}: " . $e->getMessage());
                // In auto-distribute, we might want to continue or stop. 
                // Given the rule "must not be negative", it might stop here.
            }
        }
    }

    /**
     * Internal transfer logic between bidangs.
     */
    public function doTransfer(
        int $sourceBidangId,
        int $targetBidangId,
        float $nominal,
        string $keterangan,
        string $refType,
        int $refId,
        string $mode,
        int $tahunAjaranId
    ): Distribution {
        return DB::transaction(function () use (
            $sourceBidangId, $targetBidangId, $nominal, $keterangan, $refType, $refId, $mode, $tahunAjaranId
        ) {
            $source = Bidang::lockForUpdate()->findOrFail($sourceBidangId);
            $target = Bidang::lockForUpdate()->findOrFail($targetBidangId);

            if ($source->saldo < $nominal) {
                throw new \Exception("Saldo Bidang {$source->nama_bidang} tidak mencukupi untuk distribusi.");
            }

            // Update balances
            $source->decrement('saldo', $nominal);
            $target->increment('saldo', $nominal);

            // Create distribution record
            $distribution = Distribution::create([
                'source_bidang_id' => $sourceBidangId,
                'bidang_id'        => $targetBidangId,
                'nominal'          => $nominal,
                'mode'             => strtoupper($mode),
                'keterangan'       => $keterangan,
                'ref_type'         => $refType,
                'ref_id'           => $refId,
                'tahun_ajaran_id'  => $tahunAjaranId,
                'user_id'          => auth()->id() ?? 1,
                'tanggal'          => now()->toDateString(),
            ]);

            // Create bidang transactions
            BidangTransaction::create([
                'bidang_id'       => $sourceBidangId,
                'type'            => 'KELUAR',
                'nominal'         => $nominal,
                'keterangan'      => 'Distribusi keluar ke ' . $target->nama_bidang . ' - ' . $keterangan,
                'ref_type'        => 'Distribution',
                'ref_id'          => $distribution->id,
                'tahun_ajaran_id' => $tahunAjaranId,
                'tanggal'         => now()->toDateString(),
            ]);

            BidangTransaction::create([
                'bidang_id'       => $targetBidangId,
                'type'            => 'TOPUP',
                'nominal'         => $nominal,
                'keterangan'      => 'Distribusi masuk dari ' . $source->nama_bidang . ' - ' . $keterangan,
                'ref_type'        => 'Distribution',
                'ref_id'          => $distribution->id,
                'tahun_ajaran_id' => $tahunAjaranId,
                'tanggal'         => now()->toDateString(),
            ]);

            // Automatic Journal based on mapping
            // Debit: Target IN Mapping
            // Credit: Source OUT Mapping
            if ($source->out_coa_id && $target->in_coa_id) {
                $this->journal->create(
                    'Jurnal Distribusi Bidang: ' . $source->nama_bidang . ' ke ' . $target->nama_bidang,
                    'Distribution',
                    $distribution->id,
                    $target->in_coa_id,
                    $source->out_coa_id,
                    $nominal,
                    $tahunAjaranId
                );
            }

            return $distribution;
        });
    }

    /**
     * Manual transfer from a COA Kas to a Bidang.
     */
    public function manualDistribute(
        string $sourceCoaId,
        int $targetBidangId,
        float $nominal,
        string $keterangan,
        int $tahunAjaranId
    ): Distribution {
        return DB::transaction(function () use (
            $sourceCoaId, $targetBidangId, $nominal, $keterangan, $tahunAjaranId
        ) {
            $sourceCoa = Coa::lockForUpdate()->findOrFail($sourceCoaId);
            $target = Bidang::lockForUpdate()->findOrFail($targetBidangId);

            if ($sourceCoa->saldo < $nominal) {
                throw new \Exception("Saldo " . $sourceCoa->coa_name . " tidak mencukupi untuk distribusi.");
            }

            // Update balances
            $sourceCoa->decrement('saldo', $nominal);
            $target->increment('saldo', $nominal);

            // Create distribution record (source_bidang is null because it comes from external/Kas)
            $distribution = Distribution::create([
                'source_bidang_id' => null,
                'source_coa_id'    => $sourceCoaId,
                'bidang_id'        => $targetBidangId,
                'nominal'          => $nominal,
                'mode'             => 'MANUAL',
                'keterangan'       => $keterangan,
                'ref_type'         => 'Manual',
                'ref_id'           => null,
                'tahun_ajaran_id'  => $tahunAjaranId,
                'user_id'          => auth()->id() ?? 1,
                'tanggal'          => now()->toDateString(),
            ]);

            // Create bidang transaction for TOPUP
            BidangTransaction::create([
                'bidang_id'       => $targetBidangId,
                'type'            => 'TOPUP',
                'nominal'         => $nominal,
                'keterangan'      => 'Top Up manual dari ' . $sourceCoa->coa_name . ' - ' . $keterangan,
                'ref_type'        => 'Distribution',
                'ref_id'          => $distribution->id,
                'tahun_ajaran_id' => $tahunAjaranId,
                'tanggal'         => now()->toDateString(),
            ]);

            // Journal Entry
            $debitCoa = $target->in_coa_id ?? $target->out_coa_id;
            
            if ($debitCoa) {
                // Jika sumber adalah Akun Pendapatan, maka jurnalnya dibalik:
                // Debit: Pendapatan (mengurangi saldo pendapatan)
                // Kredit: Alokasi Bidang (menambah saldo alokasi bidang)
                if (in_array($sourceCoa->group, ['INCOME', 'PENDAPATAN'])) {
                    $journalDebit = $sourceCoaId;
                    $journalCredit = $debitCoa;
                } else {
                    // Jika Kas, jurnalnya normal:
                    // Debit: Alokasi Bidang
                    // Kredit: Kas (mengurangi kas)
                    $journalDebit = $debitCoa;
                    $journalCredit = $sourceCoaId;
                }

                $this->journal->create(
                    'Top Up Bidang: ' . $target->nama_bidang . ' via ' . $sourceCoa->coa_name,
                    'Distribution',
                    $distribution->id,
                    $journalDebit,
                    $journalCredit,
                    $nominal,
                    $tahunAjaranId
                );
            }

            return $distribution;
        });
    }
}
