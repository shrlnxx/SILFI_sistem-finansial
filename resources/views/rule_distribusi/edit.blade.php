@extends('layouts.app')
@section('title', 'Edit Rule Distribusi')

@section('content')
<div class="max-w-lg mx-auto">
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6">
        <h3 class="text-lg font-bold text-slate-800 mb-5">Edit Rule Distribusi</h3>
        <form method="POST" action="{{ route('rule_distribusi.update', $rule->id) }}" class="space-y-4">
            @csrf @method('PUT')
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">Grup Rule</label>
                <select name="rule_group" required class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm">
                    @foreach(['SYAHRIAH','PSB','DAFTAR_ULANG','PENJUALAN','DONASI','LAINNYA'] as $g)
                    <option value="{{ $g }}" {{ $rule->rule_group===$g?'selected':'' }}>{{ $g }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">Bidang Sumber</label>
                <select name="source_bidang_id" required class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm">
                    @foreach($bidangs as $b)
                    <option value="{{ $b->id }}" {{ $rule->source_bidang_id==$b->id?'selected':'' }}>{{ $b->nama_bidang }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">Bidang Tujuan</label>
                <select name="target_bidang_id" required class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm">
                    @foreach($bidangs as $b)
                    <option value="{{ $b->id }}" {{ $rule->target_bidang_id==$b->id?'selected':'' }}>{{ $b->nama_bidang }}</option>
                    @endforeach
                </select>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Mode</label>
                    <select name="mode" required class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm">
                        <option value="PERCENT" {{ $rule->mode==='PERCENT'?'selected':'' }}>PERCENT (%)</option>
                        <option value="FIX" {{ $rule->mode==='FIX'?'selected':'' }}>FIX (Rp)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Nilai</label>
                    <input type="number" name="value" value="{{ $rule->value }}" step="any" min="0" required
                           class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300">
                </div>
            </div>
            <div class="flex space-x-3 pt-2">
                <button type="submit" class="flex-1 py-3 bg-indigo-600 text-white font-semibold rounded-xl hover:bg-indigo-700">Perbarui</button>
                <a href="{{ route('rule_distribusi.index') }}" class="py-3 px-5 border border-slate-200 text-slate-600 rounded-xl hover:bg-slate-50 text-sm">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
