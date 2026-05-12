@extends('layouts.app')
@section('title', 'Input Pengeluaran')
@section('subtitle', 'Catat transaksi pengeluaran')

@section('content')
<div class="max-w-3xl mx-auto pb-12">
    <div class="bg-white rounded-3xl border border-slate-100 shadow-[0_2px_10px_-4px_rgba(0,0,0,0.1)] p-6 md:p-10 relative overflow-hidden"
         x-data="pengeluaranForm('{{ auth()->user()->role }}', {{ auth()->user()->bidang_id ?? 'null' }})">

        <div class="absolute -right-10 -top-10 w-40 h-40 bg-red-50 rounded-full opacity-50 pointer-events-none"></div>

        <h3 class="text-2xl font-black text-slate-800 mb-8 flex items-center gap-4 relative z-10">
            <div class="w-12 h-12 bg-red-100 rounded-2xl flex items-center justify-center text-red-600 shadow-inner">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 13l-5 5m0 0l-5-5m5 5V6"/></svg>
            </div>
            Detail Pengeluaran
        </h3>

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

        <form method="POST" action="{{ route('pengeluaran.store') }}" enctype="multipart/form-data" class="space-y-6 relative z-10">
            @csrf

            @if(in_array(auth()->user()->role, ['admin','bendahara']))
            {{-- Type Toggle --}}
            <div class="bg-slate-50 p-6 rounded-2xl border border-slate-100">
                <label class="block text-xs font-bold text-slate-500 mb-3 uppercase tracking-wider">Jenis Pengeluaran</label>
                <div class="flex rounded-xl bg-slate-200/50 p-1">
                    <button type="button" @click="type='bidang'"
                            :class="type==='bidang' ? 'bg-white text-red-700 shadow-sm font-bold' : 'text-slate-600 hover:text-slate-900 font-semibold'"
                            class="flex-1 py-2.5 text-sm rounded-lg transition-all">
                        Pengeluaran Bidang
                    </button>
                    <button type="button" @click="type='umum'"
                            :class="type==='umum' ? 'bg-white text-red-700 shadow-sm font-bold' : 'text-slate-600 hover:text-slate-900 font-semibold'"
                            class="flex-1 py-2.5 text-sm rounded-lg transition-all">
                        Pengeluaran Umum
                    </button>
                </div>
                <input type="hidden" name="type" :value="type">
            </div>
            @else
            <input type="hidden" name="type" value="bidang">
            @endif

            {{-- Bidang Selection (admin side) --}}
            @if(in_array(auth()->user()->role, ['admin','bendahara']))
            <div x-show="type==='bidang'" x-transition>
                <label class="block text-xs font-bold text-slate-500 mb-3 uppercase tracking-wider">Pilih Bidang</label>
                <select name="bidang_id" x-model="selectedBidangId" @change="loadBidangCoa()"
                        class="w-full px-4 py-3.5 bg-slate-50 border border-slate-200 rounded-xl text-sm font-semibold text-slate-800 focus:bg-white focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-colors">
                    <option value="">-- Pilih Bidang --</option>
                    @foreach($bidangs as $b)
                    <option value="{{ $b->id }}" {{ old('bidang_id') == $b->id ? 'selected' : '' }}>
                        {{ $b->nama_bidang }} — Saldo: Rp {{ number_format($b->saldo,0,',','.') }}
                    </option>
                    @endforeach
                </select>
            </div>
            @else
            {{-- Kepala Bidang: own bidang fixed --}}
            <div class="p-5 bg-indigo-50 border border-indigo-100 rounded-2xl flex items-center justify-between">
                <div>
                    <p class="text-xs font-bold text-indigo-400 uppercase tracking-wider mb-1">Bidang Anda</p>
                    <p class="text-lg font-black text-indigo-800">{{ auth()->user()->bidang?->nama_bidang }}</p>
                </div>
                <div class="text-right">
                    <p class="text-xs font-bold text-indigo-400 uppercase tracking-wider mb-1">Sisa Saldo</p>
                    <p class="text-lg font-black text-indigo-800">Rp {{ number_format(auth()->user()->bidang?->saldo ?? 0, 0, ',', '.') }}</p>
                </div>
            </div>
            <input type="hidden" name="bidang_id" value="{{ auth()->user()->bidang_id }}">
            @endif

            {{-- COA Beban: auto-fill for Bidang, manual for Umum --}}
            <div class="bg-white border text-center text-sm border-slate-200 rounded-2xl overflow-hidden shadow-sm" :class="type==='umum' ? 'p-0 text-left' : ''">
                
                {{-- Bidang: auto-filled from bidang mapping --}}
                <div x-show="type !== 'umum'">
                    <label class="block text-xs font-bold text-slate-500 mt-5 mb-2 uppercase tracking-wider">Akun Beban Terdampak</label>
                    
                    <div x-show="!autoCoaId" class="px-5 py-6 bg-slate-50 text-slate-400 font-medium border-t border-slate-100 text-center">
                        @if(auth()->user()->role === 'kepala_bidang' && auth()->user()->bidang?->out_coa_id)
                            <input type="hidden" name="coa_id" value="{{ auth()->user()->bidang?->out_coa_id }}">
                            <div class="w-12 h-12 bg-slate-200 rounded-full mx-auto flex items-center justify-center mb-2">
                                <svg class="w-6 h-6 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"/></svg>
                            </div>
                            <span class="text-slate-700 font-bold block text-base">{{ auth()->user()->bidang?->out_coa_id }}</span>
                            <span class="text-slate-500">{{ auth()->user()->bidang?->outCoa?->coa_name }}</span>
                        @else
                            Pilih bidang terlebih dahulu untuk melihat COA
                        @endif
                    </div>
                    
                    <div x-show="autoCoaId" class="px-5 py-6 bg-red-50 text-red-800 border-t border-red-100 flex flex-col items-center">
                        <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center mb-3">
                            <svg class="w-6 h-6 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                        </div>
                        <span class="text-xs font-bold uppercase tracking-widest text-red-500 mb-1">Mapping Otomatis</span>
                        <input type="hidden" name="coa_id" :value="autoCoaId" :disabled="type === 'umum'">
                        <strong class="text-xl font-black block" x-text="autoCoaId"></strong>
                        <span class="text-red-600 font-medium mt-1" x-text="autoCoaName"></span>
                    </div>
                </div>

                {{-- Umum: manual dropdown --}}
                <div x-show="type === 'umum'" class="p-6">
                    <label class="block text-xs font-bold text-slate-500 mb-3 uppercase tracking-wider text-left">Pilih Akun Beban (Umum)</label>
                    <select name="coa_id" :disabled="type !== 'umum'" class="w-full px-4 py-3.5 bg-slate-50 border border-slate-200 rounded-xl text-sm font-semibold focus:bg-white focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-colors">
                        <option value="">-- Pilih Akun Beban --</option>
                        @foreach($bebanCoas as $c)
                        <option value="{{ $c->id }}" {{ old('coa_id') == $c->id ? 'selected' : '' }}>
                            {{ $c->id }} – {{ $c->coa_name }}
                        </option>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- Sumber Kas (umum only) --}}
            <div x-show="type === 'umum'">
                <label class="block text-xs font-bold text-slate-500 mb-3 uppercase tracking-wider">Pilih Sumber Kas (Akun Pengurangan)</label>
                <select name="kas_coa_id" class="w-full px-4 py-3.5 bg-slate-50 border border-slate-200 rounded-xl text-sm font-semibold focus:bg-white focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-colors">
                    <option value="">-- Pilih Sumber Kas --</option>
                    @foreach($kasCoas as $k)
                    <option value="{{ $k->id }}" {{ old('kas_coa_id') == $k->id ? 'selected' : '' }}>
                        {{ $k->id }} – {{ $k->coa_name }} (Rp {{ number_format($k->saldo,0,',','.') }})
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-bold text-slate-500 mb-3 uppercase tracking-wider">Nominal Keluaran (Rp)</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <span class="text-slate-500 font-bold hidden sm:block">Rp</span>
                        </div>
                        <input type="number" name="nominal" min="1" required placeholder="0" value="{{ old('nominal') }}"
                               class="w-full pl-4 sm:pl-12 pr-4 py-4 bg-red-50 border-2 border-red-200 rounded-xl text-lg font-black text-red-700 focus:bg-white focus:ring-4 focus:ring-red-500/20 focus:border-red-500 transition-colors placeholder-red-300">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-500 mb-3 uppercase tracking-wider">Tanggal Transaksi</label>
                    <input type="date" name="tanggal" value="{{ old('tanggal', date('Y-m-d')) }}" required
                           class="w-full px-4 py-4 bg-slate-50 border border-slate-200 rounded-xl text-sm font-bold focus:bg-white focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-colors">
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-500 mb-3 uppercase tracking-wider">Keterangan / Tujuan Pengeluaran</label>
                <textarea name="keterangan" rows="3" required placeholder="Tuliskan detail barang dibeli atau tujuan biaya..."
                          class="w-full px-5 py-4 bg-slate-50 border border-slate-200 rounded-xl text-sm font-medium resize-none focus:bg-white focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-colors placeholder-slate-400">{{ old('keterangan') }}</textarea>
            </div>

            <div x-show="type !== 'umum'">
                <label class="block text-xs font-bold text-slate-500 mb-3 uppercase tracking-wider">Upload Nota / Bukti (opsional)</label>
                <div class="flex items-center justify-center w-full">
                    <label class="flex flex-col items-center justify-center w-full h-32 border-2 border-slate-300 border-dashed rounded-xl cursor-pointer bg-slate-50 hover:bg-slate-100 hover:border-slate-400 transition-colors">
                        <div class="flex flex-col items-center justify-center pt-5 pb-6">
                            <svg class="w-8 h-8 mb-3 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                            <p class="mb-1 text-sm text-slate-500"><span class="font-bold">Klik untuk unggah</span> atau drag and drop</p>
                            <p class="text-xs text-slate-400">PNG, JPG atau PDF (Max 2MB)</p>
                        </div>
                        <input type="file" class="hidden" name="nota" accept="image/*,.pdf">
                    </label>
                </div>
            </div>

            <div class="flex flex-col sm:flex-row gap-4 mt-8 pt-6 border-t border-slate-100">
                <button type="submit" class="flex-1 py-4 bg-red-600 text-white font-bold text-lg rounded-xl hover:bg-red-700 transition-all shadow-[0_4px_14px_0_rgba(239,68,68,0.39)] hover:shadow-[0_6px_20px_rgba(239,68,68,0.23)] hover:-translate-y-0.5 focus:ring-4 focus:ring-red-500/50 flex justify-center items-center gap-2">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                    Simpan Pengeluaran
                </button>
                <a href="{{ route('pengeluaran.index') }}" class="py-4 px-8 bg-slate-50 border border-slate-200 text-slate-600 font-bold rounded-xl hover:bg-slate-100 hover:text-slate-900 transition-colors flex justify-center items-center text-center">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function pengeluaranForm(role, ownBidangId) {
    return {
        type: (role === 'kepala_bidang') ? 'bidang' : 'bidang',
        selectedBidangId: ownBidangId ? String(ownBidangId) : '',
        autoCoaId: '',
        autoCoaName: '',

        init() {
            // Auto-load for kepala_bidang
            if (ownBidangId) {
                this.loadBidangCoa();
            }
            
            // Basic custom file input UI update mechanism (optional helper)
            const fileInput = document.querySelector('input[type="file"]');
            if(fileInput) {
                fileInput.addEventListener('change', function(e) {
                    if (this.files && this.files[0]) {
                        const fileName = this.files[0].name;
                        const label = this.parentElement.querySelector('p.text-sm');
                        if(label) label.innerHTML = '<span class="font-bold text-indigo-600">' + fileName + '</span> berhasil dipilih';
                    }
                });
            }
        },

        async loadBidangCoa() {
            if (!this.selectedBidangId) {
                this.autoCoaId = '';
                this.autoCoaName = '';
                return;
            }
            try {
                const res = await fetch(`/api/bidang/${this.selectedBidangId}/coa`);
                const data = await res.json();
                this.autoCoaId = data.out_coa_id || '';
                this.autoCoaName = data.out_coa_name || '';
            } catch(e) {
                this.autoCoaId = '';
                this.autoCoaName = '';
            }
        }
    };
}
</script>
@endpush
@endsection
