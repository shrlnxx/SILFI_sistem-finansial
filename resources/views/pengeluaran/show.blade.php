@extends('layouts.app')
@section('title', 'Detail Pengeluaran #' . $expense->id)

@section('content')
<div class="max-w-2xl mx-auto">
    <a href="{{ route('pengeluaran.index') }}" class="flex items-center text-sm text-slate-500 hover:text-slate-700 mb-4">
        <svg class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
        </svg>
        Kembali
    </a>
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6">
        <h3 class="text-lg font-bold text-slate-800 mb-5">Detail Pengeluaran</h3>
        <dl class="grid grid-cols-2 gap-4">
            <div><dt class="text-xs text-slate-500 mb-1">Bidang</dt><dd class="text-sm font-semibold">{{ $expense->bidang?->nama_bidang ?? 'Umum' }}</dd></div>
            <div><dt class="text-xs text-slate-500 mb-1">Tipe</dt><dd class="text-sm font-semibold">{{ ucfirst($expense->type) }}</dd></div>
            <div><dt class="text-xs text-slate-500 mb-1">Tanggal</dt><dd class="text-sm font-semibold">{{ \Carbon\Carbon::parse($expense->tanggal)->format('d M Y') }}</dd></div>
            <div><dt class="text-xs text-slate-500 mb-1">Diinput oleh</dt><dd class="text-sm font-semibold">{{ $expense->user?->name }}</dd></div>
            <div class="col-span-2 bg-red-50 rounded-xl p-4">
                <dt class="text-xs text-red-500 mb-1">Nominal</dt>
                <dd class="text-2xl font-bold text-red-800">Rp {{ number_format($expense->nominal, 0, ',', '.') }}</dd>
            </div>
            <div class="col-span-2"><dt class="text-xs text-slate-500 mb-1">Keterangan</dt><dd class="text-sm">{{ $expense->keterangan }}</dd></div>
        </dl>
        @if($expense->nota_path)
        <div class="mt-4">
            <p class="text-xs text-slate-500 mb-2">Nota</p>
            @if(str_ends_with($expense->nota_path, '.pdf'))
            <a href="{{ asset('storage/' . $expense->nota_path) }}" target="_blank"
               class="inline-flex items-center text-sm text-indigo-600 hover:underline">
                <svg class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                </svg>
                Lihat PDF Nota
            </a>
            @else
            <img src="{{ asset('storage/' . $expense->nota_path) }}" alt="Nota" class="max-w-sm rounded-xl border border-slate-200">
            @endif
        </div>
        @endif
    </div>
</div>
@endsection
