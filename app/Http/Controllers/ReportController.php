<?php

namespace App\Http\Controllers;

use App\Models\Bidang;
use App\Models\BidangTransaction;
use App\Models\Coa;
use App\Models\Distribution;
use App\Models\Expense;
use App\Models\Income;
use App\Models\Journal;
use App\Models\Payment;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\TahunAjaran;
use App\Exports\PaymentExport;
use App\Exports\SaleExport;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use App\Exports\IncomeExport;
use App\Exports\ExpenseExport;
use App\Exports\DistributionExport;
use App\Exports\JournalExport;
use App\Exports\BidangExpenseExport;
use App\Exports\BidangBalanceExport;
use App\Exports\TunggakanExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    private function baseFilters(Request $request, $query)
    {
        if ($request->filled('tanggal_dari')) {
            $query->whereDate('tanggal', '>=', $request->tanggal_dari);
        }
        if ($request->filled('tanggal_sampai')) {
            $query->whereDate('tanggal', '<=', $request->tanggal_sampai);
        }
        return $query;
    }

    public function payment(Request $request)
    {
        $paymentTypes = \App\Models\PaymentType::orderBy('nama')->get();

        $query = $this->baseFilters($request, Payment::with(['santri', 'paymentType']))->latest('tanggal');
        
        if ($request->filled('payment_type_id')) {
            $query->where('payment_type_id', $request->payment_type_id);
        }
        
        if ($request->export === 'excel') {
            return Excel::download(new PaymentExport($query), 'laporan_pembayaran_' . now()->format('YmdHis') . '.xlsx');
        }

        $payments = $query->paginate(50)->withQueryString();
        $total = Payment::when($request->tanggal_dari, fn($q) => $q->whereDate('tanggal', '>=', $request->tanggal_dari))
                        ->when($request->tanggal_sampai, fn($q) => $q->whereDate('tanggal', '<=', $request->tanggal_sampai))
                        ->when($request->payment_type_id, fn($q) => $q->where('payment_type_id', $request->payment_type_id))
                        ->sum('nominal');
        return view('laporan.pembayaran', compact('payments', 'total', 'paymentTypes'));
    }

    public function sale(Request $request)
    {
        $salesQuery = $this->baseFilters($request, Sale::with(['items.product', 'user']))->latest('tanggal');
        $itemsQuery = SaleItem::with(['sale.user', 'product'])
            ->whereHas('sale', function($q) use ($request) {
                if ($request->filled('tanggal_dari')) {
                    $q->whereDate('tanggal', '>=', $request->tanggal_dari);
                }
                if ($request->filled('tanggal_sampai')) {
                    $q->whereDate('tanggal', '<=', $request->tanggal_sampai);
                }
            })
            ->latest('id');

        if ($request->export === 'excel') {
            return Excel::download(new SaleExport($request->all()), 'laporan_penjualan_' . now()->format('YmdHis') . '.xlsx');
        }

        $sales = $salesQuery->paginate(15, ['*'], 'sales_page')->withQueryString();
        $detailedItems = $itemsQuery->paginate(30, ['*'], 'items_page')->withQueryString();

        $total = Sale::whereHas('items')
            ->when($request->tanggal_dari, fn($q) => $q->whereDate('tanggal', '>=', $request->tanggal_dari))
            ->when($request->tanggal_sampai, fn($q) => $q->whereDate('tanggal', '<=', $request->tanggal_sampai))
            ->sum('total');

        $itemSummary = SaleItem::select('product_id', DB::raw('SUM(qty) as total_qty'), DB::raw('SUM(subtotal) as total_amount'))
            ->whereHas('sale', function($q) use ($request) {
                if ($request->filled('tanggal_dari')) {
                    $q->whereDate('tanggal', '>=', $request->tanggal_dari);
                }
                if ($request->filled('tanggal_sampai')) {
                    $q->whereDate('tanggal', '<=', $request->tanggal_sampai);
                }
            })
            ->with('product')
            ->groupBy('product_id')
            ->get();

        return view('laporan.penjualan', compact('sales', 'detailedItems', 'total', 'itemSummary'));
    }

    public function income(Request $request)
    {
        $pendapatanCoas = \App\Models\Coa::whereIn('group', ['INCOME', 'PENDAPATAN'])->orderBy('coa_name')->get();

        $query = $this->baseFilters($request, Income::with(['kasCoa', 'coa']))->latest('tanggal');

        if ($request->filled('coa_id')) {
            $query->where('coa_id', $request->coa_id);
        }

        if ($request->export === 'excel') {
            return Excel::download(new IncomeExport($query), 'laporan_pemasukan_' . now()->format('YmdHis') . '.xlsx');
        }

        $incomes = $query->paginate(50)->withQueryString();
        
        $total = Income::when($request->tanggal_dari, fn($q) => $q->whereDate('tanggal', '>=', $request->tanggal_dari))
                       ->when($request->tanggal_sampai, fn($q) => $q->whereDate('tanggal', '<=', $request->tanggal_sampai))
                       ->when($request->coa_id, fn($q) => $q->where('coa_id', $request->coa_id))
                       ->sum('nominal');

        return view('laporan.pemasukan', compact('incomes', 'total', 'pendapatanCoas'));
    }

    public function expense(Request $request)
    {
        $query = $this->baseFilters($request, Expense::with('bidang'))->latest('tanggal');

        if ($request->export === 'excel') {
            return Excel::download(new ExpenseExport($query), 'laporan_pengeluaran_' . now()->format('YmdHis') . '.xlsx');
        }

        $expenses = $query->paginate(50)->withQueryString();
        $total = $expenses->sum('nominal');
        return view('laporan.pengeluaran', compact('expenses', 'total'));
    }

    public function distribution(Request $request)
    {
        $query = $this->baseFilters($request, Distribution::with(['bidang', 'sourceCoa', 'sourceBidang']))->latest('tanggal');

        if ($request->export === 'excel') {
            return Excel::download(new DistributionExport($query), 'laporan_distribusi_' . now()->format('YmdHis') . '.xlsx');
        }

        $distributions = $query->paginate(50)->withQueryString();
        $total = $distributions->sum('nominal');
        return view('laporan.distribusi', compact('distributions', 'total'));
    }

    public function bidangExpense(Request $request)
    {
        $query = BidangTransaction::with('bidang')
            ->where('type', 'KELUAR')
            ->when($request->tanggal_dari, fn($q) => $q->whereDate('tanggal', '>=', $request->tanggal_dari))
            ->when($request->tanggal_sampai, fn($q) => $q->whereDate('tanggal', '<=', $request->tanggal_sampai))
            ->latest('tanggal');

        if ($request->export === 'excel') {
            return Excel::download(new BidangExpenseExport($query), 'laporan_pengeluaran_bidang_' . now()->format('YmdHis') . '.xlsx');
        }

        $bidangs = Bidang::with([
            'transactions' => fn($q) => $q->where('type', 'KELUAR')
                ->when($request->tanggal_dari, fn($q) => $q->whereDate('tanggal', '>=', $request->tanggal_dari))
                ->when($request->tanggal_sampai, fn($q) => $q->whereDate('tanggal', '<=', $request->tanggal_sampai))
        ])->get();

        $tahunAjaran = TahunAjaran::where('is_active', true)->first();

        return view('laporan.pengeluaran_bidang', compact('bidangs', 'tahunAjaran'));
    }

    public function bidangBalance(Request $request)
    {
        $bidangs = Bidang::all();

        if ($request->export === 'excel') {
            return Excel::download(new BidangBalanceExport($bidangs), 'laporan_saldo_bidang_' . now()->format('YmdHis') . '.xlsx');
        }

        $tahunAjaran = TahunAjaran::where('is_active', true)->first();
        return view('laporan.saldo_bidang', compact('bidangs', 'tahunAjaran'));
    }

    public function journal(Request $request)
    {
        $query = $this->baseFilters($request, Journal::with(['debitCoa', 'creditCoa']))->latest('tanggal');

        if ($request->export === 'excel') {
            return Excel::download(new JournalExport($query), 'laporan_jurnal_' . now()->format('YmdHis') . '.xlsx');
        }

        $journals = $query->paginate(50)->withQueryString();
        $total = $journals->sum('amount');
        return view('laporan.jurnal', compact('journals', 'total'));
    }

    public function tunggakan(Request $request)
    {
        $bulanList = [
            'Muharram', 'Safar', "Rabi'ul Awwal", "Rabi'ul Akhir",
            'Jumadil Awwal', 'Jumadil Akhir', 'Rajab', "Sya'ban",
            'Ramadhan', 'Syawal', 'Dzulqaidah', 'Dzulhijjah'
        ];
        
        $tahunList = ['1444', '1445', '1446', '1447', '1448', '1449', '1450'];

        $selectedBulan = $request->bulan_hijriyah ?? 'Muharram';
        $selectedTahun = $request->tahun_hijriyah ?? '1446'; 

        $query = \App\Models\Santri::where('status', 'aktif')
            ->whereDoesntHave('payments.items', function ($q) use ($selectedBulan, $selectedTahun) {
                $q->whereHas('paymentType', function ($sq) {
                    $sq->where('kategori', 'SYAHRIAH');
                })
                ->where('bulan_hijriyah', $selectedBulan)
                ->where('tahun_hijriyah', $selectedTahun);
            })
            ->latest('id');

        if ($request->export === 'excel') {
            return Excel::download(new TunggakanExport($query, $selectedBulan, $selectedTahun), 'laporan_tunggakan_' . $selectedBulan . '_' . $selectedTahun . '_' . now()->format('YmdHis') . '.xlsx');
        }

        $santris = $query->paginate(50)->withQueryString();

        // Calculate total tunggakan (sum of expected nominal per santri)
        $totalTunggakan = $santris->sum(function ($s) {
            return $s->syahriahNominal();
        });

        return view('laporan.tunggakan', compact('santris', 'bulanList', 'tahunList', 'selectedBulan', 'selectedTahun', 'totalTunggakan'));    }
}
