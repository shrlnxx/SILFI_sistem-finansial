<?php

namespace App\Http\Controllers;

use App\Models\Bidang;
use App\Models\Coa;
use Illuminate\Http\Request;

class BidangController extends Controller
{
    public function index()
    {
        $bidangs = Bidang::all();
        return view('bidang.index', compact('bidangs'));
    }

    public function create()
    {
        $coas = Coa::orderBy('id')->get();
        return view('bidang.create', compact('coas'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_bidang'  => 'required|string|max:100|unique:bidangs,nama_bidang',
            'in_coa_id'    => 'nullable|exists:coas,id',
            'out_coa_id'   => 'required|exists:coas,id',
            'dana_coa_id'  => 'nullable|exists:coas,id',
            'keterangan'   => 'nullable|string|max:500',
        ]);

        Bidang::create(array_merge($validated, ['saldo' => 0]));
        return redirect()->route('bidang.index')->with('success', 'Bidang berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $bidang = Bidang::findOrFail($id);
        $coas = Coa::orderBy('id')->get();
        return view('bidang.edit', compact('bidang', 'coas'));
    }

    public function update(Request $request, int $id)
    {
        $bidang = Bidang::findOrFail($id);
        $validated = $request->validate([
            'nama_bidang'  => 'required|string|max:100|unique:bidangs,nama_bidang,' . $id,
            'in_coa_id'    => 'nullable|exists:coas,id',
            'out_coa_id'   => 'required|exists:coas,id',
            'dana_coa_id'  => 'nullable|exists:coas,id',
            'keterangan'   => 'nullable|string|max:500',
        ]);

        $bidang->update($validated);
        return redirect()->route('bidang.index')->with('success', 'Bidang berhasil diperbarui.');
    }

    public function destroy(int $id)
    {
        $bidang = Bidang::findOrFail($id);

        if ($bidang->transactions()->exists()) {
            return back()->withErrors(['error' => 'Bidang tidak bisa dihapus karena masih memiliki transaksi.']);
        }

        $bidang->delete();
        return redirect()->route('bidang.index')->with('success', 'Bidang berhasil dihapus.');
    }

    public function show(int $id)
    {
        $bidang = Bidang::with('transactions')->findOrFail($id);
        return view('bidang.show', compact('bidang'));
    }
}
