@extends('layouts.app')
@section('title', 'Edit User – ' . $user->name)

@section('content')
<div class="max-w-lg mx-auto">
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6" x-data="{ role: '{{ $user->role }}' }">
        <h3 class="text-lg font-bold text-slate-800 mb-5">Edit User</h3>
        <form method="POST" action="{{ route('users.update', $user->id) }}" class="space-y-4">
            @csrf @method('PUT')
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                       class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                       class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-2">Role</label>
                <select name="role" x-model="role" required class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm">
                    <option value="admin" {{ $user->role==='admin'?'selected':'' }}>Admin</option>
                    <option value="bendahara" {{ $user->role==='bendahara'?'selected':'' }}>Bendahara</option>
                    <option value="kasir" {{ $user->role==='kasir'?'selected':'' }}>Kasir</option>
                    <option value="kepala_bidang" {{ $user->role==='kepala_bidang'?'selected':'' }}>Kepala Bidang</option>
                </select>
            </div>
            <div x-show="role === 'kepala_bidang'">
                <label class="block text-sm font-medium text-slate-700 mb-2">Bidang</label>
                <select name="bidang_id" class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm">
                    <option value="">-- Pilih Bidang --</option>
                    @foreach($bidangs as $b)
                    <option value="{{ $b->id }}" {{ $user->bidang_id===$b->id?'selected':'' }}>{{ $b->nama_bidang }}</option>
                    @endforeach
                </select>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Password Baru (kosongkan jika tidak diubah)</label>
                    <input type="password" name="password"
                           class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-2">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation"
                           class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300">
                </div>
            </div>
            <div class="flex space-x-3 pt-2">
                <button type="submit" class="flex-1 py-3 bg-indigo-600 text-white font-semibold rounded-xl hover:bg-indigo-700">Perbarui</button>
                <a href="{{ route('users.index') }}" class="py-3 px-5 border border-slate-200 text-slate-600 rounded-xl hover:bg-slate-50 text-sm">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
