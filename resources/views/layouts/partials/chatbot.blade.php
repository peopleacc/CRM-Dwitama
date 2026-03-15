{{-- resources/views/layouts/partials/chatbot.blade.php --}}

{{-- Chatbot FAB --}}
<button onclick="toggleChatbot()" id="chatbot-fab"
    class="fixed bottom-6 right-6 w-14 h-14 rounded-full shadow-lg flex items-center justify-center z-40 transition-all duration-300 hover:scale-110"
    style="background:#B91C1C; box-shadow: 0 8px 24px rgba(185,28,28,0.35);">
    <svg id="chat-open-icon" class="w-6 h-6" style="color:#FFFFFF;" fill="none" stroke="currentColor"
        viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
    </svg>
    <svg id="chat-close-icon" class="w-6 h-6 hidden" style="color:#FFFFFF;" fill="none" stroke="currentColor"
        viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
    </svg>
</button>

{{-- Chatbot Panel --}}
<div id="chatbot-panel">
    {{-- Header --}}
    <div class="px-5 py-4 flex items-center gap-3" style="background:#B91C1C;">
        <div class="w-9 h-9 rounded-full bg-white flex items-center justify-center">
            <svg class="w-5 h-5 text-brand" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17H3a2 2 0 01-2-2V5a2 2 0 012-2h16a2 2 0 012 2v10a2 2 0 01-2 2h-2" />
            </svg>
        </div>
        <div>
            <p style="color:#FFFFFF; font-size:0.875rem; font-weight:600;">Nexa Assistant</p>
            <p style="color:rgba(255,255,255,0.55); font-size:0.7rem;">AI CRM Helper</p>
        </div>
        <div class="ml-auto flex items-center gap-1">
            <span class="w-2 h-2 rounded-full bg-green-400"></span>
            <span style="color:rgba(255,255,255,0.55); font-size:0.65rem;">Online</span>
        </div>
    </div>

    {{-- Messages --}}
    <div id="chat-messages" class="flex-1 overflow-y-auto p-4 space-y-3"
        style="background:#fafafa; max-height: 300px; scrollbar-width:thin;">
        <div class="flex gap-2">
            <div class="w-7 h-7 rounded-full flex-shrink-0 flex items-center justify-center"
                style="background:#B91C1C;">
                <svg class="w-4 h-4" style="color:#FFFFFF;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17H3a2 2 0 01-2-2V5a2 2 0 012-2h16a2 2 0 012 2v10a2 2 0 01-2 2h-2" />
                </svg>
            </div>
            <div class="chat-bubble-bot px-4 py-2.5 text-sm max-w-xs" style="font-size:0.8rem; line-height:1.5;">
                Halo! 👋 Saya <strong>Nexa</strong>, asisten CRM Anda. Ada yang bisa saya bantu hari ini?
            </div>
        </div>

        <div class="flex flex-wrap gap-2 pl-9">
            <button onclick="sendQuickMessage('Tampilkan ringkasan hari ini')"
                class="text-xs px-3 py-1.5 rounded-full border transition-colors hover:bg-brand-pale"
                style="border-color:#B91C1C; color:#B91C1C; font-size:0.7rem;">📊 Ringkasan</button>
            <button onclick="sendQuickMessage('Surat jalan terbaru')"
                class="text-xs px-3 py-1.5 rounded-full border transition-colors hover:bg-brand-pale"
                style="border-color:#B91C1C; color:#B91C1C; font-size:0.7rem;">📋 Surat Jalan</button>
            <button onclick="sendQuickMessage('Invoice yang belum dibayar')"
                class="text-xs px-3 py-1.5 rounded-full border transition-colors hover:bg-brand-pale"
                style="border-color:#B91C1C; color:#B91C1C; font-size:0.7rem;">💰 Invoice</button>
        </div>
    </div>

    {{-- Input --}}
    <div class="p-4 border-t" style="border-color:#F9FAFB; background:#fff;">
        <div class="flex items-center gap-2">
            <input type="text" id="chat-input" placeholder="Ketik pesan..."
                class="flex-1 text-sm px-4 py-2.5 rounded-full border focus:outline-none focus:ring-2"
                style="border-color:#F9FAFB; background:#FFFFFF; color:#B91C1C; font-size:0.8rem; focus:ring-color:#FEE2E2;"
                onkeypress="if(event.key==='Enter') sendMessage()">
            <button onclick="sendMessage()"
                class="w-9 h-9 rounded-full flex items-center justify-center transition-colors hover:opacity-80"
                style="background:#B91C1C;">
                <svg class="w-4 h-4" style="color:#FFFFFF;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                </svg>
            </button>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        function toggleChatbot() {
            const panel = document.getElementById('chatbot-panel');
            const openIcon = document.getElementById('chat-open-icon');
            const closeIcon = document.getElementById('chat-close-icon');
            panel.classList.toggle('open');
            openIcon.classList.toggle('hidden');
            closeIcon.classList.toggle('hidden');
        }

        function addMessage(text, isUser = false) {
            const container = document.getElementById('chat-messages');
            const div = document.createElement('div');
            div.className = 'flex gap-2' + (isUser ? ' justify-end' : '');
            if (!isUser) {
                div.innerHTML = `
                        <div class="w-7 h-7 rounded-full flex-shrink-0 flex items-center justify-center" style="background:#B91C1C;">
                            <svg class="w-4 h-4" style="color:#FFFFFF;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17H3a2 2 0 01-2-2V5a2 2 0 012-2h16a2 2 0 012 2v10a2 2 0 01-2 2h-2"/>
                            </svg>
                        </div>
                        <div class="chat-bubble-bot px-4 py-2.5 max-w-xs" style="font-size:0.8rem; line-height:1.5;">${text}</div>`;
            } else {
                div.innerHTML = `<div class="chat-bubble-user px-4 py-2.5 max-w-xs" style="font-size:0.8rem; line-height:1.5;">${text}</div>`;
            }
            container.appendChild(div);
            container.scrollTop = container.scrollHeight;
        }

        function sendMessage() {
            const input = document.getElementById('chat-input');
            const text = input.value.trim();
            if (!text) return;
            addMessage(text, true);
            input.value = '';
            setTimeout(() => {
                addMessage('Terima kasih pesannya! Fitur AI sedang dalam pengembangan. 🚀');
            }, 800);
        }

        function sendQuickMessage(text) {
            addMessage(text, true);
            setTimeout(() => {
                addMessage('Saya akan segera memprosesnya. Fitur ini akan segera aktif! ✨');
            }, 800);
        }
    </script>
@endpush