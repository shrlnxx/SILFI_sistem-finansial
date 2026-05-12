<?php

namespace App\Services;

use App\Models\Bidang;
use App\Models\BidangTransaction;
use App\Models\Coa;
use App\Models\Income;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\TahunAjaran;
use Illuminate\Support\Facades\DB;

class SaleService
{
    public function __construct(protected JournalService $journal) {}

    /**
     * Process a sale transaction.
     * $items = array of ['product_id', 'qty', 'price']
     */
    public function processSale(array $items, string $kasCoaId, string $pendapatanCoaId, ?string $keterangan = null): Sale
    {
        return DB::transaction(function () use ($items, $kasCoaId, $pendapatanCoaId, $keterangan) {
            $tahunAjaran = TahunAjaran::where('is_active', true)->firstOrFail();

            $total = collect($items)->sum(fn($i) => $i['qty'] * $i['price']);

            // Create sale
            $sale = Sale::create([
                'total'           => $total,
                'keterangan'      => $keterangan,
                'user_id'         => auth()->id(),
                'tahun_ajaran_id' => $tahunAjaran->id,
                'tanggal'         => now()->toDateString(),
            ]);

            // Create sale items & update stock
            foreach ($items as $item) {
                SaleItem::create([
                    'sale_id'    => $sale->id,
                    'product_id' => $item['product_id'],
                    'qty'        => $item['qty'],
                    'price'      => $item['price'],
                    'subtotal'   => $item['qty'] * $item['price'],
                ]);

                Product::where('id', $item['product_id'])->decrement('stok', $item['qty']);
            }

            // Create income record
            Income::create([
                'source'          => 'sale',
                'ref_id'          => $sale->id,
                'ref_type'        => 'Sale',
                'coa_id'          => $pendapatanCoaId,
                'kas_coa_id'      => $kasCoaId,
                'nominal'         => $total,
                'keterangan'      => 'Penjualan barang #' . $sale->id,
                'tahun_ajaran_id' => $tahunAjaran->id,
                'user_id'         => auth()->id(),
                'tanggal'         => now()->toDateString(),
            ]);

            // Update Kas saldo
            Coa::where('id', $kasCoaId)->increment('saldo', $total);
            Coa::where('id', $pendapatanCoaId)->increment('saldo', $total);

            // Credit the Bidang whose in_coa_id matches the pendapatan COA
            $bidang = Bidang::where('in_coa_id', $pendapatanCoaId)->first();
            if ($bidang) {
                $bidang->increment('saldo', $total);
                BidangTransaction::create([
                    'bidang_id'       => $bidang->id,
                    'type'            => 'TOPUP',
                    'nominal'         => $total,
                    'keterangan'      => 'Pendapatan Penjualan #' . $sale->id . ($keterangan ? ' - ' . $keterangan : ''),
                    'ref_type'        => 'Sale',
                    'ref_id'          => $sale->id,
                    'tahun_ajaran_id' => $tahunAjaran->id,
                    'tanggal'         => now()->toDateString(),
                ]);
            }

            // Journal
            $this->journal->create(
                'Penjualan Barang #' . $sale->id,
                'Sale',
                $sale->id,
                $kasCoaId, // Debit Kas
                $pendapatanCoaId, // Credit Pendapatan
                $total,
                $tahunAjaran->id
            );

            return $sale;
        });
    }
}

