@extends('layouts.app')
@section('title', 'Laporan Penjualan')
 
@section('content')
<div class="space-y-6">
    {{-- Laporan Nav --}}
    @include('laporan.partials.nav')

    {{-- Filter --}}
    <div class="bg-white rounded-2xl border border-slate-100 p-5 shadow-sm">
        <form method="GET" class="flex flex-col sm:flex-row flex-wrap gap-4 items-end">
            <div class="w-full sm:w-auto">
                <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1 block">Dari Tanggal</label>
                <input type="date" name="tanggal_dari" value="{{ request('tanggal_dari') }}"
                       class="w-full px-3 py-2 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
            </div>
            <div class="hidden sm:flex items-center text-slate-300 pb-2">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
            </div>
            <div class="w-full sm:w-auto">
                <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1 block">Sampai Tanggal</label>
                <input type="date" name="tanggal_sampai" value="{{ request('tanggal_sampai') }}"
                       class="w-full px-3 py-2 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
            </div>
            <div class="flex gap-2 w-full sm:w-auto">
                <button type="submit" class="flex-1 sm:flex-none px-6 py-2 bg-indigo-600 text-white rounded-xl text-sm font-bold shadow-lg shadow-indigo-100 hover:bg-indigo-700 transition-all">Filter</button>
                <a href="{{ request()->url() }}" class="flex-1 sm:flex-none px-6 py-2 border border-slate-200 text-slate-600 rounded-xl text-sm font-bold hover:bg-slate-50 transition-all text-center">Reset</a>
            </div>
            @if(in_array(auth()->user()->role, ['admin', 'bendahara']))
            <div class="w-full sm:w-auto sm:ml-auto">
                <a href="{{ request()->fullUrlWithQuery(['export' => 'excel']) }}" class="flex items-center justify-center gap-2 px-6 py-2 bg-emerald-600 text-white rounded-xl text-sm font-bold shadow-lg shadow-emerald-100 hover:bg-emerald-700 transition-all">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    Export
                </a>
            </div>
            @endif
        </form>
    </div>
 
    {{-- Total Summary --}}
    <div class="bg-indigo-50 border border-indigo-100 rounded-2xl p-4 flex items-center justify-between shadow-sm">
        <p class="text-sm font-semibold text-indigo-700">Total Hasil Penjualan</p>
        <p class="text-xl font-bold text-indigo-800">Rp {{ number_format($total, 0, ',', '.') }}</p>
    </div>

    {{-- Transaction Summary Table --}}
    <div class="space-y-4">
        <h3 class="font-bold text-slate-800 px-2 flex items-center gap-2">
            <div class="w-1.5 h-6 bg-indigo-500 rounded-full"></div>
            Ringkasan Transaksi Penjualan
        </h3>
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-100">
                            <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase text-left whitespace-nowrap">No</th>
                            <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase text-left whitespace-nowrap">Tanggal</th>
                            <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase text-left whitespace-nowrap">Kasir</th>
                            <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase text-left whitespace-nowrap">Produk Terjual</th>
                            <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase text-right whitespace-nowrap">Total Transaksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @forelse($sales as $s)
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="px-4 py-3 text-slate-400">{{ $sales->firstItem() + $loop->index }}</td>
                            <td class="px-4 py-3 text-slate-600 underline decoration-slate-200 underline-offset-4">{{ \Carbon\Carbon::parse($s->tanggal)->format('d/m/Y') }}</td>
                            <td class="px-4 py-3 font-medium text-slate-700">{{ $s->user?->name ?? 'System' }}</td>
                            <td class="px-4 py-3">
                                <span class="px-2 py-1 bg-slate-100 text-slate-600 rounded text-[11px] font-bold">
                                    {{ $s->items->count() }} Item
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right font-bold text-indigo-700">Rp {{ number_format($s->total,0,',','.') }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="px-4 py-12 text-center text-slate-400 italic">Tidak ada transaksi penjualan</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($sales->hasPages())
            <div class="px-4 py-3 border-t border-slate-100 bg-slate-50/50">{{ $sales->appends(['items_page' => request('items_page')])->links() }}</div>
            @endif
        </div>
    </div>

    {{-- Itemized Detailed Table --}}
    <div class="space-y-4">
        <h3 class="font-bold text-slate-800 px-2 flex items-center gap-2 uppercase tracking-wide text-xs">
            <div class="w-1.5 h-6 bg-emerald-500 rounded-full"></div>
            Detail Penjualan per Barang (Itemized)
        </h3>
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-100">
                            <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase text-left whitespace-nowrap">Tanggal</th>
                            <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase text-left whitespace-nowrap">Nama Barang</th>
                            <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase text-center whitespace-nowrap">Qty</th>
                            <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase text-right whitespace-nowrap">Harga Satuan</th>
                            <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase text-right whitespace-nowrap">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @forelse($detailedItems as $item)
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="px-4 py-3 text-slate-500 text-xs">{{ \Carbon\Carbon::parse($item->sale?->tanggal)->format('d/m/Y') }}</td>
                            <td class="px-4 py-3 font-semibold text-slate-700">{{ $item->product?->nama ?? 'Unknown' }}</td>
                            <td class="px-4 py-3 text-center">
                                <span class="inline-flex items-center px-2 py-0.5 rounded bg-emerald-50 text-emerald-700 text-xs font-bold border border-emerald-100">
                                    {{ $item->qty }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right text-slate-500">Rp {{ number_format($item->price,0,',','.') }}</td>
                            <td class="px-4 py-3 text-right font-bold text-slate-800">Rp {{ number_format($item->subtotal,0,',','.') }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="px-4 py-12 text-center text-slate-400 italic">Tidak ada item terjual</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($detailedItems->hasPages())
            <div class="px-4 py-3 border-t border-slate-100 bg-slate-50/50">{{ $detailedItems->appends(['sales_page' => request('sales_page')])->links() }}</div>
            @endif
        </div>
    </div>

    {{-- Aggregate Summary by Product --}}
    <div class="space-y-4">
        <h3 class="font-bold text-slate-800 px-2 flex items-center gap-2 text-xs uppercase tracking-wide">
            <div class="w-1.5 h-6 bg-amber-500 rounded-full"></div>
            Total Penjualan per Produk (Aggregate)
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            @forelse($itemSummary as $summary)
            <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-4 hover:border-indigo-200 transition-colors">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Produk #{{ $summary->product_id }}</span>
                    <span class="px-2 py-0.5 bg-amber-50 text-amber-600 rounded-full text-[10px] font-black tracking-tight border border-amber-100">
                        {{ number_format($summary->total_qty) }} Terjual
                    </span>
                </div>
                <h4 class="font-bold text-slate-800 text-sm mb-1 truncate">{{ $summary->product?->nama }}</h4>
                <p class="text-indigo-600 font-black text-lg">Rp {{ number_format($summary->total_amount, 0, ',', '.') }}</p>
            </div>
            @empty
            <div class="col-span-full py-8 text-center text-slate-400 text-sm italic">Belum ada ringkasan produk</div>
            @endforelse
        </div>
    </div>
</div>
@endsection
