{{-- resources/views/invoice/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Invoice — Dwitama CRM')
@section('page-title', 'Invoice')
@section('page-subtitle', 'Kelola semua invoice dan tagihan')

@push('styles')
<style>
    @keyframes cardSlideIn{0%{opacity:0;transform:translateY(20px) scale(.97)}100%{opacity:1;transform:translateY(0) scale(1)}}
    @keyframes spin{to{transform:rotate(360deg)}}
    .card-animate{animation:cardSlideIn .5s cubic-bezier(.16,1,.3,1) forwards;opacity:0}
    .stat-card{position:relative;overflow:hidden}.stat-card::before{content:'';position:absolute;top:0;left:0;right:0;height:3px;border-radius:999px}
    .stat-card-brand::before{background:linear-gradient(90deg,#C41E1E,#ef4444)}.stat-card-emerald::before{background:linear-gradient(90deg,#059669,#34d399)}.stat-card-blue::before{background:linear-gradient(90deg,#2563eb,#60a5fa)}.stat-card-amber::before{background:linear-gradient(90deg,#d97706,#fbbf24)}
    .sj-row{transition:all .25s}.sj-row:hover{background:linear-gradient(90deg,rgba(196,30,30,.02),rgba(196,30,30,.04),rgba(196,30,30,.02))}
    .action-btn{transition:all .2s;opacity:.6}.sj-row:hover .action-btn{opacity:1}
    .search-glow:focus-within{box-shadow:0 0 0 3px rgba(196,30,30,.08)}
    .table-wrapper{background:linear-gradient(180deg,#fff,#fafaf9)}
    .loading-spinner{width:24px;height:24px;border:3px solid #e5e7eb;border-top-color:#C41E1E;border-radius:50%;animation:spin .7s linear infinite}
    .pg-btn{min-width:36px;height:36px;display:inline-flex;align-items:center;justify-content:center;border-radius:10px;font-size:13px;font-weight:600;transition:all .2s;border:1px solid transparent}
    .pg-btn:hover:not(.active):not(:disabled){background:#f3f4f6;border-color:#e5e7eb}
    .pg-btn.active{background:linear-gradient(135deg,#C41E1E,#ef4444);color:#fff;box-shadow:0 2px 8px rgba(196,30,30,.25)}
    .pg-btn:disabled{opacity:.4;cursor:not-allowed}
</style>
@endpush

@section('content')
<div class="space-y-6">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="card-animate stat-card stat-card-brand bg-white rounded-2xl border border-b1/40 p-5 shadow-sm" style="animation-delay:.05s"><div class="flex items-center justify-between"><div><p class="text-[11px] uppercase tracking-wider text-ink-4 font-semibold">Total Invoice</p><p class="text-[28px] font-bold text-ink leading-none mt-1.5" id="stat-total">0</p></div><div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-red-50 to-red-100 flex items-center justify-center"><svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2z"/></svg></div></div></div>
        <div class="card-animate stat-card stat-card-emerald bg-white rounded-2xl border border-b1/40 p-5 shadow-sm" style="animation-delay:.1s"><div class="flex items-center justify-between"><div><p class="text-[11px] uppercase tracking-wider text-ink-4 font-semibold">Lunas</p><p class="text-[28px] font-bold text-ink leading-none mt-1.5" id="stat-lunas">0</p></div><div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-emerald-50 to-emerald-100 flex items-center justify-center"><svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></div></div></div>
        <div class="card-animate stat-card stat-card-blue bg-white rounded-2xl border border-b1/40 p-5 shadow-sm" style="animation-delay:.15s"><div class="flex items-center justify-between"><div><p class="text-[11px] uppercase tracking-wider text-ink-4 font-semibold">Pending</p><p class="text-[28px] font-bold text-ink leading-none mt-1.5" id="stat-pending">0</p></div><div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-blue-50 to-blue-100 flex items-center justify-center"><svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></div></div></div>
        <div class="card-animate stat-card stat-card-amber bg-white rounded-2xl border border-b1/40 p-5 shadow-sm" style="animation-delay:.2s"><div class="flex items-center justify-between"><div><p class="text-[11px] uppercase tracking-wider text-ink-4 font-semibold">Total Nilai</p><p class="text-[22px] font-bold text-ink leading-none mt-1.5" id="stat-nilai">Rp 0</p></div><div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-amber-50 to-amber-100 flex items-center justify-center"><svg class="w-5 h-5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></div></div></div>
    </div>
    <div class="card-animate bg-white rounded-2xl border border-b1/40 p-5 shadow-sm" style="animation-delay:.25s"><div class="flex flex-col lg:flex-row gap-3">
        <div class="search-glow relative flex items-center bg-white border border-b1/60 rounded-xl flex-1"><svg class="w-4 h-4 text-ink-4 absolute left-3.5 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg><input type="text" id="filter-search" placeholder="Cari no. invoice, project..." class="w-full pl-10 pr-4 py-2.5 text-[13px] bg-transparent text-ink placeholder-ink-4 focus:outline-none rounded-xl"></div>
        <select id="filter-perusahaan" class="px-4 py-2.5 text-[13px] text-ink bg-white border border-b1/60 rounded-xl cursor-pointer min-w-[180px]"><option value="">— Pilih Customer —</option>@foreach($perusahaans as $p)<option value="{{ $p->Cust_id }}">{{ $p->Company }}</option>@endforeach</select>
        <select id="filter-status" class="px-4 py-2.5 text-[13px] text-ink bg-white border border-b1/60 rounded-xl cursor-pointer min-w-[140px]"><option value="">Semua Status</option><option value="Lunas">Lunas</option><option value="Pending">Pending</option></select>
        <button type="button" id="btn-filter" class="flex items-center gap-2 px-5 py-2.5 rounded-xl text-[13px] font-semibold bg-gradient-to-r from-red-600 to-red-700 text-white hover:from-red-700 hover:to-red-800 transition-all"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>Filter</button>
    </div></div>
    <div class="card-animate table-wrapper rounded-2xl border border-b1/40 overflow-hidden shadow-sm" style="animation-delay:.3s"><div class="overflow-x-auto"><table class="w-full"><thead><tr class="bg-gradient-to-r from-gray-50/90 to-gray-50/50 border-b border-b1/50">
        <th class="text-left px-6 py-4 text-[10px] tracking-[0.08em] uppercase text-ink-4 font-bold">No</th>
        <th class="text-left px-6 py-4 text-[10px] tracking-[0.08em] uppercase text-ink-4 font-bold">No. Invoice</th>
        <th class="text-left px-6 py-4 text-[10px] tracking-[0.08em] uppercase text-ink-4 font-bold">Project</th>
        <th class="text-left px-6 py-4 text-[10px] tracking-[0.08em] uppercase text-ink-4 font-bold hidden md:table-cell">Tanggal</th>
        <th class="text-right px-6 py-4 text-[10px] tracking-[0.08em] uppercase text-ink-4 font-bold hidden lg:table-cell">Total</th>
        <th class="text-left px-6 py-4 text-[10px] tracking-[0.08em] uppercase text-ink-4 font-bold">Status</th>
        <th class="text-right px-6 py-4 text-[10px] tracking-[0.08em] uppercase text-ink-4 font-bold">Aksi</th>
    </tr></thead><tbody id="data-tbody"><tr><td colspan="7" class="px-6 py-16 text-center"><div class="flex flex-col items-center"><div class="w-16 h-16 bg-gradient-to-br from-red-50 to-red-100 rounded-2xl flex items-center justify-center mb-4 shadow-inner"><svg class="w-7 h-7 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2z"/></svg></div><p class="text-[14px] font-semibold text-ink-2">Silakan pilih customer terlebih dahulu</p></div></td></tr></tbody></table></div>
    <div id="pg-wrap" class="hidden px-6 py-4 border-t border-b1/30 bg-gray-50/40"><div class="flex items-center justify-center gap-1" id="pg-btns"></div></div>
    <div class="px-6 py-3 border-t border-b1/30 bg-gray-50/30 flex items-center justify-between"><p class="text-[11px] text-ink-4" id="footer-info">Pilih customer untuk menampilkan data</p><div class="flex items-center gap-1.5"><div class="w-2 h-2 rounded-full bg-emerald-400"></div><span class="text-[11px] text-ink-4">Sistem aktif</span></div></div></div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded',function(){
const U="{{route('invoice.data')}}",S="{{url('invoice')}}",tb=document.getElementById('data-tbody'),pw=document.getElementById('pg-wrap'),pb=document.getElementById('pg-btns'),fi=document.getElementById('footer-info');
const eC=document.getElementById('filter-perusahaan'),eS=document.getElementById('filter-search'),eSt=document.getElementById('filter-status');
function go(pg){pg=pg||1;if(!eC.value){reset();return;}loading();
const p=new URLSearchParams({cust_id:eC.value,page:pg});if(eS.value)p.set('search',eS.value);if(eSt.value)p.set('status',eSt.value);
fetch(U+'?'+p,{headers:{'Accept':'application/json','X-Requested-With':'XMLHttpRequest'}}).then(r=>r.json()).then(j=>{
document.getElementById('stat-total').textContent=j.stats.total;document.getElementById('stat-lunas').textContent=j.stats.lunas;document.getElementById('stat-pending').textContent=j.stats.pending;document.getElementById('stat-nilai').textContent='Rp '+Number(j.stats.total_nilai||0).toLocaleString('id-ID');
if(!j.data.length){tb.innerHTML='<tr><td colspan="7" class="px-6 py-16 text-center"><p class="text-[14px] font-semibold text-ink-2">Tidak ada data</p></td></tr>';pw.classList.add('hidden');fi.innerHTML='Tidak ada data';return;}
let h='';j.data.forEach((d,i)=>{const n=((j.pagination.current_page-1)*j.pagination.per_page)+i+1;const t='Rp '+Number(d.Total||0).toLocaleString('id-ID');const s=d.STATUS==='Lunas'?'<span class="inline-flex px-3 py-1.5 rounded-xl text-[11px] font-bold bg-gradient-to-r from-emerald-50 to-emerald-100/80 text-emerald-700 border border-emerald-200/60">Lunas</span>':'<span class="inline-flex px-3 py-1.5 rounded-xl text-[11px] font-bold bg-gradient-to-r from-amber-50 to-amber-100/80 text-amber-700 border border-amber-200/60">Pending</span>';
h+=`<tr class="sj-row border-b border-b1/20 group" style="animation:cardSlideIn .4s ${.05*i}s forwards;opacity:0"><td class="px-6 py-4 text-[12px] text-ink-4">${n}</td><td class="px-6 py-4"><span class="text-[13px] font-semibold text-ink group-hover:text-red-700">${x(d.No_Inv||d.Inv_id||'-')}</span></td><td class="px-6 py-4"><p class="text-[13px] font-medium text-ink">${x(d.ProjectName||'-')}</p><p class="text-[11px] text-ink-4">${x(d.project_title||'')}</p></td><td class="px-6 py-4 hidden md:table-cell text-[13px] text-ink-3">${fd(d.tglbuat)}</td><td class="px-6 py-4 hidden lg:table-cell text-right text-[13px] font-semibold text-ink">${t}</td><td class="px-6 py-4">${s}</td><td class="px-6 py-4"><div class="flex justify-end"><a href="${S}/${d.Inv_id||i}" class="action-btn w-9 h-9 rounded-xl flex items-center justify-center text-ink-4 hover:bg-violet-50 hover:text-violet-600"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg></a></div></td></tr>`;});
tb.innerHTML=h;pag(j.pagination);fi.innerHTML=`Menampilkan <b>${j.pagination.from}</b>-<b>${j.pagination.to}</b> dari <b>${j.pagination.total}</b>`;
}).catch(()=>{tb.innerHTML='<tr><td colspan="7" class="px-6 py-16 text-center"><p class="text-[14px] font-semibold text-ink-2">Gagal memuat data</p></td></tr>';});}
function pag(p){if(p.last_page<=1){pw.classList.add('hidden');return;}pw.classList.remove('hidden');let h='';h+=`<button class="pg-btn" ${p.current_page<=1?'disabled':''} data-p="${p.current_page-1}">‹</button>`;for(let i=Math.max(1,p.current_page-2);i<=Math.min(p.last_page,p.current_page+2);i++)h+=`<button class="pg-btn ${i===p.current_page?'active':''}" data-p="${i}">${i}</button>`;h+=`<button class="pg-btn" ${p.current_page>=p.last_page?'disabled':''} data-p="${p.current_page+1}">›</button>`;pb.innerHTML=h;pb.querySelectorAll('[data-p]').forEach(b=>b.addEventListener('click',()=>{if(!b.disabled)go(+b.dataset.p)}));}
function reset(){['stat-total','stat-lunas','stat-pending'].forEach(id=>document.getElementById(id).textContent='0');document.getElementById('stat-nilai').textContent='Rp 0';pw.classList.add('hidden');fi.innerHTML='Pilih customer';tb.innerHTML='<tr><td colspan="7" class="px-6 py-16 text-center"><p class="text-[14px] font-semibold text-ink-2">Silakan pilih customer terlebih dahulu</p></td></tr>';}
function loading(){tb.innerHTML='<tr><td colspan="7" class="px-6 py-16 text-center"><div class="loading-spinner mx-auto mb-3"></div><p class="text-[13px] text-ink-4">Memuat...</p></td></tr>';}
function fd(s){if(!s)return'-';const m=['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'],d=new Date(s);return isNaN(d)?s:d.getDate().toString().padStart(2,'0')+' '+m[d.getMonth()]+' '+d.getFullYear();}
function x(s){if(!s)return'';const d=document.createElement('div');d.textContent=s;return d.innerHTML;}
eC.addEventListener('change',()=>go(1));document.getElementById('btn-filter').addEventListener('click',()=>go(1));
let t;eS.addEventListener('input',()=>{if(!eC.value)return;clearTimeout(t);t=setTimeout(()=>go(1),400);});eSt.addEventListener('change',()=>{if(eC.value)go(1);});
});
</script>
@endpush
