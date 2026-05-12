@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Stat Cards placeholder -->
        <div class="bg-card rounded-2xl shadow-sm border border-slate-100 p-6">
            <h3 class="text-slate-500 text-sm font-medium">Total Kas Utama</h3>
            <p class="text-2xl font-bold text-slate-800 mt-2">Rp 0</p>
        </div>
        <div class="bg-card rounded-2xl shadow-sm border border-slate-100 p-6">
            <h3 class="text-slate-500 text-sm font-medium">Pembayaran Hari Ini</h3>
            <p class="text-2xl font-bold text-slate-800 mt-2">0 Transaksi</p>
        </div>
        <div class="bg-card rounded-2xl shadow-sm border border-slate-100 p-6">
            <h3 class="text-slate-500 text-sm font-medium">Total Santri Aktif</h3>
            <p class="text-2xl font-bold text-slate-800 mt-2">0</p>
        </div>
        <div class="bg-card rounded-2xl shadow-sm border border-slate-100 p-6">
            <h3 class="text-slate-500 text-sm font-medium">Distribusi Pending</h3>
            <p class="text-2xl font-bold text-slate-800 mt-2">0</p>
        </div>
    </div>
@endsection
