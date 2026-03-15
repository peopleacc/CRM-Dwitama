{{-- resources/views/pages/dashboard.blade.php --}}
@extends('layouts.app')

@section('title', 'Dashboard — Dwitama CRM')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Ringkasan aktivitas bisnis Anda')

@section('content')
<div class="space-y-5">

    {{-- ── Welcome Banner ── --}}
    <div class="opacity-0 animate-fu1 relative rounded-2xl overflow-hidden min-h-[130px]" style="background: linear-gradient(135deg, #0F1117 0%, #1A1A2E 40%, #C41E1E 100%);">

        {{-- Grid texture --}}
        <div class="absolute inset-0 opacity-[0.04]"
            style="background-image: linear-gradient(#fff 1px,transparent 1px),linear-gradient(90deg,#fff 1px,transparent 1px);background-size:32px 32px;"></div>

        {{-- Radial glow --}}
        <div class="absolute right-0 top-0 bottom-0 w-2/3 bg-gradient-to-l from-red-500/20 via-red-500/5 to-transparent"></div>
        <div class="absolute right-1/4 top-1/2 -translate-y-1/2 w-64 h-64 bg-red-500/10 rounded-full blur-3xl"></div>

        <div class="relative z-10 px-7 py-6 flex items-center justify-between">
            <div class="flex items-center gap-5">
                {{-- Avatar --}}
                <div class="w-14 h-14 rounded-2xl bg-white/10 border border-white/10 backdrop-blur-sm flex items-center justify-center text-white text-[18px] font-semibold">
                    {{ strtoupper(substr(Auth::user()->name ?? 'AD', 0, 2)) }}
                </div>
                <div>
                    <p class="text-[10px] tracking-[0.12em] uppercase text-white/35 font-medium">
                        Selamat Datang Kembali
                    </p>
                    <h2 class="text-[24px] font-semibold text-white mt-0.5 leading-none tracking-tight">
                        {{ Auth::user()->name ?? 'Administrator' }}
                    </h2>
                    <p class="text-[12px] text-white/40 mt-1.5 flex items-center gap-2">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        {{ \Carbon\Carbon::now()->locale('id')->isoFormat('dddd, D MMMM Y') }}
                    </p>
                </div>
            </div>
            <div class="hidden sm:flex items-center gap-3">
                <div class="bg-white/[0.07] border border-white/[0.08] rounded-xl px-6 py-3.5 text-center backdrop-blur-sm hover:bg-white/[0.1] transition-all duration-300 cursor-default">
                    <p class="text-[24px] text-white font-semibold leading-none">{{ $todayDocs ?? 12 }}</p>
                    <p class="text-[9px] uppercase tracking-[0.08em] text-white/35 mt-1.5 font-medium">Dokumen Hari Ini</p>
                </div>
                <div class="bg-white/[0.07] border border-white/[0.08] rounded-xl px-6 py-3.5 text-center backdrop-blur-sm hover:bg-white/[0.1] transition-all duration-300 cursor-default">
                    <p class="text-[24px] text-white font-semibold leading-none">{{ $pendingInvoice ?? 5 }}</p>
                    <p class="text-[9px] uppercase tracking-[0.08em] text-white/35 mt-1.5 font-medium">Invoice Pending</p>
                </div>
            </div>
        </div>
    </div>

    {{-- ── Stat Cards ── --}}
    <div class="opacity-0 animate-fu2 grid grid-cols-2 lg:grid-cols-4 gap-4">
        @php
            $stats = [
                ['label' => 'Total Surat Jalan', 'value' => $totalSJ ?? 248, 'change' => '+12%', 'up' => true,
                 'icon'  => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01',
                 'gradient' => 'from-blue-500 to-blue-600', 'bg' => 'bg-blue-50', 'text' => 'text-blue-600'],
                ['label' => 'Surat Kembali',     'value' => $totalSK ?? 186, 'change' => '+8%',  'up' => true,
                 'icon'  => 'M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6',
                 'gradient' => 'from-emerald-500 to-emerald-600', 'bg' => 'bg-emerald-50', 'text' => 'text-emerald-600'],
                ['label' => 'Invoice Aktif',      'value' => $totalInvoice ?? 94, 'change' => '-3%',  'up' => false,
                 'icon'  => 'M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2z',
                 'gradient' => 'from-amber-500 to-orange-500', 'bg' => 'bg-amber-50', 'text' => 'text-amber-600'],
                ['label' => 'Berita Acara',       'value' => $totalBA ?? 57,  'change' => '+5%',  'up' => true,
                 'icon'  => 'M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9.5a2 2 0 00-2-2h-2',
                 'gradient' => 'from-violet-500 to-purple-600', 'bg' => 'bg-violet-50', 'text' => 'text-violet-600'],
            ];
        @endphp

        @foreach($stats as $s)
            <div class="bg-white border border-b1/50 rounded-2xl p-5 hover:-translate-y-1 hover:shadow-xl hover:shadow-black/[0.04] transition-all duration-300 group cursor-default">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-10 h-10 bg-gradient-to-br {{ $s['gradient'] }} rounded-xl flex items-center justify-center shadow-lg shadow-black/10 group-hover:scale-110 transition-transform duration-300">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="{{ $s['icon'] }}"/>
                        </svg>
                    </div>
                    <span class="text-[10px] font-semibold px-2.5 py-1 rounded-full flex items-center gap-1
                        {{ $s['up'] ? 'bg-emerald-50 text-emerald-600' : 'bg-amber-50 text-amber-600' }}">
                        @if($s['up'])
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 15l7-7 7 7"/></svg>
                        @else
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/></svg>
                        @endif
                        {{ $s['change'] }}
                    </span>
                </div>
                <p class="text-[28px] font-bold text-ink leading-none tracking-tight">
                    {{ number_format($s['value']) }}
                </p>
                <p class="text-[12px] text-ink-4 mt-1.5 font-medium">{{ $s['label'] }}</p>
            </div>
        @endforeach
    </div>

    {{-- ── Bottom Row ── --}}
    <div class="opacity-0 animate-fu3 grid grid-cols-1 lg:grid-cols-3 gap-5">

        {{-- Recent Docs --}}
        <div class="lg:col-span-2 bg-white border border-b1/50 rounded-2xl p-6">
            <div class="flex items-center justify-between mb-5">
                <div>
                    <h3 class="text-[15px] font-semibold text-ink">Dokumen Terbaru</h3>
                    <p class="text-[11px] text-ink-4 mt-0.5">Aktivitas dokumen terakhir</p>
                </div>
                <a href="#" class="text-[12px] text-brand font-medium hover:text-brand-dark transition-colors flex items-center gap-1 bg-brand-pale px-3 py-1.5 rounded-lg hover:bg-brand-soft">
                    Lihat semua
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>

            @php
                $recentDocs = $recentDocs ?? [
                    ['no' => 'SJ-2025-0248',  'customer' => 'PT Maju Bersama',  'date' => 'Hari ini',    'status' => 'Terkirim', 'color' => 'bg-emerald-50 text-emerald-700 border border-emerald-100'],
                    ['no' => 'INV-2025-0094', 'customer' => 'CV Cahaya Abadi',  'date' => 'Hari ini',    'status' => 'Pending',  'color' => 'bg-amber-50 text-amber-700 border border-amber-100'],
                    ['no' => 'SK-2025-0186',  'customer' => 'PT Sinar Jaya',    'date' => 'Kemarin',     'status' => 'Proses',   'color' => 'bg-blue-50 text-blue-700 border border-blue-100'],
                    ['no' => 'BA-2025-0057',  'customer' => 'PT Global Indo',   'date' => 'Kemarin',     'status' => 'Selesai',  'color' => 'bg-emerald-50 text-emerald-700 border border-emerald-100'],
                    ['no' => 'SJ-2025-0247',  'customer' => 'UD Makmur Sejati', 'date' => '2 hari lalu', 'status' => 'Terkirim', 'color' => 'bg-emerald-50 text-emerald-700 border border-emerald-100'],
                ];
            @endphp

            <div class="space-y-1">
                @foreach($recentDocs as $doc)
                    <div class="flex items-center justify-between py-3 px-3 rounded-xl hover:bg-s2/80 transition-all duration-200 group cursor-default">
                        <div class="flex items-center gap-3.5">
                            <div class="w-9 h-9 bg-gradient-to-br from-red-50 to-red-100 rounded-xl flex items-center justify-center flex-shrink-0 group-hover:scale-105 transition-transform">
                                <svg class="w-4 h-4 text-brand" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-[13px] font-semibold text-ink">{{ $doc['no'] }}</p>
                                <p class="text-[11px] text-ink-4">{{ $doc['customer'] }}</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="hidden sm:block text-[11px] text-ink-4">{{ $doc['date'] }}</span>
                            <span class="text-[10px] font-semibold px-2.5 py-1 rounded-lg {{ $doc['color'] }}">
                                {{ $doc['status'] }}
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Right Panel --}}
        <div class="flex flex-col gap-4">

            {{-- Progress --}}
            <div class="bg-white border border-b1/50 rounded-2xl p-6">
                <div class="flex items-center justify-between mb-5">
                    <h3 class="text-[15px] font-semibold text-ink">Progress Bulan Ini</h3>
                    <span class="text-[10px] font-medium text-ink-4 bg-s2 px-2.5 py-1 rounded-lg">Maret 2026</span>
                </div>
                @php
                    $progresses = [
                        ['label' => 'Surat Jalan',  'pct' => 72, 'gradient' => 'from-blue-500 to-blue-600'],
                        ['label' => 'Invoice',       'pct' => 58, 'gradient' => 'from-amber-500 to-orange-500'],
                        ['label' => 'Surat Kembali', 'pct' => 84, 'gradient' => 'from-emerald-500 to-emerald-600'],
                    ];
                @endphp
                @foreach($progresses as $p)
                    <div class="mb-4 last:mb-0">
                        <div class="flex justify-between mb-2">
                            <span class="text-[12px] text-ink-3 font-medium">{{ $p['label'] }}</span>
                            <span class="text-[12px] font-bold text-ink bg-s2 px-2 py-0.5 rounded-md">{{ $p['pct'] }}%</span>
                        </div>
                        <div class="h-2 bg-s3 rounded-full overflow-hidden">
                            <div class="h-2 bg-gradient-to-r {{ $p['gradient'] }} rounded-full transition-all duration-700 ease-out shadow-sm"
                                style="width:{{ $p['pct'] }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Info Cepat --}}
            <div class="bg-white border border-b1/50 rounded-2xl p-6">
                <h3 class="text-[15px] font-semibold text-ink mb-4">Info Cepat</h3>
                <div class="space-y-1">
                    <div class="flex items-center justify-between py-2.5 px-3 rounded-xl hover:bg-s2/80 transition-all duration-200 cursor-default">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 bg-red-50 rounded-lg flex items-center justify-center">
                                <span class="w-2 h-2 rounded-full bg-red-500 animate-pulse"></span>
                            </div>
                            <span class="text-[12px] text-ink-3 font-medium">Invoice jatuh tempo</span>
                        </div>
                        <span class="text-[12px] font-bold text-ink bg-red-50 text-red-600 px-2.5 py-1 rounded-lg">{{ $dueSoon ?? 3 }}</span>
                    </div>
                    <div class="flex items-center justify-between py-2.5 px-3 rounded-xl hover:bg-s2/80 transition-all duration-200 cursor-default">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 bg-amber-50 rounded-lg flex items-center justify-center">
                                <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                            </div>
                            <span class="text-[12px] text-ink-3 font-medium">Perlu tindak lanjut</span>
                        </div>
                        <span class="text-[12px] font-bold text-ink bg-amber-50 text-amber-600 px-2.5 py-1 rounded-lg">{{ $followUp ?? 7 }}</span>
                    </div>
                    <div class="flex items-center justify-between py-2.5 px-3 rounded-xl hover:bg-s2/80 transition-all duration-200 cursor-default">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 bg-emerald-50 rounded-lg flex items-center justify-center">
                                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                            </div>
                            <span class="text-[12px] text-ink-3 font-medium">Selesai minggu ini</span>
                        </div>
                        <span class="text-[12px] font-bold text-ink bg-emerald-50 text-emerald-600 px-2.5 py-1 rounded-lg">{{ $doneWeek ?? 24 }}</span>
                    </div>
                </div>
            </div>

        </div>
    </div>

</div>
@endsection