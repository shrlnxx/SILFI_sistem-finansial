@extends('layouts.app')
@section('title', 'Master Bidang')

@section('content')
<div class="space-y-4">
    <div class="flex justify-end">
        <a href="{{ route('bidang.create') }}"
           class="w-full sm:w-auto inline-flex items-center justify-center px-4 py-2.5 bg-indigo-600 text-white text-sm font-medium rounded-xl hover:bg-indigo-700 shadow-sm transition-all">
            <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Tambah Bidang
        </a>
    </div>
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full">
            <thead>
                <tr class="bg-slate-50">
                    <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase text-left">Nama Bidang</th>
                    <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase text-left">COA Pemasukan</th>
                    <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase text-left">COA Pengeluaran</th>
                    <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase text-right">Saldo</th>
                    <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase text-left">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @foreach($bidangs as $b)
                <tr class="hover:bg-slate-50">
                    <td class="px-4 py-3 text-sm font-medium text-slate-800">{{ $b->nama_bidang }}</td>
                    <td class="px-4 py-3 text-sm text-slate-500">{{ $b->in_coa_id ?? '-' }}</td>
                    <td class="px-4 py-3 text-sm text-slate-500">{{ $b->out_coa_id }}</td>
                    <td class="px-4 py-3 text-right text-sm font-semibold text-indigo-700">Rp {{ number_format($b->saldo, 0, ',', '.') }}</td>
                    <td class="px-4 py-3">
                        <div class="flex items-center space-x-2">
                            <a href="{{ route('bidang.edit', $b->id) }}" class="p-1.5 bg-slate-100 text-slate-600 rounded-lg hover:bg-yellow-50 hover:text-yellow-600 inline-flex">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                </svg>
                            </a>
                            <form method="POST" action="{{ route('bidang.destroy', $b->id) }}" onsubmit="return confirm('Hapus bidang ini?')">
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
</div>
@endsection
