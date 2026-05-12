@extends('layouts.app')
@section('title', 'User Management')

@section('content')
<div class="space-y-4">
    <div class="flex justify-end">
        <a href="{{ route('users.create') }}"
           class="w-full sm:w-auto inline-flex items-center justify-center px-4 py-2.5 bg-indigo-600 text-white text-sm font-medium rounded-xl hover:bg-indigo-700 shadow-sm transition-all">
            <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            Tambah User
        </a>
    </div>
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100">
            <form method="GET" class="flex flex-col sm:flex-row gap-3">
                <div class="flex-1 flex gap-3">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama / email..."
                           class="flex-1 px-3 py-2 border border-slate-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300">
                    <select name="role" class="px-3 py-2 border border-slate-200 rounded-lg text-sm">
                        <option value="">Semua Role</option>
                        <option value="admin">Admin</option>
                        <option value="bendahara">Bendahara</option>
                        <option value="kasir">Kasir</option>
                        <option value="kepala_bidang">Kepala Bidang</option>
                    </select>
                </div>
                <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-lg text-sm font-bold shadow-sm hover:bg-indigo-700 transition-all">Cari</button>
            </form>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
            <thead>
                <tr class="bg-slate-50">
                    <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase text-left">Nama</th>
                    <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase text-left">Email</th>
                    <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase text-left">Role</th>
                    <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase text-left">Bidang</th>
                    <th class="px-4 py-3 text-xs font-semibold text-slate-500 uppercase text-left">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @forelse($users as $u)
                <tr class="hover:bg-slate-50">
                    <td class="px-4 py-3">
                        <div class="flex items-center space-x-3">
                            <div class="w-8 h-8 bg-indigo-100 rounded-full flex items-center justify-center">
                                <span class="text-indigo-700 text-xs font-bold">{{ strtoupper(substr($u->name,0,2)) }}</span>
                            </div>
                            <span class="text-sm font-medium text-slate-800">{{ $u->name }}</span>
                        </div>
                    </td>
                    <td class="px-4 py-3 text-sm text-slate-500">{{ $u->email }}</td>
                    <td class="px-4 py-3">
                        <span class="inline-flex px-2 py-1 text-xs font-medium rounded-full
                            @if($u->role==='admin') bg-red-50 text-red-700
                            @elseif($u->role==='bendahara') bg-orange-50 text-orange-700
                            @elseif($u->role==='kasir') bg-blue-50 text-blue-700
                            @else bg-violet-50 text-violet-700 @endif">
                            {{ str_replace('_',' ',ucfirst($u->role)) }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-sm text-slate-500">{{ $u->bidang?->nama_bidang ?? '-' }}</td>
                    <td class="px-4 py-3">
                        <div class="flex items-center space-x-2">
                            <a href="{{ route('users.edit', $u->id) }}" class="p-1.5 bg-slate-100 text-slate-600 rounded-lg hover:bg-yellow-50 hover:text-yellow-600 inline-flex">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                </svg>
                            </a>
                            @if($u->id !== auth()->id())
                            <form method="POST" action="{{ route('users.destroy', $u->id) }}" onsubmit="return confirm('Hapus user ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="p-1.5 bg-slate-100 text-slate-600 rounded-lg hover:bg-red-50 hover:text-red-600 inline-flex">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="px-4 py-10 text-center text-slate-400 text-sm">Belum ada user</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-4 py-3 border-t border-slate-100">{{ $users->links() }}</div>
    </div>
</div>
@endsection
