{{-- Laporan Pemasukan --}}
@extends('layouts.app')
@section('title', 'Laporan Pemasukan')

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
            <div class="w-full sm:w-auto">
                <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1 block">Pilih Akun (COA)</label>
                <select name="coa_id" class="w-full px-3 py-2 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                    <option value="">Semua Akun</option>
                    @foreach($pendapatanCoas as $coa)
                    <option value="{{ $coa->id }}" {{ request('coa_id') == $coa->id ? 'selected' : '' }}>
                        {{ $coa->coa_name }}
                    </option>
                    @endforeach
                </select>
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
    <div class="bg-emerald-50 border border-emerald-100 rounded-2xl p-4 flex items-center justify-between">
        <p class="text-sm text-emerald-700">Total Pemasukan</p>
        <p class="text-xl font-bold text-emerald-800">Rp {{ number_format($total, 0, ',', '.') }}</p>
    </div>
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-slate-50">
                        <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase text-left whitespace-nowrap">Tanggal</th>
                        <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase text-left whitespace-nowrap">Sumber</th>
                        <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase text-left whitespace-nowrap">Keterangan</th>
                        <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase text-right whitespace-nowrap">Nominal</th>
                    </tr>
                </thead>
            <tbody class="divide-y divide-slate-50">
                @forelse($incomes as $i)
                <tr class="hover:bg-slate-50">
                    <td class="px-4 py-2.5 text-sm text-slate-500">{{ \Carbon\Carbon::parse($i->tanggal)->format('d/m/Y') }}</td>
                    <td class="px-4 py-2.5"><span class="inline-flex px-2 py-1 text-xs rounded-full bg-slate-100 text-slate-600">{{ ucfirst($i->source) }}</span></td>
                    <td class="px-4 py-2.5 text-sm text-slate-700">{{ $i->keterangan }}</td>
                    <td class="px-4 py-2.5 text-right text-sm font-semibold text-emerald-700">Rp {{ number_format($i->nominal,0,',','.') }}</td>
                </tr>
                @empty
                <tr><td colspan="4" class="px-4 py-10 text-center text-slate-400 text-sm">Tidak ada data</td></tr>
                @endforelse
            </tbody>
            </table>
        </div>
        <div class="px-4 py-3 border-t border-slate-100">{{ $incomes->links() }}</div>
    </div>
</div>
@endsection
