{{-- resources/views/layouts/partials/sidebar.blade.php --}}
<div id="sidebar" class="w-64 h-screen bg-[#0B0E14] flex-shrink-0 flex flex-col relative overflow-hidden">

    {{-- Decorative background elements --}}
    <div class="absolute inset-0 pointer-events-none">
        <div class="absolute top-0 left-0 right-0 h-40 bg-gradient-to-b from-red-900/8 via-transparent to-transparent">
        </div>
        <div
            class="absolute bottom-0 left-0 right-0 h-32 bg-gradient-to-t from-red-950/5 via-transparent to-transparent">
        </div>
        <div class="absolute top-20 -left-20 w-40 h-40 bg-red-500/[0.03] rounded-full blur-3xl"></div>
    </div>

    {{-- ── Logo Section ── --}}
    <div class="logo-section relative z-10 px-5 pt-5 pb-4 mb-1 transition-all duration-300 flex items-center justify-center">
        <div class="logo-wrapper w-full flex items-center gap-3 transition-all duration-300">
            <div
                class="w-10 h-10 rounded-xl bg-white/[0.08] border border-white/[0.08] p-1.5 flex items-center justify-center flex-shrink-0 shadow-lg backdrop-blur-sm">
                <img src="{{ asset('image/logodtps2.png') }}" alt="Dwitama Logo" class="w-full h-full object-contain">
            </div>
            <div class="sb-title overflow-hidden">
                <h1 class="text-[13px] text-white font-bold tracking-wide leading-none">
                    Dwitama CRM
                </h1>
                <p class="text-[9px] tracking-[0.15em] uppercase text-red-400/60 font-semibold leading-none mt-1">
                    Enterprise System
                </p>
            </div>
        </div>
    </div>

    {{-- Separator --}}
    <div class="mx-4 h-px bg-gradient-to-r from-transparent via-white/[0.08] to-transparent"></div>

    {{-- ── Navigation ── --}}
    <nav class="relative z-10 flex-1 overflow-y-auto overflow-x-hidden px-0 mt-3">

        {{-- Menu Utama --}}
        <p class="sec-lbl text-[9px] tracking-[0.14em] uppercase text-white/20 font-bold px-5 mb-1.5 mt-1">
            Menu Utama
        </p>

        <a href="{{ route('home') }}"
            class="nav-item flex items-center gap-3 px-4 py-2.5 mx-2.5 rounded-xl text-[13px] font-normal
                   transition-all duration-200 text-decoration-none group
                   {{ request()->routeIs('home') ? 'bg-gradient-to-r from-red-600/20 to-red-600/5 text-white font-medium border border-red-500/15 shadow-sm shadow-red-500/5' : 'text-white/40 hover:bg-white/[0.04] hover:text-white/80 border border-transparent' }}">
            <svg class="nav-icon w-[18px] h-[18px] flex-shrink-0 {{ request()->routeIs('home') ? 'text-red-400' : 'text-white/30 group-hover:text-white/60' }} transition-colors"
                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                    d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
            </svg>
            <span class="nav-label">Home</span>
        </a>



        @if(Auth::user() && Auth::user()->role === 'admin')
            <a href="{{ route('users.index') }}"
                class="nav-item flex items-center gap-3 px-4 py-2.5 mx-2.5 rounded-xl text-[13px] font-normal
                                       transition-all duration-200 group
                                       {{ request()->routeIs('users.*') ? 'bg-gradient-to-r from-red-600/20 to-red-600/5 text-white font-medium border border-red-500/15 shadow-sm shadow-red-500/5' : 'text-white/40 hover:bg-white/[0.04] hover:text-white/80 border border-transparent' }}">
                <svg class="nav-icon w-[18px] h-[18px] flex-shrink-0 {{ request()->routeIs('users.*') ? 'text-red-400' : 'text-white/30 group-hover:text-white/60' }} transition-colors"
                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                        d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                </svg>
                <span class="nav-label">Manajemen User</span>
            </a>
        @endif

        {{-- Master Data --}}
        <p class="sec-lbl text-[9px] tracking-[0.14em] uppercase text-white/20 font-bold px-5 mt-5 mb-1.5">
            Master Data
        </p>

        <a href="{{ route('customer.index') }}"
            class="nav-item flex items-center gap-3 px-4 py-2.5 mx-2.5 rounded-xl text-[13px] font-normal
                   transition-all duration-200 group
                   {{ request()->routeIs('customer.*') ? 'bg-gradient-to-r from-red-600/20 to-red-600/5 text-white font-medium border border-red-500/15 shadow-sm shadow-red-500/5' : 'text-white/40 hover:bg-white/[0.04] hover:text-white/80 border border-transparent' }}">
            <svg class="nav-icon w-[18px] h-[18px] flex-shrink-0 {{ request()->routeIs('customer.*') ? 'text-red-400' : 'text-white/30 group-hover:text-white/60' }} transition-colors"
                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                    d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
            </svg>
            <span class="nav-label">Customer</span>
        </a>

        {{-- Dokumen --}}
        <p class="sec-lbl text-[9px] tracking-[0.14em] uppercase text-white/20 font-bold px-5 mt-5 mb-1.5">
            Dokumen
        </p>

        <a href="{{ route('project.index') }}"
            class="nav-item flex items-center gap-3 px-4 py-2.5 mx-2.5 rounded-xl text-[13px] font-normal
                   transition-all duration-200 group
                   {{ request()->routeIs('project.*') ? 'bg-gradient-to-r from-red-600/20 to-red-600/5 text-white font-medium border border-red-500/15 shadow-sm shadow-red-500/5' : 'text-white/40 hover:bg-white/[0.04] hover:text-white/80 border border-transparent' }}">
            <svg class="nav-icon w-[18px] h-[18px] flex-shrink-0 {{ request()->routeIs('project.*') ? 'text-red-400' : 'text-white/30 group-hover:text-white/60' }} transition-colors"
                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                    d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
            </svg>
            <span class="nav-label">Project</span>
        </a>

        <a href="{{ route('surat-jalan.index') }}"
            class="nav-item flex items-center gap-3 px-4 py-2.5 mx-2.5 rounded-xl text-[13px] font-normal
                   transition-all duration-200 group
                   {{ request()->routeIs('surat-jalan.*') ? 'bg-gradient-to-r from-red-600/20 to-red-600/5 text-white font-medium border border-red-500/15 shadow-sm shadow-red-500/5' : 'text-white/40 hover:bg-white/[0.04] hover:text-white/80 border border-transparent' }}">
            <svg class="nav-icon w-[18px] h-[18px] flex-shrink-0 {{ request()->routeIs('surat-jalan.*') ? 'text-red-400' : 'text-white/30 group-hover:text-white/60' }} transition-colors"
                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
            </svg>
            <span class="nav-label">Surat Jalan</span>
        </a>

        <a href="{{ route('surat-kembali.index') }}"
            class="nav-item flex items-center gap-3 px-4 py-2.5 mx-2.5 rounded-xl text-[13px] font-normal
                   transition-all duration-200 group
                   {{ request()->routeIs('surat-kembali.*') ? 'bg-gradient-to-r from-red-600/20 to-red-600/5 text-white font-medium border border-red-500/15 shadow-sm shadow-red-500/5' : 'text-white/40 hover:bg-white/[0.04] hover:text-white/80 border border-transparent' }}">
            <svg class="nav-icon w-[18px] h-[18px] flex-shrink-0 {{ request()->routeIs('surat-kembali.*') ? 'text-red-400' : 'text-white/30 group-hover:text-white/60' }} transition-colors"
                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                    d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6" />
            </svg>
            <span class="nav-label">Surat Kembali</span>
        </a>

        <a href="{{ route('invoice.index') }}"
            class="nav-item flex items-center gap-3 px-4 py-2.5 mx-2.5 rounded-xl text-[13px] font-normal
                   transition-all duration-200 group
                   {{ request()->routeIs('invoice.*') ? 'bg-gradient-to-r from-red-600/20 to-red-600/5 text-white font-medium border border-red-500/15 shadow-sm shadow-red-500/5' : 'text-white/40 hover:bg-white/[0.04] hover:text-white/80 border border-transparent' }}">
            <svg class="nav-icon w-[18px] h-[18px] flex-shrink-0 {{ request()->routeIs('invoice.*') ? 'text-red-400' : 'text-white/30 group-hover:text-white/60' }} transition-colors"
                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                    d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2z" />
            </svg>
            <span class="nav-label">Invoice</span>
        </a>

        <a href="{{ route('berita-acara.index') }}"
            class="nav-item flex items-center gap-3 px-4 py-2.5 mx-2.5 rounded-xl text-[13px] font-normal
                   transition-all duration-200 group
                   {{ request()->routeIs('berita-acara.*') ? 'bg-gradient-to-r from-red-600/20 to-red-600/5 text-white font-medium border border-red-500/15 shadow-sm shadow-red-500/5' : 'text-white/40 hover:bg-white/[0.04] hover:text-white/80 border border-transparent' }}">
            <svg class="nav-icon w-[18px] h-[18px] flex-shrink-0 {{ request()->routeIs('berita-acara.*') ? 'text-red-400' : 'text-white/30 group-hover:text-white/60' }} transition-colors"
                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                    d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9.5a2 2 0 00-2-2h-2" />
            </svg>
            <span class="nav-label">Berita Acara</span>
        </a>



    </nav>

    {{-- ═══════════════════════════════════════════════════════════════════ --}}
    {{-- ── Bottom Section: Profile + Info + Logout ── --}}
    {{-- ═══════════════════════════════════════════════════════════════════ --}}
    <div class="relative z-10 mt-auto">

        {{-- Separator --}}
        <div class="mx-4 h-px bg-gradient-to-r from-transparent via-white/[0.08] to-transparent"></div>

        {{-- User Info Card (alamat & no_telp from user model) --}}
        @php $authUser = Auth::user(); @endphp
        <div class="user-details px-3 pt-3 pb-2 transition-all duration-300">
            <div
                class="px-3 py-3 rounded-xl bg-gradient-to-br from-white/[0.04] to-white/[0.01] border border-white/[0.06]">
                @if($authUser && $authUser->alamat)
                    <div class="flex items-start gap-2 mb-2">
                        <svg class="w-3.5 h-3.5 text-red-400/40 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <p class="text-[10px] text-white/25 leading-relaxed truncate">{{ $authUser->alamat }}</p>
                    </div>
                @endif
                @if($authUser && $authUser->no_telp)
                    <div class="flex items-center gap-2 mb-1.5">
                        <svg class="w-3.5 h-3.5 text-red-400/40 flex-shrink-0" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                        </svg>
                        <p class="text-[10px] text-white/25 truncate">{{ $authUser->no_telp }}</p>
                    </div>
                @endif
                @if($authUser && $authUser->email)
                    <div class="flex items-center gap-2">
                        <svg class="w-3.5 h-3.5 text-red-400/40 flex-shrink-0" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                        <p class="text-[10px] text-white/25 truncate">{{ $authUser->email }}</p>
                    </div>
                @endif
            </div>
        </div>

        {{-- Profile + Logout --}}
        <div class="profile-section px-3 pb-4 pt-1 transition-all duration-300">
            <div
                class="profile-container flex items-center gap-3 px-3 py-3 rounded-xl bg-gradient-to-br from-white/[0.05] to-white/[0.02] border border-white/[0.07] mb-2 transition-all duration-300">
                <div class="w-9 h-9 rounded-full bg-gradient-to-br from-red-500 to-red-700
                            flex items-center justify-center text-white text-[11px] font-bold flex-shrink-0
                            shadow-lg shadow-red-500/20 ring-2 ring-red-500/10">
                    {{ strtoupper(substr($authUser->name ?? 'AD', 0, 2)) }}
                </div>
                <div class="profile-info min-w-0 overflow-hidden flex-1">
                    <p class="text-[12px] font-semibold text-white/90 truncate">
                        {{ $authUser->name ?? 'Administrator' }}
                    </p>
                    <p class="text-[10px] text-white/30 truncate flex items-center gap-1">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 flex-shrink-0 animate-pulse"></span>
                        {{ $authUser->company ?? $authUser->email ?? 'Online' }}
                    </p>
                </div>
                {{-- Logout Button --}}
                <form method="POST" action="{{ route('logout') }}" class="logout-btn flex-shrink-0 transition-opacity duration-300">
                    @csrf
                    <button type="submit" title="Keluar"
                        class="w-8 h-8 rounded-lg flex items-center justify-center text-white/20
                               hover:bg-red-500/15 hover:text-red-400 transition-all duration-200 border border-transparent hover:border-red-500/10">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                    </button>
                </form>
            </div>
        </div>
    </div>

</div>