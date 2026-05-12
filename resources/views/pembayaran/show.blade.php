@extends('layouts.app')
@section('title', 'Detail Pembayaran')
@section('subtitle', 'Rincian transaksi pembayaran #' . str_pad($payment->id, 6, '0', STR_PAD_LEFT))

@section('content')
<div class="max-w-3xl mx-auto space-y-6">

    {{-- Header Card Premium --}}
    <div class="relative overflow-hidden bg-slate-900 rounded-[2rem] p-8 shadow-2xl shadow-indigo-200/50 group">
        {{-- Background Decorations --}}
        <div class="absolute -top-24 -right-24 w-64 h-64 bg-indigo-500/20 rounded-full blur-3xl transition-transform duration-700 group-hover:scale-110"></div>
        <div class="absolute -bottom-24 -left-24 w-64 h-64 bg-purple-500/10 rounded-full blur-3xl transition-transform duration-700 group-hover:scale-110"></div>
        
        <div class="relative flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
            <div class="space-y-1">
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-indigo-400"></span>
                    <p class="text-indigo-300/80 text-xs font-bold uppercase tracking-widest">Nomor Transaksi</p>
                </div>
                <h3 class="text-4xl font-black text-white tracking-tight">#{{ str_pad($payment->id, 6, '0', STR_PAD_LEFT) }}</h3>
                <div class="flex items-center gap-2 mt-2">
                    <svg class="w-4 h-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <p class="text-slate-300 font-medium">{{ \Carbon\Carbon::parse($payment->tanggal)->translatedFormat('d F Y') }}</p>
                </div>
            </div>

            <div class="flex flex-col items-end gap-3 self-stretch md:self-auto">
                <span class="px-4 py-1.5 rounded-full text-[10px] font-black uppercase tracking-widest
                    {{ $payment->metode_bayar === 'CASH' ? 'bg-emerald-500/20 text-emerald-400 border border-emerald-500/30' : 'bg-blue-500/20 text-blue-400 border border-blue-500/30' }}">
                    {{ $payment->metode_bayar }}
                </span>
                <div class="text-right">
                    <p class="text-indigo-300/80 text-xs font-bold uppercase tracking-widest mb-1">Total Dibayarkan</p>
                    <p class="text-4xl font-black text-white tracking-tighter">
                        <span class="text-indigo-400 text-2xl mr-1">Rp</span>{{ number_format($payment->nominal, 0, ',', '.') }}
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        {{-- Data Santri --}}
        <div class="md:col-span-2 space-y-6">
            <div class="bg-white rounded-[1.5rem] border border-slate-100 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-50 bg-slate-50/50 flex items-center gap-3">
                    <div class="w-8 h-8 rounded-lg bg-indigo-100 flex items-center justify-center text-indigo-600">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </div>
                    <h4 class="font-bold text-slate-800 tracking-tight">Data Santri</h4>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-2 gap-y-6 gap-x-4">
                        <div class="space-y-1">
                            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Nama Lengkap</p>
                            <p class="font-bold text-slate-800">{{ $payment->santri->nama }}</p>
                        </div>
                        <div class="space-y-1">
                            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">NIS (Nomor Induk)</p>
                            <p class="font-bold text-slate-800">{{ $payment->santri->nis }}</p>
                        </div>
                        <div class="space-y-1 border-t border-slate-50 pt-4">
                            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Kamar / Asrama</p>
                            <p class="font-bold text-slate-800">{{ $payment->santri->kamar ?? '-' }}</p>
                        </div>
                        <div class="space-y-1 border-t border-slate-50 pt-4">
                            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Kategori</p>
                            <p class="font-bold text-indigo-600 uppercase">{{ $payment->santri->kategori_piutang ?? '-' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Detail Item --}}
            <div class="bg-white rounded-[1.5rem] border border-slate-100 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-50 bg-slate-50/50 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg bg-emerald-100 flex items-center justify-center text-emerald-600">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                            </svg>
                        </div>
                        <h4 class="font-bold text-slate-800 tracking-tight">Rincian Pembayaran</h4>
                    </div>
                    <span class="text-xs font-bold text-slate-400">{{ $payment->items->count() }} Item</span>
                </div>
                <div class="p-0">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="bg-slate-50/50 border-b border-slate-100">
                                <th class="px-6 py-3 text-[10px] font-black text-slate-400 uppercase tracking-widest">Deskripsi Tagihan</th>
                                <th class="px-6 py-3 text-[10px] font-black text-slate-400 uppercase tracking-widest text-right">Nominal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            @forelse($payment->items as $item)
                            <tr class="group hover:bg-slate-50/80 transition-colors">
                                <td class="px-6 py-4">
                                    <p class="font-bold text-slate-700">{{ $item->nama_item }}</p>
                                    @if($item->bulan_hijriyah)
                                    <div class="flex items-center gap-1 mt-0.5">
                                        <span class="px-1.5 py-0.5 rounded bg-amber-50 text-[10px] font-bold text-amber-600 border border-amber-100">
                                            {{ $item->bulan_hijriyah }}
                                        </span>
                                        <span class="text-[10px] font-bold text-slate-400 tracking-wider">{{ $item->tahun_hijriyah }}</span>
                                    </div>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <p class="font-black text-slate-800">Rp {{ number_format($item->nominal, 0, ',', '.') }}</p>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="2" class="px-6 py-8 text-center text-slate-400 text-sm italic">
                                    Tidak ada rincian item.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                        <tfoot>
                            <tr class="bg-indigo-50/30">
                                <td class="px-6 py-5">
                                    <p class="font-black text-indigo-900 uppercase tracking-widest text-xs">Total Pembayaran</p>
                                </td>
                                <td class="px-6 py-5 text-right">
                                    <p class="text-xl font-black text-indigo-600 tracking-tight">Rp {{ number_format($payment->nominal, 0, ',', '.') }}</p>
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        {{-- Sidebar Info --}}
        <div class="space-y-6">
            <div class="bg-white rounded-[1.5rem] border border-slate-100 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-50 bg-slate-50/50 flex items-center gap-3">
                    <div class="w-8 h-8 rounded-lg bg-slate-100 flex items-center justify-center text-slate-600">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <h4 class="font-bold text-slate-800 tracking-tight text-sm uppercase">Info Tambahan</h4>
                </div>
                <div class="p-6 space-y-6">
                    <div class="space-y-1">
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Petugas Kasir</p>
                        <div class="flex items-center gap-2">
                             <div class="w-6 h-6 rounded-full bg-indigo-500 flex items-center justify-center text-[10px] font-black text-white">
                                {{ strtoupper(substr($payment->user->name ?? 'A', 0, 1)) }}
                             </div>
                            <p class="font-bold text-slate-800 text-sm">{{ $payment->user->name ?? '-' }}</p>
                        </div>
                    </div>
                    <div class="space-y-1">
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Tahun Ajaran</p>
                        <p class="font-bold text-slate-800 text-sm">{{ $payment->tahunAjaran->nama ?? '-' }}</p>
                    </div>
                    @if($payment->keterangan)
                    <div class="space-y-1 pt-4 border-t border-slate-50">
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Catatan</p>
                        <p class="text-xs font-medium text-slate-600 leading-relaxed italic">"{{ $payment->keterangan }}"</p>
                    </div>
                    @endif
                </div>
            </div>

            {{-- Action Box --}}
            <div class="space-y-3">
                <a href="{{ route('pembayaran.nota', $payment->id) }}" target="_blank"
                   class="w-full flex items-center justify-center gap-3 py-4 bg-indigo-600 text-white font-black rounded-2xl hover:bg-indigo-700 hover:shadow-xl hover:shadow-indigo-200 transition-all text-sm uppercase tracking-widest">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                    </svg>
                    Cetak Nota
                </a>
                <a href="{{ route('pembayaran.index') }}"
                   class="w-full flex items-center justify-center gap-2 py-4 bg-white border-2 border-slate-100 text-slate-500 font-bold rounded-2xl hover:bg-slate-50 hover:border-slate-200 transition-all text-sm">
                   <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Kembali
                </a>
            </div>
        </div>
    </div>

</div>
@endsection
