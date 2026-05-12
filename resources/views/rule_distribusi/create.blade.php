@extends('layouts.app')
@section('title', 'Tambah Rule Distribusi')

@section('content')
<div class="max-w-lg mx-auto">
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6">
        <h3 class="text-lg font-bold text-slate-800 mb-5">Tambah Rule Distribusi</h3>
        <form method="POST" action="{{ route('rule_distribusi.store') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">Grup Rule</label>
                <select name="rule_group" required class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm">
                    <option value="">-- Pilih Grup --</option>
                    <option value="SYAHRIAH" {{ old('rule_group')=='SYAHRIAH'?'selected':'' }}>SYAHRIAH</option>
                    <option value="PSB" {{ old('rule_group')=='PSB'?'selected':'' }}>PSB</option>
                    <option value="DAFTAR_ULANG" {{ old('rule_group')=='DAFTAR_ULANG'?'selected':'' }}>DAFTAR_ULANG</option>
                    <option value="PENJUALAN" {{ old('rule_group')=='PENJUALAN'?'selected':'' }}>PENJUALAN</option>
                    <option value="DONASI" {{ old('rule_group')=='DONASI'?'selected':'' }}>DONASI</option>
                    <option value="LAINNYA" {{ old('rule_group')=='LAINNYA'?'selected':'' }}>LAINNYA</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">Bidang Sumber</label>
                <select name="source_bidang_id" required class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm">
                    <option value="">-- Pilih Bidang Sumber --</option>
                    @foreach($bidangs as $b)
                    <option value="{{ $b->id }}" {{ old('source_bidang_id')==$b->id?'selected':'' }}>{{ $b->nama_bidang }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">Bidang Tujuan</label>
                <select name="target_bidang_id" required class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm">
                    <option value="">-- Pilih Bidang Tujuan --</option>
                    @foreach($bidangs as $b)
                    <option value="{{ $b->id }}" {{ old('target_bidang_id')==$b->id?'selected':'' }}>{{ $b->nama_bidang }}</option>
                    @endforeach
                </select>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Mode</label>
                    <select name="mode" required class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm">
                        <option value="PERCENT">PERCENT (%)</option>
                        <option value="FIX">FIX (Rp)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Nilai</label>
                    <input type="number" name="value" step="any" min="0" required placeholder="0" value="{{ old('value') }}"
                           class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300">
                </div>
            </div>
            <div class="p-3 bg-blue-50 border border-blue-100 rounded-xl text-xs text-blue-700">
                💡 Total persen untuk satu grup tidak boleh melebihi 100%.
            </div>
            <div class="flex space-x-3 pt-2">
                <button type="submit" class="flex-1 py-3 bg-indigo-600 text-white font-semibold rounded-xl hover:bg-indigo-700">Simpan</button>
                <a href="{{ route('rule_distribusi.index') }}" class="py-3 px-5 border border-slate-200 text-slate-600 rounded-xl hover:bg-slate-50 text-sm">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
