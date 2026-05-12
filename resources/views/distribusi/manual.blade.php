@extends('layouts.app')
@section('title', 'Distribusi Manual')

@section('content')
<div class="max-w-lg mx-auto">
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6">
        <div class="mb-6">
            <h3 class="text-lg font-bold text-slate-800 mb-1">Distribusi Dana Manual</h3>
            <p class="text-sm text-slate-500">Transfer dana dari kas ke saldo bidang secara langsung.</p>
        </div>
        <form method="POST" action="{{ route('distribusi.manual.store') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">Sumber Dana (Kas)</label>
                <select name="source_coa_id" required
                        class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300">
                    <option value="">-- Pilih Sumber --</option>
                    @foreach($kasCoas as $k)
                    <option value="{{ $k->id }}">{{ $k->id }} – {{ $k->coa_name }} (Rp {{ number_format($k->saldo, 0, ',', '.') }})</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">Bidang Tujuan</label>
                <select name="bidang_id" required
                        class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300">
                    <option value="">-- Pilih Bidang --</option>
                    @foreach($bidangs as $b)
                    <option value="{{ $b->id }}">{{ $b->nama_bidang }} (Saldo: Rp {{ number_format($b->saldo, 0, ',', '.') }})</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">Nominal (Rp)</label>
                <input type="number" name="nominal" min="1" required placeholder="0"
                       class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">Keterangan</label>
                <textarea name="keterangan" rows="2" required placeholder="Alasan distribusi..."
                          class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm resize-none focus:outline-none focus:ring-2 focus:ring-indigo-300"></textarea>
            </div>
            <div class="p-3 bg-amber-50 border border-amber-100 rounded-xl text-sm text-amber-700">
                ⚠️ Pastikan saldo kas mencukupi sebelum melakukan distribusi.
            </div>
            <div class="flex space-x-3">
                <button type="submit" class="flex-1 py-3 bg-indigo-600 text-white font-semibold rounded-xl hover:bg-indigo-700">
                    Proses Distribusi
                </button>
                <a href="{{ route('distribusi.index') }}" class="py-3 px-6 border border-slate-200 text-slate-600 rounded-xl hover:bg-slate-50 text-sm">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
