@extends('layouts.app')
@section('title', 'Produk')

@section('content')
<div class="space-y-4">
    <div class="flex justify-end">
        <a href="{{ route('produk.create') }}"
           class="w-full sm:w-auto inline-flex items-center justify-center px-4 py-2.5 bg-indigo-600 text-white text-sm font-medium rounded-xl hover:bg-indigo-700 shadow-sm transition-all">
            <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Tambah Produk
        </a>
    </div>
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100">
            <form method="GET" class="flex flex-col sm:flex-row gap-3">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari produk..."
                       class="flex-1 px-3 py-2 border border-slate-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300">
                <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-lg text-sm font-bold shadow-sm hover:bg-indigo-700 transition-all">Cari</button>
            </form>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
            <thead><tr class="bg-slate-50">
                <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase text-left">Nama Produk</th>
                <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase text-right">Harga</th>
                <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase text-right">Stok</th>
                <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase text-left">Satuan</th>
                <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase text-left">Aksi</th>
            </tr></thead>
            <tbody class="divide-y divide-slate-50">
                @forelse($products as $p)
                <tr class="hover:bg-slate-50">
                    <td class="px-4 py-3 text-sm font-medium text-slate-800">{{ $p->nama }}</td>
                    <td class="px-4 py-3 text-right text-sm font-semibold text-indigo-700">Rp {{ number_format($p->harga,0,',','.') }}</td>
                    <td class="px-4 py-3 text-right">
                        <span class="inline-flex px-2 py-1 text-xs font-medium rounded-full {{ $p->stok > 5 ? 'bg-emerald-50 text-emerald-700' : ($p->stok > 0 ? 'bg-amber-50 text-amber-700' : 'bg-red-50 text-red-700') }}">
                            {{ $p->stok }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-sm text-slate-500">{{ $p->satuan ?? '-' }}</td>
                    <td class="px-4 py-3">
                        <div class="flex items-center space-x-2">
                            <a href="{{ route('produk.edit', $p->id) }}" class="p-1.5 bg-slate-100 text-slate-600 rounded-lg hover:bg-yellow-50 hover:text-yellow-600 inline-flex">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                </svg>
                            </a>
                            <form method="POST" action="{{ route('produk.destroy', $p->id) }}" onsubmit="return confirm('Hapus produk ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="p-1.5 bg-slate-100 text-slate-600 rounded-lg hover:bg-red-50 hover:text-red-600 inline-flex">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="px-4 py-10 text-center text-slate-400 text-sm">Belum ada produk</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
        <div class="px-4 py-3 border-t border-slate-100">{{ $products->links() }}</div>
    </div>
</div>
@endsection
