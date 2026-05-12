@extends('layouts.app')
@section('title', 'Penjualan')

@section('content')
<div class="space-y-4">
    <div class="flex justify-end">
        <a href="{{ route('penjualan.create') }}"
           class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-xl hover:bg-indigo-700">
            <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Input Penjualan
        </a>
    </div>
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead><tr class="bg-slate-50">
                    <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase text-left">No</th>
                    <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase text-left">Tanggal</th>
                    <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase text-left">Item</th>
                    <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase text-left">Kasir</th>
                    <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase text-right">Total</th>
                    <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase text-left">Aksi</th>
                </tr></thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($sales as $s)
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-3 text-sm text-slate-400">{{ $sales->firstItem() + $loop->index }}</td>
                        <td class="px-4 py-3 text-sm text-slate-500">{{ \Carbon\Carbon::parse($s->tanggal)->format('d/m/Y') }}</td>
                        <td class="px-4 py-3 text-sm text-slate-600">{{ $s->items->count() }} produk</td>
                        <td class="px-4 py-3 text-sm text-slate-500">{{ $s->user?->name }}</td>
                        <td class="px-4 py-3 text-right text-sm font-semibold text-emerald-700">Rp {{ number_format($s->total,0,',','.') }}</td>
                        <td class="px-4 py-3">
                            <a href="{{ route('penjualan.show', $s->id) }}" class="p-1.5 bg-slate-100 text-slate-600 rounded-lg hover:bg-indigo-50 hover:text-indigo-600 inline-flex">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="px-4 py-10 text-center text-slate-400 text-sm">Belum ada penjualan</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-4 py-3 border-t border-slate-100">{{ $sales->links() }}</div>
    </div>
</div>
@endsection
