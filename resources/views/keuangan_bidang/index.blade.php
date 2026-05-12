@extends('layouts.app')
@section('title', 'Keuangan Bidang')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
    @foreach($bidangs as $bidang)
    <a href="{{ route('keuangan_bidang.show', $bidang->id) }}"
       class="bg-white rounded-2xl border border-slate-100 shadow-sm hover:shadow-md transition-all hover:-translate-y-0.5 p-5 block">
        <div class="flex items-center justify-between mb-4">
            <div class="w-10 h-10 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-xl flex items-center justify-center">
                <span class="text-white text-sm font-bold">{{ strtoupper(substr($bidang->nama_bidang, 0, 2)) }}</span>
            </div>
            <span class="text-xs {{ $bidang->saldo > 0 ? 'text-emerald-600 bg-emerald-50' : 'text-slate-500 bg-slate-50' }} px-2 py-1 rounded-full font-medium">
                {{ $bidang->saldo > 0 ? 'Aktif' : 'Kosong' }}
            </span>
        </div>
        <h3 class="font-semibold text-slate-800 mb-1">{{ $bidang->nama_bidang }}</h3>
        <p class="text-xl font-bold text-indigo-700">Rp {{ number_format($bidang->saldo, 0, ',', '.') }}</p>
        <p class="text-xs text-slate-400 mt-1">Saldo tersedia</p>
    </a>
    @endforeach
</div>
@endsection
