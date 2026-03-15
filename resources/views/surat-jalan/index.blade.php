{{-- resources/views/surat-jalan/index.blade.php --}}
@extends('layouts.app')

@section('title', 'Surat Jalan — Dwitama CRM')
@section('page-title', 'Surat Jalan')
@section('page-subtitle', 'Kelola semua surat jalan pengiriman')

@push('styles')
<style>
    @keyframes cardSlideIn {
        0% { opacity: 0; transform: translateY(20px) scale(0.97); }
        100% { opacity: 1; transform: translateY(0) scale(1); }
    }
    @keyframes pulseGlow {
        0%, 100% { box-shadow: 0 0 0 0 rgba(196, 30, 30, 0.15); }
        50% { box-shadow: 0 0 0 8px rgba(196, 30, 30, 0); }
    }
    @keyframes spin {
        to { transform: rotate(360deg); }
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
    .stat-card-emerald::before { background: linear-gradient(90deg, #059669, #34d399); }
    .stat-card-blue::before { background: linear-gradient(90deg, #2563eb, #60a5fa); }
    .stat-card-amber::before { background: linear-gradient(90deg, #d97706, #fbbf24); }

    .sj-row { transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1); }
    .sj-row:hover { background: linear-gradient(90deg, rgba(196, 30, 30, 0.02), rgba(196, 30, 30, 0.04), rgba(196, 30, 30, 0.02)); }
    .action-btn { transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1); opacity: 0.6; }
    .sj-row:hover .action-btn { opacity: 1; }
    .action-btn:hover { transform: translateY(-1px); }
    .search-glow:focus-within { box-shadow: 0 0 0 3px rgba(196, 30, 30, 0.08), 0 1px 3px rgba(0,0,0,0.06); }
    .table-wrapper { background: linear-gradient(180deg, #ffffff 0%, #fafaf9 100%); }
    .badge-pulse { animation: pulseGlow 2.5s ease-in-out infinite; }
    .loading-spinner {
        width: 24px; height: 24px;
        border: 3px solid #e5e7eb;
        border-top-color: #C41E1E;
        border-radius: 50%;
        animation: spin 0.7s linear infinite;
    }
    .pagination-btn {
        min-width: 36px; height: 36px;
        display: inline-flex; align-items: center; justify-content: center;
        border-radius: 10px; font-size: 13px; font-weight: 600;
        transition: all 0.2s ease;
        border: 1px solid transparent;
    }
    .pagination-btn:hover:not(.active):not(:disabled) {
        background: #f3f4f6; border-color: #e5e7eb;
    }
    .pagination-btn.active {
        background: linear-gradient(135deg, #C41E1E, #ef4444);
        color: white; border-color: transparent;
        box-shadow: 0 2px 8px rgba(196, 30, 30, 0.25);
    }
    .pagination-btn:disabled { opacity: 0.4; cursor: not-allowed; }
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

    {{-- Stats Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        {{-- Total SJ --}}
        <div class="card-animate stat-card stat-card-brand bg-white rounded-2xl border border-b1/40 p-5 shadow-sm hover:shadow-md transition-shadow duration-300" style="animation-delay: 0.05s">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-[11px] uppercase tracking-wider text-ink-4 font-semibold">Total Surat Jalan</p>
                    <p class="text-[28px] font-bold text-ink leading-none mt-1.5" id="stat-total">0</p>
                </div>
                <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-red-50 to-red-100 flex items-center justify-center">
                    <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                    </svg>
                </div>
            </div>
            <p class="text-[11px] text-ink-4 mt-2.5">Semua dokumen SJ</p>
        </div>

        {{-- Terkirim --}}
        <div class="card-animate stat-card stat-card-emerald bg-white rounded-2xl border border-b1/40 p-5 shadow-sm hover:shadow-md transition-shadow duration-300" style="animation-delay: 0.1s">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-[11px] uppercase tracking-wider text-ink-4 font-semibold">Terkirim</p>
                    <div class="flex items-center gap-2 mt-1.5">
                        <p class="text-[28px] font-bold text-ink leading-none" id="stat-terkirim">0</p>
                        <span class="badge-pulse inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-semibold bg-emerald-50 text-emerald-600 border border-emerald-100">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                            Selesai
                        </span>
                    </div>
                </div>
                <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-emerald-50 to-emerald-100 flex items-center justify-center">
                    <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
            <p class="text-[11px] text-ink-4 mt-2.5">Sudah diterima</p>
        </div>

        {{-- Proses --}}
        <div class="card-animate stat-card stat-card-blue bg-white rounded-2xl border border-b1/40 p-5 shadow-sm hover:shadow-md transition-shadow duration-300" style="animation-delay: 0.15s">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-[11px] uppercase tracking-wider text-ink-4 font-semibold">Proses</p>
                    <p class="text-[28px] font-bold text-ink leading-none mt-1.5" id="stat-proses">0</p>
                </div>
                <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-blue-50 to-blue-100 flex items-center justify-center">
                    <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
            <p class="text-[11px] text-ink-4 mt-2.5">Dalam pengiriman</p>
        </div>

        {{-- Perusahaan --}}
        <div class="card-animate stat-card stat-card-amber bg-white rounded-2xl border border-b1/40 p-5 shadow-sm hover:shadow-md transition-shadow duration-300" style="animation-delay: 0.2s">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-[11px] uppercase tracking-wider text-ink-4 font-semibold">Perusahaan</p>
                    <p class="text-[28px] font-bold text-ink leading-none mt-1.5">{{ $perusahaans->count() }}</p>
                </div>
                <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-amber-50 to-amber-100 flex items-center justify-center">
                    <svg class="w-5 h-5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                </div>
            </div>
            <p class="text-[11px] text-ink-4 mt-2.5">Customer terdaftar</p>
        </div>
    </div>

    {{-- Filter Bar --}}
    <div class="card-animate bg-white rounded-2xl border border-b1/40 p-5 shadow-sm" style="animation-delay: 0.25s">
        <div class="space-y-3">
            <div class="flex flex-col lg:flex-row gap-3">
                {{-- Search --}}
                <div class="search-glow relative flex items-center bg-white border border-b1/60 rounded-xl transition-all duration-300 flex-1">
                    <svg class="w-4 h-4 text-ink-4 absolute left-3.5 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <input type="text" id="filter-search"
                        placeholder="Cari no. SJ, driver, no. truk..."
                        class="w-full pl-10 pr-4 py-2.5 text-[13px] bg-transparent text-ink placeholder-ink-4 focus:outline-none rounded-xl">
                </div>

                {{-- Perusahaan --}}
                <select id="filter-perusahaan"
                    class="px-4 py-2.5 text-[13px] text-ink bg-white border border-b1/60 rounded-xl focus:outline-none focus:border-brand focus:ring-2 focus:ring-brand-pale cursor-pointer min-w-[180px]">
                    <option value="">— Pilih Customer —</option>
                    @foreach($perusahaans as $p)
                        <option value="{{ $p->Cust_id }}">{{ $p->Company }}</option>
                    @endforeach
                </select>

                {{-- Status --}}
                <select id="filter-status"
                    class="px-4 py-2.5 text-[13px] text-ink bg-white border border-b1/60 rounded-xl focus:outline-none focus:border-brand focus:ring-2 focus:ring-brand-pale cursor-pointer min-w-[140px]">
                    <option value="">Semua Status</option>
                    <option value="Terkirim">Terkirim</option>
                    <option value="Proses">Proses</option>
                </select>
            </div>

            <div class="flex flex-col sm:flex-row items-end gap-3">
                {{-- Date Range --}}
                <div class="flex items-center gap-2 flex-1">
                    <div class="flex-1">
                        <label class="block text-[10px] uppercase tracking-wider text-ink-4 font-semibold mb-1">Dari Tanggal</label>
                        <input type="date" id="filter-date-from"
                            class="w-full px-3 py-2.5 text-[13px] text-ink bg-white border border-b1/60 rounded-xl focus:outline-none focus:border-brand focus:ring-2 focus:ring-brand-pale">
                    </div>
                    <span class="text-ink-4 text-[13px] mt-5">—</span>
                    <div class="flex-1">
                        <label class="block text-[10px] uppercase tracking-wider text-ink-4 font-semibold mb-1">Sampai Tanggal</label>
                        <input type="date" id="filter-date-to"
                            class="w-full px-3 py-2.5 text-[13px] text-ink bg-white border border-b1/60 rounded-xl focus:outline-none focus:border-brand focus:ring-2 focus:ring-brand-pale">
                    </div>
                </div>

                {{-- Buttons --}}
                <div class="flex items-center gap-2">
                    <button type="button" id="btn-filter"
                        class="flex items-center gap-2 px-5 py-2.5 rounded-xl text-[13px] font-semibold transition-all duration-300
                               bg-gradient-to-r from-red-600 via-red-600 to-red-700 text-white
                               hover:from-red-700 hover:via-red-700 hover:to-red-800
                               hover:shadow-lg hover:shadow-red-500/20 hover:-translate-y-0.5 active:translate-y-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
                        </svg>
                        Filter
                    </button>
                    <button type="button" id="btn-reset"
                        class="hidden px-4 py-2.5 text-[13px] font-medium text-ink-3 bg-gray-100 rounded-xl hover:bg-gray-200 transition-all duration-200">
                        Reset
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- Table --}}
    <div class="card-animate table-wrapper rounded-2xl border border-b1/40 overflow-hidden shadow-sm" style="animation-delay: 0.3s">
        <div class="overflow-x-auto">
            <table class="w-full" id="sjTable">
                <thead>
                    <tr class="bg-gradient-to-r from-gray-50/90 to-gray-50/50 border-b border-b1/50">
                        <th class="text-left px-6 py-4 text-[10px] tracking-[0.08em] uppercase text-ink-4 font-bold">No</th>
                        <th class="text-left px-6 py-4 text-[10px] tracking-[0.08em] uppercase text-ink-4 font-bold">
                            <div class="flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5 text-ink-4/60" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                </svg>
                                No. SJ
                            </div>
                        </th>
                        <th class="text-left px-6 py-4 text-[10px] tracking-[0.08em] uppercase text-ink-4 font-bold">
                            <div class="flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5 text-ink-4/60" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                </svg>
                                Perusahaan
                            </div>
                        </th>
                        <th class="text-left px-6 py-4 text-[10px] tracking-[0.08em] uppercase text-ink-4 font-bold hidden md:table-cell">
                            <div class="flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5 text-ink-4/60" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                Tanggal
                            </div>
                        </th>
                        <th class="text-left px-6 py-4 text-[10px] tracking-[0.08em] uppercase text-ink-4 font-bold hidden lg:table-cell">Driver</th>
                        <th class="text-left px-6 py-4 text-[10px] tracking-[0.08em] uppercase text-ink-4 font-bold hidden lg:table-cell">No. Truk</th>
                        <th class="text-left px-6 py-4 text-[10px] tracking-[0.08em] uppercase text-ink-4 font-bold">Status</th>
                        <th class="text-right px-6 py-4 text-[10px] tracking-[0.08em] uppercase text-ink-4 font-bold">Aksi</th>
                    </tr>
                </thead>
                <tbody id="sj-tbody">
                    {{-- Placeholder: pilih customer --}}
                    <tr id="sj-placeholder">
                        <td colspan="8" class="px-6 py-16 text-center">
                            <div class="flex flex-col items-center">
                                <div class="w-16 h-16 bg-gradient-to-br from-red-50 to-red-100 rounded-2xl flex items-center justify-center mb-4 shadow-inner">
                                    <svg class="w-7 h-7 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                    </svg>
                                </div>
                                <p class="text-[14px] font-semibold text-ink-2">Silakan pilih customer terlebih dahulu</p>
                                <p class="text-[12px] text-ink-4 mt-1 max-w-xs">Pilih nama customer dari dropdown di atas untuk menampilkan data surat jalan.</p>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div id="sj-pagination" class="hidden px-6 py-4 border-t border-b1/30 bg-gray-50/40">
            <div class="flex items-center justify-center gap-1" id="pagination-buttons"></div>
        </div>

        {{-- Table Footer --}}
        <div class="px-6 py-3 border-t border-b1/30 bg-gray-50/30 flex items-center justify-between">
            <p class="text-[11px] text-ink-4" id="sj-footer-info">
                Pilih customer untuk menampilkan data
            </p>
            <div class="flex items-center gap-1.5">
                <div class="w-2 h-2 rounded-full bg-emerald-400"></div>
                <span class="text-[11px] text-ink-4">Sistem aktif</span>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const DATA_URL   = "{{ route('surat-jalan.data') }}";
    const SHOW_URL   = "{{ url('surat-jalan') }}";
    const tbody      = document.getElementById('sj-tbody');
    const pagination = document.getElementById('sj-pagination');
    const pagBtns    = document.getElementById('pagination-buttons');
    const footerInfo = document.getElementById('sj-footer-info');
    const btnFilter  = document.getElementById('btn-filter');
    const btnReset   = document.getElementById('btn-reset');

    const elPerusahaan = document.getElementById('filter-perusahaan');
    const elSearch     = document.getElementById('filter-search');
    const elStatus     = document.getElementById('filter-status');
    const elDateFrom   = document.getElementById('filter-date-from');
    const elDateTo     = document.getElementById('filter-date-to');

    // Map perusahaan id -> name
    const custMap = {};
    @foreach($perusahaans as $p)
        custMap["{{ $p->Cust_id }}"] = "{{ addslashes($p->Company) }}";
    @endforeach

    let currentPage = 1;
    let debounceTimer = null;

    // ── Fetch data ──────────────────────────────────────────────────────
    function fetchData(page) {
        page = page || 1;
        currentPage = page;

        const custId = elPerusahaan.value;
        if (!custId) {
            showPlaceholder();
            return;
        }

        // Show loading
        showLoading();

        const params = new URLSearchParams({
            cust_id: custId,
            page: page,
        });
        if (elSearch.value)    params.set('search', elSearch.value);
        if (elStatus.value)    params.set('status', elStatus.value);
        if (elDateFrom.value)  params.set('date_from', elDateFrom.value);
        if (elDateTo.value)    params.set('date_to', elDateTo.value);

        fetch(DATA_URL + '?' + params.toString(), {
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(r => r.json())
        .then(json => {
            renderStats(json.stats);
            renderTable(json.data, json.pagination);
            renderPagination(json.pagination);
            renderFooter(json.pagination);
            toggleResetBtn();
        })
        .catch(err => {
            console.error(err);
            showError();
        });
    }

    // ── Render helpers ──────────────────────────────────────────────────
    function renderStats(stats) {
        document.getElementById('stat-total').textContent    = stats.total;
        document.getElementById('stat-terkirim').textContent = stats.terkirim;
        document.getElementById('stat-proses').textContent   = stats.proses;
    }

    function renderTable(data, pag) {
        if (!data.length) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="8" class="px-6 py-16 text-center">
                        <div class="flex flex-col items-center">
                            <div class="w-16 h-16 bg-gradient-to-br from-gray-100 to-gray-50 rounded-2xl flex items-center justify-center mb-4 shadow-inner">
                                <svg class="w-7 h-7 text-ink-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                </svg>
                            </div>
                            <p class="text-[14px] font-semibold text-ink-2">Tidak ada surat jalan ditemukan</p>
                            <p class="text-[12px] text-ink-4 mt-1 max-w-xs">Coba ubah filter pencarian atau reset semua filter.</p>
                        </div>
                    </td>
                </tr>`;
            pagination.classList.add('hidden');
            return;
        }

        let html = '';
        data.forEach((sj, i) => {
            const rowNum = ((pag.current_page - 1) * pag.per_page) + i + 1;
            const tglBrk = sj.tglbrk ? formatDate(sj.tglbrk) : '-';
            const driver = sj.NamaSupir || sj.NamaSopir || '-';
            const noPol  = sj.NoPolis || '-';
            const company = custMap[sj.Cust_ID] || sj.Cust_ID;
            const projId  = sj.Projc_ID || '';
            const noSj    = sj.no_sj || '-';
            const id      = sj.id || sj.no_sj || '';

            const statusBadge = sj.tglterima
                ? `<span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-[11px] font-bold bg-gradient-to-r from-emerald-50 to-emerald-100/80 text-emerald-700 border border-emerald-200/60 shadow-sm shadow-emerald-100/50">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Terkirim
                   </span>`
                : `<span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-[11px] font-bold bg-gradient-to-r from-blue-50 to-blue-100/80 text-blue-700 border border-blue-200/60 shadow-sm shadow-blue-100/50">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Proses
                   </span>`;

            html += `
            <tr class="sj-row border-b border-b1/20 group" style="animation: cardSlideIn 0.4s cubic-bezier(0.16,1,0.3,1) ${0.05 * i}s forwards; opacity: 0;">
                <td class="px-6 py-4 text-[12px] text-ink-4">${rowNum}</td>
                <td class="px-6 py-4">
                    <span class="text-[13px] font-semibold text-ink group-hover:text-red-700 transition-colors">${escHtml(noSj)}</span>
                </td>
                <td class="px-6 py-4">
                    <div>
                        <p class="text-[13px] font-medium text-ink">${escHtml(company)}</p>
                        <p class="text-[11px] text-ink-4 mt-0.5">${escHtml(projId)}</p>
                    </div>
                </td>
                <td class="px-6 py-4 hidden md:table-cell">
                    <span class="text-[13px] text-ink-3">${tglBrk}</span>
                </td>
                <td class="px-6 py-4 hidden lg:table-cell">
                    <span class="text-[13px] text-ink-3">${escHtml(driver)}</span>
                </td>
                <td class="px-6 py-4 hidden lg:table-cell">
                    <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-[11px] font-semibold bg-gradient-to-r from-gray-50 to-gray-100 text-ink-3 border border-gray-200/60">
                        ${escHtml(noPol)}
                    </span>
                </td>
                <td class="px-6 py-4">${statusBadge}</td>
                <td class="px-6 py-4">
                    <div class="flex items-center justify-end">
                        <a href="${SHOW_URL}/${encodeURIComponent(id)}" title="Lihat detail"
                            class="action-btn w-9 h-9 rounded-xl flex items-center justify-center text-ink-4 hover:bg-violet-50 hover:text-violet-600 border border-transparent hover:border-violet-100">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                        </a>
                    </div>
                </td>
            </tr>`;
        });

        tbody.innerHTML = html;
    }

    function renderPagination(pag) {
        if (pag.last_page <= 1) {
            pagination.classList.add('hidden');
            return;
        }
        pagination.classList.remove('hidden');

        let html = '';
        // Prev
        html += `<button class="pagination-btn text-ink-3" ${pag.current_page <= 1 ? 'disabled' : ''} data-page="${pag.current_page - 1}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                 </button>`;

        // Pages
        const start = Math.max(1, pag.current_page - 2);
        const end   = Math.min(pag.last_page, pag.current_page + 2);
        if (start > 1) {
            html += `<button class="pagination-btn text-ink-3" data-page="1">1</button>`;
            if (start > 2) html += `<span class="px-1 text-ink-4 text-[13px]">…</span>`;
        }
        for (let p = start; p <= end; p++) {
            html += `<button class="pagination-btn ${p === pag.current_page ? 'active' : 'text-ink-3'}" data-page="${p}">${p}</button>`;
        }
        if (end < pag.last_page) {
            if (end < pag.last_page - 1) html += `<span class="px-1 text-ink-4 text-[13px]">…</span>`;
            html += `<button class="pagination-btn text-ink-3" data-page="${pag.last_page}">${pag.last_page}</button>`;
        }

        // Next
        html += `<button class="pagination-btn text-ink-3" ${pag.current_page >= pag.last_page ? 'disabled' : ''} data-page="${pag.current_page + 1}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                 </button>`;

        pagBtns.innerHTML = html;

        // Bind click
        pagBtns.querySelectorAll('button[data-page]').forEach(btn => {
            btn.addEventListener('click', () => {
                if (!btn.disabled) fetchData(parseInt(btn.dataset.page));
            });
        });
    }

    function renderFooter(pag) {
        if (!pag.from) {
            footerInfo.innerHTML = 'Tidak ada data';
            return;
        }
        footerInfo.innerHTML = `Menampilkan <span class="font-semibold text-ink-3">${pag.from}</span> - <span class="font-semibold text-ink-3">${pag.to}</span> dari <span class="font-semibold text-ink-3">${pag.total}</span> surat jalan`;
    }

    // ── UI states ───────────────────────────────────────────────────────
    function showPlaceholder() {
        document.getElementById('stat-total').textContent    = '0';
        document.getElementById('stat-terkirim').textContent = '0';
        document.getElementById('stat-proses').textContent   = '0';
        pagination.classList.add('hidden');
        footerInfo.innerHTML = 'Pilih customer untuk menampilkan data';
        tbody.innerHTML = `
            <tr id="sj-placeholder">
                <td colspan="8" class="px-6 py-16 text-center">
                    <div class="flex flex-col items-center">
                        <div class="w-16 h-16 bg-gradient-to-br from-red-50 to-red-100 rounded-2xl flex items-center justify-center mb-4 shadow-inner">
                            <svg class="w-7 h-7 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                        </div>
                        <p class="text-[14px] font-semibold text-ink-2">Silakan pilih customer terlebih dahulu</p>
                        <p class="text-[12px] text-ink-4 mt-1 max-w-xs">Pilih nama customer dari dropdown di atas untuk menampilkan data surat jalan.</p>
                    </div>
                </td>
            </tr>`;
    }

    function showLoading() {
        tbody.innerHTML = `
            <tr>
                <td colspan="8" class="px-6 py-16 text-center">
                    <div class="flex flex-col items-center">
                        <div class="loading-spinner mb-4"></div>
                        <p class="text-[13px] text-ink-4">Memuat data surat jalan...</p>
                    </div>
                </td>
            </tr>`;
    }

    function showError() {
        tbody.innerHTML = `
            <tr>
                <td colspan="8" class="px-6 py-16 text-center">
                    <div class="flex flex-col items-center">
                        <div class="w-16 h-16 bg-gradient-to-br from-red-100 to-red-50 rounded-2xl flex items-center justify-center mb-4 shadow-inner">
                            <svg class="w-7 h-7 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                            </svg>
                        </div>
                        <p class="text-[14px] font-semibold text-ink-2">Gagal memuat data</p>
                        <p class="text-[12px] text-ink-4 mt-1">Terjadi kesalahan saat mengambil data. Silakan coba lagi.</p>
                    </div>
                </td>
            </tr>`;
    }

    function toggleResetBtn() {
        const hasFilters = elSearch.value || elStatus.value || elDateFrom.value || elDateTo.value;
        btnReset.classList.toggle('hidden', !hasFilters);
    }

    // ── Utilities ───────────────────────────────────────────────────────
    function formatDate(dateStr) {
        if (!dateStr) return '-';
        const months = ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
        const d = new Date(dateStr);
        if (isNaN(d)) return dateStr;
        return d.getDate().toString().padStart(2, '0') + ' ' + months[d.getMonth()] + ' ' + d.getFullYear();
    }

    function escHtml(str) {
        if (!str) return '';
        const div = document.createElement('div');
        div.textContent = str;
        return div.innerHTML;
    }

    // ── Event bindings ──────────────────────────────────────────────────
    elPerusahaan.addEventListener('change', () => fetchData(1));

    btnFilter.addEventListener('click', () => fetchData(1));

    btnReset.addEventListener('click', () => {
        elSearch.value   = '';
        elStatus.value   = '';
        elDateFrom.value = '';
        elDateTo.value   = '';
        fetchData(1);
    });

    // Debounce search input
    elSearch.addEventListener('input', () => {
        if (!elPerusahaan.value) return;
        clearTimeout(debounceTimer);
        debounceTimer = setTimeout(() => fetchData(1), 400);
    });

    // Auto-fetch on status change
    elStatus.addEventListener('change', () => {
        if (elPerusahaan.value) fetchData(1);
    });
});
</script>
@endpush