@extends('layouts.app')
@section('title', 'Jurnal Umum')

@section('content')
<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-2xl font-black text-slate-800">Buku Jurnal Umum</h2>
            <p class="text-slate-500 font-medium text-sm mt-1">Laporan mutasi debit dan kredit seluruh transaksi pesantren</p>
        </div>
    </div>

    {{-- Summary --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
        <div class="bg-emerald-50 rounded-3xl p-6 shadow-[0_2px_10px_-4px_rgba(0,0,0,0.1)] border border-emerald-100 flex items-center gap-5">
            <div class="w-14 h-14 bg-emerald-100 rounded-2xl flex items-center justify-center text-emerald-600 shadow-inner flex-shrink-0">
                <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M7 11l5-5m0 0l5 5m-5-5v12"/></svg>
            </div>
            <div>
                <p class="text-xs font-bold text-emerald-600 uppercase tracking-widest mb-1">Total Debit (Masuk)</p>
                <p class="text-2xl lg:text-3xl font-black text-emerald-800 tracking-tight">Rp {{ number_format($totalDebit, 0, ',', '.') }}</p>
            </div>
        </div>
        
        <div class="bg-red-50 rounded-3xl p-6 shadow-[0_2px_10px_-4px_rgba(0,0,0,0.1)] border border-red-100 flex items-center gap-5">
            <div class="w-14 h-14 bg-red-100 rounded-2xl flex items-center justify-center text-red-600 shadow-inner flex-shrink-0">
                <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 13l-5 5m0 0l-5-5m5 5V6"/></svg>
            </div>
            <div>
                <p class="text-xs font-bold text-red-600 uppercase tracking-widest mb-1">Total Kredit (Keluar)</p>
                <p class="text-2xl lg:text-3xl font-black text-red-800 tracking-tight">Rp {{ number_format($totalCredit, 0, ',', '.') }}</p>
            </div>
        </div>
    </div>

    {{-- Filter --}}
    <div class="bg-white rounded-3xl border border-slate-100 shadow-[0_2px_10px_-4px_rgba(0,0,0,0.1)] p-5">
        <form method="GET" class="flex flex-col md:flex-row gap-4">
            <div class="w-full md:w-1/4">
                <select name="ref_type" class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm font-semibold text-slate-700 focus:bg-white focus:ring-2 focus:ring-slate-800 focus:border-slate-800 transition-colors">
                    <option value="">Semua Filter Referensi</option>
                    <option value="Payment" {{ request('ref_type')=='Payment'?'selected':'' }}>Pembayaran Santri</option>
                    <option value="Distribution" {{ request('ref_type')=='Distribution'?'selected':'' }}>Distribusi Kas</option>
                    <option value="Expense" {{ request('ref_type')=='Expense'?'selected':'' }}>Pengeluaran Kas</option>
                    <option value="Sale" {{ request('ref_type')=='Sale'?'selected':'' }}>Penjualan Barang</option>
                    <option value="Income" {{ request('ref_type')=='Income'?'selected':'' }}>Pemasukan Lain</option>
                </select>
            </div>
            <div class="flex flex-1 items-center gap-2">
                <div class="relative flex-1">
                    <input type="date" name="tanggal_dari" value="{{ request('tanggal_dari') }}"
                           class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm font-semibold text-slate-700 focus:bg-white focus:ring-2 focus:ring-slate-800 focus:border-slate-800 transition-colors">
                </div>
                <span class="text-slate-400 font-bold px-1"> - </span>
                <div class="relative flex-1">
                    <input type="date" name="tanggal_sampai" value="{{ request('tanggal_sampai') }}"
                           class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-xl text-sm font-semibold text-slate-700 focus:bg-white focus:ring-2 focus:ring-slate-800 focus:border-slate-800 transition-colors">
                </div>
                <button type="submit" class="p-3 px-6 bg-slate-800 text-white font-bold rounded-xl hover:bg-slate-900 transition-colors shadow-md flex-shrink-0 h-full">
                    Saring Data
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
                        <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-widest whitespace-nowrap">Tanggal</th>
                        <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-widest min-w-[200px]">Deskripsi Mutasi</th>
                        <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-widest">Referensi</th>
                        <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-widest">Akun Tercatat</th>
                        <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-widest text-right">Debit (Rp)</th>
                        <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-widest text-right">Kredit (Rp)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($journals as $j)
                    <tr class="hover:bg-slate-50/80 transition-colors group">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex items-center text-sm font-semibold text-slate-500 bg-slate-50 px-3 py-1.5 rounded-lg border border-slate-100 gap-2">
                                {{ \Carbon\Carbon::parse($j->tanggal)->format('d M Y') }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <p class="text-sm font-medium text-slate-700 leading-relaxed">{{ $j->keterangan }}</p>
                        </td>
                        <td class="px-6 py-4">
                            <span class="inline-flex px-3 py-1.5 text-[10px] font-bold tracking-widest uppercase rounded-lg bg-indigo-50 text-indigo-600 border border-indigo-100">
                                {{ $j->ref_type }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex flex-col gap-2">
                                <div class="flex items-start gap-2">
                                    <span class="text-[10px] bg-emerald-100 text-emerald-700 font-bold px-1.5 py-0.5 rounded uppercase flex-shrink-0">D</span>
                                    <span class="text-sm font-semibold text-slate-600 leading-tight">{{ $j->debitCoa?->coa_name ?? $j->debit_coa_id }}</span>
                                </div>
                                <div class="flex items-start gap-2">
                                    <span class="text-[10px] bg-red-100 text-red-700 font-bold px-1.5 py-0.5 rounded uppercase flex-shrink-0">K</span>
                                    <span class="text-sm font-semibold text-slate-600 leading-tight">{{ $j->creditCoa?->coa_name ?? $j->credit_coa_id }}</span>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-right align-top">
                            <span class="text-sm font-black text-emerald-600 block mt-0.5">
                                {{ number_format($j->amount, 0, ',', '.') }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right align-top">
                            <span class="text-sm font-black text-red-600 block mt-7">
                                {{ number_format($j->amount, 0, ',', '.') }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-16 text-center">
                            <div class="flex flex-col items-center justify-center">
                                <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mb-4">
                                    <svg class="w-8 h-8 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
                                </div>
                                <h3 class="text-base font-bold text-slate-700">Jurnal Masih Kosong</h3>
                                <p class="text-sm text-slate-400 mt-1">Belum ada mutasi tercatat atau filter tidak membuahkan hasil.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/50">
            {{ $journals->links() }}
        </div>
    </div>
</div>
@endsection
