{{-- resources/views/customer/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Customer — Dwitama CRM')
@section('page-title', 'Customer')
@section('page-subtitle', 'Daftar semua customer perusahaan')

@push('styles')
<style>
    @keyframes cardSlideIn{0%{opacity:0;transform:translateY(20px) scale(.97)}100%{opacity:1;transform:translateY(0) scale(1)}}
    .card-animate{animation:cardSlideIn .5s cubic-bezier(.16,1,.3,1) forwards;opacity:0}
    .stat-card{position:relative;overflow:hidden}.stat-card::before{content:'';position:absolute;top:0;left:0;right:0;height:3px;border-radius:999px}
    .stat-card-brand::before{background:linear-gradient(90deg,#C41E1E,#ef4444)}
    .sj-row{transition:all .25s}.sj-row:hover{background:linear-gradient(90deg,rgba(196,30,30,.02),rgba(196,30,30,.04),rgba(196,30,30,.02))}
    .action-btn{transition:all .2s;opacity:.6}.sj-row:hover .action-btn{opacity:1}
    .search-glow:focus-within{box-shadow:0 0 0 3px rgba(196,30,30,.08)}
    .table-wrapper{background:linear-gradient(180deg,#fff,#fafaf9)}
    .pg-btn{min-width:36px;height:36px;display:inline-flex;align-items:center;justify-content:center;border-radius:10px;font-size:13px;font-weight:600;transition:all .2s;border:1px solid transparent}
    .pg-btn:hover:not(.active):not(:disabled){background:#f3f4f6}.pg-btn.active{background:linear-gradient(135deg,#C41E1E,#ef4444);color:#fff}.pg-btn:disabled{opacity:.4;cursor:not-allowed}
</style>
@endpush

@section('content')
<div class="space-y-6">
    {{-- Stats --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="card-animate stat-card stat-card-brand bg-white rounded-2xl border border-b1/40 p-5 shadow-sm" style="animation-delay:.05s"><div class="flex items-center justify-between"><div><p class="text-[11px] uppercase tracking-wider text-ink-4 font-semibold">Total Customer</p><p class="text-[28px] font-bold text-ink leading-none mt-1.5">{{ $customers->total() }}</p></div><div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-red-50 to-red-100 flex items-center justify-center"><svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg></div></div></div>
    </div>

    {{-- Filter --}}
    <form method="GET" action="{{ route('customer.index') }}">
    <div class="card-animate bg-white rounded-2xl border border-b1/40 p-5 shadow-sm" style="animation-delay:.1s"><div class="flex flex-col lg:flex-row gap-3">
        <div class="search-glow relative flex items-center bg-white border border-b1/60 rounded-xl flex-1"><svg class="w-4 h-4 text-ink-4 absolute left-3.5 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg><input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, ID, kota, telepon..." class="w-full pl-10 pr-4 py-2.5 text-[13px] bg-transparent text-ink placeholder-ink-4 focus:outline-none rounded-xl"></div>
        <select name="status" class="px-4 py-2.5 text-[13px] text-ink bg-white border border-b1/60 rounded-xl cursor-pointer min-w-[140px]"><option value="">Semua Status</option><option value="Active" @selected(request('status')=='Active')>Active</option><option value="Inactive" @selected(request('status')=='Inactive')>Inactive</option></select>
        <button type="submit" class="flex items-center gap-2 px-5 py-2.5 rounded-xl text-[13px] font-semibold bg-gradient-to-r from-red-600 to-red-700 text-white hover:from-red-700 hover:to-red-800 transition-all"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>Cari</button>
        @if(request()->hasAny(['search','status','jns_customer']))<a href="{{ route('customer.index') }}" class="flex items-center gap-2 px-4 py-2.5 rounded-xl text-[13px] font-medium text-ink-4 hover:bg-gray-100 transition-all border border-b1/60">Reset</a>@endif
    </div></div>
    </form>

    {{-- Table --}}
    <div class="card-animate table-wrapper rounded-2xl border border-b1/40 overflow-hidden shadow-sm" style="animation-delay:.15s"><div class="overflow-x-auto"><table class="w-full"><thead><tr class="bg-gradient-to-r from-gray-50/90 to-gray-50/50 border-b border-b1/50">
        <th class="text-left px-6 py-4 text-[10px] tracking-[0.08em] uppercase text-ink-4 font-bold">No</th>
        <th class="text-left px-6 py-4 text-[10px] tracking-[0.08em] uppercase text-ink-4 font-bold">ID</th>
        <th class="text-left px-6 py-4 text-[10px] tracking-[0.08em] uppercase text-ink-4 font-bold">Nama Perusahaan</th>
        <th class="text-left px-6 py-4 text-[10px] tracking-[0.08em] uppercase text-ink-4 font-bold hidden md:table-cell">Kota</th>
        <th class="text-left px-6 py-4 text-[10px] tracking-[0.08em] uppercase text-ink-4 font-bold hidden lg:table-cell">Telepon</th>
        <th class="text-left px-6 py-4 text-[10px] tracking-[0.08em] uppercase text-ink-4 font-bold">Status</th>
        <th class="text-right px-6 py-4 text-[10px] tracking-[0.08em] uppercase text-ink-4 font-bold">Aksi</th>
    </tr></thead><tbody>
    @forelse($customers as $i => $c)
        <tr class="sj-row border-b border-b1/20 group" style="animation:cardSlideIn .4s {{ 0.03 * $i }}s forwards;opacity:0">
            <td class="px-6 py-4 text-[12px] text-ink-4">{{ $customers->firstItem() + $i }}</td>
            <td class="px-6 py-4"><span class="text-[12px] font-mono text-ink-4 bg-gray-50 px-2 py-1 rounded-lg">{{ $c->Cust_id }}</span></td>
            <td class="px-6 py-4"><span class="text-[13px] font-semibold text-ink group-hover:text-red-700 transition-colors">{{ $c->Company }}</span></td>
            <td class="px-6 py-4 hidden md:table-cell"><span class="text-[13px] text-ink-3">{{ $c->city ?: '-' }}</span></td>
            <td class="px-6 py-4 hidden lg:table-cell"><span class="text-[13px] text-ink-3">{{ $c->Phone ?: '-' }}</span></td>
            <td class="px-6 py-4">
                @if($c->status == 'Active')
                    <span class="inline-flex px-3 py-1.5 rounded-xl text-[11px] font-bold bg-gradient-to-r from-emerald-50 to-emerald-100/80 text-emerald-700 border border-emerald-200/60">Active</span>
                @else
                    <span class="inline-flex px-3 py-1.5 rounded-xl text-[11px] font-bold bg-gradient-to-r from-gray-50 to-gray-100/80 text-gray-600 border border-gray-200/60">{{ $c->status ?: '-' }}</span>
                @endif
            </td>
            <td class="px-6 py-4"><div class="flex justify-end"><a href="{{ route('customer.show', $c->Cust_id) }}" class="action-btn w-9 h-9 rounded-xl flex items-center justify-center text-ink-4 hover:bg-violet-50 hover:text-violet-600 border border-transparent hover:border-violet-100" title="Lihat Detail"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg></a></div></td>
        </tr>
    @empty
        <tr><td colspan="7" class="px-6 py-16 text-center"><div class="flex flex-col items-center"><div class="w-16 h-16 bg-gradient-to-br from-red-50 to-red-100 rounded-2xl flex items-center justify-center mb-4 shadow-inner"><svg class="w-7 h-7 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg></div><p class="text-[14px] font-semibold text-ink-2">Tidak ada customer ditemukan</p></div></td></tr>
    @endforelse
    </tbody></table></div>

    {{-- Pagination --}}
    @if($customers->hasPages())
    <div class="px-6 py-4 border-t border-b1/30 bg-gray-50/40"><div class="flex items-center justify-center gap-1">
        @if($customers->onFirstPage())<button class="pg-btn" disabled>‹</button>@else<a href="{{ $customers->previousPageUrl() }}" class="pg-btn">‹</a>@endif
        @foreach($customers->getUrlRange(max(1,$customers->currentPage()-2),min($customers->lastPage(),$customers->currentPage()+2)) as $page => $url)
            @if($page == $customers->currentPage())<span class="pg-btn active">{{ $page }}</span>@else<a href="{{ $url }}" class="pg-btn">{{ $page }}</a>@endif
        @endforeach
        @if($customers->hasMorePages())<a href="{{ $customers->nextPageUrl() }}" class="pg-btn">›</a>@else<button class="pg-btn" disabled>›</button>@endif
    </div></div>
    @endif
    <div class="px-6 py-3 border-t border-b1/30 bg-gray-50/30 flex items-center justify-between"><p class="text-[11px] text-ink-4">Menampilkan <b>{{ $customers->firstItem() ?: 0 }}</b>-<b>{{ $customers->lastItem() ?: 0 }}</b> dari <b>{{ $customers->total() }}</b> customer</p><div class="flex items-center gap-1.5"><div class="w-2 h-2 rounded-full bg-emerald-400"></div><span class="text-[11px] text-ink-4">Sistem aktif</span></div></div></div>
</div>
@endsection
