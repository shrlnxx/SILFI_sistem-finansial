@extends('layouts.app')
@section('title', 'Laporan Saldo Bidang')

@section('content')
<div class="space-y-4">
    {{-- Laporan Nav --}}
    @include('laporan.partials.nav')

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        @foreach($bidangs as $b)
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-xl flex items-center justify-center">
                    <span class="text-white text-xs font-bold">{{ strtoupper(substr($b->nama_bidang,0,2)) }}</span>
                </div>
                <span class="text-xs {{ $b->saldo > 0 ? 'text-emerald-600 bg-emerald-50' : 'text-red-600 bg-red-50' }} px-2 py-1 rounded-full">
                    {{ $b->saldo > 0 ? 'Ada Dana' : 'Kosong' }}
                </span>
            </div>
            <h3 class="font-semibold text-slate-800 mb-1">{{ $b->nama_bidang }}</h3>
            <p class="text-2xl font-bold text-indigo-700">Rp {{ number_format($b->saldo, 0, ',', '.') }}</p>
        </div>
        @endforeach
    </div>
    
    @if(in_array(auth()->user()->role, ['admin', 'bendahara']))
    <div class="flex justify-end">
        <a href="{{ request()->fullUrlWithQuery(['export' => 'excel']) }}" class="px-4 py-2 bg-emerald-600 text-white rounded-lg text-sm hover:bg-emerald-700">Download Excel Saldo</a>
    </div>
    @endif

    <div class="bg-indigo-50 border border-indigo-100 rounded-2xl p-4 flex items-center justify-between">
        <p class="text-sm font-medium text-slate-700">Total Saldo Semua Bidang</p>
        <p class="text-xl font-bold text-indigo-700">Rp {{ number_format($bidangs->sum('saldo'), 0, ',', '.') }}</p>
    </div>
</div>
@endsection
