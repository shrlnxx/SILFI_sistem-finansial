<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>SILFI – Finansial Pesantren</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'sans-serif'] },
                }
            }
        }
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <style>
        :root {
            --primary: #6366f1;
            --primary-dark: #4f46e5;
            --secondary: #8b5cf6;
        }
        /* Custom Scrollbar for Sidebar */
        .sidebar-scroll::-webkit-scrollbar {
            width: 4px;
        }
        .sidebar-scroll::-webkit-scrollbar-track {
            background: transparent;
        }
        .sidebar-scroll::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.08);
            border-radius: 10px;
        }
        .sidebar-scroll::-webkit-scrollbar-thumb:hover {
            background: rgba(255, 255, 255, 0.15);
        }
        
        .main-scroll::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        .main-scroll::-webkit-scrollbar-track {
            background: transparent;
        }
        .main-scroll::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 10px;
        }
        .main-scroll::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="font-sans antialiased bg-[#f4f7fb] text-slate-800">

<div class="flex h-screen overflow-hidden" x-data="{ sidebarOpen: false }">

    {{-- ── OVERLAY MOBILE ── --}}
    <div x-show="sidebarOpen" @click="sidebarOpen=false"
         class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-30 lg:hidden" x-transition.opacity></div>

    {{-- ── SIDEBAR ── --}}
    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
           class="fixed top-0 left-0 z-40 h-screen w-72 bg-[#0b1120] text-slate-400
                  transform transition-transform duration-300 ease-in-out
                  flex flex-col lg:translate-x-0 lg:static lg:flex-shrink-0 border-r border-slate-800/50 shadow-2xl lg:shadow-none">

        {{-- Logo --}}
        <div class="h-20 flex items-center px-6 border-b border-slate-800/60 sticky top-0 bg-[#0b1120] z-10 flex-shrink-0">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-white rounded-xl flex items-center justify-center shadow-lg overflow-hidden">
                    <img src="{{ asset('img/logo.png') }}" alt="Logo" class="w-8 h-8 object-contain">
                </div>
                <div>
                    <h1 class="text-white font-black text-xl tracking-tight leading-none mb-1">SILFI</h1>
                    <p class="text-indigo-400 font-extrabold text-[10px] uppercase tracking-widest leading-none">Finansial Pesantren</p>
                </div>
            </div>
            <button @click="sidebarOpen=false" class="ml-auto lg:hidden p-2 text-slate-500 hover:text-white bg-slate-800/50 rounded-lg">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        {{-- Nav --}}
        <nav class="flex-1 overflow-y-auto sidebar-scroll px-4 py-6 space-y-8 select-none">

            @php
                $role = auth()->user()->role;
            @endphp

            {{-- TRANSAKSI & UTAMA --}}
            <div class="space-y-1.5">
                <p class="px-4 text-[11px] font-bold text-slate-500 uppercase tracking-widest mb-3">Menu Utama</p>
                
                <a href="{{ route('dashboard') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold transition-all group
                          {{ request()->routeIs('dashboard*') ? 'bg-indigo-500/10 text-indigo-400' : 'hover:bg-slate-800/50 hover:text-slate-200' }}">
                    <svg class="w-5 h-5 flex-shrink-0 {{ request()->routeIs('dashboard*') ? 'text-indigo-400' : 'text-slate-500 group-hover:text-slate-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                    Dashboard
                </a>

                @if(in_array($role, ['admin','bendahara','kasir']))
                <a href="{{ route('pembayaran.index') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold transition-all group
                          {{ request()->routeIs('pembayaran*') ? 'bg-emerald-500/10 text-emerald-400' : 'hover:bg-slate-800/50 hover:text-slate-200' }}">
                    <svg class="w-5 h-5 flex-shrink-0 {{ request()->routeIs('pembayaran*') ? 'text-emerald-400' : 'text-slate-500 group-hover:text-emerald-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Penerimaan Tagihan
                </a>
                <a href="{{ route('penjualan.index') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold transition-all group
                          {{ request()->routeIs('penjualan*') ? 'bg-indigo-500/10 text-indigo-400' : 'hover:bg-slate-800/50 hover:text-slate-200' }}">
                    <svg class="w-5 h-5 flex-shrink-0 {{ request()->routeIs('penjualan*') ? 'text-indigo-400' : 'text-slate-500 group-hover:text-slate-300' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                    </svg>
                    Penjualan Barang
                </a>
                @endif
                
                @if(in_array($role, ['admin','bendahara']))
                <a href="{{ route('pemasukan.index') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold transition-all group
                          {{ request()->routeIs('pemasukan*') ? 'bg-emerald-500/10 text-emerald-400' : 'hover:bg-slate-800/50 hover:text-slate-200' }}">
                    <svg class="w-5 h-5 flex-shrink-0 {{ request()->routeIs('pemasukan*') ? 'text-emerald-400' : 'text-slate-500 group-hover:text-emerald-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 11l5-5m0 0l5 5m-5-5v12"/>
                    </svg>
                    Pemasukan Bebas
                </a>
                @endif

                @if(in_array($role, ['admin','bendahara','kepala_bidang']))
                <a href="{{ route('pengeluaran.index') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold transition-all group
                          {{ request()->routeIs('pengeluaran*') ? 'bg-red-500/10 text-red-400' : 'hover:bg-slate-800/50 hover:text-slate-200' }}">
                    <svg class="w-5 h-5 flex-shrink-0 {{ request()->routeIs('pengeluaran*') ? 'text-red-400' : 'text-slate-500 group-hover:text-red-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 13l-5 5m0 0l-5-5m5 5V6"/>
                    </svg>
                    Biaya & Pengeluaran
                </a>
                @endif
            </div>

            {{-- MANAJEMEN DANA --}}
            @if(in_array($role, ['admin','bendahara','kepala_bidang']))
            <div class="space-y-1.5">
                <p class="px-4 text-[11px] font-bold text-slate-500 uppercase tracking-widest mb-3">Manajemen Dana</p>
                
                @if(in_array($role, ['admin','bendahara']))
                <a href="{{ route('distribusi.index') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold transition-all group
                          {{ request()->routeIs('distribusi*') ? 'bg-indigo-500/10 text-indigo-400' : 'hover:bg-slate-800/50 hover:text-slate-200' }}">
                    <svg class="w-5 h-5 flex-shrink-0 {{ request()->routeIs('distribusi*') ? 'text-indigo-400' : 'text-slate-500 group-hover:text-slate-300' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
                    </svg>
                    Distribusi Saldo
                </a>
                @endif
                
                <a href="{{ route('keuangan_bidang.index') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold transition-all group
                          {{ request()->routeIs('keuangan_bidang*') ? 'bg-indigo-500/10 text-indigo-400' : 'hover:bg-slate-800/50 hover:text-slate-200' }}">
                    <svg class="w-5 h-5 flex-shrink-0 {{ request()->routeIs('keuangan_bidang*') ? 'text-indigo-400' : 'text-slate-500 group-hover:text-slate-300' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                    Keuangan Bidang
                </a>
            </div>
            @endif

            {{-- AKUNTANSI --}}
            @if(in_array($role, ['admin','bendahara']))
            <div class="space-y-1.5">
                <p class="px-4 text-[11px] font-bold text-slate-500 uppercase tracking-widest mb-3">Laporan & Audit</p>
                
                <a href="{{ route('jurnal.index') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold transition-all group
                          {{ request()->routeIs('jurnal*') ? 'bg-amber-500/10 text-amber-500' : 'hover:bg-slate-800/50 hover:text-slate-200' }}">
                    <svg class="w-5 h-5 flex-shrink-0 {{ request()->routeIs('jurnal*') ? 'text-amber-500' : 'text-slate-500 group-hover:text-amber-500' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    Buku Jurnal Umum
                </a>
                <a href="{{ route('laporan.pembayaran') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-semibold transition-all group
                          {{ request()->routeIs('laporan*') ? 'bg-cyan-500/10 text-cyan-400' : 'hover:bg-slate-800/50 hover:text-slate-200' }}">
                    <svg class="w-5 h-5 flex-shrink-0 {{ request()->routeIs('laporan*') ? 'text-cyan-400' : 'text-slate-500 group-hover:text-cyan-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    Laporan Ringkasan
                </a>
            </div>
            @endif

            {{-- MASTER DATA --}}
            @if(in_array($role, ['admin','bendahara']))
            <div class="space-y-1.5" x-data="{ masterOpen: {{ request()->routeIs(['santri*','produk*','coa*','bidang*','rule_distribusi*','users*','tahun_ajaran*']) ? 'true' : 'false' }} }">
                <button @click="masterOpen = !masterOpen" class="w-full flex items-center justify-between px-4 mt-6 mb-3 group outline-none">
                    <span class="text-[11px] font-bold text-slate-500 uppercase tracking-widest group-hover:text-slate-300 transition-colors">Pengaturan / Data Induk</span>
                    <svg class="w-4 h-4 text-slate-500 transition-transform duration-300" :class="masterOpen ? 'rotate-180 text-indigo-400' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>
                
                <div x-show="masterOpen" x-transition.opacity style="display: none;">
                    <div class="space-y-1.5 pl-2 border-l-2 border-slate-800/50 ml-6 mt-2">
                        <a href="{{ route('santri.index') }}"
                           class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-semibold transition-all group
                                  {{ request()->routeIs('santri*') ? 'bg-indigo-500/10 text-indigo-400' : 'hover:bg-slate-800/50 hover:text-slate-300' }}">
                            <div class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('santri*') ? 'bg-indigo-400 shadow-[0_0_8px_rgba(129,140,248,0.8)]' : 'bg-slate-600 group-hover:bg-slate-400' }}"></div>
                            Data Santri
                        </a>
                        <a href="{{ route('produk.index') }}"
                           class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-semibold transition-all group
                                  {{ request()->routeIs('produk*') ? 'bg-indigo-500/10 text-indigo-400' : 'hover:bg-slate-800/50 hover:text-slate-300' }}">
                            <div class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('produk*') ? 'bg-indigo-400 shadow-[0_0_8px_rgba(129,140,248,0.8)]' : 'bg-slate-600 group-hover:bg-slate-400' }}"></div>
                            Katalog Produk
                        </a>
                        
                        @if($role === 'admin')
                        <a href="{{ route('coa.index') }}"
                           class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-semibold transition-all group
                                  {{ request()->routeIs('coa*') ? 'bg-indigo-500/10 text-indigo-400' : 'hover:bg-slate-800/50 hover:text-slate-300' }}">
                            <div class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('coa*') ? 'bg-indigo-400 shadow-[0_0_8px_rgba(129,140,248,0.8)]' : 'bg-slate-600 group-hover:bg-slate-400' }}"></div>
                            Master Akun (COA)
                        </a>
                        <a href="{{ route('bidang.index') }}"
                           class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-semibold transition-all group
                                  {{ request()->routeIs('bidang*') ? 'bg-indigo-500/10 text-indigo-400' : 'hover:bg-slate-800/50 hover:text-slate-300' }}">
                            <div class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('bidang*') ? 'bg-indigo-400 shadow-[0_0_8px_rgba(129,140,248,0.8)]' : 'bg-slate-600 group-hover:bg-slate-400' }}"></div>
                            Master Bidang
                        </a>
                        <a href="{{ route('rule_distribusi.index') }}"
                           class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-semibold transition-all group
                                  {{ request()->routeIs('rule_distribusi*') ? 'bg-indigo-500/10 text-indigo-400' : 'hover:bg-slate-800/50 hover:text-slate-300' }}">
                            <div class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('rule_distribusi*') ? 'bg-indigo-400 shadow-[0_0_8px_rgba(129,140,248,0.8)]' : 'bg-slate-600 group-hover:bg-slate-400' }}"></div>
                            Rule Distribusi
                        </a>
                        <a href="{{ route('users.index') }}"
                           class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-semibold transition-all group
                                  {{ request()->routeIs('users*') ? 'bg-indigo-500/10 text-indigo-400' : 'hover:bg-slate-800/50 hover:text-slate-300' }}">
                            <div class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('users*') ? 'bg-indigo-400 shadow-[0_0_8px_rgba(129,140,248,0.8)]' : 'bg-slate-600 group-hover:bg-slate-400' }}"></div>
                            Hak Akses User
                        </a>
                        <a href="{{ route('tahun_ajaran.index') }}"
                           class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-semibold transition-all group
                                  {{ request()->routeIs('tahun_ajaran*') ? 'bg-indigo-500/10 text-indigo-400' : 'hover:bg-slate-800/50 hover:text-slate-300' }}">
                            <div class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('tahun_ajaran*') ? 'bg-indigo-400 shadow-[0_0_8px_rgba(129,140,248,0.8)]' : 'bg-slate-600 group-hover:bg-slate-400' }}"></div>
                            Tahun Ajaran
                        </a>
                        <a href="{{ route('pengaturan.prices.index') }}"
                           class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-semibold transition-all group
                                  {{ request()->routeIs('pengaturan.prices*') ? 'bg-indigo-500/10 text-indigo-400' : 'hover:bg-slate-800/50 hover:text-slate-300' }}">
                            <div class="w-1.5 h-1.5 rounded-full {{ request()->routeIs('pengaturan.prices*') ? 'bg-indigo-400 shadow-[0_0_8px_rgba(129,140,248,0.8)]' : 'bg-slate-600 group-hover:bg-slate-400' }}"></div>
                            Konfigurasi Harga
                        </a>
                        @endif
                    </div>
                </div>
            </div>
            @endif

            <div class="h-6"></div> {{-- spacer box --}}
        </nav>

        {{-- User info at bottom --}}
        <div class="border-t border-slate-800/60 p-5 bg-[#0b1120] relative z-10 flex-shrink-0">
            <div class="flex items-center gap-4">
                <div class="w-11 h-11 bg-gradient-to-tr from-indigo-600 to-indigo-400 rounded-2xl flex items-center justify-center flex-shrink-0 shadow-lg shadow-indigo-500/30">
                    <span class="text-white text-sm font-black">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</span>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-slate-200 text-sm font-bold truncate tracking-wide">{{ auth()->user()->name }}</p>
                    <p class="text-slate-500 text-xs font-bold uppercase tracking-wider truncate mt-0.5">{{ str_replace('_', ' ', auth()->user()->role) }}</p>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="p-2.5 text-slate-500 hover:text-red-400 hover:bg-red-400/10 rounded-xl transition-colors" title="Logout">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    {{-- ── MAIN CONTENT ── --}}
    <div class="flex-1 flex flex-col min-w-0 overflow-hidden bg-slate-50/50">

        {{-- Topbar --}}
        <header class="bg-white/80 backdrop-blur-xl border-b border-slate-200/60 h-20 flex items-center justify-between px-6 lg:px-8 flex-shrink-0 z-10 sticky top-0 shadow-sm">
            <div class="flex items-center gap-4">
                {{-- Mobile hamburger --}}
                <button @click="sidebarOpen = !sidebarOpen"
                        class="lg:hidden p-2.5 rounded-xl text-slate-500 hover:bg-slate-100 transition-colors border border-slate-200 bg-white shadow-sm">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
                <div>
                    <h2 class="text-slate-800 font-extrabold text-xl tracking-tight hidden sm:block">@yield('title', 'Dashboard')</h2>
                    <h2 class="text-slate-800 font-bold text-lg sm:hidden">@yield('title', 'Dash')</h2>
                    <p class="text-slate-500 font-medium text-[11px] uppercase tracking-widest hidden sm:block mt-0.5">@yield('subtitle', 'Lalu Lintas Finansial Pesantren')</p>
                </div>
            </div>
            <div class="flex items-center space-x-3">
                {{-- Tahun Ajaran Badge --}}
                @php $ta = \App\Models\TahunAjaran::where('is_active',true)->first(); @endphp
                @if($ta)
                <span class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl text-xs font-bold bg-indigo-50 text-indigo-700 border border-indigo-100 shadow-sm">
                    <svg class="w-4 h-4 hidden sm:block" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    {{ $ta->nama }}
                </span>
                @endif
            </div>
        </header>

        {{-- Flash Messages --}}
        <div class="px-6 lg:px-8 pt-6 w-full max-w-7xl mx-auto" id="flash-messages">
            @if(session('success'))
            <div class="flex items-center p-4 mb-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-2xl shadow-sm"
                 x-data x-init="setTimeout(() => $el.remove(), 5000)">
                <div class="w-8 h-8 rounded-full bg-emerald-100 flex items-center justify-center mr-3 flex-shrink-0">
                    <svg class="w-4 h-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
                <span class="text-sm font-bold">{{ session('success') }}</span>
            </div>
            @endif
            @if(session('rab_warning'))
            <div class="flex items-center p-4 mb-4 bg-amber-50 border border-amber-200 text-amber-800 rounded-2xl shadow-sm"
                 x-data x-init="setTimeout(() => $el.remove(), 8000)">
                <div class="w-8 h-8 rounded-full bg-amber-100 flex items-center justify-center mr-3 flex-shrink-0">
                    <svg class="w-4 h-4 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                </div>
                <span class="text-sm font-bold">{{ session('rab_warning') }}</span>
            </div>
            @endif
            @if($errors->any())
            <div class="flex items-start p-4 mb-4 bg-red-50 border border-red-200 text-red-800 rounded-2xl shadow-sm">
                <div class="w-8 h-8 rounded-full bg-red-100 flex items-center justify-center mr-3 flex-shrink-0 mt-0.5">
                    <svg class="w-4 h-4 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div class="text-sm font-medium pt-1">
                    @foreach($errors->all() as $error)
                    <p class="mb-1 last:mb-0">{{ $error }}</p>
                    @endforeach
                </div>
            </div>
            @endif
        </div>

        {{-- Page Content --}}
        <main class="flex-1 overflow-x-hidden overflow-y-auto main-scroll p-6 lg:p-8 w-full max-w-7xl mx-auto">
            @yield('content')
        </main>

    </div>
</div>

@stack('scripts')
</body>
</html>
