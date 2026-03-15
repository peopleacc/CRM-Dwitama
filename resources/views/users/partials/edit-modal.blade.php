{{-- resources/views/users/partials/edit-modal.blade.php --}}
<div id="editModal" class="fixed inset-0 z-50 hidden">
    {{-- Backdrop --}}
    <div class="absolute inset-0 bg-black/40 backdrop-blur-sm" onclick="closeEditModal()"></div>

    {{-- Modal Content --}}
    <div class="absolute inset-0 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg max-h-[90vh] overflow-y-auto relative animate-fu1" onclick="event.stopPropagation()">

            {{-- Header --}}
            <div class="sticky top-0 bg-white border-b border-b1/50 px-6 py-4 rounded-t-2xl flex items-center justify-between z-10">
                <div>
                    <h3 class="text-[16px] font-semibold text-ink">Edit User</h3>
                    <p class="text-[12px] text-ink-4 mt-0.5">Perbarui data pengguna</p>
                </div>
                <button type="button" onclick="closeEditModal()" class="w-8 h-8 rounded-lg flex items-center justify-center hover:bg-gray-100 transition-colors text-ink-4 hover:text-ink">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            {{-- Loading --}}
            <div id="edit-loading" class="p-12 flex items-center justify-center">
                <div class="flex flex-col items-center gap-3">
                    <svg class="w-8 h-8 text-brand animate-spin" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    <p class="text-[12px] text-ink-4">Memuat data user...</p>
                </div>
            </div>

            {{-- Form (hidden until data loaded) --}}
            <form id="editForm" method="POST" class="p-6 space-y-4 hidden">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-[12px] font-semibold text-ink-3 uppercase tracking-wider mb-1.5">Nama</label>
                    <input type="text" name="name" id="edit-name" required placeholder="Masukkan nama lengkap"
                        class="w-full px-4 py-2.5 text-[13px] text-ink bg-gray-50/80 border border-gray-200 rounded-xl placeholder-ink-4 transition-all duration-200 focus:outline-none focus:bg-white focus:border-brand focus:ring-2 focus:ring-brand-pale">
                </div>

                <div>
                    <label class="block text-[12px] font-semibold text-ink-3 uppercase tracking-wider mb-1.5">Email</label>
                    <input type="email" name="email" id="edit-email" required placeholder="nama@perusahaan.com"
                        class="w-full px-4 py-2.5 text-[13px] text-ink bg-gray-50/80 border border-gray-200 rounded-xl placeholder-ink-4 transition-all duration-200 focus:outline-none focus:bg-white focus:border-brand focus:ring-2 focus:ring-brand-pale">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[12px] font-semibold text-ink-3 uppercase tracking-wider mb-1.5">Company</label>
                        <input type="text" name="company" id="edit-company" placeholder="Nama perusahaan"
                            class="w-full px-4 py-2.5 text-[13px] text-ink bg-gray-50/80 border border-gray-200 rounded-xl placeholder-ink-4 transition-all duration-200 focus:outline-none focus:bg-white focus:border-brand focus:ring-2 focus:ring-brand-pale">
                    </div>
                    <div>
                        <label class="block text-[12px] font-semibold text-ink-3 uppercase tracking-wider mb-1.5">No. Telepon</label>
                        <input type="text" name="no_telp" id="edit-no_telp" placeholder="08xxxxxxxxxx"
                            class="w-full px-4 py-2.5 text-[13px] text-ink bg-gray-50/80 border border-gray-200 rounded-xl placeholder-ink-4 transition-all duration-200 focus:outline-none focus:bg-white focus:border-brand focus:ring-2 focus:ring-brand-pale">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[12px] font-semibold text-ink-3 uppercase tracking-wider mb-1.5">NPWP</label>
                        <input type="text" name="NPWP" id="edit-NPWP" placeholder="Format NPWP"
                            class="w-full px-4 py-2.5 text-[13px] text-ink bg-gray-50/80 border border-gray-200 rounded-xl placeholder-ink-4 transition-all duration-200 focus:outline-none focus:bg-white focus:border-brand focus:ring-2 focus:ring-brand-pale">
                    </div>
                    <div>
                        <label class="block text-[12px] font-semibold text-ink-3 uppercase tracking-wider mb-1.5">Alamat</label>
                        <input type="text" name="alamat" id="edit-alamat" placeholder="Alamat lengkap"
                            class="w-full px-4 py-2.5 text-[13px] text-ink bg-gray-50/80 border border-gray-200 rounded-xl placeholder-ink-4 transition-all duration-200 focus:outline-none focus:bg-white focus:border-brand focus:ring-2 focus:ring-brand-pale">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-[12px] font-semibold text-ink-3 uppercase tracking-wider mb-1.5">Password
                            <span class="normal-case tracking-normal font-normal text-ink-4">(opsional)</span>
                        </label>
                        <input type="password" name="password" placeholder="Kosongkan jika tidak diubah"
                            class="w-full px-4 py-2.5 text-[13px] text-ink bg-gray-50/80 border border-gray-200 rounded-xl placeholder-ink-4 transition-all duration-200 focus:outline-none focus:bg-white focus:border-brand focus:ring-2 focus:ring-brand-pale">
                    </div>
                    <div>
                        <label class="block text-[12px] font-semibold text-ink-3 uppercase tracking-wider mb-1.5">Konfirmasi</label>
                        <input type="password" name="password_confirmation" placeholder="Ulangi password"
                            class="w-full px-4 py-2.5 text-[13px] text-ink bg-gray-50/80 border border-gray-200 rounded-xl placeholder-ink-4 transition-all duration-200 focus:outline-none focus:bg-white focus:border-brand focus:ring-2 focus:ring-brand-pale">
                    </div>
                </div>

                <input type="hidden" name="role" value="pic">

                <div id="edit-customer-group" class="space-y-2">
                    <label class="block text-[12px] font-semibold text-ink-3 uppercase tracking-wider">
                        Customer (PIC)
                    </label>

                    {{-- Search box --}}
                    <div class="relative">
                        <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-ink-4 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11A6 6 0 1 1 5 11a6 6 0 0 1 12 0z"/>
                        </svg>
                        <input type="text" id="edit-customer-search" placeholder="Cari ID atau nama perusahaan..."
                            class="w-full pl-9 pr-4 py-2.5 text-[13px] text-ink bg-gray-50/80 border border-gray-200 rounded-xl placeholder-ink-4 transition-all duration-200 focus:outline-none focus:bg-white focus:border-brand focus:ring-2 focus:ring-brand-pale">
                    </div>

                    {{-- Customer list --}}
                    <div id="edit-customer-list"
                        class="w-full border border-gray-200 rounded-xl bg-gray-50/80 overflow-y-auto max-h-56 divide-y divide-gray-100">
                        @foreach($customers as $cust)
                            <label class="flex items-center gap-3 px-4 py-2.5 cursor-pointer hover:bg-brand/5 transition-colors duration-100 group edit-customer-item"
                                data-search="{{ strtolower($cust->Cust_ID . ' ' . $cust->Company) }}">
                                <input type="checkbox" name="cust_id[]" value="{{ $cust->Cust_ID }}"
                                    class="edit-cust-checkbox w-4 h-4 rounded border-gray-300 text-brand accent-red-600 cursor-pointer">
                                <span class="text-[12px] font-mono text-ink-4 group-hover:text-ink-3 transition-colors w-20 shrink-0">{{ $cust->Cust_ID }}</span>
                                <span class="text-[13px] text-ink truncate">{{ $cust->Company }}</span>
                            </label>
                        @endforeach
                        <div id="edit-customer-empty" class="hidden px-4 py-6 text-center text-[12px] text-ink-4 italic">
                            Tidak ada hasil ditemukan
                        </div>
                    </div>

                    {{-- Selected count badge --}}
                    <div class="flex items-center justify-between">
                        <p class="text-[11px] text-ink-4 italic">Klik untuk memilih, bisa lebih dari satu</p>
                        <span id="edit-selected-count"
                            class="text-[11px] font-semibold px-2 py-0.5 rounded-full bg-red-50 text-red-600 hidden">
                            0 dipilih
                        </span>
                    </div>
                </div>

                {{-- Footer --}}
                <div class="flex items-center justify-end gap-2 pt-3 border-t border-b1/30">
                    <button type="button" onclick="closeEditModal()"
                        class="px-5 py-2.5 text-[13px] font-medium text-ink-3 bg-gray-100 rounded-xl hover:bg-gray-200 transition-all duration-200">
                        Batal
                    </button>
                    <button type="submit"
                        class="px-5 py-2.5 text-[13px] font-semibold text-white bg-gradient-to-r from-red-600 to-red-700 rounded-xl hover:from-red-700 hover:to-red-800 transition-all duration-200 hover:shadow-lg hover:shadow-red-500/20">
                        Update User
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
(function () {
    const searchInput = document.getElementById('edit-customer-search');
    const items       = document.querySelectorAll('#edit-customer-list .edit-customer-item');
    const emptyState  = document.getElementById('edit-customer-empty');
    const countBadge  = document.getElementById('edit-selected-count');

    window.updateEditCount = function () {
        const checked = document.querySelectorAll('#edit-customer-list input[type=checkbox]:checked').length;
        if (checked > 0) {
            countBadge.textContent = checked + ' dipilih';
            countBadge.classList.remove('hidden');
        } else {
            countBadge.classList.add('hidden');
        }
    };

    if (searchInput) {
        searchInput.addEventListener('input', function () {
            const q = this.value.toLowerCase().trim();
            let visible = 0;
            items.forEach(item => {
                const match = item.dataset.search.includes(q);
                item.classList.toggle('hidden', !match);
                if (match) visible++;
            });
            emptyState.classList.toggle('hidden', visible > 0);
        });
    }

    document.querySelectorAll('#edit-customer-list input[type=checkbox]').forEach(cb => {
        cb.addEventListener('change', window.updateEditCount);
    });
})();
</script>
