<?php

namespace App\Http\Controllers;

use App\Models\Santri;
use App\Models\SyahriahCategory;
use App\Models\TahunAjaran;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\SantriImport;
use App\Exports\SantriTemplateExport;

class SantriController extends Controller
{
    public function index(Request $request)
    {
        $query = Santri::query();

        if ($request->filled('search')) {
            $query->where('nama', 'like', '%' . $request->search . '%')
                  ->orWhere('nis', 'like', '%' . $request->search . '%');
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('angkatan')) {
            $query->where('angkatan', $request->angkatan);
        }

        $santris = $query->orderBy('nama')->paginate(25)->withQueryString();
        $angkatans = Santri::distinct()->pluck('angkatan')->filter()->sort()->values();

        return view('santri.index', compact('santris', 'angkatans'));
    }

    public function create()
    {
        $syahriahCategories = SyahriahCategory::all();
        $tahunAjarans = TahunAjaran::orderByDesc('is_active')->orderByDesc('mulai')->get();
        return view('santri.create', compact('syahriahCategories', 'tahunAjarans'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nis'                => 'required|string|max:20|unique:santris,nis',
            'nama'               => 'required|string|max:100',
            'tipe_santri'        => 'required|in:Mukim,Non Mukim',
            'kategori_piutang'   => 'required|string|max:50',
            'angkatan'           => 'required|string|max:30',
            'tanggal_masuk'      => 'required|date',
            'bulan_hijri_masuk'  => 'required|string|max:20',
            'tahun_hijri_masuk'  => 'required|string|max:10',
            'kamar'              => 'nullable|string|max:50',
            'is_psb_lunas'       => 'nullable|boolean',
        ]);

        $validated['status'] = 'aktif';
        $validated['is_psb_lunas'] = $request->has('is_psb_lunas');

        Santri::create($validated);
        return redirect()->route('santri.index')->with('success', 'Santri berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $santri = Santri::findOrFail($id);
        $syahriahCategories = SyahriahCategory::all();
        $tahunAjarans = TahunAjaran::orderByDesc('is_active')->orderByDesc('mulai')->get();
        return view('santri.edit', compact('santri', 'syahriahCategories', 'tahunAjarans'));
    }

    public function update(Request $request, int $id)
    {
        $santri = Santri::findOrFail($id);
        $validated = $request->validate([
            'nis'                => 'required|string|max:20|unique:santris,nis,' . $id,
            'nama'               => 'required|string|max:100',
            'tipe_santri'        => 'required|in:Mukim,Non Mukim',
            'kategori_piutang'   => 'required|string|max:50',
            'angkatan'           => 'required|string|max:30',
            'tanggal_masuk'      => 'required|date',
            'bulan_hijri_masuk'  => 'required|string|max:20',
            'tahun_hijri_masuk'  => 'required|string|max:10',
            'kamar'              => 'nullable|string|max:50',
            'status'             => 'required|in:aktif,alumni,keluar',
            'telepon'            => 'nullable|string|max:20',
            'is_psb_lunas'       => 'nullable|boolean',
        ]);

        $validated['is_psb_lunas'] = $request->has('is_psb_lunas');

        $santri->update($validated);
        return redirect()->route('santri.index')->with('success', 'Data santri berhasil diperbarui.');
    }

    public function destroy(int $id)
    {
        $santri = Santri::findOrFail($id);

        if ($santri->payments()->exists()) {
            return back()->withErrors(['error' => 'Santri tidak bisa dihapus karena masih memiliki riwayat pembayaran.']);
        }

        $santri->delete();
        return redirect()->route('santri.index')->with('success', 'Santri berhasil dihapus.');
    }

    public function show(int $id)
    {
        $santri = Santri::with(['payments' => fn($q) => $q->latest('tanggal')->latest('id'), 'payments.paymentType'])->findOrFail($id);
        return view('santri.show', compact('santri'));
    }

    public function downloadTemplate()
    {
        return Excel::download(new SantriTemplateExport, 'template_import_santri.xlsx');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv|max:5120',
        ]);

        try {
            Excel::import(new SantriImport, $request->file('file'));
            return redirect()->route('santri.index')->with('success', 'Data santri berhasil di-import.');
        } catch (\Maatwebsite\Excel\Validators\ValidationException $e) {
            $failures = $e->failures();
            $errors = [];
            foreach ($failures as $failure) {
                $errors[] = "Baris #{$failure->row()}: " . implode(', ', $failure->errors());
            }
            return redirect()->route('santri.index')
                ->with('import_errors', $errors);
        } catch (\Exception $e) {
            return redirect()->route('santri.index')
                ->with('import_errors', ['Gagal memproses file: ' . $e->getMessage()]);
        }
    }
}
