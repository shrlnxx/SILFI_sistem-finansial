@extends('layouts.app')
@section('title', 'Master Harga')
@section('subtitle', 'Konfigurasi tarif pembayaran standar santri')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-0" x-data="{ showModal: false, showTypeModal: false }">
    <form action="{{ route('pengaturan.prices.update') }}" method="POST" class="space-y-8">
        @csrf
        
        {{-- Syahriah / SPP Categories --}}
        <div class="bg-white rounded-[2rem] shadow-sm border border-slate-200 overflow-hidden">
            <div class="px-5 py-5 sm:px-8 sm:py-6 border-b border-slate-100 bg-slate-50/50 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="flex items-center gap-4">
                    <div class="w-10 h-10 rounded-xl bg-indigo-100 flex items-center justify-center text-indigo-600 shrink-0">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div>
                        <h4 class="text-lg font-black text-slate-800 tracking-tight">Tarif Syahriah (SPP)</h4>
                        <p class="text-xs text-slate-500 font-medium">Berdasarkan kategori piutang santri</p>
                    </div>
                </div>
                <button type="button" @click="showModal = true"
                        class="w-full sm:w-auto px-4 py-2.5 bg-indigo-50 text-indigo-700 text-xs font-black rounded-xl hover:bg-indigo-100 transition-colors uppercase tracking-widest flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                    Tambah Kategori
                </button>
            </div>
            
            <div class="p-5 sm:p-8">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-6">
                    @foreach($syahriahCategories as $cat)
                    <div class="space-y-2">
                        <div class="flex justify-between items-center">
                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest">{{ $cat->nama }}</label>
                        </div>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <span class="text-slate-400 font-bold text-sm">Rp</span>
                            </div>
                            <input type="number" name="syahriah[{{ $cat->id }}]" value="{{ (int)$cat->nominal }}"
                                   class="w-full pl-12 pr-4 py-3.5 bg-slate-50 border border-slate-200 rounded-2xl text-slate-800 font-bold focus:bg-white focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all outline-none">
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Other Payment Types --}}
        <div class="bg-white rounded-[2rem] shadow-sm border border-slate-200 overflow-hidden">
            <div class="px-5 py-5 sm:px-8 sm:py-6 border-b border-slate-100 bg-slate-50/50 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="flex items-center gap-4">
                    <div class="w-10 h-10 rounded-xl bg-emerald-100 flex items-center justify-center text-emerald-600 shrink-0">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                        </svg>
                    </div>
                    <div>
                        <h4 class="text-lg font-black text-slate-800 tracking-tight">Tarif Pendaftaran & Ujian</h4>
                        <p class="text-xs text-slate-500 font-medium">Nominal default untuk tagihan rutin non-syahriah</p>
                    </div>
                </div>
                <button type="button" @click="showTypeModal = true"
                        class="w-full sm:w-auto px-4 py-2.5 bg-emerald-50 text-emerald-700 text-xs font-black rounded-xl hover:bg-emerald-100 transition-colors uppercase tracking-widest flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                    Tambah Kategori
                </button>
            </div>
            
            <div class="p-5 sm:p-8">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-6">
                    @foreach($paymentTypes as $type)
                    <div class="space-y-2">
                        <div class="flex justify-between items-center text-left">
                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest">{{ $type->nama }}</label>
                            <span class="text-[9px] font-bold bg-slate-100 text-slate-500 px-2 py-0.5 rounded-full">{{ $type->kategori }}</span>
                        </div>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <span class="text-slate-400 font-bold text-sm">Rp</span>
                            </div>
                            <input type="number" name="payment_types[{{ $type->id }}]" value="{{ (int)$type->nominal_default }}"
                                   class="w-full pl-12 pr-4 py-3.5 bg-slate-50 border border-slate-200 rounded-2xl text-slate-800 font-bold focus:bg-white focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 transition-all outline-none">
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Actions --}}
        <div class="flex flex-col items-center gap-6 pt-4">
            <button type="submit" class="group relative px-12 py-4 bg-slate-900 text-white font-black rounded-2xl hover:bg-indigo-600 transition-all shadow-xl shadow-slate-200 hover:shadow-indigo-200 uppercase tracking-widest text-sm">
                <span class="flex items-center gap-3">
                    <svg class="w-5 h-5 transition-transform group-hover:scale-110" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                    </svg>
                    Simpan Perubahan Harga
                </span>
            </button>
        </div>
    </form>

    {{-- Danger Zone --}}
    <div class="w-full mt-12 p-6 sm:p-8 bg-red-50 border-2 border-dashed border-red-200 rounded-[2.5rem] flex flex-col md:flex-row items-center justify-between gap-6">
        <div class="flex flex-col sm:flex-row items-center gap-4 text-center md:text-left">
            <div class="w-14 h-14 rounded-2xl bg-red-100 flex items-center justify-center text-red-600 shrink-0">
                <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
            </div>
            <div>
                <h4 class="text-xl font-black text-red-800 tracking-tight">Danger Zone: Reset Transaksi</h4>
                <p class="text-sm text-red-600 font-medium max-w-md mt-1">
                    Menghapus seluruh data Pembayaran, Penjualan, Pemasukan, Pengeluaran, dan Jurnal. 
                    <strong>Tindakan ini permanen.</strong>
                </p>
            </div>
        </div>
        
        <form action="{{ route('pembayaran.reset') }}" method="POST" id="resetForm" class="w-full md:w-auto">
            @csrf
            <button type="button" onclick="confirmReset()"
                    class="w-full md:w-auto px-8 py-4 bg-white text-red-600 border-2 border-red-100 font-black rounded-2xl hover:bg-red-600 hover:text-white hover:border-red-600 transition-all shadow-sm uppercase tracking-widest text-xs flex items-center justify-center gap-2">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                </svg>
                Reset Database
            </button>
        </form>
    </div>

    <script>
        function confirmReset() {
            if (confirm('PERHATIAN: Anda akan menghapus SELURUH data transaksi di sistem secara permanen.\n\nApakah Anda benar-benar yakin?')) {
                const confirmation = prompt('Ketik "RESET" untuk mengonfirmasi penghapusan permanen:');
                if (confirmation === 'RESET') {
                    document.getElementById('resetForm').submit();
                } else if (confirmation !== null) {
                    alert('Konfirmasi salah. Kata kunci yang dimasukkan harus "RESET".');
                }
            }
        }
    </script>

    {{-- Modal Tambah Kategori Syahriah --}}
    <div x-show="showModal" class="fixed inset-0 z-[100] flex items-center justify-center px-4 py-6" x-cloak>
        <div @click="showModal = false" class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity"></div>
        <div class="bg-white rounded-[2rem] shadow-2xl border border-slate-200 w-full max-w-md relative overflow-hidden" 
             x-transition:enter="transition ease-out duration-300 transform"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100">
            <div class="px-8 py-6 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
                <h3 class="text-lg font-black text-slate-800 tracking-tight">Tambah Kategori Syahriah</h3>
                <button type="button" @click="showModal = false" class="text-slate-400 hover:text-slate-600 transition-colors">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <form action="{{ route('pengaturan.prices.store_category') }}" method="POST" class="p-8 space-y-6">
                @csrf
                <div class="space-y-2">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest px-1">Nama Kategori</label>
                    <input type="text" name="nama" required placeholder="Contoh: ABDI 4" autofocus
                           class="w-full px-5 py-3.5 bg-slate-50 border border-slate-200 rounded-2xl text-slate-800 font-bold focus:bg-white focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all outline-none">
                </div>
                <div class="space-y-2">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest px-1">Tarif Bulanan</label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none">
                            <span class="text-slate-400 font-bold text-sm">Rp</span>
                        </div>
                        <input type="number" name="nominal" required placeholder="0"
                               class="w-full pl-12 pr-5 py-3.5 bg-slate-50 border border-slate-200 rounded-2xl text-slate-800 font-bold focus:bg-white focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all outline-none">
                    </div>
                </div>
                <button type="submit" class="w-full py-4 bg-indigo-600 text-white font-black rounded-2xl hover:bg-indigo-700 transition-all shadow-xl shadow-indigo-100 uppercase tracking-widest text-sm">
                    Simpan Kategori Baru
                </button>
            </form>
        </div>
    </div>

    {{-- Modal Tambah Tarif Pendaftaran/Ujian --}}
    <div x-show="showTypeModal" class="fixed inset-0 z-[100] flex items-center justify-center px-4 py-6" x-cloak>
        <div @click="showTypeModal = false" class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity"></div>
        <div class="bg-white rounded-[2rem] shadow-2xl border border-slate-200 w-full max-w-md relative overflow-hidden" 
             x-transition:enter="transition ease-out duration-300 transform"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100">
            <div class="px-8 py-6 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
                <h3 class="text-lg font-black text-slate-800 tracking-tight">Tambah Tarif Baru</h3>
                <button type="button" @click="showTypeModal = false" class="text-slate-400 hover:text-slate-600 transition-colors">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <form action="{{ route('pengaturan.prices.store_type') }}" method="POST" class="p-8 space-y-6">
                @csrf
                <div class="space-y-2">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest px-1">Nama Tarif / Item</label>
                    <input type="text" name="nama" required placeholder="Contoh: Ujian Tahfidz"
                           class="w-full px-5 py-3.5 bg-slate-50 border border-slate-200 rounded-2xl text-slate-800 font-bold focus:bg-white focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 transition-all outline-none">
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-2">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest px-1">Kelompok</label>
                        <select name="kategori" required
                                class="w-full px-4 py-3.5 bg-slate-50 border border-slate-200 rounded-2xl text-slate-800 font-bold focus:bg-white focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 transition-all outline-none appearance-none">
                            <option value="DAFTAR_ULANG">Daftar Ulang</option>
                            <option value="PSB">PSB</option>
                            <option value="UJIAN">Ujian</option>
                        </select>
                    </div>
                    <div class="space-y-2">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest px-1">Nominal</label>
                        <input type="number" name="nominal_default" required placeholder="0"
                               class="w-full px-4 py-3.5 bg-slate-50 border border-slate-200 rounded-2xl text-slate-800 font-bold focus:bg-white focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 transition-all outline-none">
                    </div>
                </div>
                <div class="space-y-2">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest px-1">Akun Pendapatan</label>
                    <select name="income_coa_id" required
                            class="w-full px-4 py-3.5 bg-slate-50 border border-slate-200 rounded-2xl text-slate-800 font-bold focus:bg-white focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 transition-all outline-none appearance-none">
                        @foreach($incomeCoas as $coa)
                            <option value="{{ $coa->id }}">{{ $coa->id }} - {{ $coa->coa_name }}</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="w-full py-4 bg-emerald-600 text-white font-black rounded-2xl hover:bg-emerald-700 transition-all shadow-xl shadow-emerald-100 uppercase tracking-widest text-sm">
                    Simpan Tarif Baru
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
