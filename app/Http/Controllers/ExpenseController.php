<?php

namespace App\Http\Controllers;

use App\Models\Bidang;
use App\Models\Coa;
use App\Models\Expense;
use App\Models\TahunAjaran;
use App\Services\ExpenseService;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    public function __construct(protected ExpenseService $service) {}

    public function index(Request $request)
    {
        $user = auth()->user();
        $query = Expense::with(['bidang', 'user'])->latest('tanggal')->latest('id');

        // Kepala bidang only sees their own bidang
        if ($user->role === 'kepala_bidang') {
            $query->where('bidang_id', $user->bidang_id);
        }

        if ($request->filled('bidang_id')) {
            $query->where('bidang_id', $request->bidang_id);
        }
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }
        if ($request->filled('tanggal_dari')) {
            $query->whereDate('tanggal', '>=', $request->tanggal_dari);
        }
        if ($request->filled('tanggal_sampai')) {
            $query->whereDate('tanggal', '<=', $request->tanggal_sampai);
        }

        $expenses = $query->paginate(25)->withQueryString();
        $bidangs = Bidang::all();

        return view('pengeluaran.index', compact('expenses', 'bidangs'));
    }

    public function create()
    {
        $user = auth()->user();
        $bidangs = $user->role === 'kepala_bidang'
            ? Bidang::where('id', $user->bidang_id)->get()
            : Bidang::all();

        $kasCoas = Coa::where('type', 'CASH')->get();
        $bebanCoas = Coa::whereIn('group', ['EXPENSE', 'BEBAN'])->get();

        return view('pengeluaran.create', compact('bidangs', 'kasCoas', 'bebanCoas'));
    }

    public function store(Request $request)
    {
        $user = auth()->user();

        if ($user->role === 'kepala_bidang') {
            // Bidang expense
            $validated = $request->validate([
                'nominal'    => 'required|numeric|min:1',
                'keterangan' => 'required|string|max:500',
                'tanggal'    => 'required|date',
                'coa_id'     => 'nullable|exists:coas,id',
            ]);
            $validated['bidang_id'] = $user->bidang_id;

            $notaPath = null;
            if ($request->hasFile('nota')) {
                $notaPath = $request->file('nota')->store('nota', 'public');
            }

            try {
                $expense = $this->service->processBidangExpense($validated, $notaPath);
                return redirect()->route('pengeluaran.show', $expense->id)
                    ->with('success', 'Pengeluaran berhasil dicatat.');
            } catch (\Throwable $e) {
                return back()->withErrors(['error' => $e->getMessage()])->withInput();
            }
        }

        // Admin/Bendahara – can choose type
        $validated = $request->validate([
            'type'       => 'required|in:bidang,umum',
            'bidang_id'  => 'required_if:type,bidang|nullable|exists:bidangs,id',
            'coa_id'     => 'required|exists:coas,id',
            'kas_coa_id' => 'required_if:type,umum|nullable|exists:coas,id',
            'nominal'    => 'required|numeric|min:1',
            'keterangan' => 'required|string|max:500',
            'tanggal'    => 'required|date',
        ]);

        try {
            if ($validated['type'] === 'bidang') {
                $notaPath = null;
                if ($request->hasFile('nota')) {
                    $notaPath = $request->file('nota')->store('nota', 'public');
                }
                $expense = $this->service->processBidangExpense($validated, $notaPath);
            } else {
                $expense = $this->service->processAdminExpense($validated);
            }

            return redirect()->route('pengeluaran.show', $expense->id)
                ->with('success', 'Pengeluaran berhasil dicatat.');
        } catch (\Throwable $e) {
            return back()->withErrors(['error' => $e->getMessage()])->withInput();
        }
    }

    public function show(int $id)
    {
        $expense = Expense::with(['bidang', 'user'])->findOrFail($id);

        // Kepala bidang can only see own bidang
        if (auth()->user()->role === 'kepala_bidang' && $expense->bidang_id !== auth()->user()->bidang_id) {
            abort(403);
        }

        return view('pengeluaran.show', compact('expense'));
    }
}
