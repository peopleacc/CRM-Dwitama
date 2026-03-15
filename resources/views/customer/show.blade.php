{{-- resources/views/customer/show.blade.php --}}
@extends('layouts.app')
@section('title', $customer->Company . ' — Detail Customer')
@section('page-title', 'Detail Customer')
@section('page-subtitle', $customer->Company)

@push('styles')
<style>
    @keyframes cardSlideIn{0%{opacity:0;transform:translateY(20px) scale(.97)}100%{opacity:1;transform:translateY(0) scale(1)}}
    .card-animate{animation:cardSlideIn .5s cubic-bezier(.16,1,.3,1) forwards;opacity:0}
    .info-label{font-size:10px;text-transform:uppercase;letter-spacing:.08em;color:rgba(0,0,0,.35);font-weight:700;margin-bottom:4px}
    .info-value{font-size:14px;font-weight:600;color:#1a1a1a}
    .section-title{font-size:15px;font-weight:700;color:#1a1a1a;display:flex;align-items:center;gap:8px}
    .sj-row{transition:all .25s}.sj-row:hover{background:linear-gradient(90deg,rgba(196,30,30,.02),rgba(196,30,30,.04),rgba(196,30,30,.02))}
    .tag{display:inline-flex;align-items:center;padding:4px 12px;border-radius:12px;font-size:11px;font-weight:700}
</style>
@endpush

@section('content')
<div class="space-y-6">
    {{-- Back Button --}}
    <div class="card-animate" style="animation-delay:.02s">
        <a href="{{ route('customer.index') }}" class="inline-flex items-center gap-2 text-[13px] text-ink-4 hover:text-red-600 transition-colors font-medium">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Kembali ke daftar customer
        </a>
    </div>

    {{-- Customer Info Card --}}
    <div class="card-animate bg-white rounded-2xl border border-b1/40 overflow-hidden shadow-sm" style="animation-delay:.05s">
        <div class="relative px-4 sm:px-6 py-5 border-b border-b1/30 bg-gradient-to-r from-red-50/40 to-transparent">
            <div class="flex flex-wrap items-center gap-3 sm:gap-4">
                <div class="w-12 h-12 sm:w-14 sm:h-14 rounded-2xl bg-gradient-to-br from-red-500 to-red-700 flex items-center justify-center text-white text-base sm:text-lg font-bold shadow-lg shadow-red-500/20 flex-shrink-0">
                    {{ strtoupper(substr($customer->Company, 0, 2)) }}
                </div>
                <div class="flex-1 min-w-0">
                    <h2 class="text-[16px] sm:text-[18px] font-bold text-ink truncate">{{ $customer->Company }}</h2>
                    <p class="text-[12px] text-ink-4 mt-0.5">ID: <span class="font-mono bg-gray-100 px-1.5 py-0.5 rounded">{{ $customer->Cust_id }}</span></p>
                </div>
                <div class="sm:ml-auto">
                    @if($customer->status == 'Active')
                        <span class="tag bg-gradient-to-r from-emerald-50 to-emerald-100/80 text-emerald-700 border border-emerald-200/60">Active</span>
                    @else
                        <span class="tag bg-gradient-to-r from-gray-50 to-gray-100/80 text-gray-600 border border-gray-200/60">{{ $customer->status ?: 'N/A' }}</span>
                    @endif
                </div>
            </div>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 p-4 sm:p-6">
            <div><p class="info-label">Alamat</p><p class="info-value text-[13px]">{{ $customer->alamat ?: '-' }}</p></div>
            <div><p class="info-label">Kota</p><p class="info-value">{{ $customer->city ?: '-' }}</p></div>
            <div><p class="info-label">Telepon</p><p class="info-value">{{ $customer->Phone ?: '-' }}</p></div>
            <div><p class="info-label">NPWP</p><p class="info-value text-[13px]">{{ $customer->NPWP ?: '-' }}</p></div>
            <div><p class="info-label">Kode Pos</p><p class="info-value">{{ $customer->Poscode ?: '-' }}</p></div>
            <div><p class="info-label">Cabang</p><p class="info-value">{{ $customer->cabang ?: '-' }}</p></div>
            <div><p class="info-label">Jenis Customer</p><p class="info-value">{{ $customer->jns_customer ?: '-' }}</p></div>
        </div>
    </div>

    {{-- PO / Project List --}}
    <div class="card-animate bg-white rounded-2xl border border-b1/40 overflow-hidden shadow-sm" style="animation-delay:.1s">
        <div class="px-6 py-4 border-b border-b1/30 flex items-center justify-between">
            <h3 class="section-title"><svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>Data PO / Project</h3>
            <span class="text-[11px] font-bold bg-red-50 text-red-600 px-3 py-1 rounded-full">{{ $poList->count() }} data</span>
        </div>
        <div class="overflow-x-auto"><table class="w-full"><thead><tr class="bg-gradient-to-r from-gray-50/90 to-gray-50/50 border-b border-b1/50">
            <th class="text-left px-6 py-3 text-[10px] tracking-[0.08em] uppercase text-ink-4 font-bold">No</th>
            <th class="text-left px-6 py-3 text-[10px] tracking-[0.08em] uppercase text-ink-4 font-bold">No. PO</th>
            <th class="text-left px-6 py-3 text-[10px] tracking-[0.08em] uppercase text-ink-4 font-bold">Project</th>
            <th class="text-left px-6 py-3 text-[10px] tracking-[0.08em] uppercase text-ink-4 font-bold hidden md:table-cell">Lokasi</th>
            <th class="text-left px-6 py-3 text-[10px] tracking-[0.08em] uppercase text-ink-4 font-bold hidden lg:table-cell">Tgl Mulai</th>
            <th class="text-left px-6 py-3 text-[10px] tracking-[0.08em] uppercase text-ink-4 font-bold">Status</th>
        </tr></thead><tbody>
            @forelse($poList as $i => $po)
            <tr class="sj-row border-b border-b1/20">
                <td class="px-6 py-3 text-[12px] text-ink-4">{{ $i + 1 }}</td>
                <td class="px-6 py-3"><span class="text-[13px] font-semibold text-ink">{{ $po->No_PO ?: '-' }}</span><br><span class="text-[11px] text-ink-4">{{ $po->Nama_PO ?: '' }}</span></td>
                <td class="px-6 py-3"><span class="text-[13px] font-medium text-ink">{{ $po->ProjectName ?: '-' }}</span><br><span class="text-[11px] text-ink-4">{{ $po->project_title ?: '' }}</span></td>
                <td class="px-6 py-3 hidden md:table-cell text-[13px] text-ink-3">{{ $po->Lokasi ?: '-' }}</td>
                <td class="px-6 py-3 hidden lg:table-cell text-[13px] text-ink-3">{{ $po->TGLMULAI ? \Carbon\Carbon::parse($po->TGLMULAI)->format('d M Y') : '-' }}</td>
                <td class="px-6 py-3">
                    @if($po->Status == 'Active')<span class="tag bg-gradient-to-r from-emerald-50 to-emerald-100/80 text-emerald-700 border border-emerald-200/60">Active</span>
                    @else<span class="tag bg-gradient-to-r from-gray-50 to-gray-100/80 text-gray-600 border border-gray-200/60">{{ $po->Status ?: '-' }}</span>@endif
                </td>
            </tr>
            @empty
            <tr><td colspan="6" class="px-6 py-10 text-center text-[13px] text-ink-4">Belum ada data PO / Project</td></tr>
            @endforelse
        </tbody></table></div>
    </div>

    {{-- PIC Section --}}
    <div class="card-animate bg-white rounded-2xl border border-b1/40 overflow-hidden shadow-sm" style="animation-delay:.15s">
        <div class="px-6 py-4 border-b border-b1/30 flex items-center justify-between">
            <h3 class="section-title"><svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>PIC Customer</h3>
            <button onclick="document.getElementById('pic-form').classList.toggle('hidden')" class="flex items-center gap-1.5 px-4 py-2 rounded-xl text-[12px] font-semibold bg-gradient-to-r from-red-600 to-red-700 text-white hover:from-red-700 hover:to-red-800 transition-all shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>Tambah PIC
            </button>
        </div>

        {{-- Add PIC Form (hidden by default) --}}
        <div id="pic-form" class="hidden border-b border-b1/30 bg-gray-50/50 px-6 py-5">
            @if(session('success'))<div class="mb-4 px-4 py-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-[13px] font-medium">{{ session('success') }}</div>@endif
            @if($errors->any())<div class="mb-4 px-4 py-3 rounded-xl bg-red-50 border border-red-200 text-red-700 text-[13px]">@foreach($errors->all() as $e)<p>{{ $e }}</p>@endforeach</div>@endif
            <form method="POST" action="{{ route('customer.storePic', $customer->Cust_id) }}">
                @csrf
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mb-4">
                    <div><label class="info-label">Nama <span class="text-red-500">*</span></label><input type="text" name="nama" required class="w-full px-3.5 py-2.5 text-[13px] border border-b1/60 rounded-xl focus:outline-none focus:border-red-400 focus:ring-2 focus:ring-red-100 bg-white" placeholder="Nama lengkap PIC"></div>
                    <div><label class="info-label">Jabatan</label><input type="text" name="jabatan" class="w-full px-3.5 py-2.5 text-[13px] border border-b1/60 rounded-xl focus:outline-none focus:border-red-400 focus:ring-2 focus:ring-red-100 bg-white" placeholder="Jabatan"></div>
                    <div><label class="info-label">Email</label><input type="email" name="email" class="w-full px-3.5 py-2.5 text-[13px] border border-b1/60 rounded-xl focus:outline-none focus:border-red-400 focus:ring-2 focus:ring-red-100 bg-white" placeholder="email@contoh.com"></div>
                    <div><label class="info-label">Telepon 1</label><input type="text" name="telp" class="w-full px-3.5 py-2.5 text-[13px] border border-b1/60 rounded-xl focus:outline-none focus:border-red-400 focus:ring-2 focus:ring-red-100 bg-white" placeholder="08xxxxxxxxxx"></div>
                    <div><label class="info-label">Telepon 2</label><input type="text" name="telp1" class="w-full px-3.5 py-2.5 text-[13px] border border-b1/60 rounded-xl focus:outline-none focus:border-red-400 focus:ring-2 focus:ring-red-100 bg-white" placeholder="Opsional"></div>
                </div>
                <div class="flex gap-2">
                    <button type="submit" class="px-5 py-2.5 rounded-xl text-[13px] font-semibold bg-gradient-to-r from-red-600 to-red-700 text-white hover:from-red-700 hover:to-red-800 transition-all">Simpan PIC</button>
                    <button type="button" onclick="document.getElementById('pic-form').classList.add('hidden')" class="px-5 py-2.5 rounded-xl text-[13px] font-medium text-ink-4 hover:bg-gray-100 border border-b1/60 transition-all">Batal</button>
                </div>
            </form>
        </div>

        {{-- PIC List --}}
        <div class="overflow-x-auto"><table class="w-full"><thead><tr class="bg-gradient-to-r from-gray-50/90 to-gray-50/50 border-b border-b1/50">
            <th class="text-left px-6 py-3 text-[10px] tracking-[0.08em] uppercase text-ink-4 font-bold">No</th>
            <th class="text-left px-6 py-3 text-[10px] tracking-[0.08em] uppercase text-ink-4 font-bold">Nama</th>
            <th class="text-left px-6 py-3 text-[10px] tracking-[0.08em] uppercase text-ink-4 font-bold">Jabatan</th>
            <th class="text-left px-6 py-3 text-[10px] tracking-[0.08em] uppercase text-ink-4 font-bold hidden md:table-cell">Email</th>
            <th class="text-left px-6 py-3 text-[10px] tracking-[0.08em] uppercase text-ink-4 font-bold hidden lg:table-cell">Telepon</th>
            <th class="text-right px-6 py-3 text-[10px] tracking-[0.08em] uppercase text-ink-4 font-bold">Aksi</th>
        </tr></thead><tbody>
            @forelse($picList as $i => $pic)
            <tr class="sj-row border-b border-b1/20 group">
                <td class="px-6 py-3 text-[12px] text-ink-4">{{ $i + 1 }}</td>
                <td class="px-6 py-3"><div class="flex items-center gap-3"><div class="w-8 h-8 rounded-full bg-gradient-to-br from-blue-400 to-blue-600 flex items-center justify-center text-white text-[10px] font-bold flex-shrink-0">{{ strtoupper(substr($pic->nama, 0, 2)) }}</div><span class="text-[13px] font-semibold text-ink">{{ $pic->nama }}</span></div></td>
                <td class="px-6 py-3 text-[13px] text-ink-3">{{ $pic->jabatan ?: '-' }}</td>
                <td class="px-6 py-3 hidden md:table-cell text-[13px] text-ink-3">{{ $pic->email ?: '-' }}</td>
                <td class="px-6 py-3 hidden lg:table-cell text-[13px] text-ink-3">{{ $pic->telp ?: '-' }}@if($pic->telp1) / {{ $pic->telp1 }}@endif</td>
                <td class="px-6 py-3"><div class="flex justify-end"><form method="POST" action="{{ route('customer.destroyPic', [$customer->Cust_id, $pic->id]) }}" onsubmit="return confirm('Hapus PIC ini?')">@csrf @method('DELETE')<button type="submit" class="action-btn w-8 h-8 rounded-lg flex items-center justify-center text-ink-4 hover:bg-red-50 hover:text-red-500" title="Hapus"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg></button></form></div></td>
            </tr>
            @empty
            <tr><td colspan="6" class="px-6 py-10 text-center text-[13px] text-ink-4">Belum ada PIC — klik "Tambah PIC" untuk menambahkan.</td></tr>
            @endforelse
        </tbody></table></div>
    </div>
</div>

@if(session('success'))
<script>document.addEventListener('DOMContentLoaded',()=>{document.getElementById('pic-form')?.classList.remove('hidden')})</script>
@endif
@endsection
