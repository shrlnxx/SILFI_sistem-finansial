<?php

namespace App\Services;

use App\Models\Payment;
use App\Models\PaymentItem;
use App\Models\PaymentType;
use App\Models\Santri;
use App\Models\Income;
use App\Models\Coa;
use App\Models\TahunAjaran;
use App\Models\Distribution;
use App\Models\Bidang;
use App\Models\BidangTransaction;
use App\Models\Journal;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

class PaymentService
{
    public function __construct(
        protected JournalService $journal,
        protected DistributionService $distribution
    ) {}

    /**
     * Process a multi-item payment.
     * $items = array of ['payment_type_id', 'nama_item', 'nominal', 'bulan_hijriyah'?, 'tahun_hijriyah'?]
     */
    public function processMultiItem(array $data): Payment
    {
        return DB::transaction(function () use ($data) {
            $santri = Santri::findOrFail($data['santri_id']);
            $tahunAjaran = TahunAjaran::where('is_active', true)->firstOrFail();
            $items = $data['items'];
            $totalNominal = collect($items)->sum('nominal');

            // Determine primary payment type (first item's type)
            $primaryType = PaymentType::findOrFail($items[0]['payment_type_id']);

            // 1. Create payment record
            $payment = Payment::create([
                'santri_id'       => $data['santri_id'],
                'payment_type_id' => $primaryType->id,
                'tahun_ajaran_id' => $tahunAjaran->id,
                'nominal'         => $totalNominal,
                'bulan'           => $data['bulan'] ?? null,
                'metode_bayar'    => $data['metode_bayar'] ?? 'CASH',
                'keterangan'      => $data['keterangan'] ?? null,
                'user_id'         => auth()->id(),
                'tanggal'         => $data['tanggal'] ?? now()->toDateString(),
            ]);

            // 2. Create payment items
            foreach ($items as $item) {
                PaymentItem::create([
                    'payment_id'      => $payment->id,
                    'payment_type_id' => $item['payment_type_id'],
                    'nama_item'       => $item['nama_item'],
                    'nominal'         => $item['nominal'],
                    'bulan_hijriyah'  => $item['bulan_hijriyah'] ?? null,
                    'tahun_hijriyah'  => $item['tahun_hijriyah'] ?? null,
                ]);
            }

            // 3. Group items by payment_type to create proper income & journal entries
            $groupedByType = collect($items)->groupBy('payment_type_id');

            foreach ($groupedByType as $typeId => $typeItems) {
                $type = PaymentType::find($typeId);
                if (!$type) continue;

                $subtotal = $typeItems->sum('nominal');

                // Create income record
                Income::create([
                    'source'          => 'payment',
                    'ref_id'          => $payment->id,
                    'ref_type'        => 'Payment',
                    'coa_id'          => $type->income_coa_id,
                    'kas_coa_id'      => $type->kas_coa_id ?? '1101',
                    'nominal'         => $subtotal,
                    'keterangan'      => 'Pembayaran ' . $type->nama . ' - ' . $santri->nama,
                    'tahun_ajaran_id' => $tahunAjaran->id,
                    'user_id'         => auth()->id(),
                    'tanggal'         => $data['tanggal'] ?? now()->toDateString(),
                ]);

                // Update Kas Utama saldo
                Coa::where('id', $type->kas_coa_id ?? '1101')->increment('saldo', $subtotal);
                // Update Income COA saldo
                Coa::where('id', $type->income_coa_id)->increment('saldo', $subtotal);

                // Credit the Bidang whose in_coa_id matches this payment type's income COA
                $bidang = Bidang::where('in_coa_id', $type->income_coa_id)->first();
                if ($bidang) {
                    $bidang->increment('saldo', $subtotal);
                    BidangTransaction::create([
                        'bidang_id'       => $bidang->id,
                        'type'            => 'TOPUP',
                        'nominal'         => $subtotal,
                        'keterangan'      => 'Pembayaran ' . $type->nama . ' - ' . $santri->nama,
                        'ref_type'        => 'Payment',
                        'ref_id'          => $payment->id,
                        'tahun_ajaran_id' => $tahunAjaran->id,
                        'tanggal'         => $data['tanggal'] ?? now()->toDateString(),
                    ]);
                }

                // Journal: Debit Kas, Credit Pendapatan
                $this->journal->create(
                    'Pembayaran ' . $type->nama . ' - ' . $santri->nama,
                    'Payment',
                    $payment->id,
                    $type->kas_coa_id ?? '1101',
                    $type->income_coa_id,
                    $subtotal,
                    $tahunAjaran->id
                );
            }

            // 4. Trigger auto-distribution for each payment type that has a rule_group
            foreach ($groupedByType as $typeId => $typeItems) {
                $type = PaymentType::find($typeId);
                if (!$type || !$type->rule_group) continue;

                $subtotal = $typeItems->sum('nominal');

                // Create a temporary payment-like object for distribution
                // The autoDistribute needs the nominal per-type, not the total payment
                $typePayment = new Payment([
                    'id' => $payment->id,
                    'nominal' => $subtotal,
                ]);
                $typePayment->id = $payment->id; // ensure ID is set

                try {
                    $this->distribution->autoDistribute($typePayment, $type, $tahunAjaran);
                } catch (\Exception $e) {
                    \Log::warning("Auto-distribution skipped for Payment #{$payment->id}, type {$type->nama}: " . $e->getMessage());
                }
            }

            return $payment;
        });
    }

    /**
     * Legacy single-item process (backward compatible).
     */
    public function process(array $data): Payment
    {
        $paymentType = PaymentType::findOrFail($data['payment_type_id']);

        return $this->processMultiItem([
            'santri_id'    => $data['santri_id'],
            'metode_bayar' => $data['metode_bayar'] ?? 'CASH',
            'tanggal'      => $data['tanggal'] ?? now()->toDateString(),
            'keterangan'   => $data['keterangan'] ?? null,
            'bulan'        => $data['bulan'] ?? null,
            'items'        => [[
                'payment_type_id' => $data['payment_type_id'],
                'nama_item'       => $paymentType->nama,
                'nominal'         => $data['nominal'],
                'bulan_hijriyah'  => $data['bulan_hijriyah'] ?? null,
                'tahun_hijriyah'  => $data['tahun_hijriyah'] ?? null,
            ]],
        ]);
    }

    /**
     * Delete a payment and revert all financial effects.
     */
    public function deletePayment(int $id): bool
    {
        return DB::transaction(function () use ($id) {
            $payment = Payment::lockForUpdate()->findOrFail($id);

            // 1. Revert and Delete Distributions
            $distributions = Distribution::where('ref_type', 'Payment')->where('ref_id', $id)->get();
            /** @var Distribution $dist */
            foreach ($distributions as $dist) {
                // Revert Bidang Balances
                if ($dist->source_bidang_id) {
                    Bidang::where('id', $dist->source_bidang_id)->increment('saldo', $dist->nominal);
                } elseif ($dist->source_coa_id) {
                    // If it was manual from COA, revert COA balance
                    Coa::where('id', $dist->source_coa_id)->increment('saldo', $dist->nominal);
                }
                
                Bidang::where('id', $dist->bidang_id)->decrement('saldo', $dist->nominal);

                // Delete associated Bidang Transactions and Journals
                BidangTransaction::where('ref_type', 'Distribution')->where('ref_id', $dist->id)->delete();
                Journal::where('ref_type', 'Distribution')->where('ref_id', $dist->id)->delete();
                
                $dist->delete();
            }

            // 2. Revert and Delete Incomes + linked Bidang balances
            $incomes = Income::where('ref_type', 'Payment')->where('ref_id', $id)->get();
            /** @var Income $income */
            foreach ($incomes as $income) {
                // Subtract from Kas Saldo
                Coa::where('id', $income->kas_coa_id)->decrement('saldo', $income->nominal);
                Coa::where('id', $income->coa_id)->decrement('saldo', $income->nominal);

                // Revert Bidang saldo that was credited during payment processing
                $bidangTxs = BidangTransaction::where('ref_type', 'Payment')->where('ref_id', $id)->get();
                foreach ($bidangTxs as $btx) {
                    Bidang::where('id', $btx->bidang_id)->decrement('saldo', $btx->nominal);
                    $btx->delete();
                }

                $income->delete();
            }

            // 3. Delete Primary Journals linked to the Payment
            Journal::where('ref_type', 'Payment')->where('ref_id', $id)->delete();

            // 4. Delete Payment Items
            PaymentItem::where('payment_id', $id)->delete();

            // 5. Delete Payment record itself
            return $payment->delete();
        });
    }

    /**
     * Reset all transaction data (admin only).
     */
    public function resetAll()
    {
        // Disable foreign key checks to allow truncation
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        $tables = [
            'payment_items',
            'payments',
            'sale_items',
            'sales',
            'incomes',
            'expenses',
            'journals',
            'bidang_transactions',
            'distributions',
            'rabs',
        ];

        foreach ($tables as $table) {
            if (Schema::hasTable($table)) {
                DB::table($table)->truncate();
            }
        }

        // Reset balances in COA and Bidang
        Coa::query()->update(['saldo' => 0]);
        Bidang::query()->update(['saldo' => 0]);

        // Re-enable foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        Log::info('RESET DATABASE: Seluruh data transaksi telah dibersihkan oleh Administrator.');
    }
}
