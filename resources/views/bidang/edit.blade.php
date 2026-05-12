@extends('layouts.app')
@section('title', 'Edit Bidang – ' . $bidang->nama_bidang)

@section('content')
<div class="max-w-lg mx-auto">
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6">
        <h3 class="text-lg font-bold text-slate-800 mb-5">Edit Bidang</h3>
        <form method="POST" action="{{ route('bidang.update', $bidang->id) }}" class="space-y-4">
            @csrf @method('PUT')
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">Nama Bidang</label>
                <input type="text" name="nama_bidang" value="{{ old('nama_bidang', $bidang->nama_bidang) }}" required
                       class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">COA Pemasukan (IN)</label>
                <select name="in_coa_id" class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm">
                    <option value="">-- Pilih COA --</option>
                    @foreach($coas as $c)
                    <option value="{{ $c->id }}" {{ $bidang->in_coa_id===$c->id?'selected':'' }}>{{ $c->id }} – {{ $c->coa_name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">COA Pengeluaran (OUT) *</label>
                <select name="out_coa_id" required class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm">
                    <option value="">-- Pilih COA --</option>
                    @foreach($coas as $c)
                    <option value="{{ $c->id }}" {{ $bidang->out_coa_id===$c->id?'selected':'' }}>{{ $c->id }} – {{ $c->coa_name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">COA Dana Bidang (Aset)</label>
                <select name="dana_coa_id" class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm">
                    <option value="">-- Pilih COA --</option>
                    @foreach($coas as $c)
                    <option value="{{ $c->id }}" {{ $bidang->dana_coa_id===$c->id?'selected':'' }}>{{ $c->id }} – {{ $c->coa_name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex space-x-3 pt-2">
                <button type="submit" class="flex-1 py-3 bg-indigo-600 text-white font-semibold rounded-xl hover:bg-indigo-700">Perbarui</button>
                <a href="{{ route('bidang.index') }}" class="py-3 px-5 border border-slate-200 text-slate-600 rounded-xl hover:bg-slate-50 text-sm">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
