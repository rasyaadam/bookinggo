{{-- 
    Premium Footer - VENOM
    Redesigned with: gradient brand, icon cards for social, feature chips, contact card
--}}
<footer class="bg-slate-900 text-white relative overflow-hidden">

    {{-- Subtle background glow --}}
    <div class="absolute -top-32 -left-32 w-96 h-96 bg-indigo-900/20 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute -bottom-20 right-0 w-80 h-80 bg-violet-900/10 rounded-full blur-3xl pointer-events-none"></div>

    <div class="relative container mx-auto py-14 px-4 sm:px-6 lg:px-8">

        {{-- TOP SECTION --}}
        <div class="grid grid-cols-1 md:grid-cols-12 gap-10">

            {{-- Brand Column (4/12) --}}
            <div class="md:col-span-4">
                {{-- Logo / Brand --}}
                <a href="{{ route('owner.dashboard') }}" class="inline-flex items-center gap-2 mb-4">
                    <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-indigo-500 to-violet-600 flex items-center justify-center shadow-lg shadow-indigo-900/50">
                        <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20"><path d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-.293.707L13 10.414V17a1 1 0 01-.553.894l-4 2A1 1 0 017 19v-8.586L3.293 6.707A1 1 0 013 6V4z"/></svg>
                    </div>
                    <span class="text-2xl font-black tracking-wide text-white">Lapango</span>
                </a>
                <p class="text-slate-400 text-sm leading-relaxed mb-6 max-w-xs">
                    Booking lapangan olahraga favoritmu dengan mudah, cepat, dan aman. Tersedia berbagai pilihan olahraga.
                </p>

                {{-- Feature Chips --}}
                <div class="flex flex-wrap gap-2">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-slate-800 border border-slate-700 rounded-full text-[11px] font-semibold text-slate-300">
                        <svg class="w-3 h-3 text-indigo-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                        Booking Instan
                    </span>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-slate-800 border border-slate-700 rounded-full text-[11px] font-semibold text-slate-300">
                        <svg class="w-3 h-3 text-indigo-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                        Jadwal Real-time
                    </span>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-slate-800 border border-slate-700 rounded-full text-[11px] font-semibold text-slate-300">
                        <svg class="w-3 h-3 text-indigo-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                        Promo Eksklusif
                    </span>
                </div>
            </div>

            {{-- Navigasi (2/12) --}}
            <div class="md:col-span-2 md:col-start-6">
                <h4 class="text-xs font-black text-slate-400 uppercase tracking-[0.15em] mb-5">Navigasi</h4>
                <ul class="space-y-3">
                    <li><a href="{{ route('home') }}" class="text-slate-300 hover:text-white text-sm font-medium transition-colors hover:translate-x-0.5 inline-block transition-transform">Beranda</a></li>
                    <li><a href="{{ route('lapangan.index') }}" class="text-slate-300 hover:text-white text-sm font-medium transition-colors hover:translate-x-0.5 inline-block transition-transform">Cari Lapangan</a></li>
                    <li><a href="{{ route('tentang.index') }}" class="text-slate-300 hover:text-white text-sm font-medium transition-colors hover:translate-x-0.5 inline-block transition-transform">Tentang Kami</a></li>
                    <li><a href="{{ route('syarat.index') }}" class="text-slate-300 hover:text-white text-sm font-medium transition-colors hover:translate-x-0.5 inline-block transition-transform">Syarat & Ketentuan</a></li>
                </ul>
            </div>

            {{-- Layanan & Sosmed (4/12) --}}
            <div class="md:col-span-4 md:col-start-9 space-y-6">

                {{-- Contact Card --}}
                <div>
                    <h4 class="text-xs font-black text-slate-400 uppercase tracking-[0.15em] mb-4">Layanan Pelanggan</h4>
                    <a href="https://wa.me/6289526054970" target="_blank" rel="noopener noreferrer"
                       class="flex items-center gap-3 bg-slate-800/80 border border-slate-700 hover:border-emerald-500/50 hover:bg-slate-800 rounded-xl p-3.5 transition-all group">
                        <div class="w-9 h-9 rounded-lg bg-emerald-500/10 flex items-center justify-center flex-shrink-0 group-hover:bg-emerald-500/20 transition-colors">
                            <i class="fab fa-whatsapp text-emerald-400 text-lg"></i>
                        </div>
                        <div>
                            <p class="text-white font-bold text-sm">089526054970</p>
                            <p class="text-slate-400 text-[11px]">Senin – Minggu, 07:00 – 23:00 WIB</p>
                        </div>
                        <svg class="w-4 h-4 text-slate-600 group-hover:text-emerald-400 ml-auto transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                    </a>
                </div>

                {{-- Social Media --}}
                <div>
                    <h4 class="text-xs font-black text-slate-400 uppercase tracking-[0.15em] mb-4">Ikuti Kami</h4>
                    <div class="flex gap-3">
                        <a href="https://www.facebook.com/share/1RAnctgzrr/" target="_blank" rel="noopener noreferrer"
                           class="w-10 h-10 rounded-xl bg-slate-800 border border-slate-700 flex items-center justify-center text-slate-400 hover:bg-blue-600 hover:border-blue-600 hover:text-white transition-all duration-200 hover:scale-110">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="https://www.instagram.com/rasyaadamss?igsh=cDRhODE0YXN2MDg=" target="_blank" rel="noopener noreferrer"
                           class="w-10 h-10 rounded-xl bg-slate-800 border border-slate-700 flex items-center justify-center text-slate-400 hover:bg-gradient-to-br hover:from-pink-500 hover:to-orange-400 hover:border-pink-500 hover:text-white transition-all duration-200 hover:scale-110">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="https://www.tiktok.com/@sya_tra?_r=1&_t=ZS-933SZgxuvVy" target="_blank" rel="noopener noreferrer"
                           class="w-10 h-10 rounded-xl bg-slate-800 border border-slate-700 flex items-center justify-center text-slate-400 hover:bg-slate-950 hover:border-slate-500 hover:text-white transition-all duration-200 hover:scale-110">
                            <i class="fab fa-tiktok"></i>
                        </a>
                    </div>
                </div>

            </div>
        </div>

        {{-- BOTTOM BAR --}}
        <div class="mt-10 pt-6 border-t border-slate-800 flex flex-col sm:flex-row items-center justify-between gap-3">
            <p class="text-slate-500 text-xs">
                &copy; {{ date('Y') }} <span class="text-slate-400 font-semibold">Lapango</span>. All Rights Reserved.
            </p>
            <div class="flex items-center gap-1.5 text-slate-600 text-xs">
                <svg class="w-3.5 h-3.5 text-indigo-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"/></svg>
                <span>Transaksi Aman & Terenkripsi</span>
            </div>
        </div>

    </div>
</footer>
