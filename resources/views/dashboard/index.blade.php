@extends('layouts.app')
@section('title', 'Dashboard')
@section('subtitle', auth()->user()->role === 'kepala_bidang' ? 'Ringkasan Keuangan ' . $bidang->nama_bidang : 'Ringkasan Keuangan Pesantren')

@section('content')
<div x-data="dashboard()" x-init="init()" class="space-y-6">

    @if(auth()->user()->role === 'kepala_bidang')
    {{-- ── KEPALA BIDANG STAT CARDS ── --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        {{-- Saldo Bidang --}}
        <div class="bg-white rounded-3xl p-6 shadow-[0_2px_10px_-4px_rgba(0,0,0,0.1)] border border-slate-100 hover:shadow-lg transition-all hover:-translate-y-1 relative overflow-hidden group">
            <div class="absolute -right-4 -top-4 w-24 h-24 bg-indigo-50 rounded-full opacity-50 group-hover:scale-150 transition-transform duration-500"></div>
            <div class="flex items-center justify-between mb-4 relative z-10">
                <div class="w-12 h-12 bg-indigo-100 rounded-2xl flex items-center justify-center shadow-inner">
                    <svg class="w-6 h-6 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <span class="text-xs text-indigo-700 bg-indigo-100 px-3 py-1.5 rounded-lg font-bold tracking-wider uppercase">Saldo</span>
            </div>
            <p class="text-slate-500 text-sm font-bold tracking-wide mb-1 relative z-10">Saldo Bidang</p>
            <p class="text-2xl lg:text-3xl font-black text-slate-800 tracking-tight relative z-10">{{ 'Rp ' . number_format($bidang->saldo, 0, ',', '.') }}</p>
        </div>

        {{-- Total Topup --}}
        <div class="bg-white rounded-3xl p-6 shadow-[0_2px_10px_-4px_rgba(0,0,0,0.1)] border border-slate-100 hover:shadow-lg transition-all hover:-translate-y-1 relative overflow-hidden group">
            <div class="absolute -right-4 -top-4 w-24 h-24 bg-emerald-50 rounded-full opacity-50 group-hover:scale-150 transition-transform duration-500"></div>
            <div class="flex items-center justify-between mb-4 relative z-10">
                <div class="w-12 h-12 bg-emerald-100 rounded-2xl flex items-center justify-center shadow-inner">
                    <svg class="w-6 h-6 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M7 11l5-5m0 0l5 5m-5-5v12"/>
                    </svg>
                </div>
                <span class="text-xs text-emerald-700 bg-emerald-100 px-3 py-1.5 rounded-lg font-bold tracking-wider uppercase">Masuk</span>
            </div>
            <p class="text-slate-500 text-sm font-bold tracking-wide mb-1 relative z-10">Total Topup</p>
            <p class="text-2xl lg:text-3xl font-black text-emerald-600 tracking-tight relative z-10">{{ 'Rp ' . number_format($totalTopup, 0, ',', '.') }}</p>
        </div>

        {{-- Total Keluar --}}
        <div class="bg-white rounded-3xl p-6 shadow-[0_2px_10px_-4px_rgba(0,0,0,0.1)] border border-slate-100 hover:shadow-lg transition-all hover:-translate-y-1 relative overflow-hidden group">
            <div class="absolute -right-4 -top-4 w-24 h-24 bg-red-50 rounded-full opacity-50 group-hover:scale-150 transition-transform duration-500"></div>
            <div class="flex items-center justify-between mb-4 relative z-10">
                <div class="w-12 h-12 bg-red-100 rounded-2xl flex items-center justify-center shadow-inner">
                    <svg class="w-6 h-6 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 13l-5 5m0 0l-5-5m5 5V6"/>
                    </svg>
                </div>
                <span class="text-xs text-red-700 bg-red-100 px-3 py-1.5 rounded-lg font-bold tracking-wider uppercase">Keluar</span>
            </div>
            <p class="text-slate-500 text-sm font-bold tracking-wide mb-1 relative z-10">Total Belanja</p>
            <p class="text-2xl lg:text-3xl font-black text-red-600 tracking-tight relative z-10">{{ 'Rp ' . number_format($totalKeluar, 0, ',', '.') }}</p>
        </div>

        {{-- RAB Sisa --}}
        <div class="bg-white rounded-3xl p-6 shadow-[0_2px_10px_-4px_rgba(0,0,0,0.1)] border border-slate-100 hover:shadow-lg transition-all hover:-translate-y-1 relative overflow-hidden group">
            <div class="absolute -right-4 -top-4 w-24 h-24 bg-amber-50 rounded-full opacity-50 group-hover:scale-150 transition-transform duration-500"></div>
            <div class="flex items-center justify-between mb-4 relative z-10">
                <div class="w-12 h-12 bg-amber-100 rounded-2xl flex items-center justify-center shadow-inner">
                    <svg class="w-6 h-6 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                </div>
                <span class="text-xs text-amber-700 bg-amber-100 px-3 py-1.5 rounded-lg font-bold tracking-wider uppercase">Sisa RAB</span>
            </div>
            <p class="text-slate-500 text-sm font-bold tracking-wide mb-1 relative z-10">Sisa Anggaran</p>
            @php $sisaRab = ($rab->total_rab ?? 0) - $totalTopup; @endphp
            <p class="text-2xl lg:text-3xl font-black text-slate-800 tracking-tight relative z-10">Rp {{ number_format(max(0, $sisaRab), 0, ',', '.') }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Chart --}}
        <div class="lg:col-span-2 bg-white rounded-3xl p-6 shadow-[0_2px_10px_-4px_rgba(0,0,0,0.1)] border border-slate-100">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h3 class="text-lg font-bold text-slate-800">Tren Finansial {{ $bidang->nama_bidang }}</h3>
                    <p class="text-xs font-semibold text-slate-400 mt-1 uppercase tracking-wider">Top Up vs Pengeluaran (6 Bulan)</p>
                </div>
            </div>
            <div class="relative w-full h-[300px]">
                <canvas id="financeChart"></canvas>
            </div>
        </div>

        {{-- RAB Progress --}}
        <div class="bg-white rounded-3xl p-6 shadow-[0_2px_10px_-4px_rgba(0,0,0,0.1)] border border-slate-100 flex flex-col justify-center">
            <h3 class="text-lg font-bold text-slate-800 mb-6">Realisasi RAB</h3>
            @if($rab)
                @php $pct = $rab->total_rab > 0 ? min(100, round($totalTopup / $rab->total_rab * 100)) : 0; @endphp
                <div class="text-center space-y-4">
                    <div class="relative inline-flex items-center justify-center">
                        <svg class="w-32 h-32 transform -rotate-90">
                            <circle cx="64" cy="64" r="56" stroke="currentColor" stroke-width="12" fill="transparent" class="text-slate-100"></circle>
                            <circle cx="64" cy="64" r="56" stroke="currentColor" stroke-width="12" fill="transparent" 
                                    stroke-dasharray="351.858" 
                                    stroke-dashoffset="{{ 351.858 - (351.858 * $pct / 100) }}"
                                    class="text-indigo-600 transition-all duration-1000"></circle>
                        </svg>
                        <span class="absolute text-2xl font-black text-slate-800">{{ $pct }}%</span>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-slate-700">Tahun Ajaran {{ $tahunAjaran->nama }}</p>
                        <p class="text-xs text-slate-400 mt-1">Rp {{ number_format($totalTopup, 0, ',', '.') }} / {{ number_format($rab->total_rab, 0, ',', '.') }}</p>
                    </div>
                </div>
            @else
                <div class="text-center py-10">
                    <p class="text-slate-400 text-sm">RAB belum diinput oleh Admin</p>
                </div>
            @endif
        </div>
    </div>

    {{-- Recent Transactions Bidang --}}
    <div class="bg-white rounded-3xl shadow-[0_2px_10px_-4px_rgba(0,0,0,0.1)] border border-slate-100 overflow-hidden mt-6">
        <div class="flex items-center justify-between px-6 py-5 border-b border-slate-100 bg-slate-50/50">
            <h3 class="text-lg font-bold text-slate-800">Transaksi Bidang Terbaru</h3>
            <a href="{{ route('keuangan_bidang.show', $bidang->id) }}" class="text-xs font-bold text-emerald-600 hover:text-emerald-700 hover:underline uppercase tracking-wide">Detail Riwayat</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-white text-left border-b border-slate-100">
                        <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-widest">Keterangan</th>
                        <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-widest">Tipe</th>
                        <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-widest text-right">Nominal</th>
                        <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-widest">Tanggal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($recentTransactions as $t)
                    <tr class="hover:bg-slate-50/80 transition-colors group">
                        <td class="px-6 py-4">
                            <p class="text-sm font-bold text-slate-800">{{ $t->keterangan }}</p>
                        </td>
                        <td class="px-6 py-4">
                            <span class="inline-flex px-3 py-1 text-xs font-bold uppercase tracking-wider rounded-lg {{ $t->type === 'TOPUP' ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700' }}">
                                {{ $t->type === 'TOPUP' ? 'Masuk' : 'Keluar' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <span class="text-sm font-black {{ $t->type === 'TOPUP' ? 'text-emerald-600' : 'text-red-600' }}">
                                {{ $t->type === 'TOPUP' ? '+' : '-' }} Rp {{ number_format($t->nominal, 0, ',', '.') }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="text-sm font-semibold text-slate-500">
                                {{ \Carbon\Carbon::parse($t->tanggal)->format('d M Y') }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="px-6 py-12 text-center text-slate-400">Belum ada transaksi</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @else
    {{-- ── ADMIN / BENDAHARA VIEW (EXISTING) ── --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">

        <div class="bg-white rounded-3xl p-6 shadow-[0_2px_10px_-4px_rgba(0,0,0,0.1)] border border-slate-100 hover:shadow-lg transition-all hover:-translate-y-1 relative overflow-hidden group">
            <div class="absolute -right-4 -top-4 w-24 h-24 bg-emerald-50 rounded-full opacity-50 group-hover:scale-150 transition-transform duration-500"></div>
            <div class="flex items-center justify-between mb-4 relative z-10">
                <div class="w-12 h-12 bg-emerald-100 rounded-2xl flex items-center justify-center shadow-inner">
                    <svg class="w-6 h-6 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <span class="text-xs text-emerald-700 bg-emerald-100 px-3 py-1.5 rounded-lg font-bold tracking-wider uppercase">Saldo</span>
            </div>
            <p class="text-slate-500 text-sm font-bold tracking-wide mb-1 relative z-10">Total Kas</p>
            <p class="text-2xl lg:text-3xl font-black text-slate-800 tracking-tight relative z-10">{{ 'Rp ' . number_format($totalKas, 0, ',', '.') }}</p>
        </div>

        <div class="bg-white rounded-3xl p-6 shadow-[0_2px_10px_-4px_rgba(0,0,0,0.1)] border border-slate-100 hover:shadow-lg transition-all hover:-translate-y-1 relative overflow-hidden group">
            <div class="absolute -right-4 -top-4 w-24 h-24 bg-emerald-50 rounded-full opacity-50 group-hover:scale-150 transition-transform duration-500"></div>
            <div class="flex items-center justify-between mb-4 relative z-10">
                <div class="w-12 h-12 bg-emerald-100 rounded-2xl flex items-center justify-center shadow-inner">
                    <svg class="w-6 h-6 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M7 11l5-5m0 0l5 5m-5-5v12"/>
                    </svg>
                </div>
                <span class="text-xs text-emerald-700 bg-emerald-100 px-3 py-1.5 rounded-lg font-bold tracking-wider uppercase">Hari ini</span>
            </div>
            <p class="text-slate-500 text-sm font-bold tracking-wide mb-1 relative z-10">Pemasukan Hari Ini</p>
            <p class="text-2xl lg:text-3xl font-black text-emerald-600 tracking-tight relative z-10">{{ 'Rp ' . number_format($pemasukanHariIni, 0, ',', '.') }}</p>
        </div>

        <div class="bg-white rounded-3xl p-6 shadow-[0_2px_10px_-4px_rgba(0,0,0,0.1)] border border-slate-100 hover:shadow-lg transition-all hover:-translate-y-1 relative overflow-hidden group">
            <div class="absolute -right-4 -top-4 w-24 h-24 bg-red-50 rounded-full opacity-50 group-hover:scale-150 transition-transform duration-500"></div>
            <div class="flex items-center justify-between mb-4 relative z-10">
                <div class="w-12 h-12 bg-red-100 rounded-2xl flex items-center justify-center shadow-inner">
                    <svg class="w-6 h-6 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 13l-5 5m0 0l-5-5m5 5V6"/>
                    </svg>
                </div>
                <span class="text-xs text-red-700 bg-red-100 px-3 py-1.5 rounded-lg font-bold tracking-wider uppercase">Hari ini</span>
            </div>
            <p class="text-slate-500 text-sm font-bold tracking-wide mb-1 relative z-10">Pengeluaran Hari Ini</p>
            <p class="text-2xl lg:text-3xl font-black text-red-600 tracking-tight relative z-10">{{ 'Rp ' . number_format($pengeluaranHariIni, 0, ',', '.') }}</p>
        </div>

        <div class="bg-white rounded-3xl p-6 shadow-[0_2px_10px_-4px_rgba(0,0,0,0.1)] border border-slate-100 hover:shadow-lg transition-all hover:-translate-y-1 relative overflow-hidden group">
            <div class="absolute -right-4 -top-4 w-24 h-24 bg-slate-50 rounded-full opacity-50 group-hover:scale-150 transition-transform duration-500"></div>
            <div class="flex items-center justify-between mb-4 relative z-10">
                <div class="w-12 h-12 bg-slate-100 rounded-2xl flex items-center justify-center shadow-inner">
                    <svg class="w-6 h-6 text-slate-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1z"/>
                    </svg>
                </div>
                <span class="text-xs text-slate-600 bg-slate-100 px-3 py-1.5 rounded-lg font-bold tracking-wider uppercase">Aktif</span>
            </div>
            <p class="text-slate-500 text-sm font-bold tracking-wide mb-1 relative z-10">Total Santri</p>
            <p class="text-2xl lg:text-3xl font-black text-slate-800 tracking-tight relative z-10">{{ number_format($totalSantri, 0, ',', '.') }}</p>
        </div>
    </div>

    {{-- ── CHART + BIDANG ── --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Chart --}}
        <div class="lg:col-span-2 bg-white rounded-3xl p-6 shadow-[0_2px_10px_-4px_rgba(0,0,0,0.1)] border border-slate-100">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h3 class="text-lg font-bold text-slate-800">Arus Keuangan 6 Bulan</h3>
                    <p class="text-xs font-semibold text-slate-400 mt-1 uppercase tracking-wider">Pemasukan vs Pengeluaran</p>
                </div>
            </div>
            <div class="relative w-full h-[300px]">
                <canvas id="financeChart"></canvas>
            </div>
        </div>

        {{-- Bidang Saldo --}}
        <div class="bg-white rounded-3xl p-6 shadow-[0_2px_10px_-4px_rgba(0,0,0,0.1)] border border-slate-100 flex flex-col h-full">
            <div class="flex items-baseline justify-between mb-6">
                <h3 class="text-lg font-bold text-slate-800">Saldo Bidang</h3>
                <a href="{{ route('keuangan_bidang.index') }}" class="text-xs font-bold text-emerald-600 hover:text-emerald-700 hover:underline uppercase tracking-wide">Lihat Semua</a>
            </div>
            
            <div class="flex-1 flex flex-col gap-3">
                @foreach($bidangs->take(6) as $bidang)
                @php
                    $colors = [
                        ['bg' => 'bg-emerald-100', 'text' => 'text-emerald-600'],
                        ['bg' => 'bg-blue-100', 'text' => 'text-blue-600'],
                        ['bg' => 'bg-amber-100', 'text' => 'text-amber-600'],
                        ['bg' => 'bg-purple-100', 'text' => 'text-purple-600'],
                        ['bg' => 'bg-rose-100', 'text' => 'text-rose-600'],
                        ['bg' => 'bg-cyan-100', 'text' => 'text-cyan-600'],
                    ];
                    $color = $colors[$loop->index % count($colors)];
                @endphp
                <div class="flex items-center justify-between p-3 rounded-2xl hover:bg-slate-50 transition-colors border border-transparent hover:border-slate-100">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="w-10 h-10 rounded-xl {{ $color['bg'] }} {{ $color['text'] }} flex items-center justify-center font-bold text-lg flex-shrink-0">
                            {{ substr($bidang->nama_bidang, 0, 1) }}
                        </div>
                        <span class="text-sm font-bold text-slate-700 truncate">{{ $bidang->nama_bidang }}</span>
                    </div>
                    <span class="text-sm font-black text-slate-800 ml-3 flex-shrink-0 bg-slate-50 px-3 py-1.5 rounded-lg border border-slate-100">
                        Rp {{ number_format($bidang->saldo, 0, ',', '.') }}
                    </span>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- ── RECENT TRANSACTIONS ── --}}
    <div class="bg-white rounded-3xl shadow-[0_2px_10px_-4px_rgba(0,0,0,0.1)] border border-slate-100 overflow-hidden mt-6">
        <div class="flex items-center justify-between px-6 py-5 border-b border-slate-100 bg-slate-50/50">
            <h3 class="text-lg font-bold text-slate-800">Transaksi Terbaru</h3>
            <a href="{{ route('pembayaran.index') }}" class="text-xs font-bold text-emerald-600 hover:text-emerald-700 hover:underline uppercase tracking-wide">Semua Transaksi</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-white text-left border-b border-slate-100">
                        <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-widest w-1/3">Santri</th>
                        <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-widest">Jenis Pembayaran</th>
                        <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-widest text-right">Nominal</th>
                        <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-widest">Tanggal</th>
                        <th class="px-6 py-4 text-xs font-bold text-slate-400 uppercase tracking-widest">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($recentPayments as $payment)
                    <tr class="hover:bg-slate-50/80 transition-colors group">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 bg-slate-100 group-hover:bg-emerald-100 group-hover:text-emerald-700 transition-colors rounded-xl flex items-center justify-center flex-shrink-0 text-slate-500 font-bold">
                                    {{ strtoupper(substr($payment->santri?->nama ?? 'U', 0, 1)) }}
                                </div>
                                <div>
                                    <p class="text-sm font-bold text-slate-800 group-hover:text-emerald-700 transition-colors">{{ $payment->santri?->nama ?? '-' }}</p>
                                    <p class="text-xs font-medium text-slate-500">{{ $payment->santri?->nis }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-sm font-semibold text-slate-600">
                            {{ $payment->paymentType?->nama }}
                        </td>
                        <td class="px-6 py-4 text-right">
                            <span class="text-sm font-black text-emerald-600 bg-emerald-50 px-3 py-1.5 rounded-lg border border-emerald-100">
                                Rp {{ number_format($payment->nominal, 0, ',', '.') }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="text-sm font-semibold text-slate-500 bg-slate-50 px-3 py-1.5 rounded-lg border border-slate-100">
                                {{ \Carbon\Carbon::parse($payment->tanggal)->format('d M Y') }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 text-xs font-bold uppercase tracking-wider rounded-lg bg-emerald-100 text-emerald-700 border border-emerald-200">
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                Lunas
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="px-6 py-4 text-center text-slate-400">Belum ada transaksi</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
function dashboard() {
    return {
        init() {
            this.renderChart();
        },
        renderChart() {
            const ctx = document.getElementById('financeChart');
            if(!ctx) return;
            
            new Chart(ctx.getContext('2d'), {
                type: 'line',
                data: {
                    labels: @json($chartData['labels']),
                    datasets: [
                        {
                            label: '{{ $chartData["label_income"] }}',
                            data: @json($chartData['income']),
                            borderColor: '#10b981', // emerald-500
                            backgroundColor: 'rgba(16,185,129,0.1)',
                            borderWidth: 3,
                            fill: true,
                            tension: 0.4,
                            pointRadius: 4,
                            pointBackgroundColor: '#10b981',
                            pointHoverRadius: 6
                        },
                        {
                            label: '{{ $chartData["label_expense"] }}',
                            data: @json($chartData['expense']),
                            borderColor: '#ef4444', // red-500
                            backgroundColor: 'rgba(239,68,68,0.1)',
                            borderWidth: 3,
                            fill: true,
                            tension: 0.4,
                            pointRadius: 4,
                            pointBackgroundColor: '#ef4444',
                            pointHoverRadius: 6
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { 
                            position: 'top', 
                            align: 'end',
                            labels: { 
                                usePointStyle: true, 
                                padding: 20,
                                font: { family: "'Inter', sans-serif", weight: 'bold', size: 12 }
                            } 
                        },
                        tooltip: {
                            backgroundColor: 'rgba(15, 23, 42, 0.9)',
                            titleFont: { size: 13, family: "'Inter', sans-serif" },
                            bodyFont: { size: 14, weight: 'bold', family: "'Inter', sans-serif" },
                            padding: 12,
                            cornerRadius: 12,
                            callbacks: {
                                label: ctx => 'Rp ' + ctx.parsed.y.toLocaleString('id-ID')
                            }
                        }
                    },
                    scales: {
                        x: {
                            grid: { display: false },
                            ticks: { font: { family: "'Inter', sans-serif", weight: '600' } }
                        },
                        y: {
                            border: { dash: [4, 4] },
                            grid: { color: '#f1f5f9' },
                            beginAtZero: true,
                            ticks: { 
                                font: { family: "'Inter', sans-serif", weight: '600' },
                                callback: v => 'Rp ' + (v/1000000).toFixed(1) + 'jt' 
                            }
                        }
                    }
                }
            });
        }
    }
}
</script>
@endpush

