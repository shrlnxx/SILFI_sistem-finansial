<?php

namespace App\Http\Controllers;

use App\Models\Bidang;
use App\Models\Coa;
use App\Models\Journal;
use App\Models\Payment;
use App\Models\Santri;
use App\Models\TahunAjaran;
use App\Models\Income;
use App\Models\Expense;
use App\Models\Distribution;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $tahunAjaran = TahunAjaran::where('is_active', true)->first();

        if ($user->role === 'kepala_bidang') {
            $bidang = Bidang::find($user->bidang_id);
            if (!$bidang) abort(404, 'Bidang tidak ditemukan');

            $totalTopup = \App\Models\BidangTransaction::where('bidang_id', $bidang->id)
                ->where('type', 'TOPUP')
                ->sum('nominal');

            $totalKeluar = \App\Models\BidangTransaction::where('bidang_id', $bidang->id)
                ->where('type', 'KELUAR')
                ->sum('nominal');

            $rab = \App\Models\Rab::where('bidang_id', $bidang->id)
                ->where('tahun_ajaran_id', optional($tahunAjaran)->id)
                ->first();

            $recentTransactions = \App\Models\BidangTransaction::where('bidang_id', $bidang->id)
                ->latest('tanggal')
                ->latest('id')
                ->take(8)
                ->get();

            $chartData = $this->getChartData($bidang->id);

            return view('dashboard.index', compact(
                'tahunAjaran', 'bidang', 'totalTopup', 'totalKeluar', 'rab',
                'recentTransactions', 'chartData'
            ));
        }

        // Admin / Bendahara logic
        $kasUtama = Coa::find('1101');
        $totalKas = Coa::where('type', 'CASH')->get()->sum('saldo');

        $pemasukanHariIni = Income::whereDate('tanggal', today())->sum('nominal');
        $pengeluaranHariIni = Expense::whereDate('tanggal', today())->sum('nominal');

        $totalSantri = Santri::where('status', 'aktif')->count();
        $pembayaranHariIni = Payment::whereDate('tanggal', today())->count();

        $bidangs = Bidang::all();

        // Recent transactions (last 8)
        $recentPayments = Payment::with(['santri', 'paymentType'])
            ->latest('tanggal')
            ->latest('id')
            ->take(8)
            ->get();

        $chartData = $this->getChartData();

        return view('dashboard.index', compact(
            'tahunAjaran', 'kasUtama', 'totalKas',
            'pemasukanHariIni', 'pengeluaranHariIni',
            'totalSantri', 'pembayaranHariIni',
            'bidangs', 'recentPayments', 'chartData'
        ));
    }

    public function stats()
    {
        $user = auth()->user();
        if ($user->role === 'kepala_bidang') {
            $bidang = Bidang::find($user->bidang_id);
            return response()->json([
                'saldo' => $bidang?->saldo ?? 0,
                // Add more if needed
            ]);
        }

        $totalKas   = Coa::where('type', 'CASH')->get()->sum('saldo');
        $pemasukan  = Income::whereDate('tanggal', today())->sum('nominal');
        $pengeluaran = Expense::whereDate('tanggal', today())->sum('nominal');
        $santriAktif = Santri::where('status', 'aktif')->count();
        $bidangs     = Bidang::select('id', 'nama_bidang', 'saldo')->get();

        return response()->json([
            'total_kas'    => $totalKas,
            'pemasukan'    => $pemasukan,
            'pengeluaran'  => $pengeluaran,
            'santri_aktif' => $santriAktif,
            'bidangs'      => $bidangs,
        ]);
    }

    private function getChartData(?int $bidangId = null): array
    {
        $months = [];
        $incomeData = [];
        $expenseData = [];

        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $months[] = $date->translatedFormat('M Y');

            if ($bidangId) {
                // For Bidang Dashboard: Topup vs Expense
                $incomeData[] = \App\Models\BidangTransaction::where('bidang_id', $bidangId)
                    ->where('type', 'TOPUP')
                    ->whereYear('tanggal', $date->year)
                    ->whereMonth('tanggal', $date->month)
                    ->sum('nominal');
                $expenseData[] = \App\Models\BidangTransaction::where('bidang_id', $bidangId)
                    ->where('type', 'KELUAR')
                    ->whereYear('tanggal', $date->year)
                    ->whereMonth('tanggal', $date->month)
                    ->sum('nominal');
            } else {
                // General
                $incomeData[] = Income::whereYear('tanggal', $date->year)
                    ->whereMonth('tanggal', $date->month)
                    ->sum('nominal');
                $expenseData[] = Expense::whereYear('tanggal', $date->year)
                    ->whereMonth('tanggal', $date->month)
                    ->sum('nominal');
            }
        }

        return [
            'labels'   => $months,
            'income'   => $incomeData,
            'expense'  => $expenseData,
            'label_income' => $bidangId ? 'Top Up' : 'Pemasukan',
            'label_expense' => $bidangId ? 'Pengeluaran' : 'Pengeluaran',
        ];
    }
}
