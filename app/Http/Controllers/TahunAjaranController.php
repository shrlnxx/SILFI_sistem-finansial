<?php

namespace App\Http\Controllers;

use App\Models\TahunAjaran;
use Illuminate\Http\Request;

class TahunAjaranController extends Controller
{
    public function index()
    {
        $tahuns = TahunAjaran::latest()->get();
        return view('tahun_ajaran.index', compact('tahuns'));
    }

    public function create()
    {
        return view('tahun_ajaran.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama'  => 'required|string|max:100|unique:tahun_ajarans,nama',
            'mulai' => 'required|date',
            'akhir' => 'required|date|after:mulai',
        ]);

        TahunAjaran::create(array_merge($validated, ['is_active' => false]));
        return redirect()->route('tahun_ajaran.index')->with('success', 'Tahun ajaran berhasil ditambahkan.');
    }

    public function setAktif(int $id)
    {
        TahunAjaran::where('is_active', true)->update(['is_active' => false]);
        TahunAjaran::findOrFail($id)->update(['is_active' => true]);

        return redirect()->route('tahun_ajaran.index')
            ->with('success', 'Tahun ajaran aktif berhasil diperbarui.');
    }

    public function edit(int $id)
    {
        $tahun = TahunAjaran::findOrFail($id);
        return view('tahun_ajaran.edit', compact('tahun'));
    }

    public function update(Request $request, int $id)
    {
        $tahun = TahunAjaran::findOrFail($id);
        $validated = $request->validate([
            'nama'  => 'required|string|max:100|unique:tahun_ajarans,nama,' . $id,
            'mulai' => 'required|date',
            'akhir' => 'required|date|after:mulai',
        ]);

        $tahun->update($validated);
        return redirect()->route('tahun_ajaran.index')->with('success', 'Tahun ajaran berhasil diperbarui.');
    }

    public function destroy(int $id)
    {
        $tahun = TahunAjaran::findOrFail($id);
        if ($tahun->is_active) {
            return back()->withErrors(['error' => 'Tahun ajaran aktif tidak bisa dihapus.']);
        }
        $tahun->delete();
        return redirect()->route('tahun_ajaran.index')->with('success', 'Tahun ajaran berhasil dihapus.');
    }

    public function show(int $id)
    {
        $tahun = TahunAjaran::findOrFail($id);
        return view('tahun_ajaran.show', compact('tahun'));
    }
}
