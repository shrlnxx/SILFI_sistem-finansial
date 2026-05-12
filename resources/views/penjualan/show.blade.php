@extends('layouts.app')
@section('title', 'Detail Penjualan #' . $sale->id)

@section('content')
<div class="max-w-2xl mx-auto">
    <a href="{{ route('penjualan.index') }}" class="flex items-center text-sm text-slate-500 hover:text-slate-700 mb-4">
        <svg class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
        Kembali
    </a>
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="p-5 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h3 class="font-bold text-slate-800">Penjualan #{{ str_pad($sale->id,5,'0',STR_PAD_LEFT) }}</h3>
                <p class="text-slate-400 text-sm">{{ \Carbon\Carbon::parse($sale->tanggal)->format('d M Y') }} – {{ $sale->user?->name }}</p>
            </div>
            <span class="inline-flex px-3 py-1.5 text-sm font-semibold rounded-full bg-emerald-50 text-emerald-700">
                Rp {{ number_format($sale->total,0,',','.') }}
            </span>
        </div>
        <table class="w-full">
            <thead><tr class="bg-slate-50">
                <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase text-left">Produk</th>
                <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase text-right">Qty</th>
                <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase text-right">Harga</th>
                <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase text-right">Subtotal</th>
            </tr></thead>
            <tbody class="divide-y divide-slate-50">
                @foreach($sale->items as $item)
                <tr>
                    <td class="px-4 py-3 text-sm font-medium text-slate-800">{{ $item->product?->nama }}</td>
                    <td class="px-4 py-3 text-right text-sm text-slate-600">{{ $item->qty }}</td>
                    <td class="px-4 py-3 text-right text-sm text-slate-600">Rp {{ number_format($item->price,0,',','.') }}</td>
                    <td class="px-4 py-3 text-right text-sm font-semibold text-slate-800">Rp {{ number_format($item->subtotal,0,',','.') }}</td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr class="bg-indigo-50">
                    <td colspan="3" class="px-4 py-3 text-right font-semibold text-indigo-700">Total</td>
                    <td class="px-4 py-3 text-right text-xl font-bold text-indigo-800">Rp {{ number_format($sale->total,0,',','.') }}</td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
@endsection
