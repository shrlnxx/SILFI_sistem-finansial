@extends('layouts.app')
@section('title', 'RAB Bidang ' . $bidang->nama_bidang)

@section('content')
<div class="max-w-lg mx-auto">
    <a href="{{ route('keuangan_bidang.show', $bidang->id) }}" class="flex items-center text-sm text-slate-500 hover:text-slate-700 mb-4">
        <svg class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
        Kembali
    </a>
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6">
        <h3 class="font-bold text-slate-800 mb-1">Rencana Anggaran Belanja (RAB)</h3>
        <p class="text-slate-500 text-sm mb-6">Bidang {{ $bidang->nama_bidang }} – {{ optional($tahunAjaran)->nama }}</p>

        @if($rab)
        <div class="grid grid-cols-2 gap-4 mb-6">
            <div class="bg-indigo-50 rounded-xl p-4">
                <p class="text-xs text-indigo-500 mb-1">Total RAB</p>
                <p class="text-lg font-bold text-indigo-800">Rp {{ number_format($rab->total_rab, 0, ',', '.') }}</p>
            </div>
            <div class="bg-slate-50 rounded-xl p-4">
                <p class="text-xs text-slate-500 mb-1">Dibuat</p>
                <p class="text-sm font-semibold text-slate-700">{{ \Carbon\Carbon::parse($rab->created_at)->format('d M Y') }}</p>
            </div>
        </div>
        @else
        <div class="p-4 bg-amber-50 border border-amber-100 rounded-xl text-sm text-amber-700 mb-6">
            Belum ada RAB untuk tahun ajaran ini.
        </div>
        @endif

        @if(in_array(auth()->user()->role, ['admin', 'bendahara']))
        <form method="POST" action="{{ route('keuangan_bidang.rab.store', $bidang->id) }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">Total RAB (Rp)</label>
                <input type="number" name="total_rab" value="{{ $rab?->total_rab }}" min="1" required
                       placeholder="0"
                       class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">Keterangan (opsional)</label>
                <textarea name="keterangan" rows="3"
                          class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm resize-none focus:outline-none focus:ring-2 focus:ring-indigo-300">{{ $rab?->keterangan }}</textarea>
            </div>
            <button type="submit" class="w-full py-3 bg-indigo-600 text-white font-semibold rounded-xl hover:bg-indigo-700">
                {{ $rab ? 'Perbarui RAB' : 'Simpan RAB' }}
            </button>
        </form>
        @else
        <div class="mt-8 p-6 bg-slate-50 rounded-2xl border border-slate-100">
            <h4 class="text-sm font-semibold text-slate-700 mb-4">Keterangan RAB</h4>
            <p class="text-slate-600 text-sm leading-relaxed">
                {{ $rab?->keterangan ?: 'Tidak ada keterangan tambahan.' }}
            </p>
        </div>
        @endif
    </div>
</div>
@endsection
