@extends('layouts.app')
@section('title', 'Rule Distribusi')

@section('content')
<div class="space-y-4">
    <div class="flex justify-end">
        <a href="{{ route('rule_distribusi.create') }}"
           class="w-full sm:w-auto inline-flex items-center justify-center px-4 py-2.5 bg-indigo-600 text-white text-sm font-medium rounded-xl hover:bg-indigo-700 shadow-sm transition-all">
            <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Tambah Rule
        </a>
    </div>

    @foreach($groups as $group)
    @php $groupRules = $rules->where('rule_group', $group); $sum = $groupSums[$group] ?? 0; @endphp
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h3 class="font-bold text-slate-800">Grup: {{ $group }}</h3>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mt-0.5">Total distribusi: {{ $sum }}%</p>
            </div>
            <div class="flex">
                @if($sum > 100)
                <span class="text-[10px] font-black text-red-600 bg-red-50 border border-red-100 px-3 py-1 rounded-full uppercase tracking-wider">⚠ Melebihi 100%</span>
                @elseif($sum == 100)
                <span class="text-[10px] font-black text-emerald-600 bg-emerald-50 border border-emerald-100 px-3 py-1 rounded-full uppercase tracking-wider">✓ Lengkap</span>
                @else
                <span class="text-[10px] font-black text-amber-600 bg-amber-50 border border-amber-100 px-3 py-1 rounded-full uppercase tracking-wider">{{ 100-$sum }}% tersisa</span>
                @endif
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
            <thead>
                <tr class="bg-slate-50">
                    <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase text-left">Bidang Sumber</th>
                    <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase text-left">Tujuan Bidang</th>
                    <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase text-left">Mode</th>
                    <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase text-right">Nilai</th>
                    <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase text-left">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @foreach($groupRules as $r)
                <tr class="hover:bg-slate-50">
                    <td class="px-4 py-3 text-sm text-slate-600">{{ $r->sourceBidang?->nama_bidang ?? '-' }}</td>
                    <td class="px-4 py-3 text-sm font-medium text-slate-800">{{ $r->targetBidang?->nama_bidang }}</td>
                    <td class="px-4 py-3">
                        <span class="inline-flex px-2 py-1 text-xs font-medium rounded-full {{ $r->mode==='PERCENT' ? 'bg-blue-50 text-blue-700' : 'bg-purple-50 text-purple-700' }}">
                            {{ $r->mode }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-right text-sm font-bold text-indigo-700">
                        {{ $r->value }}{{ $r->mode === 'PERCENT' ? '%' : ' (Rp ' . number_format($r->value,0,',','.') . ')' }}
                    </td>
                    <td class="px-4 py-3">
                        <div class="flex items-center space-x-2">
                            <a href="{{ route('rule_distribusi.edit', $r->id) }}" class="p-1.5 bg-slate-100 text-slate-600 rounded-lg hover:bg-yellow-50 hover:text-yellow-600 inline-flex">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                </svg>
                            </a>
                            <form method="POST" action="{{ route('rule_distribusi.destroy', $r->id) }}" onsubmit="return confirm('Hapus rule ini?')">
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
                @endforeach
            </tbody>
        </table>
    </div>
    @endforeach
</div>
@endsection
