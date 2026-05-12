@extends('layouts.app')
@section('title', 'Laporan Jurnal')

@section('content')
<div class="space-y-4">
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
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="bg-slate-50">
                        <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase text-left whitespace-nowrap">Tanggal</th>
                        <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase text-left whitespace-nowrap">Keterangan</th>
                        <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase text-left whitespace-nowrap">Debit</th>
                        <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase text-left whitespace-nowrap">Kredit</th>
                        <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase text-right whitespace-nowrap">Nominal</th>
                    </tr>
                </thead>
            <tbody class="divide-y divide-slate-50">
                @forelse($journals as $j)
                <tr class="hover:bg-slate-50">
                    <td class="px-4 py-2.5 text-slate-500">{{ \Carbon\Carbon::parse($j->tanggal)->format('d/m/Y') }}</td>
                    <td class="px-4 py-2.5 text-slate-700 max-w-xs truncate">{{ $j->description }}</td>
                    <td class="px-4 py-2.5 text-slate-600">{{ $j->debitCoa?->coa_name ?? $j->debit_coa_id }}</td>
                    <td class="px-4 py-2.5 text-slate-600">{{ $j->creditCoa?->coa_name ?? $j->credit_coa_id }}</td>
                    <td class="px-4 py-2.5 text-right font-semibold text-slate-700">Rp {{ number_format($j->amount,0,',','.') }}</td>
                </tr>
                @empty
                <tr><td colspan="5" class="px-4 py-10 text-center text-slate-400">Tidak ada data</td></tr>
                @endforelse
            </tbody>
            <tfoot>
                <tr class="bg-slate-50 font-bold">
                    <td colspan="4" class="px-4 py-3 text-right text-slate-700">Total:</td>
                    <td class="px-4 py-3 text-right text-slate-800">Rp {{ number_format($total,0,',','.') }}</td>
                </tr>
            </tfoot>
        </table>
    </div>
    <div class="px-4 py-3 border-t border-slate-100">{{ $journals->links() }}</div>
</div>
</div>
@endsection
