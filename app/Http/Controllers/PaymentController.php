<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\PaymentType;
use App\Models\Santri;
use App\Models\SyahriahCategory;
use App\Models\TahunAjaran;
use App\Services\PaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    public function __construct(protected PaymentService $service) {}

    public function index(Request $request)
    {
        $query = Payment::with(['santri', 'paymentType', 'user', 'items'])
            ->latest('tanggal')->latest('id');

        if ($request->filled('search')) {
            $query->whereHas('santri', fn($q) => $q->where('nama', 'like', '%' . $request->search . '%')
                ->orWhere('nis', 'like', '%' . $request->search . '%'));
        }
        if ($request->filled('payment_type_id')) {
            $query->where('payment_type_id', $request->payment_type_id);
        }
        if ($request->filled('tanggal_dari')) {
            $query->whereDate('tanggal', '>=', $request->tanggal_dari);
        }
        if ($request->filled('tanggal_sampai')) {
            $query->whereDate('tanggal', '<=', $request->tanggal_sampai);
        }

        $payments = $query->paginate(25)->withQueryString();
        $paymentTypes = PaymentType::all();

        return view('pembayaran.index', compact('payments', 'paymentTypes'));
    }

    public function create()
    {
        $paymentTypes = PaymentType::all();
        $syahriahCategories = SyahriahCategory::all();
        $tahunAjaran = TahunAjaran::where('is_active', true)->first();

        return view('pembayaran.create', compact('paymentTypes', 'syahriahCategories', 'tahunAjaran'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'santri_id'        => 'required|exists:santris,id',
            'metode_bayar'     => 'required|in:CASH,TRANSFER',
            'tanggal'          => 'required|date',
            'keterangan'       => 'nullable|string|max:500',
            'items'            => 'required|array|min:1',
            'items.*.payment_type_id' => 'required|exists:payment_types,id',
            'items.*.nama_item'       => 'required|string',
            'items.*.nominal'         => 'required|numeric|min:0',
            'items.*.bulan_hijriyah'  => 'nullable|string',
            'items.*.tahun_hijriyah'  => 'nullable|string',
        ]);

        try {
            $payment = $this->service->processMultiItem($validated);

            if ($request->expectsJson()) {
                return response()->json([
                    'success'  => true,
                    'message'  => 'Pembayaran berhasil diproses.',
                    'redirect' => route('pembayaran.nota', $payment->id),
                ]);
            }

            return redirect()->route('pembayaran.nota', $payment->id)
                ->with('success', 'Pembayaran berhasil diproses.');
        } catch (\Throwable $e) {
            \Log::error('Payment store error: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);

            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
            }
            return back()->withErrors(['error' => $e->getMessage()])->withInput();
        }
    }

    public function show(int $id)
    {
        $payment = Payment::with(['santri', 'paymentType', 'user', 'items.paymentType'])->findOrFail($id);
        return view('pembayaran.show', compact('payment'));
    }

    public function nota(int $id)
    {
        $payment = Payment::with(['santri', 'paymentType', 'user', 'items.paymentType'])->findOrFail($id);
        return view('pembayaran.nota', compact('payment'));
    }

    public function kwitansi(int $id)
    {
        $payment = Payment::with(['santri', 'paymentType', 'user', 'items.paymentType'])->findOrFail($id);
        return view('pembayaran.kwitansi', compact('payment'));
    }

    public function destroy(int $id)
    {
        try {
            $this->service->deletePayment($id);
            return redirect()->route('pembayaran.index')
                ->with('success', 'Riwayat pembayaran berhasil dihapus dan saldo telah dikembalikan.');
        } catch (\Throwable $e) {
            return back()->withErrors(['error' => 'Gagal menghapus pembayaran: ' . $e->getMessage()]);
        }
    }

    /**
    * Reset all payment data (admin only).
    */
    public function reset()
    {
        try {
            $this->service->resetAll();
            return redirect()->route('pembayaran.index')
                ->with('success', 'Semua data transaksi pembayaran telah dihapus.');
        } catch (\Throwable $e) {
            Log::error('Payment reset error: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return back()->withErrors(['error' => 'Gagal mereset data pembayaran: ' . $e->getMessage()]);
        }
    }


    public function searchSantri(Request $request)
    {
        $query = $request->input('q', '');
        $santris = Santri::where('status', 'aktif')
            ->where(function ($q) use ($query) {
                $q->where('nama', 'like', "%$query%")
                  ->orWhere('nis', 'like', "%$query%");
            })
            ->limit(10)
            ->with(['payments.items.paymentType'])
            ->get(['id', 'nama', 'nis', 'kamar', 'kategori_piutang', 'tahun_hijri_masuk', 'bulan_hijri_masuk', 'tipe_santri', 'is_psb_lunas']);

        $psbTypes = PaymentType::where('kategori', 'PSB')->get();
        $duTypes = PaymentType::where('kategori', 'DAFTAR_ULANG')->get();
        $ujianTypes = PaymentType::where('kategori', 'UJIAN')->get();

        $activeTahunAjaranId = TahunAjaran::where('is_active', true)->value('id');

        $santris->each(function ($santri) use ($psbTypes, $duTypes, $ujianTypes, $activeTahunAjaranId) {
            $paidSyahriah = [];
            $totalPaidPSB = 0;
            $totalPaidDU = 0;
            $totalPaidUjianGanjil = 0;
            $totalPaidUjianGenap = 0;

            foreach ($santri->payments as $payment) {
                foreach ($payment->items as $item) {
                    $kategori = $item->paymentType ? $item->paymentType->kategori : null;
                    if ($kategori === 'SYAHRIAH' && $item->bulan_hijriyah && $item->tahun_hijriyah) {
                        $paidSyahriah[] = $item->bulan_hijriyah . '-' . $item->tahun_hijriyah;
                    } elseif ($kategori === 'UJIAN') {
                        // Count Ujian payments for the active academic year
                        if ($payment->tahun_ajaran_id == $activeTahunAjaranId) {
                            if ($item->bulan_hijriyah === 'Ganjil') {
                                $totalPaidUjianGanjil += $item->nominal;
                            } elseif ($item->bulan_hijriyah === 'Genap') {
                                $totalPaidUjianGenap += $item->nominal;
                            }
                        }
                    } elseif ($kategori === 'PSB') {
                        $totalPaidPSB += $item->nominal;
                    } elseif ($kategori === 'DAFTAR_ULANG') {
                        // Only count Daftar Ulang payments for the currently active academic year
                        if ($payment->tahun_ajaran_id == $activeTahunAjaranId) {
                            $totalPaidDU += $item->nominal;
                        }
                    }
                }
            }
            
            $santri->paid_syahriah = $paidSyahriah;
            // Helper to match payment type name against student tipe_santri
            // Handles ambiguity: "Mukim" should NOT match "Non Mukim" types
            $matchByTipe = function ($types) use ($santri) {
                if (!$santri->tipe_santri) return $types->first();
                $tipe = strtolower(trim($santri->tipe_santri));
                $isNonMukim = str_contains($tipe, 'non');

                return $types->first(function ($t) use ($isNonMukim) {
                    $nama = strtolower($t->nama);
                    if ($isNonMukim) {
                        return str_contains($nama, 'non mukim') || str_contains($nama, 'non-mukim');
                    } else {
                        // "Mukim" student: must contain "mukim" but NOT "non mukim"
                        return str_contains($nama, 'mukim')
                            && !str_contains($nama, 'non mukim')
                            && !str_contains($nama, 'non-mukim');
                    }
                }) ?: $types->first();
            };

            // Match PSB Type by student type (Mukim/Non Mukim)
            $matchedPSB = $matchByTipe($psbTypes);

            // Match DU Type by student type (Mukim/Non Mukim)
            $matchedDU = $matchByTipe($duTypes);

            // Match Ujian Type by student type
            $matchedUjian = $matchByTipe($ujianTypes);

            $defaultPSB = $matchedPSB ? $matchedPSB->nominal_default : 0;
            $defaultDU = $matchedDU ? $matchedDU->nominal_default : 0;
            $defaultUjian = $matchedUjian ? $matchedUjian->nominal_default : 0;
            
            $santri->sisa_tagihan_psb = $santri->is_psb_lunas ? 0 : max(0, $defaultPSB - $totalPaidPSB);
            $santri->sisa_tagihan_du = max(0, $defaultDU - $totalPaidDU);
            $santri->sisa_tagihan_ujian_ganjil = max(0, $defaultUjian - $totalPaidUjianGanjil);
            $santri->sisa_tagihan_ujian_genap = max(0, $defaultUjian - $totalPaidUjianGenap);

            // Pass the matched type IDs so the frontend uses the correct payment_type_id
            $santri->matched_du_type_id = $matchedDU ? $matchedDU->id : null;
            $santri->matched_du_type_nama = $matchedDU ? $matchedDU->nama : 'Daftar Ulang';
            $santri->matched_psb_type_id = $matchedPSB ? $matchedPSB->id : null;
            $santri->matched_psb_type_nama = $matchedPSB ? $matchedPSB->nama : 'PSB';
            $santri->matched_ujian_type_id = $matchedUjian ? $matchedUjian->id : null;
            $santri->matched_ujian_type_nama = $matchedUjian ? $matchedUjian->nama : 'Ujian';

            unset($santri->payments);
        });

        return response()->json($santris);
    }

    /**
     * API endpoint: get bidang COA for auto-fill in expense form.
     */
    public function getBidangCoa(int $id)
    {
        $bidang = \App\Models\Bidang::find($id);
        if (!$bidang) {
            return response()->json(['error' => 'Bidang not found'], 404);
        }
        return response()->json([
            'out_coa_id'   => $bidang->out_coa_id,
            'out_coa_name' => $bidang->outCoa ? $bidang->outCoa->coa_name : null,
            'in_coa_id'    => $bidang->in_coa_id,
        ]);
    }
}
