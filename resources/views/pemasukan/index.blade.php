@extends('layouts.app')
@section('title', 'Pemasukan Tambahan')

@section('content')
<div class="space-y-6">
    
    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-2xl font-black text-slate-800">Pemasukan Bebas</h2>
            <p class="text-slate-500 font-medium text-sm mt-1">Integrasi data seluruh transaksi kas masuk pesantren</p>
        </div>
        <a href="{{ route('pemasukan.create') }}"
           class="inline-flex items-center justify-center px-6 py-3 bg-emerald-600 text-white text-sm font-bold rounded-xl hover:bg-emerald-700 transition-all shadow-[0_4px_14px_0_rgba(16,185,129,0.39)] hover:shadow-[0_6px_20px_rgba(16,185,129,0.23)] hover:-translate-y-0.5">
            <svg class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
            </svg>
            Catat Pemasukan Manual
        </a>
    </div>

    {{-- Filter --}}
    <div class="bg-white rounded-3xl border border-slate-100 shadow-[0_2px_10px_-4px_rgba(0,0,0,0.1)] p-5">
        <form method="GET" class="flex flex-col sm:flex-row gap-4">
            <div class="flex-1 sm:max-w-xs">
                <select name="source" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm font-semibold text-slate-700 focus:bg-white focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-colors">
                    <option value="">Lacak Semua Sumber</option>
                    <option value="payment" {{ request('source') == 'payment' ? 'selected' : '' }}>Pembayaran Rutin</option>
                    <option value="sale" {{ request('source') == 'sale' ? 'selected' : '' }}>Penjualan Barang</option>
                    <option value="manual" {{ request('source') == 'manual' ? 'selected' : '' }}>Input Manual Bebas</option>
                </select>
            </div>
            <div class="flex items-center gap-2 flex-1 sm:max-w-md">
                <div class="relative w-full">
                    <input type="date" name="tanggal_dari" value="{{ request('tanggal_dari') }}"
                           class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm font-semibold text-slate-700 focus:bg-white focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-colors">
                </div>
                <button type="submit" class="px-6 py-3 bg-slate-800 text-white font-bold rounded-xl hover:bg-slate-900 transition-colors shadow-md flex-shrink-0">
                    Filter
                </button>
            </div>
        </form>
    </div>

    {{-- Table --}}
    <div class="bg-white rounded-3xl border border-slate-100 shadow-[0_2px_10px_-4px_rgba(0,0,0,0.1)] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-slate-50/50 text-left border-b border-slate-100">
                        <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-widest">Tanggal</th>
                        <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-widest">Klasifikasi Sumber</th>
                        <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-widest w-1/3">Detail Keterangan</th>
                        <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-widest text-right">Debit Kas Masuk</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($incomes as $i)
                    <tr class="hover:bg-slate-50/80 transition-colors group">
                        <td class="px-6 py-4">
                            <div class="inline-flex items-center text-sm font-semibold text-slate-500 bg-slate-50 px-3 py-1.5 rounded-lg border border-slate-100 gap-2">
                                <svg class="w-4 h-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                {{ \Carbon\Carbon::parse($i->tanggal)->format('d M Y') }}
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            @php
                                $srcColor = 'bg-slate-100 text-slate-600';
                                if($i->source === 'payment') $srcColor = 'bg-indigo-50 text-indigo-600 border border-indigo-100';
                                if($i->source === 'sale') $srcColor = 'bg-cyan-50 text-cyan-600 border border-cyan-100';
                                if($i->source === 'manual') $srcColor = 'bg-emerald-50 text-emerald-600 border border-emerald-100';
                                
                                $srcLabel = $i->source;
                                if($srcLabel === 'payment') $srcLabel = 'Pembayaran';
                                if($srcLabel === 'sale') $srcLabel = 'Penjualan';
                                if($srcLabel === 'manual') $srcLabel = 'Penerimaan Manual';
                            @endphp
                            <span class="inline-flex px-3 py-1.5 text-xs font-bold tracking-wide uppercase rounded-lg {{ $srcColor }}">
                                {{ $srcLabel }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <p class="text-sm font-medium text-slate-700 max-w-sm">{{ $i->keterangan }}</p>
                        </td>
                        <td class="px-6 py-4 text-right border-l border-slate-50">
                            <span class="text-sm font-black text-emerald-600">
                                Rp {{ number_format($i->nominal, 0, ',', '.') }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-6 py-16 text-center">
                            <div class="flex flex-col items-center justify-center">
                                <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mb-4">
                                    <svg class="w-8 h-8 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </div>
                                <h3 class="text-base font-bold text-slate-700">Pemasukan Kosong</h3>
                                <p class="text-sm text-slate-400 mt-1">Sistem belum mendeteksi pergerakan uang masuk pada rentang waktu ini.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/50">
            {{ $incomes->links() }}
        </div>
    </div>
</div>
@endsection
