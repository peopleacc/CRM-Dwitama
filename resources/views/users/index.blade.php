@extends('layouts.app')

@section('title', 'Manajemen User')
@section('page-title', 'Manajemen User')
@section('page-subtitle', 'Kelola pengguna sistem dan hak akses mereka')

@push('styles')
<style>
    /* Card entrance animations */
    @keyframes cardSlideIn {
        0% { opacity: 0; transform: translateY(20px) scale(0.97); }
        100% { opacity: 1; transform: translateY(0) scale(1); }
    }
    @keyframes shimmer {
        0% { background-position: -200% 0; }
        100% { background-position: 200% 0; }
    }
    @keyframes pulseGlow {
        0%, 100% { box-shadow: 0 0 0 0 rgba(196, 30, 30, 0.15); }
        50% { box-shadow: 0 0 0 8px rgba(196, 30, 30, 0); }
    }
    .card-animate {
        animation: cardSlideIn 0.5s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        opacity: 0;
    }
    .stat-card {
        position: relative;
        overflow: hidden;
    }
    .stat-card::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0;
        height: 3px;
        border-radius: 999px;
    }
    .stat-card-brand::before { background: linear-gradient(90deg, #C41E1E, #ef4444); }
    .stat-card-violet::before { background: linear-gradient(90deg, #7c3aed, #a78bfa); }
    .stat-card-blue::before { background: linear-gradient(90deg, #2563eb, #60a5fa); }
    .stat-card-emerald::before { background: linear-gradient(90deg, #059669, #34d399); }
    
    .user-row {
        transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .user-row:hover {
        background: linear-gradient(90deg, rgba(196, 30, 30, 0.02), rgba(196, 30, 30, 0.04), rgba(196, 30, 30, 0.02));
    }
    .avatar-ring {
        transition: all 0.3s ease;
    }
    .user-row:hover .avatar-ring {
        box-shadow: 0 0 0 3px rgba(196, 30, 30, 0.12);
        transform: scale(1.08);
    }
    .action-btn {
        transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        opacity: 0.6;
    }
    .user-row:hover .action-btn {
        opacity: 1;
    }
    .action-btn:hover {
        transform: translateY(-1px);
    }
    .search-glow:focus-within {
        box-shadow: 0 0 0 3px rgba(196, 30, 30, 0.08), 0 1px 3px rgba(0,0,0,0.06);
    }
    .table-wrapper {
        background: linear-gradient(180deg, #ffffff 0%, #fafaf9 100%);
    }
    .badge-pulse {
        animation: pulseGlow 2.5s ease-in-out infinite;
    }
</style>
@endpush

@section('content')
<div class="space-y-6">

    {{-- Success Alert --}}
    @if(session('success'))
        <div id="success-alert" class="card-animate flex items-center gap-3 px-5 py-4 rounded-2xl text-sm font-medium bg-gradient-to-r from-emerald-50 to-emerald-50/60 text-emerald-700 border border-emerald-200/80 shadow-sm shadow-emerald-100/50" style="animation-delay: 0s">
            <div class="w-8 h-8 rounded-xl bg-emerald-100 flex items-center justify-center flex-shrink-0">
                <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                </svg>
            </div>
            <span>{{ session('success') }}</span>
            <button onclick="document.getElementById('success-alert').style.opacity='0'; setTimeout(()=>document.getElementById('success-alert').remove(), 300)" class="ml-auto w-7 h-7 rounded-lg flex items-center justify-center text-emerald-400 hover:text-emerald-600 hover:bg-emerald-100 transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
    @endif

    {{-- Validation Errors --}}
    @if($errors->any())
        <div class="card-animate px-5 py-4 rounded-2xl text-sm font-medium bg-gradient-to-r from-red-50 to-red-50/60 text-red-700 border border-red-200/80 shadow-sm shadow-red-100/50" style="animation-delay: 0s">
            <div class="flex items-center gap-3 mb-2">
                <div class="w-8 h-8 rounded-xl bg-red-100 flex items-center justify-center flex-shrink-0">
                    <svg class="w-4 h-4 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <span class="font-semibold">Terjadi kesalahan:</span>
            </div>
            <ul class="list-disc list-inside ml-11 text-[13px] space-y-1 text-red-600">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Stats Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        {{-- Total Users --}}
        <div class="card-animate stat-card stat-card-brand bg-white rounded-2xl border border-b1/40 p-5 shadow-sm hover:shadow-md transition-shadow duration-300" style="animation-delay: 0.05s">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-[11px] uppercase tracking-wider text-ink-4 font-semibold">Total User</p>
                    <p class="text-[28px] font-bold text-ink leading-none mt-1.5">{{ $users->total() }}</p>
                </div>
                <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-red-50 to-red-100 flex items-center justify-center">
                    <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                </div>
            </div>
            <p class="text-[11px] text-ink-4 mt-2.5">Pengguna terdaftar</p>
        </div>

        {{-- Admin Count --}}
        <div class="card-animate stat-card stat-card-violet bg-white rounded-2xl border border-b1/40 p-5 shadow-sm hover:shadow-md transition-shadow duration-300" style="animation-delay: 0.1s">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-[11px] uppercase tracking-wider text-ink-4 font-semibold">Admin</p>
                    <p class="text-[28px] font-bold text-ink leading-none mt-1.5">{{ $users->getCollection()->where('role', 'admin')->count() }}</p>
                </div>
                <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-violet-50 to-violet-100 flex items-center justify-center">
                    <svg class="w-5 h-5 text-violet-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                </div>
            </div>
            <p class="text-[11px] text-ink-4 mt-2.5">Akses penuh</p>
        </div>

        {{-- PIC Count --}}
        <div class="card-animate stat-card stat-card-blue bg-white rounded-2xl border border-b1/40 p-5 shadow-sm hover:shadow-md transition-shadow duration-300" style="animation-delay: 0.15s">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-[11px] uppercase tracking-wider text-ink-4 font-semibold">PIC</p>
                    <p class="text-[28px] font-bold text-ink leading-none mt-1.5">{{ $users->getCollection()->where('role', 'pic')->count() }}</p>
                </div>
                <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-blue-50 to-blue-100 flex items-center justify-center">
                    <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </div>
            </div>
            <p class="text-[11px] text-ink-4 mt-2.5">Person In Charge</p>
        </div>

        {{-- Active Status --}}
        <div class="card-animate stat-card stat-card-emerald bg-white rounded-2xl border border-b1/40 p-5 shadow-sm hover:shadow-md transition-shadow duration-300" style="animation-delay: 0.2s">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-[11px] uppercase tracking-wider text-ink-4 font-semibold">Aktif</p>
                    <div class="flex items-center gap-2 mt-1.5">
                        <p class="text-[28px] font-bold text-ink leading-none">{{ $users->total() }}</p>
                        <span class="badge-pulse inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-semibold bg-emerald-50 text-emerald-600 border border-emerald-100">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                            Online
                        </span>
                    </div>
                </div>
                <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-emerald-50 to-emerald-100 flex items-center justify-center">
                    <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
            <p class="text-[11px] text-ink-4 mt-2.5">Semua user aktif</p>
        </div>
    </div>

    {{-- Toolbar: Search + Add Button --}}
    <div class="card-animate flex flex-col sm:flex-row sm:items-center justify-between gap-3" style="animation-delay: 0.25s">
        {{-- Search --}}
        <div class="search-glow relative flex items-center bg-white border border-b1/60 rounded-2xl transition-all duration-300 w-full sm:w-80">
            <svg class="w-4 h-4 text-ink-4 absolute left-4 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
            <input type="text" id="userSearch" placeholder="Cari nama atau email user..." oninput="filterUsers(this.value)"
                class="w-full pl-11 pr-4 py-3 text-[13px] bg-transparent text-ink placeholder-ink-4 focus:outline-none rounded-2xl">
            <div id="searchClear" class="hidden absolute right-3 cursor-pointer" onclick="clearSearch()">
                <svg class="w-4 h-4 text-ink-4 hover:text-ink transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </div>
        </div>

        <button onclick="openCreateModal()"
            class="flex items-center gap-2.5 px-6 py-3 rounded-2xl text-sm font-semibold transition-all duration-300
                   bg-gradient-to-r from-red-600 via-red-600 to-red-700 text-white
                   hover:from-red-700 hover:via-red-700 hover:to-red-800
                   hover:shadow-xl hover:shadow-red-500/25 hover:-translate-y-0.5 active:translate-y-0
                   group whitespace-nowrap">
            <div class="w-6 h-6 rounded-lg bg-white/20 flex items-center justify-center group-hover:bg-white/30 transition-colors">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                </svg>
            </div>
            Tambah User
        </button>
    </div>

    {{-- Table --}}
    <div class="card-animate table-wrapper rounded-2xl border border-b1/40 overflow-hidden shadow-sm" style="animation-delay: 0.3s">
        <div class="overflow-x-auto">
            <table class="w-full" id="userTable">
                <thead>
                    <tr class="bg-gradient-to-r from-gray-50/90 to-gray-50/50 border-b border-b1/50">
                        <th class="text-left px-6 py-4 text-[10px] tracking-[0.08em] uppercase text-ink-4 font-bold">
                            <div class="flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5 text-ink-4/60" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                                Pengguna
                            </div>
                        </th>
                        <th class="text-left px-6 py-4 text-[10px] tracking-[0.08em] uppercase text-ink-4 font-bold">
                            <div class="flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5 text-ink-4/60" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                                Email
                            </div>
                        </th>
                        <th class="text-left px-6 py-4 text-[10px] tracking-[0.08em] uppercase text-ink-4 font-bold">
                            <div class="flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5 text-ink-4/60" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                                </svg>
                                Role
                            </div>
                        </th>
                        <th class="text-left px-6 py-4 text-[10px] tracking-[0.08em] uppercase text-ink-4 font-bold">
                            <div class="flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5 text-ink-4/60" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                </svg>
                                Customer
                            </div>
                        </th>
                        <th class="text-right px-6 py-4 text-[10px] tracking-[0.08em] uppercase text-ink-4 font-bold">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                        <tr class="user-row border-b border-b1/20 group" data-name="{{ strtolower($user->name) }}" data-email="{{ strtolower($user->email) }}" style="animation: cardSlideIn 0.4s cubic-bezier(0.16,1,0.3,1) {{ 0.05 * $loop->index }}s forwards; opacity: 0;">
                            {{-- User Info --}}
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3.5">
                                    <div class="avatar-ring w-10 h-10 rounded-2xl bg-gradient-to-br from-red-500 via-red-600 to-red-700 flex items-center justify-center text-white text-[12px] font-bold flex-shrink-0 shadow-md shadow-red-500/15 relative">
                                        {{ strtoupper(substr($user->name, 0, 2)) }}
                                        <div class="absolute -bottom-0.5 -right-0.5 w-3 h-3 rounded-full bg-emerald-400 border-2 border-white"></div>
                                    </div>
                                    <div>
                                        <p class="text-[13px] font-semibold text-ink group-hover:text-red-700 transition-colors">{{ $user->name }}</p>
                                        <p class="text-[11px] text-ink-4 mt-0.5">ID: #{{ str_pad($user->id, 4, '0', STR_PAD_LEFT) }}</p>
                                    </div>
                                </div>
                            </td>

                            {{-- Email --}}
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2">
                                    <div class="w-7 h-7 rounded-lg bg-gray-50 flex items-center justify-center flex-shrink-0">
                                        <svg class="w-3.5 h-3.5 text-ink-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                        </svg>
                                    </div>
                                    <span class="text-[13px] text-ink-3">{{ $user->email }}</span>
                                </div>
                            </td>

                            {{-- Role Badge --}}
                            <td class="px-6 py-4">
                                @if($user->role === 'admin')
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-[11px] font-bold bg-gradient-to-r from-violet-50 to-violet-100/80 text-violet-700 border border-violet-200/60 shadow-sm shadow-violet-100/50">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                                        </svg>
                                        Admin
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-[11px] font-bold bg-gradient-to-r from-blue-50 to-blue-100/80 text-blue-700 border border-blue-200/60 shadow-sm shadow-blue-100/50">
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                        </svg>
                                        PIC
                                    </span>
                                @endif
                            </td>

                            {{-- Customer Tags --}}
                            <td class="px-6 py-4">
                                @if($user->role === 'pic' && $user->userViews->count() > 0)
                                    <div class="flex flex-wrap gap-1.5">
                                        @foreach($user->userViews->take(2) as $uv)
                                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-[10px] font-semibold bg-gradient-to-r from-gray-50 to-gray-100 text-ink-3 border border-gray-200/60">
                                                <span class="w-1.5 h-1.5 rounded-full bg-blue-400"></span>
                                                {{ $uv->cust_id }}
                                            </span>
                                        @endforeach
                                        @if($user->userViews->count() > 2)
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-[10px] font-semibold bg-blue-50 text-blue-600 border border-blue-100/60 cursor-default" title="{{ $user->userViews->pluck('cust_id')->join(', ') }}">
                                                +{{ $user->userViews->count() - 2 }} lagi
                                            </span>
                                        @endif
                                    </div>
                                @else
                                    <span class="text-[12px] text-ink-4 italic">Tidak ada</span>
                                @endif
                            </td>

                            {{-- Actions --}}
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-end gap-1.5">
                                    <button onclick="openEditModal({{ $user->id }})"
                                        class="action-btn w-9 h-9 rounded-xl flex items-center justify-center text-ink-4 hover:bg-blue-50 hover:text-blue-600 border border-transparent hover:border-blue-100"
                                        title="Edit user">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                    </button>
                                    <button onclick="openEditModal({{ $user->id }})"
                                        class="action-btn w-9 h-9 rounded-xl flex items-center justify-center text-ink-4 hover:bg-violet-50 hover:text-violet-600 border border-transparent hover:border-violet-100"
                                        title="Lihat detail">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-16 text-center">
                                <div class="flex flex-col items-center">
                                    <div class="w-16 h-16 bg-gradient-to-br from-gray-100 to-gray-50 rounded-2xl flex items-center justify-center mb-4 shadow-inner">
                                        <svg class="w-7 h-7 text-ink-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                                        </svg>
                                    </div>
                                    <p class="text-[14px] font-semibold text-ink-2">Belum ada user terdaftar</p>
                                    <p class="text-[12px] text-ink-4 mt-1 max-w-xs">Klik tombol "Tambah User" di atas untuk menambahkan pengguna baru ke sistem</p>
                                    <button onclick="openCreateModal()" class="mt-4 flex items-center gap-2 px-5 py-2.5 rounded-xl text-[13px] font-semibold text-red-600 bg-red-50 hover:bg-red-100 border border-red-100 transition-all duration-200">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                        </svg>
                                        Tambah User Pertama
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($users->hasPages())
            <div class="px-6 py-4 border-t border-b1/30 bg-gray-50/40">
                {{ $users->links() }}
            </div>
        @endif

        {{-- Table Footer Info --}}
        <div class="px-6 py-3 border-t border-b1/30 bg-gray-50/30 flex items-center justify-between">
            <p class="text-[11px] text-ink-4">
                Menampilkan <span class="font-semibold text-ink-3">{{ $users->firstItem() ?? 0 }}</span> - <span class="font-semibold text-ink-3">{{ $users->lastItem() ?? 0 }}</span> dari <span class="font-semibold text-ink-3">{{ $users->total() }}</span> user
            </p>
            <div class="flex items-center gap-1.5">
                <div class="w-2 h-2 rounded-full bg-emerald-400"></div>
                <span class="text-[11px] text-ink-4">Sistem aktif</span>
            </div>
        </div>
    </div>
</div>

{{-- Include Modal Partials --}}
@include('users.partials.create-modal')
@include('users.partials.edit-modal')
@endsection

@push('scripts')
<script>
    // ── SEARCH / FILTER ──
    function filterUsers(query) {
        const rows = document.querySelectorAll('#userTable tbody tr[data-name]');
        const clearBtn = document.getElementById('searchClear');
        const q = query.toLowerCase().trim();

        clearBtn.classList.toggle('hidden', q.length === 0);

        rows.forEach(row => {
            const name = row.getAttribute('data-name');
            const email = row.getAttribute('data-email');
            const match = name.includes(q) || email.includes(q);
            row.style.display = match ? '' : 'none';
        });
    }
    function clearSearch() {
        const input = document.getElementById('userSearch');
        input.value = '';
        filterUsers('');
        input.focus();
    }

    // ── CREATE MODAL ──
    function openCreateModal() {
        document.getElementById('createModal').classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }
    function closeCreateModal() {
        document.getElementById('createModal').classList.add('hidden');
        document.body.style.overflow = '';
    }

    // ── EDIT MODAL ──
    function openEditModal(userId) {
        const modal = document.getElementById('editModal');
        const loading = document.getElementById('edit-loading');
        const form = document.getElementById('editForm');

        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
        loading.classList.remove('hidden');
        form.classList.add('hidden');

        // Set form action
        form.action = '/users/' + userId;

        // Fetch user data
        fetch('/users/' + userId + '/edit', {
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            }
        })
        .then(response => response.json())
        .then(data => {
            document.getElementById('edit-name').value = data.name;
            document.getElementById('edit-email').value = data.email;
            document.getElementById('edit-company').value = data.company || '';
            document.getElementById('edit-no_telp').value = data.no_telp || '';
            document.getElementById('edit-NPWP').value = data.NPWP || '';
            document.getElementById('edit-alamat').value = data.alamat || '';

            // Reset & set customer checkbox selections
            document.querySelectorAll('#edit-customer-list input[type=checkbox]').forEach(cb => {
                cb.checked = data.cust_ids.includes(cb.value);
            });

            // Reset search
            const searchInput = document.getElementById('edit-customer-search');
            if (searchInput) searchInput.value = '';
            document.querySelectorAll('#edit-customer-list .edit-customer-item').forEach(item => {
                item.classList.remove('hidden');
            });
            const emptyState = document.getElementById('edit-customer-empty');
            if (emptyState) emptyState.classList.add('hidden');

            // Update count badge
            if (typeof window.updateEditCount === 'function') window.updateEditCount();

            loading.classList.add('hidden');
            form.classList.remove('hidden');
        })
        .catch(err => {
            console.error('Failed to load user data', err);
            closeEditModal();
            alert('Gagal memuat data user. Silakan coba lagi.');
        });
    }

    function closeEditModal() {
        document.getElementById('editModal').classList.add('hidden');
        document.body.style.overflow = '';
    }

    // ── KEYBOARD ──
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeCreateModal();
            closeEditModal();
        }
    });

    // Auto-open create modal if there were validation errors on store
    @if($errors->any() && old('_token') && !old('_method'))
        openCreateModal();
    @endif
</script>
@endpush