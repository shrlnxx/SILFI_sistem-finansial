<?php

namespace App\Http\Controllers;

use App\Models\Coa;
use App\Models\Journal;
use Illuminate\Http\Request;

class CoaController extends Controller
{
    public function index(Request $request)
    {
        $query = Coa::query();
        if ($request->filled('group')) {
            $query->where('group', $request->group);
        }
        if ($request->filled('search')) {
            $query->where('coa_name', 'like', '%' . $request->search . '%')
                  ->orWhere('id', 'like', '%' . $request->search . '%');
        }
        $coas = $query->orderBy('id')->paginate(30)->withQueryString();
        $groups = Coa::distinct()->pluck('group');
        return view('coa.index', compact('coas', 'groups'));
    }

    public function create()
    {
        return view('coa.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id'       => 'required|string|max:10|unique:coas,id',
            'coa_name' => 'required|string|max:100',
            'group'    => 'required|in:ASET,KEWAJIBAN,EKUITAS,PENDAPATAN,BEBAN',
            'type'     => 'required|string|max:50',
            'normal'   => 'required|in:DEBIT,CREDIT',
        ]);

        Coa::create($validated);
        return redirect()->route('coa.index')->with('success', 'COA berhasil ditambahkan.');
    }

    public function edit(string $id)
    {
        $coa = Coa::findOrFail($id);
        return view('coa.edit', compact('coa'));
    }

    public function update(Request $request, string $id)
    {
        $coa = Coa::findOrFail($id);
        $validated = $request->validate([
            'coa_name' => 'required|string|max:100',
            'group'    => 'required|in:ASET,KEWAJIBAN,EKUITAS,PENDAPATAN,BEBAN',
            'type'     => 'required|string|max:50',
            'normal'   => 'required|in:DEBIT,CREDIT',
        ]);

        $coa->update($validated);
        return redirect()->route('coa.index')->with('success', 'COA berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $coa = Coa::findOrFail($id);

        if (Journal::where('debit_coa_id', $id)->orWhere('credit_coa_id', $id)->exists()) {
            return back()->withErrors(['error' => 'COA tidak bisa dihapus karena sudah digunakan dalam jurnal.']);
        }

        $coa->delete();
        return redirect()->route('coa.index')->with('success', 'COA berhasil dihapus.');
    }

    public function show(string $id)
    {
        $coa = Coa::with(['journals'])->findOrFail($id);
        return view('coa.show', compact('coa'));
    }
}
