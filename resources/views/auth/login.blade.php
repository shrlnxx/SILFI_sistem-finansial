<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login – SILFI Finansial Pesantren</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body
    class="min-h-screen bg-[#0f172a] flex flex-col lg:flex-row overflow-hidden font-sans selection:bg-emerald-500 selection:text-white">

    {{-- Left Panel: Creative Branding (Desktop Only) --}}
    <div
        class="hidden lg:flex lg:w-7/12 relative items-center justify-center p-20 bg-gradient-to-br from-indigo-950 via-indigo-900 to-indigo-800">
        {{-- Abstract Decorative Elements --}}
        <div class="absolute inset-0 overflow-hidden pointer-events-none">
            <div class="absolute top-[-10%] left-[-10%] w-[60%] h-[60%] rounded-full bg-emerald-500/10 blur-[120px]">
            </div>
            <div class="absolute bottom-[-10%] right-[-10%] w-[50%] h-[50%] rounded-full bg-indigo-400/10 blur-[120px]">
            </div>
            {{-- Floating Blobs near junction to soften --}}
            <div class="absolute top-1/2 -right-20 w-64 h-64 bg-indigo-500/10 rounded-full blur-[100px] animate-pulse">
            </div>
            <div class="absolute bottom-1/4 -right-10 w-40 h-40 bg-emerald-400/5 rounded-full blur-[80px]"></div>

            {{-- Floating Grid Pattern --}}
            <div class="absolute inset-0 opacity-[0.03]"
                style="background-image: radial-gradient(#ffffff 1px, transparent 1px); background-size: 40px 40px;">
            </div>
        </div>

        <div class="relative z-10 w-full max-w-lg">
            <div class="mb-14 flex items-center gap-6 animate-fade-in-down">
                <div class="w-20 h-20 flex-shrink-0">
                    <img src="{{ asset('img/logo.png') }}" class="w-full h-full object-contain" alt="SILFI Logo">
                </div>
                <div class="h-16 w-px bg-white/20"></div>
                <div>
                    <h2 class="text-6xl font-black tracking-tighter text-white leading-none">SILFI<span
                            class="text-emerald-400">.</span></h2>
                    <p class="text-indigo-200 font-medium tracking-tight text-xs mt-2 leading-snug max-w-[280px]">
                        Pondok Pesantren Salafiyah<br>
                        Shirothul Fuqoha' Sepanjang Gondanglegi
                    </p>
                </div>
            </div>

            <div class="space-y-6">
                <h2 class="text-5xl font-bold leading-[1.1] text-white tracking-tight">
                    <span class="block text-indigo-200/40 font-light">Sistem Informasi Layanan</span>
                    <span>Finansial dan Infaq.</span>
                </h2>

                <p class="text-indigo-200/50 max-w-sm text-base leading-relaxed">
                    Satu platform untuk mengelola seluruh ekosistem finansial pesantren secara transparan dan akuntabel.
                </p>

                <div class="flex gap-12 pt-8">
                    <div class="space-y-1">
                        <p class="text-3xl font-black text-white">100%</p>
                        <p class="text-xs font-bold text-indigo-300 uppercase tracking-widest">Aman & Terenkripsi</p>
                    </div>
                    <div class="space-y-1">
                        <p class="text-3xl font-black text-white">Real-time</p>
                        <p class="text-xs font-bold text-indigo-300 uppercase tracking-widest">Laporan Keuangan</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div
        class="flex-1 flex items-center justify-center p-8 bg-white lg:rounded-l-[1rem] shadow-[-60px_0_100px_-30px_rgba(0,0,0,0.2)] border-l border-white/10 relative z-20">
        <div class="w-full max-w-sm">
            {{-- Branding for Mobile --}}
            <div class="lg:hidden text-center mb-12">
                <div
                    class="mx-auto w-16 h-16 bg-slate-50 rounded-2xl shadow-sm flex items-center justify-center mb-4 border border-slate-100 p-2">
                    <img src="{{ asset('img/logo.png') }}" alt="SILFI Logo" class="w-full h-full object-contain">
                </div>
                <h1 class="text-3xl font-black text-slate-900 tracking-tighter">SILFI</h1>
            </div>

            <div class="mb-10">
                <h2 class="text-3xl font-black text-slate-900 tracking-tight mb-2">Login.</h2>
                <p class="text-slate-400 font-medium text-sm">Masuk ke akun administrator Anda.</p>
            </div>

            {{-- Form --}}
            <form method="POST" action="{{ route('login.post') }}" class="space-y-5">
                @csrf

                <div class="space-y-1.5">
                    <label
                        class="block text-[10px] font-black text-slate-400 uppercase tracking-widest px-1">Email</label>
                    <div class="relative group">
                        <div
                            class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none text-slate-300 group-focus-within:text-indigo-500 transition-colors">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207" />
                            </svg>
                        </div>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                            placeholder="masukan email"
                            class="w-full pl-12 pr-5 py-4 bg-slate-50/50 border border-slate-100 rounded-2xl text-slate-800 placeholder-slate-300 font-bold focus:outline-none focus:ring-4 focus:ring-indigo-500/5 focus:border-indigo-400 transition-all text-sm shadow-sm">
                    </div>
                </div>

                <div class="space-y-1.5">
                    <label
                        class="block text-[10px] font-black text-slate-400 uppercase tracking-widest px-1">Password</label>
                    <div class="relative group" x-data="{ show: false }">
                        <div
                            class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none text-slate-300 group-focus-within:text-indigo-500 transition-colors">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                        </div>
                        <input id="password" :type="show ? 'text' : 'password'" name="password" required
                            placeholder="••••••••"
                            class="w-full pl-12 pr-12 py-4 bg-slate-50/50 border border-slate-100 rounded-2xl text-slate-800 placeholder-slate-300 font-bold focus:outline-none focus:ring-4 focus:ring-indigo-500/5 focus:border-indigo-400 transition-all text-sm shadow-sm">
                        <button type="button" @click="show = !show"
                            class="absolute inset-y-0 right-0 pr-5 flex items-center text-slate-300 hover:text-indigo-500 transition-colors">
                            <svg x-show="!show" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                            <svg x-show="show" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                                style="display: none;">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="flex items-center justify-between py-2">
                    <label class="flex items-center group cursor-pointer">
                        <div
                            class="relative flex items-center justify-center w-5 h-5 mr-3 border border-slate-200 rounded-md bg-white group-hover:border-indigo-400 transition-all">
                            <input type="checkbox" name="remember"
                                class="peer opacity-0 absolute w-full h-full cursor-pointer">
                            <svg class="w-3 h-3 text-indigo-600 opacity-0 peer-checked:opacity-100 transition-opacity pointer-events-none"
                                fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="4">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                        </div>
                        <span
                            class="text-xs font-bold text-slate-500 group-hover:text-slate-700 transition-colors">Ingat
                            login saya</span>
                    </label>
                </div>

                <button type="submit"
                    class="w-full py-4 px-8 bg-indigo-600 text-white text-xs font-black uppercase tracking-[0.2em]
                               rounded-2xl shadow-xl shadow-indigo-100 hover:bg-slate-900 hover:shadow-slate-200 transition-all duration-300
                               focus:outline-none focus:ring-4 focus:ring-indigo-500/20 flex items-center justify-center gap-3 group">
                    <span>Masuk</span>
                    <svg class="w-4 h-4 group-hover:translate-x-1.5 transition-transform" fill="none"
                        viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                    </svg>
                </button>
            </form>

            <div class="mt-12 text-center">
                <p class="text-[9px] font-black text-slate-300 uppercase tracking-[0.4em]">© {{ date('Y') }} SILFI
                    SYSTEM</p>
            </div>
        </div>
    </div>
</body>

</html>