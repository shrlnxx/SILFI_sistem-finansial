@extends('layouts.app')
@section('title', 'Tambah COA')

@section('content')
<div class="max-w-lg mx-auto">
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6">
        <h3 class="text-lg font-bold text-slate-800 mb-5">Tambah Akun COA</h3>
        <form method="POST" action="{{ route('coa.store') }}" class="space-y-4">
            @csrf
            <div class="grid grid-cols-2 gap-4">
                <div class="col-span-2 sm:col-span-1">
                    <label class="block text-sm font-medium text-slate-700 mb-2">Kode COA</label>
                    <input type="text" name="id" value="{{ old('id') }}" required placeholder="1101"
                           class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm font-mono focus:outline-none focus:ring-2 focus:ring-indigo-300">
                </div>
                <div class="col-span-2 sm:col-span-1">
                    <label class="block text-sm font-medium text-slate-700 mb-2">Normal Balance</label>
                    <select name="normal" required class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm">
                        <option value="DEBIT">Debit</option>
                        <option value="CREDIT">Kredit</option>
                    </select>
                </div>
                <div class="col-span-2">
                    <label class="block text-sm font-medium text-slate-700 mb-2">Nama Akun</label>
                    <input type="text" name="coa_name" value="{{ old('coa_name') }}" required
                           class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Grup</label>
                    <select name="group" required class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm">
                        <option value="ASET">ASET</option>
                        <option value="KEWAJIBAN">KEWAJIBAN</option>
                        <option value="EKUITAS">EKUITAS</option>
                        <option value="PENDAPATAN">PENDAPATAN</option>
                        <option value="BEBAN">BEBAN</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Tipe</label>
                    <input type="text" name="type" value="{{ old('type') }}" required placeholder="KAS, PENDAPATAN..."
                           class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300">
                </div>
            </div>
            <div class="flex space-x-3 pt-2">
                <button type="submit" class="flex-1 py-3 bg-indigo-600 text-white font-semibold rounded-xl hover:bg-indigo-700">Simpan</button>
                <a href="{{ route('coa.index') }}" class="py-3 px-5 border border-slate-200 text-slate-600 rounded-xl hover:bg-slate-50 text-sm">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
