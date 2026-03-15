{{-- resources/views/surat-kembali/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Surat Kembali — Dwitama CRM')
@section('page-title', 'Surat Kembali')
@section('page-subtitle', 'Kelola semua surat pengembalian barang')

@push('styles')
<style>
    @keyframes cardSlideIn { 0%{opacity:0;transform:translateY(20px) scale(.97)} 100%{opacity:1;transform:translateY(0) scale(1)} }
    @keyframes spin { to{transform:rotate(360deg)} }
    .card-animate{animation:cardSlideIn .5s cubic-bezier(.16,1,.3,1) forwards;opacity:0}
    .stat-card{position:relative;overflow:hidden}.stat-card::before{content:'';position:absolute;top:0;left:0;right:0;height:3px;border-radius:999px}
    .stat-card-brand::before{background:linear-gradient(90deg,#C41E1E,#ef4444)}.stat-card-emerald::before{background:linear-gradient(90deg,#059669,#34d399)}.stat-card-blue::before{background:linear-gradient(90deg,#2563eb,#60a5fa)}.stat-card-amber::before{background:linear-gradient(90deg,#d97706,#fbbf24)}
    .sj-row{transition:all .25s}.sj-row:hover{background:linear-gradient(90deg,rgba(196,30,30,.02),rgba(196,30,30,.04),rgba(196,30,30,.02))}
    .action-btn{transition:all .2s;opacity:.6}.sj-row:hover .action-btn{opacity:1}.action-btn:hover{transform:translateY(-1px)}
    .search-glow:focus-within{box-shadow:0 0 0 3px rgba(196,30,30,.08),0 1px 3px rgba(0,0,0,.06)}
    .table-wrapper{background:linear-gradient(180deg,#fff 0%,#fafaf9 100%)}
    .loading-spinner{width:24px;height:24px;border:3px solid #e5e7eb;border-top-color:#C41E1E;border-radius:50%;animation:spin .7s linear infinite}
    .pagination-btn{min-width:36px;height:36px;display:inline-flex;align-items:center;justify-content:center;border-radius:10px;font-size:13px;font-weight:600;transition:all .2s;border:1px solid transparent}
    .pagination-btn:hover:not(.active):not(:disabled){background:#f3f4f6;border-color:#e5e7eb}
    .pagination-btn.active{background:linear-gradient(135deg,#C41E1E,#ef4444);color:#fff;box-shadow:0 2px 8px rgba(196,30,30,.25)}
    .pagination-btn:disabled{opacity:.4;cursor:not-allowed}
</style>
@endpush

@section('content')
<div class="space-y-6">
    {{-- Stats --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        <div class="card-animate stat-card stat-card-brand bg-white rounded-2xl border border-b1/40 p-5 shadow-sm" style="animation-delay:.05s">
            <div class="flex items-center justify-between"><div><p class="text-[11px] uppercase tracking-wider text-ink-4 font-semibold">Total Surat Kembali</p><p class="text-[28px] font-bold text-ink leading-none mt-1.5" id="stat-total">0</p></div>
            <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-red-50 to-red-100 flex items-center justify-center"><svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"/></svg></div></div>
        </div>
        <div class="card-animate stat-card stat-card-emerald bg-white rounded-2xl border border-b1/40 p-5 shadow-sm" style="animation-delay:.1s">
            <div class="flex items-center justify-between"><div><p class="text-[11px] uppercase tracking-wider text-ink-4 font-semibold">Selesai</p><p class="text-[28px] font-bold text-ink leading-none mt-1.5" id="stat-selesai">0</p></div>
            <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-emerald-50 to-emerald-100 flex items-center justify-center"><svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></div></div>
        </div>
        <div class="card-animate stat-card stat-card-blue bg-white rounded-2xl border border-b1/40 p-5 shadow-sm" style="animation-delay:.15s">
            <div class="flex items-center justify-between"><div><p class="text-[11px] uppercase tracking-wider text-ink-4 font-semibold">Proses</p><p class="text-[28px] font-bold text-ink leading-none mt-1.5" id="stat-proses">0</p></div>
            <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-blue-50 to-blue-100 flex items-center justify-center"><svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></div></div>
        </div>
    </div>

    {{-- Filter --}}
    <div class="card-animate bg-white rounded-2xl border border-b1/40 p-5 shadow-sm" style="animation-delay:.2s">
        <div class="flex flex-col lg:flex-row gap-3">
            <div class="search-glow relative flex items-center bg-white border border-b1/60 rounded-xl flex-1">
                <svg class="w-4 h-4 text-ink-4 absolute left-3.5 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                <input type="text" id="filter-search" placeholder="Cari no. kembali, keterangan..." class="w-full pl-10 pr-4 py-2.5 text-[13px] bg-transparent text-ink placeholder-ink-4 focus:outline-none rounded-xl">
            </div>
            <select id="filter-perusahaan" class="px-4 py-2.5 text-[13px] text-ink bg-white border border-b1/60 rounded-xl focus:outline-none focus:border-brand focus:ring-2 focus:ring-brand-pale cursor-pointer min-w-[180px]">
                <option value="">— Pilih Customer —</option>
                @foreach($perusahaans as $p)<option value="{{ $p->Cust_id }}">{{ $p->Company }}</option>@endforeach
            </select>
            <select id="filter-status" class="px-4 py-2.5 text-[13px] text-ink bg-white border border-b1/60 rounded-xl focus:outline-none cursor-pointer min-w-[140px]">
                <option value="">Semua Status</option><option value="Selesai">Selesai</option><option value="Proses">Proses</option>
            </select>
            <button type="button" id="btn-filter" class="flex items-center gap-2 px-5 py-2.5 rounded-xl text-[13px] font-semibold bg-gradient-to-r from-red-600 to-red-700 text-white hover:from-red-700 hover:to-red-800 transition-all">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>Filter
            </button>
        </div>
    </div>

    {{-- Table --}}
    <div class="card-animate table-wrapper rounded-2xl border border-b1/40 overflow-hidden shadow-sm" style="animation-delay:.25s">
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead><tr class="bg-gradient-to-r from-gray-50/90 to-gray-50/50 border-b border-b1/50">
                    <th class="text-left px-6 py-4 text-[10px] tracking-[0.08em] uppercase text-ink-4 font-bold">No</th>
                    <th class="text-left px-6 py-4 text-[10px] tracking-[0.08em] uppercase text-ink-4 font-bold">No. Kembali</th>
                    <th class="text-left px-6 py-4 text-[10px] tracking-[0.08em] uppercase text-ink-4 font-bold">Project</th>
                    <th class="text-left px-6 py-4 text-[10px] tracking-[0.08em] uppercase text-ink-4 font-bold hidden md:table-cell">Tanggal</th>
                    <th class="text-left px-6 py-4 text-[10px] tracking-[0.08em] uppercase text-ink-4 font-bold hidden lg:table-cell">Penerima</th>
                    <th class="text-left px-6 py-4 text-[10px] tracking-[0.08em] uppercase text-ink-4 font-bold">Status</th>
                    <th class="text-right px-6 py-4 text-[10px] tracking-[0.08em] uppercase text-ink-4 font-bold">Aksi</th>
                </tr></thead>
                <tbody id="data-tbody">
                    <tr><td colspan="7" class="px-6 py-16 text-center">
                        <div class="flex flex-col items-center">
                            <div class="w-16 h-16 bg-gradient-to-br from-red-50 to-red-100 rounded-2xl flex items-center justify-center mb-4 shadow-inner"><svg class="w-7 h-7 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"/></svg></div>
                            <p class="text-[14px] font-semibold text-ink-2">Silakan pilih customer terlebih dahulu</p>
                            <p class="text-[12px] text-ink-4 mt-1">Pilih customer dari dropdown untuk menampilkan data.</p>
                        </div>
                    </td></tr>
                </tbody>
            </table>
        </div>
        <div id="pagination-wrap" class="hidden px-6 py-4 border-t border-b1/30 bg-gray-50/40"><div class="flex items-center justify-center gap-1" id="pagination-buttons"></div></div>
        <div class="px-6 py-3 border-t border-b1/30 bg-gray-50/30 flex items-center justify-between">
            <p class="text-[11px] text-ink-4" id="footer-info">Pilih customer untuk menampilkan data</p>
            <div class="flex items-center gap-1.5"><div class="w-2 h-2 rounded-full bg-emerald-400"></div><span class="text-[11px] text-ink-4">Sistem aktif</span></div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function(){
    const DATA_URL="{{route('surat-kembali.data')}}",SHOW_URL="{{url('surat-kembali')}}";
    const tbody=document.getElementById('data-tbody'),pagWrap=document.getElementById('pagination-wrap'),pagBtns=document.getElementById('pagination-buttons'),footerInfo=document.getElementById('footer-info');
    const elCust=document.getElementById('filter-perusahaan'),elSearch=document.getElementById('filter-search'),elStatus=document.getElementById('filter-status');
    const custMap={};
    @foreach($perusahaans as $p)custMap["{{$p->Cust_id}}"]="{{addslashes($p->Company)}}";@endforeach

    function fetchData(page){
        page=page||1;const custId=elCust.value;
        if(!custId){showPlaceholder();return;}
        showLoading();
        const p=new URLSearchParams({cust_id:custId,page:page});
        if(elSearch.value)p.set('search',elSearch.value);if(elStatus.value)p.set('status',elStatus.value);
        fetch(DATA_URL+'?'+p,{headers:{'Accept':'application/json','X-Requested-With':'XMLHttpRequest'}})
        .then(r=>r.json()).then(j=>{renderStats(j.stats);renderTable(j.data,j.pagination);renderPag(j.pagination);renderFooter(j.pagination);}).catch(()=>showError());
    }
    function renderStats(s){document.getElementById('stat-total').textContent=s.total;document.getElementById('stat-selesai').textContent=s.selesai;document.getElementById('stat-proses').textContent=s.proses;}
    function renderTable(data,pag){
        if(!data.length){tbody.innerHTML='<tr><td colspan="7" class="px-6 py-16 text-center"><p class="text-[14px] font-semibold text-ink-2">Tidak ada data ditemukan</p></td></tr>';pagWrap.classList.add('hidden');return;}
        let h='';data.forEach((d,i)=>{
            const n=((pag.current_page-1)*pag.per_page)+i+1;
            const sts=d.STATUS==='Selesai'?'<span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-[11px] font-bold bg-gradient-to-r from-emerald-50 to-emerald-100/80 text-emerald-700 border border-emerald-200/60">Selesai</span>':'<span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-[11px] font-bold bg-gradient-to-r from-blue-50 to-blue-100/80 text-blue-700 border border-blue-200/60">Proses</span>';
            h+=`<tr class="sj-row border-b border-b1/20 group" style="animation:cardSlideIn .4s cubic-bezier(.16,1,.3,1) ${.05*i}s forwards;opacity:0">
                <td class="px-6 py-4 text-[12px] text-ink-4">${n}</td>
                <td class="px-6 py-4"><span class="text-[13px] font-semibold text-ink group-hover:text-red-700 transition-colors">${esc(d.No_KBL||'-')}</span></td>
                <td class="px-6 py-4"><span class="text-[13px] text-ink-3">${esc(d.Projc_ID||'-')}</span></td>
                <td class="px-6 py-4 hidden md:table-cell"><span class="text-[13px] text-ink-3">${fmtDate(d.tglkembali)}</span></td>
                <td class="px-6 py-4 hidden lg:table-cell"><span class="text-[13px] text-ink-3">${esc(d.Penerima||'-')}</span></td>
                <td class="px-6 py-4">${sts}</td>
                <td class="px-6 py-4"><div class="flex items-center justify-end"><a href="${SHOW_URL}/${d.id}" class="action-btn w-9 h-9 rounded-xl flex items-center justify-center text-ink-4 hover:bg-violet-50 hover:text-violet-600 border border-transparent hover:border-violet-100"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg></a></div></td>
            </tr>`;
        });tbody.innerHTML=h;
    }
    function renderPag(p){if(p.last_page<=1){pagWrap.classList.add('hidden');return;}pagWrap.classList.remove('hidden');let h='';
        h+=`<button class="pagination-btn text-ink-3" ${p.current_page<=1?'disabled':''} data-page="${p.current_page-1}"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg></button>`;
        const s=Math.max(1,p.current_page-2),e=Math.min(p.last_page,p.current_page+2);
        if(s>1){h+=`<button class="pagination-btn text-ink-3" data-page="1">1</button>`;if(s>2)h+=`<span class="px-1 text-ink-4">…</span>`;}
        for(let i=s;i<=e;i++)h+=`<button class="pagination-btn ${i===p.current_page?'active':'text-ink-3'}" data-page="${i}">${i}</button>`;
        if(e<p.last_page){if(e<p.last_page-1)h+=`<span class="px-1 text-ink-4">…</span>`;h+=`<button class="pagination-btn text-ink-3" data-page="${p.last_page}">${p.last_page}</button>`;}
        h+=`<button class="pagination-btn text-ink-3" ${p.current_page>=p.last_page?'disabled':''} data-page="${p.current_page+1}"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg></button>`;
        pagBtns.innerHTML=h;pagBtns.querySelectorAll('button[data-page]').forEach(b=>b.addEventListener('click',()=>{if(!b.disabled)fetchData(parseInt(b.dataset.page))}));
    }
    function renderFooter(p){footerInfo.innerHTML=p.from?`Menampilkan <span class="font-semibold text-ink-3">${p.from}</span> - <span class="font-semibold text-ink-3">${p.to}</span> dari <span class="font-semibold text-ink-3">${p.total}</span> data`:'Tidak ada data';}
    function showPlaceholder(){['stat-total','stat-selesai','stat-proses'].forEach(id=>document.getElementById(id).textContent='0');pagWrap.classList.add('hidden');footerInfo.innerHTML='Pilih customer untuk menampilkan data';tbody.innerHTML='<tr><td colspan="7" class="px-6 py-16 text-center"><div class="flex flex-col items-center"><div class="w-16 h-16 bg-gradient-to-br from-red-50 to-red-100 rounded-2xl flex items-center justify-center mb-4 shadow-inner"><svg class="w-7 h-7 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"/></svg></div><p class="text-[14px] font-semibold text-ink-2">Silakan pilih customer terlebih dahulu</p></div></td></tr>';}
    function showLoading(){tbody.innerHTML='<tr><td colspan="7" class="px-6 py-16 text-center"><div class="flex flex-col items-center"><div class="loading-spinner mb-4"></div><p class="text-[13px] text-ink-4">Memuat data...</p></div></td></tr>';}
    function showError(){tbody.innerHTML='<tr><td colspan="7" class="px-6 py-16 text-center"><p class="text-[14px] font-semibold text-ink-2">Gagal memuat data</p></td></tr>';}
    function fmtDate(s){if(!s)return'-';const m=['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'],d=new Date(s);return isNaN(d)?s:d.getDate().toString().padStart(2,'0')+' '+m[d.getMonth()]+' '+d.getFullYear();}
    function esc(s){if(!s)return'';const d=document.createElement('div');d.textContent=s;return d.innerHTML;}

    elCust.addEventListener('change',()=>fetchData(1));
    document.getElementById('btn-filter').addEventListener('click',()=>fetchData(1));
    let t;elSearch.addEventListener('input',()=>{if(!elCust.value)return;clearTimeout(t);t=setTimeout(()=>fetchData(1),400);});
    elStatus.addEventListener('change',()=>{if(elCust.value)fetchData(1);});
});
</script>
@endpush
