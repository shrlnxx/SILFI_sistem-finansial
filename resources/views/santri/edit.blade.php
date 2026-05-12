@extends('layouts.app')
@section('title', 'Edit Santri – ' . $santri->nama)
@section('subtitle', 'Perbarui data santri')

@section('content')
<div class="max-w-lg mx-auto">
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6">
        <h3 class="text-lg font-bold text-slate-800 mb-1">Edit Santri</h3>
        <p class="text-sm text-slate-500 mb-5">{{ $santri->nama }} ({{ $santri->nis }})</p>

        @if($errors->any())
        <div class="mb-4 p-4 bg-red-50 border border-red-200 rounded-xl text-red-700 text-sm space-y-1">
            @foreach($errors->all() as $e)
            <p>• {{ $e }}</p>
            @endforeach
        </div>
        @endif

        <form method="POST" action="{{ route('santri.update', $santri->id) }}" class="space-y-4">
            @csrf @method('PUT')

            {{-- NIS --}}
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">NIS</label>
                <input type="text" name="nis" value="{{ old('nis', $santri->nis) }}" required
                       class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300">
            </div>

            {{-- Nama Lengkap --}}
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">Nama Lengkap</label>
                <input type="text" name="nama" value="{{ old('nama', $santri->nama) }}" required
                       class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300">
            </div>

            {{-- Tipe Santri & Kategori Syahriah --}}
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Tipe Santri</label>
                    <select name="tipe_santri" required class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300">
                        <option value="">-- Pilih --</option>
                        <option value="Mukim" {{ old('tipe_santri', $santri->tipe_santri) == 'Mukim' ? 'selected' : '' }}>Mukim</option>
                        <option value="Non Mukim" {{ old('tipe_santri', $santri->tipe_santri) == 'Non Mukim' ? 'selected' : '' }}>Non Mukim</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-indigo-600 mb-2">Kategori Syahriah</label>
                    <select name="kategori_piutang" required class="w-full px-4 py-3 border border-indigo-300 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400 bg-indigo-50/50">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($syahriahCategories as $cat)
                        <option value="{{ $cat->nama }}" {{ old('kategori_piutang', $santri->kategori_piutang) == $cat->nama ? 'selected' : '' }}>
                            {{ $cat->nama }} (Rp {{ number_format($cat->nominal, 0, ',', '.') }})
                        </option>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- Tahun Ajaran Masuk & Tanggal Masuk --}}
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Tahun Ajaran Masuk</label>
                    <select name="angkatan" required class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300">
                        <option value="">-- Pilih --</option>
                        @foreach($tahunAjarans as $ta)
                        <option value="{{ $ta->nama }}" {{ old('angkatan', $santri->angkatan) == $ta->nama ? 'selected' : '' }}>
                            {{ $ta->nama }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Tanggal Masuk (Masehi)</label>
                    <input type="date" name="tanggal_masuk" value="{{ old('tanggal_masuk', $santri->tanggal_masuk) }}" required
                           class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300">
                </div>
            </div>

            {{-- Bulan Hijri Masuk & Tahun Hijri Masuk --}}
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Bulan Hijri Masuk</label>
                    <select name="bulan_hijri_masuk" required class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300">
                        <option value="">-- Pilih --</option>
                        @foreach(['Muharram','Safar','Rabiul Awal','Rabiul Akhir','Jumadil Awal','Jumadil Akhir','Rajab','Syaban','Ramadhan','Syawal','Dzulqaidah','Dzulhijjah'] as $bulan)
                        <option value="{{ $bulan }}" {{ old('bulan_hijri_masuk', $santri->bulan_hijri_masuk) == $bulan ? 'selected' : '' }}>{{ $bulan }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Tahun Hijri Masuk</label>
                    <input type="text" name="tahun_hijri_masuk" value="{{ old('tahun_hijri_masuk', $santri->tahun_hijri_masuk) }}" required placeholder="1445"
                           class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300">
                </div>
            </div>

            {{-- Kamar, Telepon, Status (additional fields for edit) --}}
            <div class="grid grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Kamar</label>
                    <input type="text" name="kamar" value="{{ old('kamar', $santri->kamar) }}" placeholder="A1"
                           class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">No. Telepon</label>
                    <input type="text" name="telepon" value="{{ old('telepon', $santri->telepon) }}" placeholder="08xx"
                           class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Status</label>
                    <select name="status" required class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300">
                        <option value="aktif" {{ old('status', $santri->status) === 'aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="alumni" {{ old('status', $santri->status) === 'alumni' ? 'selected' : '' }}>Alumni</option>
                        <option value="keluar" {{ old('status', $santri->status) === 'keluar' ? 'selected' : '' }}>Keluar</option>
                    </select>
                </div>
            </div>

            {{-- PSB Flag --}}
            <div class="p-4 bg-amber-50 border border-amber-200 rounded-xl">
                <label class="flex items-center space-x-3 cursor-pointer">
                    <input type="checkbox" name="is_psb_lunas" value="1" {{ old('is_psb_lunas', $santri->is_psb_lunas) ? 'checked' : '' }}
                           class="w-5 h-5 text-amber-600 border-slate-300 rounded focus:ring-amber-500">
                    <span class="text-sm font-medium text-amber-900">Santri Lama (Sudah Lunas PSB)</span>
                </label>
                <p class="text-xs text-amber-700 mt-2 ml-8">Ceklis jika santri ini sudah membayar PSB di tahun-tahun sebelumnya agar tidak muncul tagihan PSB lagi.</p>
            </div>

            {{-- Actions --}}
            <div class="flex space-x-3 pt-2">
                <a href="{{ route('santri.index') }}" class="py-3 px-6 border border-slate-200 text-slate-600 rounded-xl hover:bg-slate-50 text-sm font-medium transition-colors">Batal</a>
                <button type="submit" class="flex-1 py-3 bg-indigo-600 text-white font-semibold rounded-xl hover:bg-indigo-700 transition-colors">Perbarui</button>
            </div>
        </form>
    </div>
</div>
@endsection
