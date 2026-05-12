@extends('layouts.app')
@section('title', 'Keuangan – ' . $bidang->nama_bidang)

@section('content')
<div class="space-y-4">

    <div class="flex items-center justify-between">
        <a href="{{ route('keuangan_bidang.index') }}" class="flex items-center text-sm text-slate-500 hover:text-slate-700">
            <svg class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
            Kembali
        </a>
        <div class="flex space-x-2">
            <a href="{{ route('keuangan_bidang.rab', $bidang->id) }}"
               class="inline-flex items-center px-3 py-2 bg-slate-100 text-slate-700 text-sm font-medium rounded-xl hover:bg-slate-200">
                {{ auth()->user()->role === 'kepala_bidang' ? 'Detail RAB' : 'RAB' }}
            </a>
            @if(in_array(auth()->user()->role, ['admin','bendahara']))
            <button onclick="document.getElementById('topup-modal').classList.remove('hidden')"
                    class="inline-flex items-center px-3 py-2 bg-indigo-600 text-white text-sm font-medium rounded-xl hover:bg-indigo-700">
                + Topup
            </button>
            @endif
        </div>
    </div>

    {{-- Summary Cards --}}
    <div class="grid grid-cols-3 gap-4">
        <div class="bg-white rounded-2xl border border-slate-100 p-4 text-center">
            <p class="text-xs text-slate-500 mb-1">Saldo Saat Ini</p>
            <p class="text-xl font-bold text-indigo-700">Rp {{ number_format($bidang->saldo, 0, ',', '.') }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-100 p-4 text-center">
            <p class="text-xs text-slate-500 mb-1">Total Masuk</p>
            <p class="text-xl font-bold text-emerald-700">Rp {{ number_format($totalTopup, 0, ',', '.') }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-100 p-4 text-center">
            <p class="text-xs text-slate-500 mb-1">Total Keluar</p>
            <p class="text-xl font-bold text-red-700">Rp {{ number_format($totalKeluar, 0, ',', '.') }}</p>
        </div>
    </div>

    @if($rab)
    <div class="bg-amber-50 border border-amber-100 rounded-2xl p-4">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-semibold text-amber-800">RAB {{ optional($tahunAjaran)->nama }}</p>
                <p class="text-xs text-amber-600">Total RAB: Rp {{ number_format($rab->total_rab, 0, ',', '.') }}</p>
            </div>
            @php $pct = $rab->total_rab > 0 ? min(100, round($totalTopup / $rab->total_rab * 100)) : 0; @endphp
            <div class="text-right">
                <p class="text-lg font-bold text-amber-800">{{ $pct }}%</p>
                <p class="text-xs text-amber-500">terfunding</p>
            </div>
        </div>
        <div class="mt-2 h-2 bg-amber-200 rounded-full overflow-hidden">
            <div class="h-full bg-amber-500 rounded-full transition-all" style="width:{{ $pct }}%"></div>
        </div>
    </div>
    @endif

    {{-- Transactions --}}
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100">
            <h3 class="font-semibold text-slate-800">Riwayat Transaksi</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-slate-50">
                        <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase text-left">Tanggal</th>
                        <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase text-left">Tipe</th>
                        <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase text-left">Keterangan</th>
                        <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase text-right">Nominal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($transactions as $t)
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-3 text-sm text-slate-500">{{ \Carbon\Carbon::parse($t->tanggal)->format('d/m/Y') }}</td>
                        <td class="px-4 py-3">
                            <span class="inline-flex px-2 py-1 text-xs font-medium rounded-full
                                {{ $t->type === 'TOPUP' ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-red-700' }}">
                                {{ $t->type === 'TOPUP' ? '↑ Masuk' : '↓ Keluar' }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-sm text-slate-600 max-w-xs truncate">{{ $t->keterangan }}</td>
                        <td class="px-4 py-3 text-right">
                            <span class="text-sm font-semibold {{ $t->type === 'TOPUP' ? 'text-emerald-700' : 'text-red-700' }}">
                                {{ $t->type === 'TOPUP' ? '+' : '-' }} Rp {{ number_format($t->nominal, 0, ',', '.') }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="px-4 py-10 text-center text-slate-400 text-sm">Belum ada transaksi</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-4 py-3 border-t border-slate-100">{{ $transactions->links() }}</div>
    </div>
</div>

{{-- Topup Modal --}}
@if(in_array(auth()->user()->role, ['admin','bendahara']))
<div id="topup-modal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/50">
    <div class="bg-white rounded-2xl shadow-xl p-6 w-full max-w-md mx-4">
        <h4 class="font-semibold text-slate-800 mb-4">Topup Bidang {{ $bidang->nama_bidang }}</h4>
        <form x-data="{ source: '' }" method="POST" action="{{ route('keuangan_bidang.topup', $bidang->id) }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">Sumber Dana</label>
                <select x-model="source" name="source" required class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm">
                    <option value="" disabled selected>-- Pilih Sumber Dana --</option>
                    <optgroup label="Akun Kas">
                        @foreach(\App\Models\Coa::where('type','CASH')->get() as $k)
                        <option value="coa_{{ $k->id }}">{{ $k->coa_name }} (Rp {{ number_format($k->saldo,0,',','.') }})</option>
                        @endforeach
                    </optgroup>
                    <optgroup label="Bidang Lain">
                        @foreach(\App\Models\Bidang::where('id', '!=', $bidang->id)->get() as $b)
                        <option value="bidang_{{ $b->id }}">{{ $b->nama_bidang }} (Rp {{ number_format($b->saldo,0,',','.') }})</option>
                        @endforeach
                    </optgroup>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">Nominal</label>
                <input type="number" name="nominal" min="1" required class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">Keterangan</label>
                <input type="text" name="keterangan" required class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm">
            </div>
            <div class="flex space-x-3">
                <button type="submit" :disabled="!source" :class="!source ? 'opacity-50 cursor-not-allowed' : 'hover:bg-indigo-700'" class="flex-1 py-3 bg-indigo-600 text-white font-semibold rounded-xl">Topup</button>
                <button type="button" onclick="document.getElementById('topup-modal').classList.add('hidden')"
                        class="py-3 px-5 border border-slate-200 text-slate-600 rounded-xl">Batal</button>
            </div>
        </form>
    </div>
</div>
@endif
@endsection
