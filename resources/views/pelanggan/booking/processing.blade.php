<x-app-layout>
    <div class="py-12 bg-slate-50 min-h-screen flex items-center justify-center">
        <div class="max-w-md w-full mx-auto px-4">
            <div class="bg-white rounded-[2.5rem] shadow-2xl shadow-indigo-100/50 p-10 text-center border border-slate-100 relative overflow-hidden">
                {{-- Decorative Background Elements --}}
                <div class="absolute -right-10 -top-10 w-40 h-40 bg-indigo-50 rounded-full blur-3xl opacity-60"></div>
                <div class="absolute -left-10 -bottom-10 w-40 h-40 bg-emerald-50 rounded-full blur-3xl opacity-60"></div>

                <div class="relative z-10">
                    {{-- Success/Processing Icon --}}
                    <div class="relative w-24 h-24 mx-auto mb-8">
                        <div class="absolute inset-0 bg-indigo-600 rounded-3xl rotate-12 opacity-10 animate-pulse"></div>
                        <div class="absolute inset-0 bg-indigo-600 rounded-3xl -rotate-6 opacity-10 animate-pulse" style="animation-delay: 0.5s"></div>
                        <div class="relative bg-gradient-to-br from-indigo-600 to-violet-600 w-24 h-24 rounded-3xl shadow-xl shadow-indigo-200 flex items-center justify-center">
                            <i class="fas fa-check-circle text-white text-4xl animate-bounce"></i>
                        </div>
                    </div>

                    <h2 class="text-2xl font-black text-slate-900 mb-3 tracking-tight">Pembayaran Sukses!</h2>
                    <p class="text-slate-500 text-sm font-medium leading-relaxed px-4">
                        Kami telah menerima pembayaran Anda. Saat ini sistem sedang mengamankan slot lapangan untuk Anda.
                    </p>

                    {{-- Transaction Details Card --}}
                    <div class="mt-8 mb-8 p-6 bg-slate-50 rounded-3xl border border-slate-100 text-left">
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-4">Ringkasan Transaksi</p>
                        <div class="space-y-3">
                            <div class="flex justify-between items-center text-xs">
                                <span class="text-slate-500 font-medium">Order ID</span>
                                <span class="text-slate-900 font-black font-mono">#{{ substr($order_id, 0, 10) }}...</span>
                            </div>
                            <div class="flex justify-between items-center text-xs">
                                <span class="text-slate-500 font-medium">Status</span>
                                <span class="inline-flex items-center gap-1.5 px-2 py-0.5 bg-emerald-100 text-emerald-700 rounded-md font-black uppercase text-[9px]">
                                    <span class="w-1 h-1 bg-emerald-500 rounded-full animate-ping"></span>
                                    Memproses
                                </span>
                            </div>
                        </div>
                    </div>

                    {{-- Dynamic Loading Indicator --}}
                    <div class="flex items-center justify-center gap-2 mb-2">
                        <div class="w-1.5 h-1.5 bg-indigo-600 rounded-full animate-bounce" style="animation-delay: 0.1s"></div>
                        <div class="w-1.5 h-1.5 bg-indigo-600 rounded-full animate-bounce" style="animation-delay: 0.2s"></div>
                        <div class="w-1.5 h-1.5 bg-indigo-600 rounded-full animate-bounce" style="animation-delay: 0.3s"></div>
                    </div>
                    <p class="text-[10px] font-black text-indigo-600/50 uppercase tracking-[0.2em]">Otomatis Dialihkan</p>
                </div>
            </div>

            {{-- Support Info --}}
            <p class="text-center mt-8 text-slate-400 text-[10px] font-medium leading-relaxed px-10">
                Punya kendala? Hubungi tim support kami dengan menyertakan Transaction ID di atas jika halaman tidak berubah dalam 1 menit.
            </p>
        </div>
    </div>

    @push('scripts')
        <script>
            // Refresh halaman setiap 3 detik untuk mengecek apakah booking sudah dibuat oleh webhook
            setTimeout(function() {
                window.location.reload();
            }, 3000);
        </script>
    @endpush
</x-app-layout>
