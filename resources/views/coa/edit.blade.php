@extends('layouts.app')
@section('title', 'Edit COA – ' . $coa->id)

@section('content')
<div class="max-w-lg mx-auto">
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6">
        <h3 class="text-lg font-bold text-slate-800 mb-5">Edit COA #{{ $coa->id }}</h3>
        <form method="POST" action="{{ route('coa.update', $coa->id) }}" class="space-y-4">
            @csrf @method('PUT')
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">Kode COA</label>
                <input type="text" value="{{ $coa->id }}" disabled
                       class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm bg-slate-50 text-slate-500 font-mono">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">Nama Akun</label>
                <input type="text" name="coa_name" value="{{ old('coa_name', $coa->coa_name) }}" required
                       class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300">
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Grup</label>
                    <select name="group" required class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm">
                        @foreach(['ASET','KEWAJIBAN','EKUITAS','PENDAPATAN','BEBAN'] as $g)
                        <option value="{{ $g }}" {{ $coa->group===$g?'selected':'' }}>{{ $g }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Tipe</label>
                    <input type="text" name="type" value="{{ old('type', $coa->type) }}" required
                           class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300">
                </div>
                <div class="col-span-2">
                    <label class="block text-sm font-medium text-slate-700 mb-2">Normal Balance</label>
                    <select name="normal" required class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm">
                        <option value="DEBIT" {{ $coa->normal==='DEBIT'?'selected':'' }}>Debit</option>
                        <option value="CREDIT" {{ $coa->normal==='CREDIT'?'selected':'' }}>Kredit</option>
                    </select>
                </div>
            </div>
            <div class="flex space-x-3 pt-2">
                <button type="submit" class="flex-1 py-3 bg-indigo-600 text-white font-semibold rounded-xl hover:bg-indigo-700">Perbarui</button>
                <a href="{{ route('coa.index') }}" class="py-3 px-5 border border-slate-200 text-slate-600 rounded-xl hover:bg-slate-50 text-sm">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
