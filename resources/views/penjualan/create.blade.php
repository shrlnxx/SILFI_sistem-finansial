@extends('layouts.app')
@section('title', 'Input Penjualan')

@section('content')
<div class="max-w-xl mx-auto px-4 sm:px-0">
    <div class="bg-white rounded-[2.5rem] shadow-xl shadow-slate-200/50 border border-slate-100 overflow-hidden" x-data="penjualanForm()">
        <div class="bg-slate-50/50 px-6 py-5 border-b border-slate-100 flex items-center justify-between">
            <h3 class="text-lg font-black text-slate-800 tracking-tight">Daftar Produk</h3>
            <button type="button" @click="addItem"
                    class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white text-xs font-black rounded-xl hover:bg-indigo-700 transition-all shadow-lg shadow-indigo-100 uppercase tracking-widest">
                <svg class="w-3.5 h-3.5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4"/></svg>
                Tambah
            </button>
        </div>

        <div class="p-6">
            {{-- Cart Items --}}
            <div class="space-y-4 mb-8">
                <template x-for="(item, idx) in items" :key="idx">
                    <div class="p-5 bg-slate-50 rounded-[2rem] border border-slate-100 relative group transition-all hover:shadow-md hover:bg-white hover:border-indigo-100">
                        <button type="button" @click="removeItem(idx)" x-show="items.length > 1"
                                class="absolute -top-2 -right-2 p-2 bg-white text-red-400 hover:text-red-600 border border-slate-100 rounded-2xl shadow-sm transition-all hover:scale-110">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                        
                        <div class="space-y-4">
                            <div class="space-y-2">
                                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest px-1">Pilih Produk</label>
                                <select x-model="item.product_id" @change="setPrice(item)"
                                        class="w-full px-5 py-3.5 border border-slate-200 rounded-2xl text-sm bg-white focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all outline-none appearance-none font-bold text-slate-700">
                                    <option value="">-- Cari Produk --</option>
                                    @foreach($products as $p)
                                    <option value="{{ $p->id }}" data-harga="{{ $p->harga }}" data-nama="{{ $p->nama }}">
                                        {{ $p->nama }} – Rp {{ number_format($p->harga,0,',','.') }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                            
                            <div class="grid grid-cols-2 gap-4">
                                <div class="space-y-2">
                                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest px-1">Kuantitas</label>
                                    <input type="number" x-model="item.qty" @input="updateTotal" min="1"
                                           class="w-full px-5 py-3.5 border border-slate-200 rounded-2xl text-sm bg-white text-center focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all outline-none font-bold text-slate-700">
                                </div>
                                <div class="space-y-2">
                                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest px-1">Harga Satuan</label>
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                            <span class="text-slate-400 font-bold text-xs">Rp</span>
                                        </div>
                                        <input type="number" x-model="item.price" @input="updateTotal" min="0"
                                               class="w-full pl-10 pr-5 py-3.5 border border-slate-200 rounded-2xl text-sm bg-white focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all outline-none font-bold text-slate-700">
                                    </div>
                                </div>
                            </div>

                            <div class="flex justify-between items-center pt-4 border-t border-slate-200/60 mt-2">
                                <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Subtotal Item</span>
                                <span class="text-sm font-black text-emerald-600 bg-emerald-50 px-3 py-1 rounded-full"
                                      x-text="'Rp ' + ((parseFloat(item.qty)||0) * (parseFloat(item.price)||0)).toLocaleString('id-ID')"></span>
                            </div>
                        </div>
                    </div>
                </template>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 mb-8">
                <div class="space-y-2">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest px-1">Simpan ke Kas</label>
                    <select x-model="kas_coa_id" class="w-full px-5 py-4 border border-slate-200 rounded-2xl text-sm bg-slate-50 focus:bg-white focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all outline-none font-bold">
                        @foreach($kasCoas as $coa)
                        <option value="{{ $coa->id }}">{{ $coa->id }} - {{ $coa->coa_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="space-y-2">
                    <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest px-1">Akun Pendapatan</label>
                    <select x-model="pendapatan_coa_id" class="w-full px-5 py-4 border border-slate-200 rounded-2xl text-sm bg-slate-50 focus:bg-white focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all outline-none font-bold">
                        <option value="">-- Pilih Akun --</option>
                        @foreach($pendapatanCoas as $coa)
                        <option value="{{ $coa->id }}">{{ $coa->id }} - {{ $coa->coa_name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="space-y-2 mb-8">
                <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest px-1">Keterangan Tambahan</label>
                <textarea x-model="keterangan" rows="2" placeholder="Catatan opsional..."
                       class="w-full px-5 py-4 border border-slate-200 rounded-2xl text-sm bg-slate-50 focus:bg-white focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all outline-none font-medium"></textarea>
            </div>

            {{-- Summary --}}
            <div class="bg-indigo-600 rounded-[2rem] p-6 mb-8 shadow-xl shadow-indigo-100 flex items-center justify-between text-white overflow-hidden relative">
                <div class="relative z-10">
                    <p class="text-[10px] font-black uppercase tracking-widest opacity-70">Total Bayar</p>
                    <h2 class="text-3xl font-black tracking-tighter" x-text="'Rp ' + total.toLocaleString('id-ID')"></h2>
                </div>
                <div class="absolute -right-4 -bottom-4 opacity-10">
                    <svg class="w-32 h-32" fill="currentColor" viewBox="0 0 24 24"><path d="M7 18c-1.1 0-1.99.9-1.99 2S5.9 22 7 22s2-.9 2-2-.9-2-2-2zM1 2v2h2l3.6 7.59-1.35 2.45c-.16.28-.25.61-.25.96 0 1.1.9 2 2 2h12v-2H7.42c-.14 0-.25-.11-.25-.25l.03-.12.9-1.63h7.45c.75 0 1.41-.41 1.75-1.03l3.58-6.49c.08-.14.12-.31.12-.48 0-.55-.45-1-1-1H5.21l-.94-2H1zm16 16c-1.1 0-1.99.9-1.99 2s.89 2 1.99 2 2-.9 2-2-.9-2-2-2z"/></svg>
                </div>
            </div>

            <div x-show="errorMsg" x-transition class="mb-6 p-4 bg-red-50 border border-red-100 rounded-2xl text-xs font-bold text-red-600 flex items-center gap-3">
                <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                <span x-text="errorMsg"></span>
            </div>

            <div class="flex flex-col sm:flex-row gap-4">
                <button type="button" @click="submitForm" :disabled="loading || !pendapatan_coa_id"
                        class="flex-1 py-5 bg-slate-900 text-white font-black rounded-[1.5rem] hover:bg-indigo-600 transition-all disabled:opacity-30 shadow-xl shadow-slate-200 uppercase tracking-widest text-sm flex items-center justify-center gap-3">
                    <template x-if="loading">
                        <svg class="animate-spin h-5 w-5 text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                    </template>
                    <span x-text="loading ? 'MENYIMPAN...' : 'SIMPAN PENJUALAN'"></span>
                </button>
                <a href="{{ route('penjualan.index') }}" class="py-5 px-8 bg-slate-100 text-slate-500 font-bold rounded-[1.5rem] hover:bg-slate-200 transition-all text-sm uppercase tracking-widest text-center">Batal</a>
            </div>
        </div>
    </div>
</div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function penjualanForm() {
    return {
        items: [{ product_id: '', qty: 1, price: 0 }],
        kas_coa_id: '1101',
        pendapatan_coa_id: '',
        keterangan: '',
        total: 0,
        loading: false,
        errorMsg: '',

        addItem() { this.items.push({ product_id: '', qty: 1, price: 0 }); },
        removeItem(idx) { if (this.items.length > 1) this.items.splice(idx, 1); this.updateTotal(); },
        setPrice(item) {
            const opt = document.querySelector(`select option[value="${item.product_id}"]`);
            if (opt) item.price = parseFloat(opt.dataset.harga) || 0;
            this.updateTotal();
        },
        updateTotal() {
            this.total = this.items.reduce((sum, i) => sum + (parseFloat(i.qty)||0) * (parseFloat(i.price)||0), 0);
        },

        async submitForm() {
            const validItems = this.items.filter(i => i.product_id && i.qty > 0 && i.price > 0);
            if (!validItems.length) { this.errorMsg = 'Pilih minimal satu produk.'; return; }

            this.loading = true;
            this.errorMsg = '';

            const formData = new FormData();
            formData.append('_token', document.querySelector('meta[name="csrf-token"]').content);
            formData.append('kas_coa_id', this.kas_coa_id);
            formData.append('pendapatan_coa_id', this.pendapatan_coa_id);
            formData.append('keterangan', this.keterangan);
            validItems.forEach((item, i) => {
                formData.append(`items[${i}][product_id]`, item.product_id);
                formData.append(`items[${i}][qty]`, item.qty);
                formData.append(`items[${i}][price]`, item.price);
            });

            try {
                const res = await fetch('{{ route("penjualan.store") }}', {
                    method: 'POST',
                    headers: { 
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    },
                    body: formData
                });
                
                if (!res.headers.get('content-type')?.includes('application/json')) {
                    throw new Error('Server error: Response bukan JSON.');
                }
                
                const data = await res.json();
                if (data.success) {
                    window.location.href = data.redirect;
                } else {
                    this.errorMsg = data.message || 'Error tidak diketahui.';
                }
            } catch(e) {
                this.errorMsg = 'Gagal menghubungi server: ' + e.message;
            } finally {
                this.loading = false;
            }
        }
    }
}
</script>
@endpush
