<?php

namespace App\Http\Controllers;

use App\Models\Bidang;
use App\Models\Coa;
use App\Models\DistributionRule;
use Illuminate\Http\Request;

class DistributionRuleController extends Controller
{
    public function index()
    {
        $rules = DistributionRule::with(['sourceBidang', 'targetBidang'])->orderBy('rule_group')->get();
        $groups = $rules->pluck('rule_group')->unique();

        // Calculate sum per group
        $groupSums = [];
        foreach ($groups as $group) {
            $groupSums[$group] = $rules->where('rule_group', $group)->where('mode', 'PERCENT')->sum('value');
        }

        return view('rule_distribusi.index', compact('rules', 'groups', 'groupSums'));
    }

    public function create()
    {
        $bidangs = Bidang::all();
        return view('rule_distribusi.create', compact('bidangs'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'rule_group'       => 'required|in:SYAHRIAH,PSB,DAFTAR_ULANG,PENJUALAN,DONASI,LAINNYA',
            'source_bidang_id' => 'required|exists:bidangs,id',
            'target_bidang_id' => 'required|exists:bidangs,id',
            'mode'             => 'required|in:PERCENT,FIX',
            'value'            => 'required|numeric|min:0',
        ]);

        // Validate total percentage per group (if PERCENT mode)
        if ($validated['mode'] === 'PERCENT') {
            $existing = DistributionRule::where('rule_group', $validated['rule_group'])
                ->where('mode', 'PERCENT')
                ->sum('value');

            if (($existing + $validated['value']) > 100) {
                return back()->withErrors([
                    'value' => 'Total persentase untuk grup ' . $validated['rule_group'] .
                               ' melebihi 100%. Sisa yang tersedia: ' . (100 - $existing) . '%'
                ])->withInput();
            }
        }

        DistributionRule::create($validated);
        return redirect()->route('rule_distribusi.index')->with('success', 'Rule distribusi berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        $rule = DistributionRule::findOrFail($id);
        $bidangs = Bidang::all();
        return view('rule_distribusi.edit', compact('rule', 'bidangs'));
    }

    public function update(Request $request, int $id)
    {
        $rule = DistributionRule::findOrFail($id);
        $validated = $request->validate([
            'rule_group'       => 'required|in:SYAHRIAH,PSB,DAFTAR_ULANG,PENJUALAN,DONASI,LAINNYA',
            'source_bidang_id' => 'required|exists:bidangs,id',
            'target_bidang_id' => 'required|exists:bidangs,id',
            'mode'             => 'required|in:PERCENT,FIX',
            'value'            => 'required|numeric|min:0',
        ]);

        if ($validated['mode'] === 'PERCENT') {
            $existing = DistributionRule::where('rule_group', $validated['rule_group'])
                ->where('mode', 'PERCENT')
                ->where('id', '!=', $id)
                ->sum('value');

            if (($existing + $validated['value']) > 100) {
                return back()->withErrors([
                    'value' => 'Total persentase melebihi 100%.'
                ])->withInput();
            }
        }

        $rule->update($validated);
        return redirect()->route('rule_distribusi.index')->with('success', 'Rule distribusi berhasil diperbarui.');
    }

    public function destroy(int $id)
    {
        DistributionRule::findOrFail($id)->delete();
        return redirect()->route('rule_distribusi.index')->with('success', 'Rule distribusi berhasil dihapus.');
    }

    public function show(int $id)
    {
        $rule = DistributionRule::with(['sourceBidang', 'targetBidang'])->findOrFail($id);
        return view('rule_distribusi.show', compact('rule'));
    }
}
