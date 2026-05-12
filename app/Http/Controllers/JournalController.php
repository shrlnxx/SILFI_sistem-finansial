<?php

namespace App\Http\Controllers;

use App\Models\Coa;
use App\Models\Journal;
use Illuminate\Http\Request;

class JournalController extends Controller
{
    public function index(Request $request)
    {
        $query = Journal::with(['debitCoa', 'creditCoa'])->latest('tanggal')->latest('id');

        if ($request->filled('debit_coa_id')) {
            $query->where('debit_coa_id', $request->debit_coa_id);
        }
        if ($request->filled('credit_coa_id')) {
            $query->where('credit_coa_id', $request->credit_coa_id);
        }
        if ($request->filled('ref_type')) {
            $query->where('ref_type', $request->ref_type);
        }
        if ($request->filled('tanggal_dari')) {
            $query->whereDate('tanggal', '>=', $request->tanggal_dari);
        }
        if ($request->filled('tanggal_sampai')) {
            $query->whereDate('tanggal', '<=', $request->tanggal_sampai);
        }

        $journals      = $query->paginate(30)->withQueryString();
        $coas          = Coa::orderBy('id')->get();
        $totalDebit    = $query->sum('amount');
        $totalCredit   = $totalDebit; // Always balanced

        return view('jurnal.index', compact('journals', 'coas', 'totalDebit', 'totalCredit'));
    }
}
