@extends('layouts.app')
@section('title', 'Input Pembayaran')
@section('subtitle', 'Transaksi pembayaran santri')

@section('content')
    <div class="max-w-5xl mx-auto space-y-6 pb-24" x-data="paymentForm()">

        {{-- Step 1: Cari Santri --}}
        <div class="bg-white rounded-2xl shadow-[0_2px_10px_-4px_rgba(0,0,0,0.1)] border border-slate-200">
            <div class="p-6 md:p-8">
                <h3 class="text-xl font-bold text-slate-800 mb-6 flex items-center gap-3">
                    <span
                        class="w-8 h-8 bg-slate-100 text-slate-600 rounded-lg flex items-center justify-center text-sm">1</span>
                    Data Santri
                </h3>

                <div x-show="!selectedSantri" class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    <input type="text" x-model="searchQuery" @input.debounce.300ms="searchSantri()"
                        placeholder="Ketik nama atau NIS santri untuk mencari..."
                        class="w-full pl-12 pr-4 py-4 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 text-slate-800 transition-all font-medium placeholder-slate-400 shadow-inner block">

                    {{-- Search Results --}}
                    <div x-show="searchResults.length > 0" x-cloak
                        class="absolute z-20 w-full mt-2 bg-white border border-slate-200 rounded-xl shadow-xl max-h-72 overflow-y-auto divide-y divide-slate-100">
                        <template x-for="s in searchResults" :key="s.id">
                            <button @click="selectSantri(s)"
                                class="w-full text-left px-5 py-4 hover:bg-slate-50 transition-colors group flex items-center justify-between">
                                <div class="flex items-center gap-4">
                                    <div class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center text-slate-500 font-bold group-hover:bg-emerald-100 group-hover:text-emerald-700 transition-colors"
                                        x-text="s.nama.charAt(0)"></div>
                                    <div>
                                        <div class="font-bold text-slate-800 group-hover:text-emerald-700 transition-colors"
                                            x-text="s.nama"></div>
                                        <div class="text-slate-500 text-xs mt-1 flex gap-2">
                                            <span x-text="'NIS: ' + s.nis"></span>
                                            <span>&bull;</span>
                                            <span x-text="'Kamar: ' + (s.kamar || '-')"></span>
                                        </div>
                                    </div>
                                </div>
                                <svg class="w-5 h-5 text-slate-300 group-hover:text-emerald-500 transition-colors"
                                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 5l7 7-7 7" />
                                </svg>
                            </button>
                        </template>
                    </div>
                </div>

                {{-- Selected Santri Info --}}
                <div x-show="selectedSantri" x-cloak
                    class="bg-white border-2 border-emerald-500 rounded-xl p-5 flex flex-col md:flex-row justify-between items-start md:items-center gap-4 relative overflow-hidden shadow-sm">
                    <div class="absolute top-0 left-0 w-2 h-full bg-emerald-500"></div>
                    <div class="flex items-center gap-4 pl-3">
                        <div class="hidden sm:flex w-14 h-14 rounded-full bg-emerald-100 items-center justify-center text-emerald-600 font-bold text-xl"
                            x-text="selectedSantri?.nama.charAt(0)"></div>
                        <div>
                            <h4 class="font-extrabold text-slate-800 text-lg md:text-xl" x-text="selectedSantri?.nama"></h4>
                            <div class="flex flex-wrap items-center gap-2 mt-2">
                                <span
                                    class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-600 bg-slate-100 px-3 py-1 rounded-md border border-slate-200">
                                    <svg class="w-3.5 h-3.5 opacity-70" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2" />
                                    </svg>
                                    <span x-text="'NIS: ' + (selectedSantri?.nis || '-')"></span>
                                </span>
                                <span
                                    class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-600 bg-slate-100 px-3 py-1 rounded-md border border-slate-200">
                                    <svg class="w-3.5 h-3.5 opacity-70" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                                    </svg>
                                    <span x-text="'Kamar: ' + (selectedSantri?.kamar || '-')"></span>
                                </span>
                                <span
                                    class="inline-flex items-center gap-1.5 text-xs font-bold text-emerald-800 bg-emerald-100 px-3 py-1 rounded-md border border-emerald-200">
                                    <svg class="w-3.5 h-3.5 opacity-70" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                                    </svg>
                                    <span x-text="selectedSantri?.kategori_piutang || '-'"></span>
                                </span>
                            </div>
                        </div>
                    </div>
                    <button @click="resetSantri()" title="Ganti Santri"
                        class="group flex items-center justify-center w-10 h-10 rounded-xl border border-slate-200 bg-slate-50 hover:border-red-200 hover:bg-red-50 text-slate-400 hover:text-red-500 transition-all flex-shrink-0 absolute top-5 right-5 sm:relative sm:top-0 sm:right-0">
                        <svg class="w-5 h-5 transition-transform group-hover:rotate-90" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        {{-- Step 2: Pilih Item Pembayaran --}}
        <div x-show="selectedSantri" x-cloak class="space-y-6">

            <div class="flex items-center gap-3 mt-10 mb-2 px-2">
                <span
                    class="w-8 h-8 bg-slate-100 text-slate-600 rounded-lg flex items-center justify-center font-bold text-sm">2</span>
                <h3 class="text-xl font-bold text-slate-800">Pilih Tagihan</h3>
            </div>

            {{-- Tagihan Rutin Tahunan --}}
            <div
                class="bg-white rounded-2xl shadow-[0_2px_10px_-4px_rgba(0,0,0,0.1)] border border-slate-200 overflow-hidden">
                <div
                    class="p-5 md:p-8 border-b border-slate-100 bg-slate-50/50 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                    <div>
                        <h4 class="font-bold text-slate-800 flex items-center gap-2 text-lg">
                            <svg class="w-5 h-5 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            Tagihan Syahriah Bulanan
                        </h4>
                        <p class="text-sm text-slate-500 mt-1">Pilih bulan yang akan dibayar pada tahun hijriyah terpilih.</p>
                    </div>
                    <div class="flex items-center gap-3 bg-white p-2 px-3 border border-slate-200 rounded-xl">
                        <label class="text-xs font-bold text-slate-500 uppercase tracking-wide">Tahun Hijriyah</label>
                        <input type="number" x-model.number="tahunHijriyah" @input="checkedSyahriah = []; checkedUjian = []"
                            class="w-24 px-3 py-1.5 bg-slate-50 border border-slate-200 rounded-lg text-sm font-bold text-slate-800 text-center focus:bg-white focus:ring-2 focus:ring-emerald-500 transition-colors">
                    </div>
                </div>

                <div class="p-5 md:p-8">
                    <!-- Syahriah -->
                    <div class="mb-5 flex flex-wrap justify-between items-center gap-4">
                        <p class="font-bold text-slate-700">Syahriah Bulanan</p>
                        <div
                            class="text-sm border border-slate-200 bg-slate-50 text-slate-600 px-4 py-2 rounded-xl font-medium">
                            Nominal/bulan: <strong class="text-emerald-700 ml-1 font-black"
                                x-text="'Rp ' + formatRupiah(syahriahNominal)"></strong>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-3 md:gap-4">
                        <template x-for="bulan in bulanHijriyah" :key="bulan">
                            <label
                                class="relative flex flex-col items-center justify-center p-4 rounded-xl border-2 transition-all cursor-pointer group"
                                :class="isDisabled(bulan) ? 'bg-slate-50 border-slate-100 opacity-60 cursor-not-allowed' : (checkedSyahriah.includes(bulan) ? 'bg-emerald-50 border-emerald-500 shadow-[0_2px_8px_-2px_rgba(16,185,129,0.3)]' : 'bg-white border-slate-200 hover:border-emerald-300 hover:bg-emerald-50/30')">

                                <input type="checkbox" :value="bulan" x-model="checkedSyahriah"
                                    :disabled="isDisabled(bulan)" class="sr-only top-0 left-0">

                                <div class="absolute top-2.5 right-2.5 w-5 h-5 rounded-full border-2 flex items-center justify-center transition-colors"
                                    :class="isDisabled(bulan) ? 'border-slate-300 bg-slate-200 hidden' : (checkedSyahriah.includes(bulan) ? 'border-emerald-500 bg-emerald-500 block' : 'border-slate-300 bg-white group-hover:border-emerald-300 block')">
                                    <svg x-show="checkedSyahriah.includes(bulan) && !isDisabled(bulan)"
                                        class="w-3 h-3 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3"
                                            d="M5 13l4 4L19 7" />
                                    </svg>
                                </div>

                                <span x-text="bulan" class="text-sm font-bold mt-4 mb-2 text-center"
                                    :class="isPaid(bulan) ? 'text-slate-400' : (checkedSyahriah.includes(bulan) ? 'text-emerald-800' : 'text-slate-700 group-hover:text-emerald-600')"></span>

                                <!-- Status Badges -->
                                <div class="mt-auto h-6 flex items-center justify-center">
                                    <span x-show="isPaid(bulan)"
                                        class="text-[10px] font-bold text-slate-500 bg-slate-200 px-2.5 py-1 rounded-full flex items-center gap-1 uppercase tracking-wider">
                                        <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M5 13l4 4L19 7" />
                                        </svg> Lunas
                                    </span>
                                    <span x-show="isBeforeEntry(bulan) && !isPaid(bulan)"
                                        class="text-[10px] font-bold text-slate-400 bg-slate-50 border border-slate-200 px-2.5 py-1 rounded-full">N/A</span>
                                    <span
                                        x-show="!isPaid(bulan) && !isBeforeEntry(bulan) && !checkedSyahriah.includes(bulan)"
                                        class="text-[10px] font-bold text-red-500 bg-red-50 px-2.5 py-1 rounded-full uppercase tracking-wider">Belum
                                        Lunas</span>
                                </div>
                            </label>
                        </template>
                    </div>

                    </div>
                </div>

            {{-- Tagihan Ujian --}}
            <div class="bg-white rounded-2xl shadow-[0_2px_10px_-4px_rgba(0,0,0,0.1)] border border-slate-200 overflow-hidden" x-show="selectedSantri">
                <div class="p-5 md:p-8 border-b border-slate-100 bg-slate-50/50 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                    <div>
                        <h4 class="font-bold text-slate-800 flex items-center gap-2 text-lg">
                            <svg class="w-5 h-5 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            Tagihan Ujian
                        </h4>
                        <p class="text-sm text-slate-500 mt-1">Tagihan ujian per semester untuk tahun ajaran aktif.</p>
                    </div>
                    <div class="text-sm border border-slate-200 bg-white text-slate-600 px-4 py-2 rounded-xl font-medium">
                        Nominal/semester: <strong class="text-emerald-700 ml-1 font-black" x-text="'Rp ' + formatRupiah(ujianNominal)"></strong>
                    </div>
                </div>
                <div class="p-5 md:p-8">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <template x-for="sem in ['Ganjil', 'Genap']" :key="sem">
                            <div class="relative flex flex-col p-5 rounded-xl border-2 transition-all group h-full"
                                 :class="isUjianPaid(sem) ? 'bg-slate-50 border-slate-100 opacity-80' : (checkedUjian.includes(sem) ? 'bg-emerald-50 border-emerald-500 shadow-[0_2px_8px_-2px_rgba(16,185,129,0.3)]' : 'bg-white border-slate-200')">
                                
                                <div class="flex items-center justify-between mb-4">
                                    <div class="flex items-center">
                                        <div class="w-10 h-10 rounded-lg bg-slate-100 flex items-center justify-center mr-3" :class="checkedUjian.includes(sem) ? 'bg-emerald-100 text-emerald-600' : 'text-slate-400'">
                                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" /></svg>
                                        </div>
                                        <div>
                                            <div class="text-base font-bold text-slate-800" x-text="`Semester ${sem}`"></div>
                                            <div class="text-[10px] font-bold uppercase tracking-wider text-slate-400" x-text="tahunAjaran?.tahun || '-'"></div>
                                        </div>
                                    </div>

                                    <template x-if="isUjianPaid(sem)">
                                        <span class="text-xs font-bold text-emerald-600 bg-emerald-100 px-3 py-1 rounded-full flex items-center gap-1">
                                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" /></svg> LUNAS
                                        </span>
                                    </template>
                                    <template x-if="!isUjianPaid(sem)">
                                        <span class="text-xs font-bold text-red-500 bg-red-50 px-3 py-1 rounded-full">BELUM LUNAS</span>
                                    </template>
                                </div>

                                <template x-if="!isUjianPaid(sem)">
                                    <div class="space-y-3">
                                        <div class="flex justify-between items-center bg-white/50 p-3 rounded-lg border border-slate-100 mb-2">
                                            <span class="text-xs font-bold text-slate-500">Tagihan</span>
                                            <span class="text-base font-black text-slate-700" x-text="'Rp ' + formatRupiah(getUjianSisa(sem))"></span>
                                        </div>
                                        
                                        <label class="flex items-center p-4 rounded-xl border-2 transition-all cursor-pointer group/item"
                                               :class="checkedUjian.includes(sem) ? 'bg-emerald-100 border-emerald-500 shadow-sm' : 'bg-white border-slate-200 hover:border-emerald-300'">
                                            <input type="checkbox" :value="sem" x-model="checkedUjian" class="sr-only">
                                            <div class="w-6 h-6 rounded-md border-2 mr-3 flex items-center justify-center transition-colors flex-shrink-0"
                                                 :class="checkedUjian.includes(sem) ? 'border-emerald-600 bg-emerald-600' : 'border-slate-300 bg-white group-hover/item:border-emerald-400'">
                                                 <svg x-show="checkedUjian.includes(sem)" class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                            </div>
                                            <div class="flex flex-col">
                                                <span class="text-sm font-bold text-slate-800">Bayar Tagihan</span>
                                                <span class="text-[10px] text-emerald-700 font-bold" x-show="checkedUjian.includes(sem)">Nominal Tetap</span>
                                            </div>
                                        </label>
                                    </div>
                                </template>

                                <template x-if="isUjianPaid(sem)">
                                    <div class="mt-auto py-4 flex flex-col items-center justify-center text-slate-400">
                                        <svg class="w-12 h-12 opacity-10 mb-2" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" /></svg>
                                        <p class="text-xs font-medium italic">Sudah dilunasi</p>
                                    </div>
                                </template>
                            </div>
                        </template>
                    </div>
                </div>
            </div>

            {{-- Daftar Ulang & PSB (Tunggakan/Tagihan Berjalan) --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                {{-- Daftar Ulang --}}
                <div class="bg-white rounded-2xl shadow-[0_2px_10px_-4px_rgba(0,0,0,0.1)] border border-slate-200 overflow-hidden flex flex-col justify-between"
                    x-show="selectedSantri">
                    <div class="p-6 border-b border-slate-100 bg-slate-50/50">
                        <h4 class="font-bold text-slate-800 flex items-center gap-2 text-lg">
                            <svg class="w-5 h-5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                            </svg>
                            <span x-text="selectedSantri?.matched_du_type_nama || 'Daftar Ulang'">Daftar Ulang</span>
                        </h4>
                    </div>
                    <div class="p-6 flex flex-col h-full">
                        <template x-if="selectedSantri?.sisa_tagihan_du > 0">
                            <div class="space-y-4">
                                <div
                                    class="flex justify-between items-center bg-red-50 p-4 rounded-xl border border-red-100">
                                    <span class="text-sm font-bold text-red-800">Sisa Tagihan</span>
                                    <span class="text-lg font-black text-red-600"
                                        x-text="'Rp ' + formatRupiah(selectedSantri?.sisa_tagihan_du)"></span>
                                </div>
                                <label @click.prevent="enableDU = !enableDU"
                                    class="flex items-center p-4 rounded-xl border-2 transition-all cursor-pointer group"
                                    :class="enableDU ? 'bg-emerald-50 border-emerald-500 shadow-[0_2px_8px_-2px_rgba(16,185,129,0.3)]' : 'bg-white border-slate-200 hover:border-emerald-300 hover:bg-emerald-50/30'">
                                    <input type="checkbox" x-model="enableDU" class="sr-only top-0 left-0">
                                    <div class="w-6 h-6 rounded-md border-2 mr-4 flex items-center justify-center transition-colors flex-shrink-0"
                                        :class="enableDU ? 'border-emerald-500 bg-emerald-500' : 'border-slate-300 bg-white group-hover:border-emerald-400'">
                                        <svg x-show="enableDU" class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3"
                                                d="M5 13l4 4L19 7" />
                                        </svg>
                                    </div>
                                    <span class="font-bold text-slate-800">Bayar Daftar Ulang</span>
                                </label>

                                <div x-show="enableDU" x-transition.opacity.duration.200ms>
                                    <div class="relative mt-2">
                                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                            <span class="text-slate-500 font-bold sm:text-sm">Rp</span>
                                        </div>
                                        <input type="number" x-model.number="nominalDU"
                                            :max="selectedSantri?.sisa_tagihan_du" placeholder="Nominal Bayar" min="0"
                                            class="w-full pl-12 pr-4 py-3.5 border-2 border-emerald-200 bg-emerald-50/50 rounded-xl text-lg font-black text-slate-800 ring-0 focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-500/20 transition-all">
                                    </div>
                                    <p class="text-xs text-slate-500 mt-2 flex items-center gap-1 pb-1">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        Nominal dapat diubah jika pembayaran dicicil.
                                    </p>
                                </div>
                            </div>
                        </template>
                        <template x-if="selectedSantri?.sisa_tagihan_du <= 0">
                            <div class="flex flex-col items-center justify-center py-8 text-slate-400">
                                <div
                                    class="w-16 h-16 bg-slate-50 border-2 border-slate-100 rounded-full flex items-center justify-center mb-3">
                                    <svg class="w-8 h-8 text-slate-300" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M5 13l4 4L19 7" />
                                    </svg>
                                </div>
                                <span class="font-black text-slate-400 uppercase tracking-widest">LUNAS</span>
                                <p class="text-xs text-slate-400 mt-1">Tidak ada tunggakan Daftar Ulang.</p>
                            </div>
                        </template>
                    </div>
                </div>

                {{-- PSB --}}
                <div class="bg-white rounded-2xl shadow-[0_2px_10px_-4px_rgba(0,0,0,0.1)] border border-slate-200 overflow-hidden flex flex-col justify-between"
                    x-show="selectedSantri">
                    <div class="p-6 border-b border-slate-100 bg-slate-50/50">
                        <h4 class="font-bold text-slate-800 flex items-center gap-2 text-lg">
                            <svg class="w-5 h-5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9.5a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                            </svg>
                            Pendaftaran Sant ri Baru (PSB)
                        </h4>
                    </div>
                    <div class="p-6 flex flex-col h-full">
                        <template x-if="selectedSantri?.sisa_tagihan_psb > 0">
                            <div class="space-y-4">
                                <div class="flex justify-between items-center bg-red-50 p-4 rounded-xl border border-red-100">
                                    <span class="text-sm font-bold text-red-800">Sisa Tagihan</span>
                                    <span class="text-lg font-black text-red-600" x-text="'Rp ' + formatRupiah(selectedSantri?.sisa_tagihan_psb)"></span>
                                </div>
                                <label @click.prevent="enablePSB = !enablePSB" class="flex items-center p-4 rounded-xl border-2 transition-all cursor-pointer group"
                                       :class="enablePSB ? 'bg-emerald-50 border-emerald-500 shadow-[0_2px_8px_-2px_rgba(16,185,129,0.3)]' : 'bg-white border-slate-200 hover:border-emerald-300 hover:bg-emerald-50/30'">
                                    <input type="checkbox" x-model="enablePSB" class="sr-only top-0 left-0">
                                    <div class="w-6 h-6 rounded-md border-2 mr-4 flex items-center justify-center transition-colors flex-shrink-0"
                                         :class="enablePSB ? 'border-emerald-500 bg-emerald-500' : 'border-slate-300 bg-white group-hover:border-emerald-400'">
                                         <svg x-show="enablePSB" class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                    </div>
                                    <span class="font-bold text-slate-800">Bayar Cicilan PSB</span>
                                </label>

                                <div x-show="enablePSB" x-transition.opacity.duration.200ms>
                                    <div class="relative mt-2">
                                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                            <span class="text-slate-500 font-bold sm:text-sm">Rp</span>
                                        </div>
                                        <input type="number" x-model.number="nominalPSB" :max="selectedSantri?.sisa_tagihan_psb" placeholder="Nominal Bayar" min="0"
                                               class="w-full pl-12 pr-4 py-3.5 border-2 border-emerald-200 bg-emerald-50/50 rounded-xl text-lg font-black text-slate-800 ring-0 focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-500/20 transition-all">
                                    </div>
                                    <p class="text-xs text-slate-500 mt-2 flex items-center gap-1 pb-1">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        Nominal dapat diubah jika pembayaran dicicil.
                                    </p>
                                </div>
                            </div>
                        </template>
                        <template x-if="selectedSantri?.sisa_tagihan_psb <= 0">
                            <div class="flex flex-col items-center justify-center py-8 text-slate-400">
                                <div class="w-16 h-16 bg-slate-50 border-2 border-slate-100 rounded-full flex items-center justify-center mb-3">
                                    <svg class="w-8 h-8 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                </div>
                                <span class="font-black text-slate-400 uppercase tracking-widest">LUNAS</span>
                                <p class="text-xs text-slate-400 mt-1">Tidak ada tunggakan PSB.</p>
                            </div>
                        </template>
                    </div>
                </div>
            </div>
        </div>

        {{-- Step 3: Metode & Keterangan --}}
        <div x-show="selectedSantri && totalBayar > 0" x-cloak class="space-y-6">
            <div class="flex items-center gap-3 mt-10 mb-2 px-2">
                <span class="w-8 h-8 bg-slate-100 text-slate-600 rounded-lg flex items-center justify-center font-bold text-sm">3</span>
                <h3 class="text-xl font-bold text-slate-800">Detail Pembayaran</h3>
            </div>

            <div class="bg-white rounded-2xl shadow-[0_2px_10px_-4px_rgba(0,0,0,0.1)] border border-slate-200 p-6 md:p-8">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <div>
                        <label class="text-xs font-bold text-slate-500 block mb-3 uppercase tracking-wider">Metode Pembayaran</label>
                        <div class="grid grid-cols-2 gap-4">
                            <label class="cursor-pointer">
                                <input type="radio" value="CASH" x-model="metodeBayar" class="sr-only top-0 left-0">
                                <div class="flex flex-col items-center justify-center p-5 border-2 rounded-xl transition-all"
                                     :class="metodeBayar === 'CASH' ? 'border-emerald-500 bg-emerald-50 shadow-md' : 'border-slate-200 hover:border-slate-300 hover:bg-slate-50'">
                                    <div class="w-12 h-12 rounded-full flex items-center justify-center mb-3"
                                         :class="metodeBayar === 'CASH' ? 'bg-emerald-100 text-emerald-600' : 'bg-slate-100 text-slate-500'">
                                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                                    </div>
                                    <span class="text-sm font-black" :class="metodeBayar === 'CASH' ? 'text-emerald-700' : 'text-slate-600'">Tunai (Cash)</span>
                                </div>
                            </label>
                            <label class="cursor-pointer">
                                <input type="radio" value="TRANSFER" x-model="metodeBayar" class="sr-only top-0 left-0">
                                <div class="flex flex-col items-center justify-center p-5 border-2 rounded-xl transition-all"
                                     :class="metodeBayar === 'TRANSFER' ? 'border-emerald-500 bg-emerald-50 shadow-md' : 'border-slate-200 hover:border-slate-300 hover:bg-slate-50'">
                                    <div class="w-12 h-12 rounded-full flex items-center justify-center mb-3"
                                         :class="metodeBayar === 'TRANSFER' ? 'bg-emerald-100 text-emerald-600' : 'bg-slate-100 text-slate-500'">
                                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                                    </div>
                                    <span class="text-sm font-black" :class="metodeBayar === 'TRANSFER' ? 'text-emerald-700' : 'text-slate-600'">Transfer Bank</span>
                                </div>
                            </label>
                        </div>
                    </div>

                    <div class="space-y-6">
                        <div>
                            <label class="text-xs font-bold text-slate-500 block mb-3 uppercase tracking-wider">Tanggal Transaksi</label>
                            <input type="date" x-model="tanggalBayar" class="w-full px-4 py-3.5 bg-slate-50 border border-slate-200 rounded-xl text-slate-800 font-bold focus:bg-white focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all">
                        </div>
                        <div>
                            <label class="text-xs font-bold text-slate-500 block mb-3 uppercase tracking-wider">Keterangan Tambahan (Opsional)</label>
                            <textarea x-model="keterangan" placeholder="Contoh: Titipan Rp 50.000, bayar DP..." rows="2" class="w-full px-4 py-3.5 bg-slate-50 border border-slate-200 rounded-xl text-sm font-medium focus:bg-white focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all placeholder-slate-400"></textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Fixed Bottom Bar for Submit --}}
        <div x-show="selectedSantri && totalBayar > 0" x-transition.opacity.duration.300ms
             class="fixed bottom-0 left-0 lg:left-72 right-0 bg-white border-t border-slate-200 shadow-[0_-10px_30px_-15px_rgba(0,0,0,0.15)] z-40 px-4 py-4 sm:px-6">
            <div class="max-w-5xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-4">
                <div class="flex items-center justify-between sm:justify-start w-full sm:w-auto">
                    <div class="flex flex-col">
                        <span class="text-slate-500 text-xs font-bold uppercase tracking-widest mb-1">Total Yang Harus Dibayar</span>
                        <div class="flex items-end gap-3 tracking-tight">
                            <span class="text-2xl sm:text-4xl font-black text-emerald-600" x-text="'Rp ' + formatRupiah(totalBayar)"></span>
                            <span class="text-sm font-bold text-slate-400 bg-slate-100 px-3 py-1 rounded-md mb-1.5" x-text="totalItems + ' item'"></span>
                        </div>
                    </div>
                </div>

                <button @click="submitPayment()" :disabled="loading"
                        class="w-full sm:w-auto px-10 h-14 flex items-center justify-center gap-3 bg-emerald-600 text-white font-bold text-lg rounded-xl hover:bg-emerald-700 hover:-translate-y-0.5 transition-all shadow-[0_4px_14px_0_rgba(16,185,129,0.39)] hover:shadow-[0_6px_20px_rgba(16,185,129,0.23)] disabled:opacity-50 disabled:hover:translate-y-0 disabled:shadow-none focus:ring-4 focus:ring-emerald-500/50">
                    <svg x-show="!loading" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span x-show="!loading">Konfirmasi Transaksi</span>

                    <svg x-show="loading" class="animate-spin -ml-1 mr-3 h-6 w-6 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                    <span x-show="loading">Memproses...</span>
                </button>
            </div>
        </div>

    </div>

    @push('scripts')
        <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('paymentForm', () => {
                const syahriahCats = @json($syahriahCategories);
                const ujianTypes = @json($paymentTypes->where('kategori', 'UJIAN')->values());
                // DU and PSB types are now matched per-santri from the API (selectedSantri.matched_du_type_id, etc.)
                const duTypeFallback = @json($paymentTypes->firstWhere('kategori', 'DAFTAR_ULANG'));
                const psbTypeFallback = @json($paymentTypes->firstWhere('kategori', 'PSB'));
                const syahriahType = @json($paymentTypes->firstWhere('kategori', 'SYAHRIAH'));

                // Use generic ujian type since user wants it like syahriah (2 times a year)
                const baseUjianType = ujianTypes[0] || { nominal_default: 150000 };

                return {
                    searchQuery: '',
                    searchResults: [],
                    selectedSantri: null,
                    loading: false,

                    // Syahriah & Ujian
                    bulanHijriyah: ['Muharram','Safar','Rabiul Awal','Rabiul Akhir','Jumadil Awal','Jumadil Akhir','Rajab','Syaban','Ramadhan','Syawal','Dzulqaidah','Dzulhijjah'],
                    checkedSyahriah: [],
                    checkedUjian: [],
                    nominalUjian: { 'Ganjil': 0, 'Genap': 0 },
                    tahunHijriyah: new Date().getFullYear().toString(),

                    // Daftar Ulang / PSB
                    enableDU: false,
                    nominalDU: 0,
                    enablePSB: false,
                    nominalPSB: 0,

                    // Payment Info
                    metodeBayar: 'CASH',
                    tanggalBayar: new Date().toISOString().split('T')[0],
                    keterangan: '',

                    get syahriahNominal() {
                        if (!this.selectedSantri) return 0;
                        const cat = syahriahCats.find(c => c.nama === this.selectedSantri.kategori_piutang);
                        return cat ? parseFloat(cat.nominal) : 0;
                    },

                    get ujianNominal() {
                        return parseFloat(baseUjianType.nominal_default);
                    },

                    get totalBayar() {
                        let total = 0;
                        total += this.checkedSyahriah.length * this.syahriahNominal;
                        this.checkedUjian.forEach(sem => {
                            total += this.getUjianSisa(sem);
                        });
                        if (this.enableDU && this.nominalDU > 0) total += this.nominalDU;
                        if (this.enablePSB && this.nominalPSB > 0) total += this.nominalPSB;
                        return total;
                    },

                    get totalItems() {
                        let count = this.checkedSyahriah.length + this.checkedUjian.length;
                        if (this.enableDU && this.nominalDU > 0) count++;
                        if (this.enablePSB && this.nominalPSB > 0) count++;
                        return count;
                    },

                    // --- Validators for checkability ---
                    isPaid(bulan) {
                        if (!this.selectedSantri || !this.selectedSantri.paid_syahriah) return false;
                        return this.selectedSantri.paid_syahriah.includes(`${bulan}-${this.tahunHijriyah}`);
                    },

                    isBeforeEntry(bulan) {
                        if (!this.selectedSantri || !this.selectedSantri.tahun_hijri_masuk) return false;
                        const entryY = parseInt(this.selectedSantri.tahun_hijri_masuk);
                        const curY = parseInt(this.tahunHijriyah);
                        if (isNaN(entryY) || isNaN(curY)) return false;
                        if (curY < entryY) return true;
                        if (curY > entryY) return false;
                        const eIdx = this.bulanHijriyah.indexOf(this.selectedSantri.bulan_hijri_masuk);
                        const cIdx = this.bulanHijriyah.indexOf(bulan);
                        return cIdx < eIdx;
                    },

                    isDisabled(bulan) {
                        return this.isPaid(bulan) || this.isBeforeEntry(bulan);
                    },

                    // Ujian specific logic 
                    isUjianPaid(sem) {
                        if (!this.selectedSantri) return false;
                        const sisa = sem === 'Ganjil' ? this.selectedSantri.sisa_tagihan_ujian_ganjil : this.selectedSantri.sisa_tagihan_ujian_genap;
                        return sisa <= 0;
                    },

                    getUjianSisa(sem) {
                        if (!this.selectedSantri) return 0;
                        return sem === 'Ganjil' ? this.selectedSantri.sisa_tagihan_ujian_ganjil : this.selectedSantri.sisa_tagihan_ujian_genap;
                    },

                    formatRupiah(n) {
                        return new Intl.NumberFormat('id-ID').format(n || 0);
                    },

                    async searchSantri() {
                        if (this.searchQuery.length < 2) { this.searchResults = []; return; }
                        const res = await fetch(`/api/santri/search?q=${encodeURIComponent(this.searchQuery)}`);
                        this.searchResults = await res.json();
                    },

                    selectSantri(s) {
                        this.selectedSantri = s;
                        this.searchResults = [];
                        this.searchQuery = s.nama;

                        this.tahunHijriyah = s.tahun_hijri_masuk || new Date().getFullYear().toString();
                        this.checkedSyahriah = [];
                        this.checkedUjian = [];
                        this.nominalUjian = {
                            'Ganjil': s.sisa_tagihan_ujian_ganjil || 0,
                            'Genap': s.sisa_tagihan_ujian_genap || 0
                        };

                        this.enableDU = false;
                        this.nominalDU = s.sisa_tagihan_du > 0 ? s.sisa_tagihan_du : 0;

                        this.enablePSB = false;
                        this.nominalPSB = s.sisa_tagihan_psb > 0 ? s.sisa_tagihan_psb : 0;
                    },

                    resetSantri() {
                        this.selectedSantri = null;
                        this.searchQuery = '';
                        this.checkedSyahriah = [];
                        this.checkedUjian = [];
                        this.enableDU = false;
                        this.enablePSB = false;
                    },

                    buildItems() {
                        const items = [];
                        // Syahriah
                        this.checkedSyahriah.forEach(bulan => {
                            items.push({
                                payment_type_id: syahriahType.id,
                                nama_item: 'Syahriah ' + bulan + ' ' + this.tahunHijriyah,
                                nominal: this.syahriahNominal,
                                bulan_hijriyah: bulan,
                                tahun_hijriyah: String(this.tahunHijriyah),
                            });
                        });

                        // Ujian
                        this.checkedUjian.forEach(sem => {
                            const nominal = this.getUjianSisa(sem);
                            if (nominal > 0) {
                                items.push({
                                    payment_type_id: this.selectedSantri?.matched_ujian_type_id || baseUjianType.id,
                                    nama_item: `Ujian Semester ${sem} - ${this.tahunAjaran?.tahun || ''}`,
                                    nominal: nominal,
                                    bulan_hijriyah: sem, // Store 'Ganjil' / 'Genap' here for reference checking
                                    tahun_hijriyah: null, // Tied to academic year instead of hijri year now
                                });
                            }
                        });

                        // DU - use the per-santri matched type ID
                        if (this.enableDU && this.nominalDU > 0) {
                            items.push({
                                payment_type_id: this.selectedSantri?.matched_du_type_id || duTypeFallback.id,
                                nama_item: this.selectedSantri?.matched_du_type_nama || 'Daftar Ulang',
                                nominal: this.nominalDU,
                                bulan_hijriyah: null,
                                tahun_hijriyah: null,
                            });
                        }

                        // PSB - use the per-santri matched type ID
                        if (this.enablePSB && this.nominalPSB > 0) {
                            items.push({
                                payment_type_id: this.selectedSantri?.matched_psb_type_id || psbTypeFallback.id,
                                nama_item: this.selectedSantri?.matched_psb_type_nama || 'PSB',
                                nominal: this.nominalPSB,
                                bulan_hijriyah: null,
                                tahun_hijriyah: null,
                            });
                        }
                        return items;
                    },

                    async submitPayment() {
                        if (this.loading) return;
                        const items = this.buildItems();
                        if (items.length === 0) { alert('Pilih minimal 1 tagihan.'); return; }

                        this.loading = true;
                        try {
                            const res = await fetch('{{ route("pembayaran.store") }}', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                                    'X-Requested-With': 'XMLHttpRequest',
                                    'Accept': 'application/json',
                                },
                                body: JSON.stringify({
                                    santri_id: this.selectedSantri.id,
                                    metode_bayar: this.metodeBayar,
                                    tanggal: this.tanggalBayar,
                                    keterangan: this.keterangan,
                                    items: items,
                                }),
                            });

                            if (!res.headers.get('content-type')?.includes('application/json')) {
                                throw new Error('Server error (' + res.status + '): respon bukan JSON.');
                            }

                            const data = await res.json();
                            if (data.success) {
                                window.location.href = data.redirect;
                            } else {
                                let msg = data.message || 'Gagal memproses pembayaran';
                                if (data.errors) msg = Object.values(data.errors).flat().join('\n');
                                alert('Error: ' + msg);
                            }
                        } catch (e) {
                            alert('Gagal: ' + e.message);
                        } finally {
                            this.loading = false;
                        }
                    }
                };
            });
        });
        </script>
    @endpush
@endsection
