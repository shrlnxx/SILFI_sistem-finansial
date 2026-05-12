<?php

namespace App\Http\Controllers;

use App\Models\Coa;
use App\Models\Income;
use App\Models\TahunAjaran;
use App\Services\JournalService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class IncomeController extends Controller
{
    public function __construct(protected JournalService $journal) {}

    public function index(Request $request)
    {
        $query = Income::with(['user'])->latest('tanggal')->latest('id');

        if ($request->filled('source')) {
            $query->where('source', $request->source);
        }
        if ($request->filled('tanggal_dari')) {
            $query->whereDate('tanggal', '>=', $request->tanggal_dari);
        }
        if ($request->filled('tanggal_sampai')) {
            $query->whereDate('tanggal', '<=', $request->tanggal_sampai);
        }

        $incomes = $query->paginate(25)->withQueryString();
        $totalIncome = $query->sum('nominal');

        return view('pemasukan.index', compact('incomes', 'totalIncome'));
    }

    public function create()
    {
        // Only show revenue COAs and cash COAs
        $incomeCoas = Coa::whereIn('group', ['INCOME', 'PENDAPATAN'])->get();
        $kasCoas = Coa::where('type', 'CASH')->get();
        return view('pemasukan.create', compact('incomeCoas', 'kasCoas'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'coa_id'     => 'required|exists:coas,id',
            'kas_coa_id' => 'required|exists:coas,id',
            'nominal'    => 'required|numeric|min:1',
            'keterangan' => 'required|string|max:500',
            'tanggal'    => 'required|date',
        ]);

        $tahunAjaran = TahunAjaran::where('is_active', true)->firstOrFail();

        try {
            DB::transaction(function () use ($validated, $tahunAjaran) {
                $kasCoaId = $validated['kas_coa_id'];

                $income = Income::create([
                    'source'          => 'manual',
                    'ref_id'          => 0,
                    'ref_type'        => 'Manual',
                    'coa_id'          => $validated['coa_id'],
                    'kas_coa_id'      => $kasCoaId,
                    'nominal'         => $validated['nominal'],
                    'keterangan'      => $validated['keterangan'],
                    'tahun_ajaran_id' => $tahunAjaran->id,
                    'user_id'         => auth()->id(),
                    'tanggal'         => $validated['tanggal'],
                ]);

                Coa::where('id', $kasCoaId)->increment('saldo', $validated['nominal']);
                Coa::where('id', $validated['coa_id'])->increment('saldo', $validated['nominal']);

                // Credit the Bidang whose in_coa_id matches this income's COA
                $bidang = \App\Models\Bidang::where('in_coa_id', $validated['coa_id'])->first();
                if ($bidang) {
                    $bidang->increment('saldo', $validated['nominal']);
                    \App\Models\BidangTransaction::create([
                        'bidang_id'       => $bidang->id,
                        'type'            => 'TOPUP',
                        'nominal'         => $validated['nominal'],
                        'keterangan'      => 'Pemasukan Manual - ' . $validated['keterangan'],
                        'ref_type'        => 'Manual',
                        'ref_id'          => $income->id,
                        'tahun_ajaran_id' => $tahunAjaran->id,
                        'tanggal'         => $validated['tanggal'],
                    ]);
                }
                $this->journal->create(
                    'Pemasukan Manual - ' . $validated['keterangan'],
                    'Income',
                    $income->id,
                    $kasCoaId,
                    $validated['coa_id'],
                    $validated['nominal'],
                    $tahunAjaran->id
                );
            });
        } catch (\Throwable $e) {
            return back()->withErrors(['error' => $e->getMessage()])->withInput();
        }

        return redirect()->route('pemasukan.index')->with('success', 'Pemasukan berhasil dicatat.');
    }
}
