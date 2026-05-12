@extends('layouts.app')
@section('title', 'Distribusi Dana')

@section('content')
<div class="space-y-4">
    @if(in_array(auth()->user()->role, ['admin','bendahara']))
    <div class="flex justify-end">
        <a href="{{ route('distribusi.manual') }}"
           class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-xl hover:bg-indigo-700 transition-colors">
            <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
            </svg>
            Distribusi Manual
        </a>
    </div>
    @endif

    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
            <h3 class="font-semibold text-slate-800">Riwayat Distribusi</h3>
            <form method="GET" class="flex gap-2">
                <select name="mode" class="px-3 py-1.5 border border-slate-200 rounded-lg text-sm">
                    <option value="">Semua Mode</option>
                    <option value="AUTO" {{ request('mode')=='AUTO'?'selected':'' }}>Auto</option>
                    <option value="MANUAL" {{ request('mode')=='MANUAL'?'selected':'' }}>Manual</option>
                </select>
                <input type="date" name="tanggal_dari" value="{{ request('tanggal_dari') }}"
                       class="px-3 py-1.5 border border-slate-200 rounded-lg text-sm">
                <button type="submit" class="px-3 py-1.5 bg-indigo-600 text-white rounded-lg text-sm">Filter</button>
            </form>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-slate-50">
                        <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase text-left">Bidang</th>
                        <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase text-left">Sumber</th>
                        <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase text-left">Mode</th>
                        <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase text-left">Nominal</th>
                        <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase text-left">Keterangan</th>
                        <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase text-left">Tanggal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($distributions as $d)
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-3">
                            <span class="text-sm font-medium text-slate-800">{{ $d->bidang?->nama_bidang }}</span>
                        </td>
                        <td class="px-4 py-3 text-sm text-slate-500">
                            {{ $d->sourceBidang?->nama_bidang ?? ($d->sourceCoa?->coa_name ?? ($d->source_coa_id ?? '-')) }}
                        </td>
                        <td class="px-4 py-3">
                            <span class="inline-flex px-2 py-1 text-xs font-medium rounded-full
                                {{ $d->mode === 'AUTO' ? 'bg-violet-50 text-violet-700' : 'bg-blue-50 text-blue-700' }}">
                                {{ $d->mode }}
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            <span class="text-sm font-semibold text-indigo-700">Rp {{ number_format($d->nominal, 0, ',', '.') }}</span>
                        </td>
                        <td class="px-4 py-3 text-sm text-slate-500 max-w-xs truncate">{{ $d->keterangan }}</td>
                        <td class="px-4 py-3 text-sm text-slate-500">{{ \Carbon\Carbon::parse($d->tanggal)->format('d/m/Y') }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="px-4 py-10 text-center text-slate-400 text-sm">Belum ada distribusi</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-4 py-3 border-t border-slate-100">{{ $distributions->links() }}</div>
    </div>
</div>
@endsection
