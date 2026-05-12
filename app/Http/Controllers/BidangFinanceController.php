<?php

namespace App\Http\Controllers;

use App\Models\Bidang;
use App\Models\BidangTransaction;
use App\Models\Rab;
use App\Models\TahunAjaran;
use App\Services\DistributionService;
use Illuminate\Http\Request;

class BidangFinanceController extends Controller
{
    public function __construct(protected DistributionService $distribution) {}

    public function index()
    {
        $user = auth()->user();

        if ($user->role === 'kepala_bidang') {
            $bidangs = Bidang::where('id', $user->bidang_id)->get();
        } else {
            $bidangs = Bidang::with([
                'transactions' => fn($q) => $q->latest()->take(3)
            ])->get();
        }

        $tahunAjaran = TahunAjaran::where('is_active', true)->first();

        return view('keuangan_bidang.index', compact('bidangs', 'tahunAjaran'));
    }

    public function show(int $id)
    {
        $user = auth()->user();

        // Kepala bidang can only see own bidang
        if ($user->role === 'kepala_bidang' && $user->bidang_id !== $id) {
            abort(403, 'Anda tidak memiliki akses ke bidang ini.');
        }

        $bidang = Bidang::findOrFail($id);
        $tahunAjaran = TahunAjaran::where('is_active', true)->first();

        $transactions = BidangTransaction::where('bidang_id', $id)
            ->latest('tanggal')
            ->latest('id')
            ->paginate(20);

        $rab = Rab::where('bidang_id', $id)
            ->where('tahun_ajaran_id', optional($tahunAjaran)->id)
            ->first();

        $totalTopup = BidangTransaction::where('bidang_id', $id)
            ->where('type', 'TOPUP')
            ->sum('nominal');

        $totalKeluar = BidangTransaction::where('bidang_id', $id)
            ->where('type', 'KELUAR')
            ->sum('nominal');

        return view('keuangan_bidang.show', compact(
            'bidang', 'transactions', 'rab', 'totalTopup', 'totalKeluar', 'tahunAjaran'
        ));
    }

    public function rab(int $id)
    {
        $user = auth()->user();
        if ($user->role === 'kepala_bidang' && $user->bidang_id !== $id) {
            abort(403);
        }

        $bidang = Bidang::findOrFail($id);
        $tahunAjaran = TahunAjaran::where('is_active', true)->first();
        $rab = Rab::where('bidang_id', $id)
            ->where('tahun_ajaran_id', optional($tahunAjaran)->id)
            ->first();

        return view('keuangan_bidang.rab', compact('bidang', 'rab', 'tahunAjaran'));
    }

    public function storeRab(Request $request, int $id)
    {
        $user = auth()->user();
        if ($user->role === 'kepala_bidang') {
            abort(403, 'Hanya Admin atau Bendahara yang dapat merubah RAB.');
        }

        if ($user->role === 'kepala_bidang' && $user->bidang_id !== $id) {
            abort(403);
        }

        $validated = $request->validate([
            'total_rab'  => 'required|numeric|min:1',
            'keterangan' => 'nullable|string|max:1000',
        ]);

        $tahunAjaran = TahunAjaran::where('is_active', true)->firstOrFail();

        Rab::updateOrCreate(
            ['bidang_id' => $id, 'tahun_ajaran_id' => $tahunAjaran->id],
            [
                'total_rab'   => $validated['total_rab'],
                'keterangan'  => $validated['keterangan'] ?? null,
                'user_id'     => auth()->id(),
            ]
        );

        return redirect()->route('keuangan_bidang.rab', $id)
            ->with('success', 'RAB berhasil disimpan.');
    }

    public function topup(Request $request, int $id)
    {
        if (auth()->user()->role === 'kepala_bidang') {
            abort(403, 'Akses ditolak.');
        }

        $validated = $request->validate([
            'source'        => 'required|string',
            'nominal'       => 'required|numeric|min:1',
            'keterangan'    => 'required|string|max:500',
        ]);

        $tahunAjaran = TahunAjaran::where('is_active', true)->firstOrFail();

        try {
            if (str_starts_with($validated['source'], 'coa_')) {
                $coaId = str_replace('coa_', '', $validated['source']);
                $this->distribution->manualDistribute(
                    $coaId,
                    $id,
                    (float) $validated['nominal'],
                    $validated['keterangan'],
                    $tahunAjaran->id
                );
            } elseif (str_starts_with($validated['source'], 'bidang_')) {
                $sourceBidangId = (int) str_replace('bidang_', '', $validated['source']);
                $this->distribution->doTransfer(
                    $sourceBidangId,
                    $id,
                    (float) $validated['nominal'],
                    $validated['keterangan'],
                    'Manual',
                    $id, // ref_id
                    'manual',
                    $tahunAjaran->id
                );
            }

            return redirect()->route('keuangan_bidang.show', $id)
                ->with('success', 'Topup berhasil.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => $e->getMessage()]);
        }
    }
}
