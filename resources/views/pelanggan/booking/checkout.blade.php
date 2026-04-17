<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-gray-900 leading-tight tracking-tight">
            {{ __('Review Pemesanan') }}
        </h2>
    </x-slot>

    <div class="py-10 bg-slate-50 min-h-screen">
        <div class="max-w-xl mx-auto px-4 sm:px-6 lg:px-8">
            {{-- Header --}}
            <div class="text-center mb-8">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-white rounded-3xl shadow-xl shadow-slate-200/50 mb-4 border border-slate-50 text-indigo-600">
                    <i class="fas fa-credit-card text-2xl"></i>
                </div>
                <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Lanjutkan Pembayaran</h1>
                <p class="text-slate-500 mt-2">Tinjau pesanan Anda sebelum melanjutkan pembayaran.</p>
            </div>

            {{-- Main Wrapper Card --}}
            <div class="bg-white rounded-3xl shadow-xl shadow-slate-200/60 overflow-hidden border border-slate-100 mb-6">
                <div class="p-8">
                    {{-- Order Summary Section --}}
                    <div class="mb-8 p-6 bg-slate-50 rounded-2xl border border-slate-100">
                        <div class="flex items-center justify-between mb-6">
                            <h2 class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Rincian Pemesanan</h2>
                            <div class="px-2 py-1 bg-white border border-slate-200 rounded-md text-[9px] font-bold text-slate-500">
                                #{{ substr($data['order_id'], 0, 8) }}
                            </div>
                        </div>

                        <div class="space-y-4">
                            <div class="flex justify-between items-start gap-4 pb-4 border-b border-slate-200 border-dashed">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-lg bg-indigo-50 flex items-center justify-center text-indigo-600">
                                        <i class="fas fa-map-marker-alt text-xs"></i>
                                    </div>
                                    <p class="text-sm font-bold text-slate-800">Lapangan</p>
                                </div>
                                <p class="text-sm font-black text-slate-900 text-right">{{ $data['lapangan_name'] }}</p>
                            </div>

                            <div class="flex justify-between items-start gap-4 pb-4 border-b border-slate-200 border-dashed">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-lg bg-slate-100 flex items-center justify-center text-slate-500">
                                        <i class="fas fa-calendar-alt text-xs"></i>
                                    </div>
                                    <p class="text-sm font-bold text-slate-800">Tanggal</p>
                                </div>
                                <p class="text-sm font-black text-slate-900 text-right">{{ \Carbon\Carbon::parse($data['tanggal'])->translatedFormat('l, d F Y') }}</p>
                            </div>

                            <div class="flex justify-between items-start gap-4 pb-4 border-b border-slate-200 border-dashed">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-lg bg-slate-100 flex items-center justify-center text-slate-500">
                                        <i class="fas fa-clock text-xs"></i>
                                    </div>
                                    <p class="text-sm font-bold text-slate-800">Waktu</p>
                                </div>
                                <p class="text-sm font-black text-slate-900 text-right">{{ \Carbon\Carbon::parse($data['jam_mulai'])->format('H:i') }} - {{ \Carbon\Carbon::parse($data['jam_selesai'])->format('H:i') }}</p>
                            </div>

                            <div class="flex justify-between items-center pt-2">
                                <p class="text-sm font-bold text-slate-400">Total Harga</p>
                                <p class="text-lg font-black text-slate-900">Rp{{ number_format($data['total_harga'], 0, ',', '.') }}</p>
                            </div>
                        </div>
                    </div>

                    {{-- Highlight Pembayaran Sekarang Premium --}}
                    <div class="relative overflow-hidden group mb-10">
                        <div class="absolute inset-0 bg-gradient-to-r from-slate-900 to-indigo-950 rounded-3xl transform group-hover:scale-[1.02] transition-transform duration-500"></div>
                        <div class="absolute -right-4 -top-8 w-24 h-24 bg-white/10 rounded-full blur-2xl"></div>
                        
                        <div class="relative p-6 flex items-center justify-between text-white">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 bg-white/20 backdrop-blur-md rounded-2xl flex items-center justify-center border border-white/30 shadow-inner">
                                    <i class="fas fa-wallet text-xl"></i>
                                </div>
                                <div>
                                    <p class="text-[10px] font-black uppercase tracking-widest text-indigo-300 opacity-80">Pembayaran Sekarang</p>
                                    <p class="text-2xl font-black">Rp{{ number_format($data['amount_to_pay'], 0, ',', '.') }}</p>
                                </div>
                            </div>
                            <div class="hidden sm:block">
                                <i class="fas fa-lock text-white/20 text-4xl transform -rotate-12"></i>
                            </div>
                        </div>
                    </div>

                    {{-- Ketentuan Penting Card --}}
                    <div class="mb-8 p-6 bg-rose-50 rounded-2xl border border-rose-100 flex items-start gap-4 shadow-sm">
                        <div class="flex-shrink-0 w-10 h-10 bg-rose-100 rounded-xl flex items-center justify-center text-rose-600">
                            <i class="fas fa-exclamation-triangle"></i>
                        </div>
                        <div>
                            <h4 class="text-[10px] font-black text-rose-800 uppercase tracking-widest mb-1">Ketentuan Wajib Hadir</h4>
                            <p class="text-[11px] text-rose-700/80 leading-relaxed font-medium italic">
                                Pelanggan wajib hadir di lokasi <span class="font-black">Maks. 15 Menit</span> setelah jam mulai. Keterlambatan melebihi batas tersebut menyebabkan pembayaran <span class="font-black text-rose-800">HANGUS</span> (Non-Refundable).
                            </p>
                        </div>
                    </div>

                    {{-- Action Buttons --}}
                    <div class="flex flex-col gap-3">
                        <button id="pay-button" 
                                class="group w-full flex items-center justify-center gap-3 bg-indigo-600 hover:bg-indigo-700 text-white py-5 rounded-3xl text-sm font-black uppercase tracking-[0.2em] shadow-xl shadow-indigo-100 transition-all active:scale-[0.98]">
                            <i class="fas fa-shield-check"></i>
                            Konfirmasi & Lanjutkan Pembayaran
                        </button>
                        
                        <a href="{{ url()->previous() }}" 
                           class="w-full text-center py-4 bg-slate-50 text-slate-400 rounded-2xl text-[10px] font-black uppercase tracking-widest hover:bg-slate-100 hover:text-slate-600 transition-all">
                            <i class="fas fa-chevron-left mr-2"></i> Kembali ke rincian
                        </a>
                    </div>
                </div>
            </div>

            {{-- Trust Badges --}}
            <div class="mt-8 flex items-center justify-center gap-8 text-slate-300">
                <div class="flex items-center gap-2">
                    <i class="fas fa-lock text-xs"></i>
                    <span class="text-[9px] font-black uppercase tracking-widest">Enkripsi 256-bit</span>
                </div>
                <div class="flex items-center gap-2">
                    <i class="fas fa-check-circle text-xs"></i>
                    <span class="text-[9px] font-black uppercase tracking-widest">Midtrans Payment Gateaway</span>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('services.midtrans.client_key') }}"></script>
        <script type="text/javascript">
            var payButton = document.getElementById('pay-button');
            payButton.addEventListener('click', function () {
                window.snap.pay('{{ $data['snap_token'] }}', {
                    onSuccess: function(result) {
                        window.location.href = "{{ route('booking.success') }}?order_id={{ $data['order_id'] }}";
                    },
                    onPending: function(result) {
                        window.location.href = "{{ route('booking.success') }}?order_id={{ $data['order_id'] }}";
                    },
                    onError: function(result) {
                        alert("Pembayaran gagal!");
                    },
                    onClose: function() {
                        window.location.href = "{{ route('booking.cancelCheckout') }}";
                    }
                });
            });
        </script>
    @endpush
</x-app-layout>
