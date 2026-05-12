@extends('layouts.app')
@section('title', 'Data Santri')

@section('content')
<div class="space-y-4">
    @if(in_array(auth()->user()->role, ['admin','bendahara']))
    <div class="flex flex-col sm:flex-row justify-end gap-3" x-data="{ importModal: false }">
        {{-- Import Excel Button --}}
        <button @click="importModal = true"
           class="w-full sm:w-auto inline-flex items-center justify-center px-4 py-2.5 bg-emerald-600 text-white text-xs font-black rounded-xl hover:bg-emerald-700 transition-all shadow-lg shadow-emerald-100 uppercase tracking-widest">
            <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
            </svg>
            Import Excel
        </button>

        <a href="{{ route('santri.create') }}"
           class="w-full sm:w-auto inline-flex items-center justify-center px-4 py-2.5 bg-indigo-600 text-white text-xs font-black rounded-xl hover:bg-indigo-700 transition-all shadow-lg shadow-indigo-100 uppercase tracking-widest">
            <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4"/>
            </svg>
            Tambah Santri
        </a>

        {{-- Modal Import --}}
        <div x-show="importModal" 
             class="fixed inset-0 z-[60] overflow-y-auto" 
             style="display: none;"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0">
            <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
                <div class="fixed inset-0 transition-opacity bg-slate-900/60 backdrop-blur-sm" @click="importModal = false"></div>
                
                <span class="hidden sm:inline-block sm:align-middle sm:h-screen">&#8203;</span>
                
                <div class="inline-block overflow-hidden text-left align-bottom transition-all transform bg-white rounded-3xl shadow-2xl sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                    <div class="px-6 pt-6 pb-4 bg-white">
                        <div class="flex items-center justify-between mb-6">
                            <h3 class="text-xl font-black text-slate-800 tracking-tight">Import Data Santri</h3>
                            <button @click="importModal = false" class="text-slate-400 hover:text-slate-600 transition-colors">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>

                        <div class="p-4 mb-6 bg-indigo-50 rounded-2xl border border-indigo-100">
                            <h4 class="text-xs font-black text-indigo-700 uppercase tracking-widest mb-2 flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                Petunjuk Import
                            </h4>
                            <ul class="text-xs text-indigo-900/70 space-y-1.5 font-medium">
                                <li>• Gunakan file format **.xlsx**, **.xls**, atau **.csv**</li>
                                <li>• Kolom harus sesuai urutan template</li>
                                <li>• Jika NIS sudah ada, data akan **di-update**</li>
                                <li>• Tipe Santri: **Mukim** atau **Non Mukim**</li>
                                <li>• Kolom Lunas PSB: isi **1** atau **Ya** jika lunas</li>
                            </ul>
                            <a href="{{ route('santri.import.template') }}" class="inline-flex items-center mt-3 text-xs font-bold text-indigo-600 hover:text-indigo-800 transition-colors">
                                <svg class="w-3 h-3 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M4 16v1a2 2 0 002 2h12a2 2 0 002-2v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                Download Template Excel
                            </a>
                        </div>

                        <form action="{{ route('santri.import') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                            @csrf
                            <div>
                                <label class="block text-xs font-black text-slate-400 uppercase tracking-widest mb-2">Pilih File (XLSX/CSV)</label>
                                <input type="file" name="file" required
                                       class="block w-full text-sm text-slate-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-black file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 transition-all border border-slate-200 rounded-2xl p-1">
                            </div>
                            <button type="submit" class="w-full py-4 bg-indigo-600 text-white font-black rounded-2xl hover:bg-indigo-700 transition-all shadow-lg shadow-indigo-200 text-sm uppercase tracking-widest">
                                Mulai Upload & Proses
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    {{-- Import Errors Reporting --}}
    @if(session('import_errors'))
    <div class="bg-red-50 border border-red-200 rounded-2xl p-4 mb-4">
        <h4 class="text-sm font-bold text-red-800 mb-2">Beberapa baris gagal di-import:</h4>
        <ul class="text-xs text-red-700 list-disc list-inside space-y-1">
            @foreach(session('import_errors') as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100 bg-slate-50/30">
            <form method="GET" class="flex flex-col lg:flex-row gap-3">
                <div class="flex-1 flex flex-col sm:flex-row gap-3">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama / NIS..."
                           class="flex-1 px-4 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all bg-white font-medium">
                    <div class="grid grid-cols-2 gap-3 sm:w-auto">
                        <select name="status" class="px-3 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all bg-white font-medium">
                            <option value="">Semua Status</option>
                            <option value="aktif" {{ request('status')=='aktif'?'selected':'' }}>Aktif</option>
                            <option value="alumni" {{ request('status')=='alumni'?'selected':'' }}>Alumni</option>
                            <option value="keluar" {{ request('status')=='keluar'?'selected':'' }}>Keluar</option>
                        </select>
                        <select name="angkatan" class="px-3 py-2.5 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 transition-all bg-white font-medium">
                            <option value="">Angkatan</option>
                            @foreach($angkatans as $a)
                            <option value="{{ $a }}" {{ request('angkatan')==$a?'selected':'' }}>{{ $a }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <button type="submit" class="w-full lg:w-auto px-6 py-2.5 bg-slate-900 text-white rounded-xl text-xs font-black uppercase tracking-widest hover:bg-indigo-600 transition-all shadow-md">Cari</button>
            </form>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-slate-50">
                        <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase text-left">NIS</th>
                        <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase text-left">Nama</th>
                        <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase text-left">Angkatan</th>
                        <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase text-left">Kamar</th>
                        <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase text-left">Status</th>
                        <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase text-left">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse($santris as $s)
                    <tr class="hover:bg-slate-50">
                        <td class="px-4 py-3 text-sm font-mono text-slate-600">{{ $s->nis }}</td>
                        <td class="px-4 py-3 text-sm font-medium text-slate-800">{{ $s->nama }}</td>
                        <td class="px-4 py-3 text-sm text-slate-500">{{ $s->angkatan }}</td>
                        <td class="px-4 py-3 text-sm text-slate-500">{{ $s->kamar ?? '-' }}</td>
                        <td class="px-4 py-3">
                            <span class="inline-flex px-2 py-1 text-xs font-medium rounded-full
                                {{ $s->status==='aktif' ? 'bg-emerald-50 text-emerald-700' : ($s->status==='alumni' ? 'bg-blue-50 text-blue-700' : 'bg-red-50 text-red-700') }}">
                                {{ ucfirst($s->status) }}
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex items-center space-x-2">
                                <a href="{{ route('santri.edit', $s->id) }}" class="p-1.5 bg-slate-100 text-slate-600 rounded-lg hover:bg-yellow-50 hover:text-yellow-600 inline-flex">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                    </svg>
                                </a>
                                <form method="POST" action="{{ route('santri.destroy', $s->id) }}" onsubmit="return confirm('Hapus santri ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="p-1.5 bg-slate-100 text-slate-600 rounded-lg hover:bg-red-50 hover:text-red-600 inline-flex">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="px-4 py-10 text-center text-slate-400 text-sm">Belum ada data santri</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-4 py-3 border-t border-slate-100">{{ $santris->links() }}</div>
    </div>
</div>
@endsection
