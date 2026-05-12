<?php

namespace App\Http\Controllers;

use App\Models\Bidang;
use App\Models\Coa;
use App\Models\Distribution;
use App\Models\TahunAjaran;
use App\Services\DistributionService;
use Illuminate\Http\Request;

class DistributionController extends Controller
{
    public function __construct(protected DistributionService $service) {}

    public function index(Request $request)
    {
        $query = Distribution::with(['bidang', 'user', 'sourceCoa', 'sourceBidang'])->latest('tanggal')->latest('id');

        if ($request->filled('bidang_id')) {
            $query->where('bidang_id', $request->bidang_id);
        }
        if ($request->filled('mode')) {
            $query->where('mode', $request->mode);
        }
        if ($request->filled('tanggal_dari')) {
            $query->whereDate('tanggal', '>=', $request->tanggal_dari);
        }
        if ($request->filled('tanggal_sampai')) {
            $query->whereDate('tanggal', '<=', $request->tanggal_sampai);
        }

        $distributions = $query->paginate(25)->withQueryString();
        $bidangs = Bidang::all();

        return view('distribusi.index', compact('distributions', 'bidangs'));
    }

    public function manual()
    {
        $kasCoas = Coa::where('type', 'CASH')->get();
        $bidangs = Bidang::all();
        return view('distribusi.manual', compact('kasCoas', 'bidangs'));
    }

    public function storeManual(Request $request)
    {
        $validated = $request->validate([
            'source_coa_id' => 'required|exists:coas,id',
            'bidang_id'     => 'required|exists:bidangs,id',
            'nominal'       => 'required|numeric|min:1',
            'keterangan'    => 'required|string|max:500',
        ]);

        $tahunAjaran = TahunAjaran::where('is_active', true)->firstOrFail();

        try {
            $this->service->manualDistribute(
                $validated['source_coa_id'],
                (int) $validated['bidang_id'],
                (float) $validated['nominal'],
                $validated['keterangan'],
                $tahunAjaran->id
            );

            return redirect()->route('distribusi.index')
                ->with('success', 'Distribusi manual berhasil dilakukan.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()])->withInput();
        }
    }

    public function autoDistribute(int $paymentId)
    {
        $payment = \App\Models\Payment::with('paymentType')->findOrFail($paymentId);
        $tahunAjaran = TahunAjaran::where('is_active', true)->firstOrFail();

        try {
            $this->service->autoDistribute($payment, $payment->paymentType, $tahunAjaran);
            return redirect()->route('distribusi.index')
                ->with('success', 'Distribusi otomatis berhasil dijalankan.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
