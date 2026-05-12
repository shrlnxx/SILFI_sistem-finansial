@extends('layouts.app')
@section('title', 'Tahun Ajaran')

@section('content')
<div class="space-y-4">
    <div class="flex justify-end">
        <a href="{{ route('tahun_ajaran.create') }}"
           class="w-full sm:w-auto inline-flex items-center justify-center px-4 py-2.5 bg-indigo-600 text-white text-sm font-medium rounded-xl hover:bg-indigo-700 shadow-sm transition-all">
            <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Tambah Tahun Ajaran
        </a>
    </div>
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
            <thead>
                <tr class="bg-slate-50">
                    <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase text-left">Nama</th>
                    <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase text-left">Mulai</th>
                    <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase text-left">Akhir</th>
                    <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase text-left">Status</th>
                    <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase text-left">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @forelse($tahuns as $t)
                <tr class="hover:bg-slate-50 {{ $t->is_active ? 'bg-indigo-50/30' : '' }}">
                    <td class="px-4 py-3 text-sm font-medium text-slate-800">{{ $t->nama }}</td>
                    <td class="px-4 py-3 text-sm text-slate-500">{{ \Carbon\Carbon::parse($t->mulai)->format('d M Y') }}</td>
                    <td class="px-4 py-3 text-sm text-slate-500">{{ \Carbon\Carbon::parse($t->akhir)->format('d M Y') }}</td>
                    <td class="px-4 py-3">
                        @if($t->is_active)
                        <span class="inline-flex px-2 py-1 text-xs font-medium rounded-full bg-emerald-50 text-emerald-700">✓ Aktif</span>
                        @else
                        <span class="inline-flex px-2 py-1 text-xs font-medium rounded-full bg-slate-100 text-slate-500">Tidak Aktif</span>
                        @endif
                    </td>
                    <td class="px-4 py-3">
                        <div class="flex items-center space-x-2">
                            @if(!$t->is_active)
                            <form method="POST" action="{{ route('tahun_ajaran.set_aktif', $t->id) }}">
                                @csrf
                                <button type="submit" class="px-2 py-1 text-xs bg-indigo-50 text-indigo-700 rounded-lg hover:bg-indigo-100">Set Aktif</button>
                            </form>
                            @endif
                            <a href="{{ route('tahun_ajaran.edit', $t->id) }}" class="p-1.5 bg-slate-100 text-slate-600 rounded-lg hover:bg-yellow-50 hover:text-yellow-600 inline-flex">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                </svg>
                            </a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="px-4 py-10 text-center text-slate-400 text-sm">Belum ada tahun ajaran</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
