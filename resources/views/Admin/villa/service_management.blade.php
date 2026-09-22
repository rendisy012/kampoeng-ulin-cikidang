<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pusat Layanan & Kendala Tamu - Admin Kampoeng Ulin</title>

    {{-- Tailwind CSS & Alpine.js --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #f0f4f5; }
        .card-clean {
            background: #ffffff;
            border-radius: 20px;
            border: 1px solid #dbe6ea;
            box-shadow: 0 1px 3px rgba(15, 56, 67, 0.04);
        }
        .admin-chat-bg {
            background-color: #f8fafc;
            background-image: radial-gradient(#cbd5e1 0.75px, transparent 0.75px);
            background-size: 16px 16px;
        }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="min-h-screen bg-[#f0f4f5] text-[#0F3843] flex flex-col lg:flex-row gap-6 p-3 sm:p-4 lg:p-4"
      x-data="{ 
          sidebarOpen: false,
          guestGroups: {{ json_encode($guestServicesGrouped) }},
          activeUserId: null,
          activeUserName: '',
          activeUserMessages: [],
          replyText: '',
          pollInterval: null,

          init() {
              // Auto-polling setiap 3 detik untuk sinkronisasi pesan baru dari tamu
              this.pollInterval = setInterval(() => {
                  this.fetchLiveChats();
              }, 3000);
          },

          destroy() {
              if (this.pollInterval) clearInterval(this.pollInterval);
          },

          fetchLiveChats() {
              fetch('{{ route('admin.villa.service.fetch') }}', {
                  headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
              })
              .then(res => res.json())
              .then(data => {
                  if (JSON.stringify(this.guestGroups) !== JSON.stringify(data.grouped)) {
                      this.guestGroups = data.grouped;
                      if (this.activeUserId !== null && data.grouped[this.activeUserId]) {
                          this.activeUserMessages = data.grouped[this.activeUserId];
                      }
                  }
              })
              .catch(err => console.error('Polling error:', err));
          },

          selectUser(userId, name, messages) {
              this.activeUserId = userId;
              this.activeUserName = name;
              this.activeUserMessages = messages;
              this.$nextTick(() => { this.scrollToBottom(); });
          },

          scrollToBottom() {
              const box = this.$refs.chatScrollBox;
              if (box) box.scrollTop = box.scrollHeight;
          }
      }" x-init="init()">

    {{-- Sidebar Admin --}}
    @include('admin.sidebar')

    {{-- Main Container --}}
    <main class="flex-1 flex flex-col gap-6 w-full h-[92vh] overflow-hidden">
        
        <!-- Header Halaman -->
        <div class="bg-[#0F3843] text-white p-6 rounded-3xl flex justify-between items-center shadow-md shrink-0">
            <div>
                <h1 class="text-xl font-bold text-[#FFA842]">Pusat Layanan & Kendala Tamu</h1>
                <p class="text-xs text-slate-300">Kelola dan balas laporan kendala atau pertanyaan dari tamu secara real-time.</p>
            </div>
            <div class="bg-white/10 px-3.5 py-1.5 rounded-xl border border-white/15 text-xs font-bold">
                <span class="w-2 h-2 rounded-full bg-emerald-400 inline-block mr-1.5 animate-pulse"></span>
                <span>Live Synchronized</span>
            </div>
        </div>

        <!-- Layout Grid Chat (Kiri: List Tamu, Kanan: Ruang Percakapan) -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 flex-1 overflow-hidden card-clean p-4">
            
            <!-- Daftar Tamu (Kolom Kiri) -->
            <div class="lg:col-span-4 border-r border-slate-100 flex flex-col h-full overflow-hidden pr-2">
                <div class="pb-3 border-b border-slate-100">
                    <h2 class="font-bold text-sm text-[#0F3843]">Daftar Percakapan Tamu</h2>
                    <span class="text-[10px] text-slate-400" x-text="Object.keys(guestGroups).length + ' Tamu aktif menghubungi'"></span>
                </div>

                <div class="overflow-y-auto flex-1 divide-y divide-slate-50 mt-2">
                    <template x-for="(msgs, uId) in guestGroups" :key="uId">
                        <div @click="selectUser(uId, msgs[msgs.length - 1].guest_name || 'Tamu Resort', msgs)"
                             class="p-3 rounded-xl transition cursor-pointer flex items-center justify-between hover:bg-slate-50 mt-1"
                             :class="activeUserId == uId ? 'bg-[#FFF2E5] border border-orange-200' : ''">
                            <div class="flex items-center gap-3 truncate">
                                <div class="w-10 h-10 rounded-full bg-slate-200 text-[#0F3843] font-bold flex items-center justify-center text-xs shrink-0 overflow-hidden">
                                    <template x-if="msgs[msgs.length - 1].guest_photo">
                                        <img :src="'{{ asset('storage') }}/' + msgs[msgs.length - 1].guest_photo" class="w-full h-full object-cover">
                                    </template>
                                    <template x-if="!msgs[msgs.length - 1].guest_photo">
                                        <span x-text="(msgs[msgs.length - 1].guest_name || 'Tamu').substring(0, 2).toUpperCase()"></span>
                                    </template>
                                </div>
                                <div class="truncate">
                                    <h4 class="font-bold text-xs text-[#0F3843]" x-text="msgs[msgs.length - 1].guest_name || 'Tamu Resort'"></h4>
                                    <p class="text-[11px] text-slate-500 truncate" x-text="msgs[msgs.length - 1].message"></p>
                                </div>
                            </div>
                            <span class="text-[9px] text-slate-400 shrink-0" x-text="new Date(msgs[msgs.length - 1].created_at).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'})"></span>
                        </div>
                    </template>

                    <template x-if="Object.keys(guestGroups).length === 0">
                        <div class="text-center py-12 text-slate-400 text-xs italic">
                            Belum ada pesan kendala dari tamu.
                        </div>
                    </template>
                </div>
            </div>

            <!-- Ruang Obrolan Aktif (Kolom Kanan) -->
            <div class="lg:col-span-8 flex flex-col h-full overflow-hidden bg-slate-50/50 rounded-2xl border border-slate-100">
                
                <template x-if="activeUserId === null">
                    <div class="flex-1 flex flex-col items-center justify-center text-center p-6 text-slate-400 space-y-2">
                        <div class="w-14 h-14 rounded-full bg-slate-100 flex items-center justify-center text-slate-400">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                        </div>
                        <h3 class="font-bold text-stone-700 text-sm">Pilih Percakapan Tamu</h3>
                        <p class="text-xs max-w-xs">Silakan pilih salah satu daftar nama tamu di sebelah kiri untuk mulai membaca dan membalas kendala.</p>
                    </div>
                </template>

                <template x-if="activeUserId !== null">
                    <div class="flex flex-col h-full">
                        <!-- Chat Header -->
                        <div class="bg-white px-4 py-3 border-b border-slate-200 flex items-center justify-between shrink-0">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-full bg-[#0F3843] text-[#FFA842] font-bold text-xs flex items-center justify-center shadow-xs" x-text="activeUserName.substring(0, 2).toUpperCase()"></div>
                                <div>
                                    <h3 class="font-bold text-xs text-[#0F3843]" x-text="activeUserName"></h3>
                                    <p class="text-[10px] text-emerald-600 font-medium">Terhubung dengan Pusat Layanan Kampoeng Ulin</p>
                                </div>
                            </div>
                        </div>

                        <!-- Chat Messages Scroll Area -->
                        <div x-ref="chatScrollBox" class="flex-1 admin-chat-bg p-4 overflow-y-auto space-y-4 text-xs">
                            <template x-for="m in activeUserMessages" :key="m.id">
                                <div class="space-y-3">
                                    <!-- Pesan dari Tamu -->
                                    <div class="flex flex-col items-start">
                                        <div class="bg-white text-stone-900 px-4 py-2.5 rounded-2xl rounded-tl-xs max-w-[80%] shadow-sm space-y-2 border border-slate-200">
                                            <span class="text-[10px] font-extrabold text-[#0F3843] block">Tamu</span>
                                            <template x-if="m.photo">
                                                <a :href="'{{ asset('storage') }}/' + m.photo" target="_blank">
                                                    <img :src="'{{ asset('storage') }}/' + m.photo" class="rounded-xl max-h-48 object-cover w-full border border-slate-200">
                                                </a>
                                            </template>
                                            <p class="text-xs leading-relaxed" x-text="m.message"></p>
                                            <span class="text-[9px] text-slate-400 block text-right" x-text="new Date(m.created_at).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'})"></span>
                                        </div>
                                    </div>

                                    <!-- Balasan dari Admin -->
                                    <template x-if="m.admin_reply">
                                        <div class="flex flex-col items-end">
                                            <div class="bg-[#0F3843] text-white px-4 py-2.5 rounded-2xl rounded-tr-xs max-w-[80%] shadow-sm space-y-1">
                                                <div class="flex justify-between items-center gap-4 border-b border-white/10 pb-1 mb-1">
                                                    <span class="text-[10px] font-extrabold text-[#FFA842]">Admin Pusat</span>
                                                    <button type="button" 
                                                            @click="if(confirm('Hapus balasan ini?')) { 
                                                                fetch('{{ url('admin/villa/service/delete-reply') }}/' + m.id, {
                                                                    method: 'DELETE',
                                                                    headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Content-Type': 'application/json' }
                                                                }).then(res => { if(res.ok) m.admin_reply = null; });
                                                            }" 
                                                            class="text-[9px] font-bold bg-rose-600 text-white px-1.5 py-0.5 rounded cursor-pointer">
                                                        Hapus ✕
                                                    </button>
                                                </div>
                                                <p class="text-xs leading-relaxed" x-text="m.admin_reply"></p>
                                                <span class="text-[9px] text-slate-300 block text-right" x-text="new Date(m.updated_at).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'})"></span>
                                            </div>
                                        </div>
                                    </template>
                                </div>
                            </template>
                        </div>

                        <!-- Input Balasan Admin -->
                        <div class="bg-white p-3 border-t border-slate-200 shrink-0">
                            <template x-for="m in activeUserMessages.slice(-1)" :key="'reply-form-' + m.id">
                                <form :action="'{{ url('admin/villa/service/reply') }}/' + m.id" method="POST" class="flex items-center gap-2">
                                    @csrf
                                    <input type="text" name="admin_reply" autocomplete="off" placeholder="Ketik balasan untuk tamu..." class="flex-1 bg-slate-50 px-4 py-2.5 rounded-full text-xs border border-slate-300 focus:outline-none focus:border-[#0F3843]" required>
                                    <button type="submit" class="bg-[#0F3843] hover:bg-[#18414D] text-[#FFA842] px-5 py-2.5 rounded-full text-xs font-bold shadow-md transition cursor-pointer">
                                        Kirim Balasan
                                    </button>
                                </form>
                            </template>
                        </div>
                    </div>
                </template>

            </div>

        </div>
    </main>

</body>
</html>