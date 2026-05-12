@extends('layouts.app')
@section('title', 'Edit Produk – ' . $product->nama)

@section('content')
<div class="max-w-md mx-auto">
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6">
        <h3 class="text-lg font-bold text-slate-800 mb-5">Edit Produk</h3>
        <form method="POST" action="{{ route('produk.update', $product->id) }}" class="space-y-4">
            @csrf @method('PUT')
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">Nama Produk</label>
                <input type="text" name="nama" value="{{ old('nama', $product->nama) }}" required
                       class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300">
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Harga (Rp)</label>
                    <input type="number" name="harga" value="{{ old('harga', $product->harga) }}" min="0" required
                           class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Stok</label>
                    <input type="number" name="stok" value="{{ old('stok', $product->stok) }}" min="0" required
                           class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300">
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">Satuan</label>
                <input type="text" name="satuan" value="{{ old('satuan', $product->satuan) }}"
                       class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300">
            </div>
            <div class="flex space-x-3 pt-2">
                <button type="submit" class="flex-1 py-3 bg-indigo-600 text-white font-semibold rounded-xl hover:bg-indigo-700">Perbarui</button>
                <a href="{{ route('produk.index') }}" class="py-3 px-5 border border-slate-200 text-slate-600 rounded-xl hover:bg-slate-50 text-sm">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
