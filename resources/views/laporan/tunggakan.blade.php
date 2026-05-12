@extends('layouts.app')
@section('title', 'Laporan Tunggakan Santri')

@section('content')
<div class="space-y-4">
    {{-- Laporan Nav --}}
    @include('laporan.partials.nav')

    {{-- Filter --}}
    <div class="bg-white rounded-2xl border border-slate-100 p-5 shadow-sm">
        <form method="GET" class="flex flex-col sm:flex-row flex-wrap gap-4 items-end">
            <div class="w-full sm:w-auto">
                <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1 block">Bulan Hijriyah</label>
                <select name="bulan_hijriyah" class="w-full px-3 py-2 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                    @foreach($bulanList as $b)
                    <option value="{{ $b }}" {{ $selectedBulan == $b ? 'selected' : '' }}>
                        {{ $b }}
                    </option>
                    @endforeach
                </select>
            </div>
            
            <div class="w-full sm:w-auto">
                <label class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1 block">Tahun Hijriyah</label>
                <select name="tahun_hijriyah" class="w-full px-3 py-2 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                    @foreach($tahunList as $t)
                    <option value="{{ $t }}" {{ $selectedTahun == $t ? 'selected' : '' }}>
                        {{ $t }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="flex gap-2 w-full sm:w-auto">
                <button type="submit" class="flex-1 sm:flex-none px-6 py-2 bg-indigo-600 text-white rounded-xl text-sm font-bold shadow-lg shadow-indigo-100 hover:bg-indigo-700 transition-all">Filter</button>
                <a href="{{ route('laporan.tunggakan') }}" class="flex-1 sm:flex-none px-6 py-2 border border-slate-200 text-slate-600 rounded-xl text-sm font-bold hover:bg-slate-50 transition-all text-center">Reset</a>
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

    <div class="bg-rose-50 border border-rose-100 rounded-2xl p-4 flex items-center justify-between">
        <p class="text-sm text-rose-700">Total Tunggakan ({{ $selectedBulan }} {{ $selectedTahun }}) &mdash; {{ $santris->total() }} Santri</p>
        <p class="text-xl font-bold text-rose-800">Rp {{ number_format($totalTunggakan, 0, ',', '.') }}</p>
    </div>

    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
    <tr class="bg-slate-50">
        <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase text-left whitespace-nowrap">No</th>
        <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase text-left whitespace-nowrap">NIS</th>
        <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase text-left whitespace-nowrap">Nama Santri</th>
        <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase text-left whitespace-nowrap">Kamar / Kelas</th>
        <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase text-center whitespace-nowrap">Nominal</th>
        <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase text-center whitespace-nowrap">Status</th>
    </tr>
</thead>
<tbody class="divide-y divide-slate-50">
    @forelse($santris as $s)
    <tr class="hover:bg-slate-50">
        <td class="px-4 py-2.5 text-sm text-slate-400">{{ $santris->firstItem() + $loop->index }}</td>
        <td class="px-4 py-2.5 text-sm text-slate-600 font-medium">{{ $s->nis }}</td>
        <td class="px-4 py-2.5 text-sm text-slate-800">{{ $s->nama }}</td>
        <td class="px-4 py-2.5 text-sm text-slate-600">{{ $s->kamar ?? '-' }}</td>
        <td class="px-4 py-2.5 text-right text-sm font-semibold text-rose-600">Rp {{ number_format($s->syahriahNominal(),0,',','.') }}</td>
        <td class="px-4 py-2.5 text-center"><span class="inline-flex px-2 py-1 text-xs rounded-full bg-rose-100 text-rose-600 font-semibold">Belum Lunas</span></td>
    </tr>
    @empty
    <tr><td colspan="6" class="px-4 py-10 text-center text-slate-400 text-sm">Tidak ada santri yang menunggak pada periode ini</td></tr>
    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-4 py-3 border-t border-slate-100">{{ $santris->links() }}</div>
    </div>
</div>
@endsection
