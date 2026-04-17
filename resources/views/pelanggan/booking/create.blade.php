<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Konfirmasi Pemesanan Lapangan') }}
        </h2>
    </x-slot>

    <div class="py-10 bg-slate-50 min-h-screen">
        <div class="max-w-xl mx-auto px-4 sm:px-6 lg:px-8">
            {{-- Header Profil / Judul --}}
            <div class="text-center mb-8">
                <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Detail Pemesanan</h1>
                <p class="text-slate-500 mt-2">Tinjau kembali pesanan Anda sebelum melakukan pembayaran.</p>
            </div>

            <div class="bg-white rounded-3xl shadow-xl shadow-slate-200/60 overflow-hidden border border-slate-100">
                <div class="p-8">
                    {{-- Countdown Timer Premium --}}
                    <div class="mb-8 p-4 bg-rose-50 border border-rose-100 rounded-2xl flex items-center justify-between"
                         x-data="confirmationCountdown('{{ $expires_at }}')" x-init="startTimer()">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-rose-500 rounded-full flex items-center justify-center text-white animate-pulse">
                                <i class="fas fa-history text-lg"></i>
                            </div>
                            <div>
                                <p class="text-sm text-rose-900 font-bold leading-tight">Waktu Konfirmasi</p>
                                <p class="text-[11px] text-rose-600 mt-0.5">Selesaikan sebelum waktu habis.</p>
                            </div>
                        </div>
                        <div class="text-2xl font-black text-rose-600 tracking-wider tabular-nums bg-white px-4 py-2 rounded-xl border border-rose-100 shadow-sm" x-text="timeLeft"></div>
                    </div>

                    {{-- Info Lapangan --}}
                    <div class="space-y-6 mb-8">
                        <div class="flex items-start gap-4">
                            <div class="w-16 h-16 rounded-2xl overflow-hidden flex-shrink-0 shadow-sm border border-slate-100">
                                <img src="{{ $lapangan->image_url }}" alt="{{ $lapangan->name }}" class="w-full h-full object-cover">
                            </div>
                            <div>
                                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-widest">Nama Lapangan</p>
                                <p class="text-xl font-extrabold text-slate-900 leading-tight">{{ $lapangan->name }}</p>
                                <span class="inline-block px-2 py-0.5 bg-indigo-100 text-indigo-700 text-[10px] font-black rounded-md uppercase mt-1">
                                    {{ $lapangan->type }}
                                </span>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-6">
                            <div class="flex items-start gap-3">
                                <div class="w-10 h-10 bg-slate-50 rounded-xl flex items-center justify-center text-slate-500 flex-shrink-0">
                                    <i class="fas fa-calendar-day"></i>
                                </div>
                                <div>
                                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Tanggal</p>
                                    <p class="text-sm font-bold text-slate-800">{{ $displayDate }}</p>
                                </div>
                            </div>
                            <div class="flex items-start gap-3">
                                <div class="w-10 h-10 bg-slate-50 rounded-xl flex items-center justify-center text-slate-500 flex-shrink-0">
                                    <i class="fas fa-clock"></i>
                                </div>
                                <div>
                                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Waktu</p>
                                    <p class="text-sm font-bold text-slate-800">{{ $jamMulai }} - {{ $jamSelesai }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="pt-6 border-t border-slate-100 flex items-center justify-between">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-emerald-50 rounded-xl flex items-center justify-center text-emerald-600 flex-shrink-0">
                                    <i class="fas fa-tags"></i>
                                </div>
                                <div>
                                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest text-left">Total Pembayaran</p>
                                    <p class="text-2xl font-black text-slate-900">Rp {{ number_format($totalHarga, 0, ',', '.') }}</p>
                                </div>
                            </div>
                            <div class="bg-indigo-600 text-white px-3 py-1 rounded-full text-[10px] font-black tracking-tighter uppercase">
                                {{ $totalJam }} Jam
                            </div>
                        </div>
                    </div>

                    <form action="{{ route('booking.store') }}" method="POST" x-data="{ paymentType: 'dp' }">
                        @csrf
                        <input type="hidden" name="draft_id" value="{{ $draft_id }}">

                        {{-- Pilihan Jenis Pembayaran Modern --}}
                        <div class="mb-8">
                            <label class="font-black text-slate-900 text-sm uppercase tracking-widest mb-4 block">Pilih Metode Bayar:</label>
                            
                            <div class="grid grid-cols-1 gap-3">
                                <label :class="paymentType === 'dp' ? 'border-indigo-600 ring-4 ring-indigo-50 bg-indigo-50/10' : 'border-slate-200'"
                                       class="relative flex flex-col p-4 border-2 rounded-2xl cursor-pointer transition-all duration-300">
                                    <input type="radio" name="payment_type" value="dp" x-model="paymentType" class="sr-only">
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center gap-3">
                                            <div :class="paymentType === 'dp' ? 'bg-indigo-600 border-indigo-600' : 'bg-white border-slate-300'"
                                                 class="w-5 h-5 border-2 rounded-full flex items-center justify-center">
                                                <div x-show="paymentType === 'dp'" class="w-1.5 h-1.5 bg-white rounded-full"></div>
                                            </div>
                                            <span class="font-extrabold text-slate-900">DP (Uang Muka) 50%</span>
                                        </div>
                                        <span class="text-indigo-600 font-black text-xs">Rp {{ number_format($totalHarga * 0.5, 0, ',', '.') }}</span>
                                    </div>
                                    <p class="text-[11px] text-slate-500 mt-2 ml-8">Bayar setengahnya sekarang, sisa pembayaran dilakukan di lokasi saat main.</p>
                                </label>

                                <label :class="paymentType === 'full' ? 'border-indigo-600 ring-4 ring-indigo-50 bg-indigo-50/10' : 'border-slate-200'"
                                       class="relative flex flex-col p-4 border-2 rounded-2xl cursor-pointer transition-all duration-300">
                                    <input type="radio" name="payment_type" value="full" x-model="paymentType" class="sr-only">
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center gap-3">
                                            <div :class="paymentType === 'full' ? 'bg-indigo-600 border-indigo-600' : 'bg-white border-slate-300'"
                                                 class="w-5 h-5 border-2 rounded-full flex items-center justify-center">
                                                <div x-show="paymentType === 'full'" class="w-1.5 h-1.5 bg-white rounded-full"></div>
                                            </div>
                                            <span class="font-extrabold text-slate-900">Bayar Lunas (100%)</span>
                                        </div>
                                        <span class="text-indigo-600 font-black text-xs">Rp {{ number_format($totalHarga, 0, ',', '.') }}</span>
                                    </div>
                                    <p class="text-[11px] text-slate-500 mt-2 ml-8">Lakukan pembayaran penuh secara instan dan aman via Midtrans Payment Gateway.</p>
                                </label>
                            </div>
                            @error('payment_type')
                                <p class="mt-2 text-xs text-red-600 font-bold italic">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Hidden inputs --}}
                        <input type="hidden" name="lapangan_id" value="{{ $lapangan->id }}">
                        <input type="hidden" name="tanggal" value="{{ $selectedDate }}">
                        @foreach ($jadwal_ids as $id)
                            <input type="hidden" name="jadwal_id[]" value="{{ $id }}">
                        @endforeach

                        <div class="flex flex-col gap-3 mt-10">
                            <button type="submit"
                                    class="w-full flex items-center justify-center gap-3 bg-red-600 hover:bg-red-700 text-white py-4 rounded-2xl text-base font-black uppercase tracking-widest shadow-lg shadow-red-200 transition-all active:scale-[0.98]">
                                <i class="fas fa-check-circle"></i>
                                Konfirmasi & Bayar Sekarang
                            </button>
                            
                             <a href="{{ route('lapangan.show', ['lapangan' => $lapangan->id, 'tanggal' => $selectedDate]) }}&{{ http_build_query(['slots' => $jadwal_ids]) }}"
                                class="w-full text-center py-4 bg-slate-100 text-slate-500 rounded-2xl text-xs font-bold uppercase tracking-widest hover:bg-slate-200 transition-all">
                                 <i class="fas fa-arrow-left mr-2"></i> Kembali ke Jadwal
                             </a>
                        </div>
                    </form>
                </div>
            </div>
            
            {{-- Footer Trust Badge --}}
            <div class="mt-8 flex items-center justify-center gap-6 text-slate-400 opacity-60">
                <div class="flex items-center gap-2">
                    <i class="fas fa-shield-alt text-lg"></i>
                    <span class="text-[10px] font-bold uppercase tracking-widest">Aman & Terpercaya</span>
                </div>
                <div class="flex items-center gap-2">
                    <i class="fas fa-bolt text-lg"></i>
                    <span class="text-[10px] font-bold uppercase tracking-widest">Konfirmasi Instan</span>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('confirmationCountdown', (expiresAt) => ({
                timeLeft: '--:--',
                expiry: new Date(expiresAt).getTime(),
                
                startTimer() {
                    this.updateTimer();
                    setInterval(() => {
                        this.updateTimer();
                    }, 1000);
                },
                
                updateTimer() {
                    const now = new Date().getTime();
                    const distance = this.expiry - now;
                    
                    if (distance < 0) {
                        this.timeLeft = '00:00';
                        // Refresh page to release draft or show expired message
                        window.location.reload();
                        return;
                    }
                    
                    const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                    const seconds = Math.floor((distance % (1000 * 60)) / 1000);
                    
                    this.timeLeft = 
                        (minutes < 10 ? '0' + minutes : minutes) + ':' + 
                        (seconds < 10 ? '0' + seconds : seconds);
                }
            }));
        });
    </script>
    @endpush
</x-app-layout>
