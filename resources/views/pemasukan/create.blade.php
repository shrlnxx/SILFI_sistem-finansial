@extends('layouts.app')
@section('title', 'Tambah Pemasukan')
@section('subtitle', 'Catat pemasukan manual ke buku kas')

@section('content')
<div class="max-w-3xl mx-auto pb-12">
    <div class="bg-white rounded-3xl border border-slate-100 shadow-[0_2px_10px_-4px_rgba(0,0,0,0.1)] p-6 md:p-10 relative overflow-hidden">

        <div class="absolute -right-10 -top-10 w-40 h-40 bg-emerald-50 rounded-full opacity-50 pointer-events-none"></div>

        <h3 class="text-2xl font-black text-slate-800 mb-2 flex items-center gap-4 relative z-10">
            <div class="w-12 h-12 bg-emerald-100 rounded-2xl flex items-center justify-center text-emerald-600 shadow-inner">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M7 11l5-5m0 0l5 5m-5-5v12"/></svg>
            </div>
            Input Pemasukan Manual
        </h3>
        <p class="text-sm font-medium text-slate-500 mb-8 ml-16 relative z-10">Penerimaan dana bebas selain dari siklus otomatis sistem.</p>

        @if($errors->any())
        <div class="mb-6 p-5 bg-red-50 border border-red-200 rounded-2xl text-red-700 text-sm space-y-1.5 shadow-sm">
            <div class="font-bold mb-2 flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                Gagal memproses data:
            </div>
            @foreach($errors->all() as $e)
            <p class="font-medium ml-7">&bull; {{ $e }}</p>
            @endforeach
        </div>
        @endif

        <form method="POST" action="{{ route('pemasukan.store') }}" class="space-y-6 relative z-10">
            @csrf

            <div class="bg-white border text-center text-sm border-slate-200 rounded-2xl overflow-hidden shadow-sm p-6 text-left">
                
                {{-- Akun Pendapatan --}}
                <div class="mb-5">
                    <label class="block text-xs font-bold text-slate-500 mb-3 uppercase tracking-wider">Sumber Pendapatan (Akun Kredit)</label>
                    <select name="coa_id" required class="w-full px-4 py-3.5 bg-slate-50 border border-slate-200 rounded-xl text-sm font-semibold focus:bg-white focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-colors">
                        <option value="">-- Pilih Jenis Pendapatan --</option>
                        @foreach($incomeCoas as $c)
                        <option value="{{ $c->id }}" {{ old('coa_id') == $c->id ? 'selected' : '' }}>
                            {{ $c->id }} – {{ $c->coa_name }}
                        </option>
                        @endforeach
                    </select>
                </div>

                {{-- Akun Kas --}}
                <div>
                    <label class="block text-xs font-bold text-slate-500 mb-3 uppercase tracking-wider">Simpan Ke Kas (Akun Debit)</label>
                    <select name="kas_coa_id" required class="w-full px-4 py-3.5 bg-slate-50 border border-slate-200 rounded-xl text-sm font-semibold focus:bg-white focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-colors">
                        <option value="">-- Pilih Rekening/Kas Tujuan --</option>
                        @foreach($kasCoas as $c)
                        <option value="{{ $c->id }}" {{ old('kas_coa_id') == $c->id ? 'selected' : '' }}>
                            {{ $c->id }} – {{ $c->coa_name }}
                        </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-bold text-slate-500 mb-3 uppercase tracking-wider">Nominal Masuk (Rp)</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <span class="text-slate-500 font-bold hidden sm:block">Rp</span>
                        </div>
                        <input type="number" name="nominal" min="1" required placeholder="0" value="{{ old('nominal') }}"
                               class="w-full pl-4 sm:pl-12 pr-4 py-4 bg-emerald-50 border-2 border-emerald-200 rounded-xl text-lg font-black text-emerald-700 focus:bg-white focus:ring-4 focus:ring-emerald-500/20 focus:border-emerald-500 transition-colors placeholder-emerald-300">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-500 mb-3 uppercase tracking-wider">Tanggal Transaksi</label>
                    <input type="date" name="tanggal" value="{{ old('tanggal', date('Y-m-d')) }}" required
                           class="w-full px-4 py-4 bg-slate-50 border border-slate-200 rounded-xl text-sm font-bold focus:bg-white focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-colors">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-500 mb-3 uppercase tracking-wider">Keterangan / Rincian Bebas</label>
                <textarea name="keterangan" rows="3" required placeholder="Contoh: Donasi sukarela hamba Allah, atau Biaya pendaftaran lomba..."
                          class="w-full px-5 py-4 bg-slate-50 border border-slate-200 rounded-xl text-sm font-medium resize-none focus:bg-white focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-colors placeholder-slate-400">{{ old('keterangan') }}</textarea>
            </div>

            <div class="flex flex-col sm:flex-row gap-4 mt-8 pt-6 border-t border-slate-100">
                <button type="submit" class="flex-1 py-4 bg-emerald-600 text-white font-bold text-lg rounded-xl hover:bg-emerald-700 transition-all shadow-[0_4px_14px_0_rgba(16,185,129,0.39)] hover:shadow-[0_6px_20px_rgba(16,185,129,0.23)] hover:-translate-y-0.5 focus:ring-4 focus:ring-emerald-500/50 flex justify-center items-center gap-2">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                    Simpan Pemasukan
                </button>
                <a href="{{ route('pemasukan.index') }}" class="py-4 px-8 bg-slate-50 border border-slate-200 text-slate-600 font-bold rounded-xl hover:bg-slate-100 hover:text-slate-900 transition-colors flex justify-center items-center text-center">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
