<?php if (isset($component)) { $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54 = $attributes; } ?>
<?php $component = App\View\Components\AppLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AppLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <!-- Hero Section with Animated Gradient & Glassmorphism -->
    <section class="relative bg-gradient-to-br from-indigo-900 via-indigo-700 to-purple-800 py-24 sm:py-32 overflow-hidden overflow-x-hidden">
        <!-- Abstract Decorations -->
        <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] opacity-10"></div>
        <div class="absolute -top-24 -left-24 w-96 h-96 bg-purple-500 rounded-full mix-blend-multiply filter blur-3xl opacity-50 animate-blob"></div>
        <div class="absolute top-0 -right-24 w-96 h-96 bg-indigo-500 rounded-full mix-blend-multiply filter blur-3xl opacity-50 animate-blob animation-delay-2000"></div>
        <div class="absolute -bottom-32 left-1/2 w-96 h-96 bg-pink-500 rounded-full mix-blend-multiply filter blur-3xl opacity-50 animate-blob animation-delay-4000"></div>

        <div class="relative container mx-auto px-4 sm:px-6 lg:px-8 z-10 text-center">
            <span class="inline-block py-1 px-3 rounded-full bg-white/10 text-indigo-100 text-sm font-semibold tracking-wider mb-6 border border-white/20 backdrop-blur-md">TENTANG KAMI</span>
            <div class="max-w-4xl mx-auto">
                <h2 class="text-4xl md:text-5xl lg:text-6xl font-extrabold tracking-tight text-white mb-6 drop-shadow-md">
                    Temukan & Booking Lapangan <br class="hidden md:block"/> Tanpa Ribet
                </h2>
                <p class="text-lg md:text-xl text-indigo-100 leading-relaxed font-light mb-10 max-w-3xl mx-auto">
                    <strong class="font-semibold text-white">lapango</strong> adalah platform digital terdepan yang menghubungkan Anda dengan berbagai lapangan olahraga terbaik di sekitar. Kami memudahkan pencarian, perbandingan fasilitas, dan akses informasi jadwal yang akurat, menjadikan pengalaman booking Anda lebih praktis dan efisien.
                </p>
                
                <a href="#fitur" class="inline-block bg-white text-indigo-600 hover:bg-slate-50 px-8 py-4 rounded-full font-bold shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
                    Pelajari Fitur Kami
                </a>
            </div>
        </div>
    </section>

    <!-- Key Features Section (Glass Cards) -->
    <section id="fitur" class="relative -mt-16 sm:-mt-24 z-20 pb-20">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div class="bg-white/90 backdrop-blur-xl p-8 rounded-3xl shadow-xl border border-slate-100/50 hover:shadow-indigo-200 hover:-translate-y-3 transition-all duration-500 group">
                    <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-indigo-100 to-indigo-50 text-indigo-600 flex items-center justify-center text-3xl mb-6 shadow-inner group-hover:scale-110 group-hover:rotate-3 transition-transform duration-300">
                        <i class="fas fa-map-marked-alt text-indigo-600"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-slate-900 mb-3 group-hover:text-indigo-600 transition-colors">Direktori Lengkap</h3>
                    <p class="text-slate-600 leading-relaxed">Temukan ribuan lapangan dari berbagai jenis olahraga dan lokasi, semua dalam genggaman Anda. Filter sesuai kebutuhan secara real-time.</p>
                </div>
                
                <!-- Feature 2 -->
                <div class="bg-white/90 backdrop-blur-xl p-8 rounded-3xl shadow-xl border border-slate-100/50 hover:shadow-purple-200 hover:-translate-y-3 transition-all duration-500 group">
                    <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-purple-100 to-purple-50 text-purple-600 flex items-center justify-center text-3xl mb-6 shadow-inner group-hover:scale-110 group-hover:-rotate-3 transition-transform duration-300">
                        <i class="fas fa-info-circle text-purple-600"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-slate-900 mb-3 group-hover:text-purple-600 transition-colors">Informasi Akurat</h3>
                    <p class="text-slate-600 leading-relaxed">Dapatkan detail lengkap setiap lapangan, mulai dari fasilitas, harga, hingga ketersediaan jadwal terkini tanpa harus menelpon pemilik.</p>
                </div>

                <!-- Feature 3 -->
                <div class="bg-white/90 backdrop-blur-xl p-8 rounded-3xl shadow-xl border border-slate-100/50 hover:shadow-indigo-200 hover:-translate-y-3 transition-all duration-500 group">
                    <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-indigo-100 to-indigo-50 flex items-center justify-center text-3xl mb-6 shadow-inner group-hover:scale-110 group-hover:rotate-3 transition-transform duration-300">
                        <i class="fas fa-chart-line text-indigo-600"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-slate-900 mb-3 group-hover:text-indigo-600 transition-colors">Citra Profesional</h3>
                    <p class="text-slate-600 leading-relaxed">Bantu lapangan Anda tampil profesional online, menarik lebih banyak pemain, dan meningkatkan kepercayaan dengan ulasan asli pengguna.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works Section -->
    <section class="py-20 sm:py-32 bg-slate-50 relative overflow-hidden">
        <!-- SVG Wave background -->
        <div class="absolute inset-x-0 top-0 text-white">
            <svg viewBox="0 0 1440 120" class="w-full h-auto" preserveAspectRatio="none"><path d="M0,0 L1440,0 L1440,60 C1440,60 1140,120 720,120 C300,120 0,60 0,60 L0,0 Z" fill="currentColor"></path></svg>
        </div>

        <div class="container mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="text-center max-w-3xl mx-auto mb-20">
                <span class="text-indigo-600 font-bold uppercase tracking-wider text-sm mb-2 block">Tiga Langkah Mudah</span>
                <h2 class="text-3xl md:text-5xl font-extrabold tracking-tight text-slate-900 mb-6">Bagaimana Cara Kerja lapango?</h2>
                <p class="text-lg text-slate-600">Hanya dalam 3 langkah mudah untuk menemukan dan memesan lapangan impian Anda. Nikmati kemudahannya.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-12 text-center relative">
                <!-- Decorative Connecting Line for Desktop -->
                <div class="hidden md:block absolute top-[4rem] left-[15%] right-[15%] h-0.5 bg-gradient-to-r from-transparent via-indigo-200 to-transparent"></div>

                <!-- Step 1 -->
                <div class="relative flex flex-col items-center group">
                    <div class="w-32 h-32 rounded-full bg-white shadow-xl shadow-indigo-100 flex items-center justify-center mb-8 relative z-10 border-4 border-slate-50 group-hover:border-indigo-100 transition-all duration-300 group-hover:scale-105">
                        <div class="w-16 h-16 flex justify-center items-center bg-indigo-600 text-white text-3xl font-bold rounded-2xl shadow-inner transform -rotate-12 group-hover:rotate-0 transition-transform duration-300">
                            1
                        </div>
                    </div>
                    <h3 class="text-2xl font-bold text-slate-900 mb-3">Jelajahi</h3>
                    <p class="text-slate-600 leading-relaxed px-4">Lihat direktori lapangan olahraga yang tersedia di berbagai lokasi terdekat dari tempat Anda.</p>
                </div>

                <!-- Step 2 -->
                <div class="relative flex flex-col items-center group">
                    <div class="w-32 h-32 rounded-full bg-white shadow-xl shadow-indigo-100 flex items-center justify-center mb-8 relative z-10 border-4 border-slate-50 group-hover:border-indigo-100 transition-all duration-300 group-hover:scale-105">
                        <div class="w-16 h-16 flex justify-center items-center bg-purple-600 text-white text-3xl font-bold rounded-2xl shadow-inner transform rotate-12 group-hover:rotate-0 transition-transform duration-300">
                            2
                        </div>
                    </div>
                    <h3 class="text-2xl font-bold text-slate-900 mb-3">Temukan</h3>
                    <p class="text-slate-600 leading-relaxed px-4">Dapatkan informasi lengkap dari lapangan pilihan Anda, mulai dari foto, harga, hingga jadwal yang tersedia.</p>
                </div>

                <!-- Step 3 -->
                <div class="relative flex flex-col items-center group">
                    <div class="w-32 h-32 rounded-full bg-white shadow-xl shadow-indigo-100 flex items-center justify-center mb-8 relative z-10 border-4 border-slate-50 group-hover:border-indigo-100 transition-all duration-300 group-hover:scale-105">
                        <div class="w-16 h-16 flex justify-center items-center bg-pink-600 text-white text-3xl font-bold rounded-2xl shadow-inner transform -rotate-6 group-hover:rotate-0 transition-transform duration-300">
                            3
                        </div>
                    </div>
                    <h3 class="text-2xl font-bold text-slate-900 mb-3">Booking</h3>
                    <p class="text-slate-600 leading-relaxed px-4">Pilih jadwal, lakukan pembayaran, dan konfirmasi. Lapangan telah berhasil Anda amankan!</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Comparison Section -->
    <section class="py-20 sm:py-32 bg-white relative">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-4xl mx-auto mb-16">
                <span class="text-indigo-600 font-bold uppercase tracking-wider text-sm mb-2 block">Mengapa Harus Kami?</span>
                <h2 class="text-3xl md:text-5xl font-extrabold tracking-tight text-slate-900 mb-6">Promosi Konvensional vs Digital</h2>
                <p class="text-lg text-slate-600">Bedanya cara mempromosikan lapangan olahraga secara manual dengan publikasi pintar melalui lapango.</p>
            </div>
            
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-12 items-stretch max-w-6xl mx-auto">
                <!-- Konvensional -->
                <div class="bg-slate-50 p-8 sm:p-12 rounded-[2.5rem] border border-slate-200">
                    <div class="w-16 h-16 flex items-center justify-center rounded-2xl bg-red-100 text-red-500 text-2xl mb-6 shadow-sm"><i class="fas fa-times"></i></div>
                    <h3 class="text-3xl font-bold text-slate-800 mb-8 border-b border-slate-200 pb-4">Cara Lama</h3>
                    <ul class="space-y-6">
                        <li class="flex items-start gap-5">
                            <div class="flex-shrink-0 w-8 h-8 flex items-center justify-center bg-red-100 text-red-600 rounded-full mt-1 border border-red-200"><i class="fas fa-phone-slash text-sm"></i></div>
                            <div>
                                <h4 class="font-bold text-slate-800 text-lg mb-1">Informasi Terbatas</h4>
                                <p class="text-slate-600 leading-relaxed">Promosi lapangan hanya mengandalkan spanduk, media sosial pribadi, atau sekadar dari mulut ke mulut.</p>
                            </div>
                        </li>
                        <li class="flex items-start gap-5">
                             <div class="flex-shrink-0 w-8 h-8 flex items-center justify-center bg-red-100 text-red-600 rounded-full mt-1 border border-red-200"><i class="fas fa-exclamation-triangle text-sm"></i></div>
                            <div>
                                <h4 class="font-bold text-slate-800 text-lg mb-1">Sulit Ditemukan</h4>
                                <p class="text-slate-600 leading-relaxed">Calon pengguna kesulitan mencari lokasi spesifik atau mengecek apakah lapangan sedang kosong atau penuh.</p>
                            </div>
                        </li>
                        <li class="flex items-start gap-5">
                             <div class="flex-shrink-0 w-8 h-8 flex items-center justify-center bg-red-100 text-red-600 rounded-full mt-1 border border-red-200"><i class="fas fa-clipboard-list text-sm"></i></div>
                            <div>
                                <h4 class="font-bold text-slate-800 text-lg mb-1">Pencatatan Manual</h4>
                                <p class="text-slate-600 leading-relaxed">Booking masih menggunakan buku jadwal yang rentan hilang, rusak, atau terjadi double booking.</p>
                            </div>
                        </li>
                    </ul>
                </div>

                <!-- Digital with lapango -->
                <div class="bg-gradient-to-br from-indigo-600 to-purple-700 p-8 sm:p-12 rounded-[2.5rem] shadow-2xl relative overflow-hidden transform lg:-translate-y-4">
                    <!-- Glass shine effect -->
                    <div class="absolute top-0 right-0 w-64 h-64 bg-white opacity-5 rounded-full blur-3xl transform translate-x-1/2 -translate-y-1/2"></div>
                    
                    <div class="relative z-10">
                        <div class="w-16 h-16 flex items-center justify-center rounded-2xl bg-white/20 backdrop-blur-sm text-green-300 border border-white/20 text-2xl mb-6 shadow-sm"><i class="fas fa-check"></i></div>
                        <h3 class="text-3xl font-bold text-white mb-8 border-b border-indigo-400/30 pb-4">Cara lapango</h3>
                        <ul class="space-y-6">
                            <li class="flex items-start gap-5">
                                <div class="flex-shrink-0 w-8 h-8 flex items-center justify-center bg-white/20 backdrop-blur-sm text-indigo-100 border border-white/20 rounded-full mt-1"><i class="fas fa-globe text-sm"></i></div>
                                <div>
                                    <h4 class="font-bold text-white text-lg mb-1">Jangkauan Masif</h4>
                                    <p class="text-indigo-100/90 leading-relaxed">Lapangan dipublikasikan di internet dan otomatis menjangkau pangsa pasar pemain olahraga yang jauh lebih luas.</p>
                                </div>
                            </li>
                            <li class="flex items-start gap-5">
                                 <div class="flex-shrink-0 w-8 h-8 flex items-center justify-center bg-white/20 backdrop-blur-sm text-indigo-100 border border-white/20 rounded-full mt-1"><i class="fas fa-calendar-check text-sm"></i></div>
                                <div>
                                    <h4 class="font-bold text-white text-lg mb-1">Otomasi Jadwal & Info</h4>
                                    <p class="text-indigo-100/90 leading-relaxed">Pemain dapat melihat foto, fasilitas, ketersediaan jadwal, & langsung booking mandiri 24 jam nonstop.</p>
                                </div>
                            </li>
                            <li class="flex items-start gap-5">
                                <div class="flex-shrink-0 w-8 h-8 flex items-center justify-center bg-white/20 backdrop-blur-sm text-indigo-100 border border-white/20 rounded-full mt-1"><i class="fas fa-shield-alt text-sm"></i></div>
                                <div>
                                    <h4 class="font-bold text-white text-lg mb-1">Meningkatkan Kredibilitas</h4>
                                    <p class="text-indigo-100/90 leading-relaxed">Sistem pembayaran terverifikasi, riwayat data tersimpan aman, dan manajemen keuangan lebih rapi.</p>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="py-20 sm:py-32 bg-slate-50 border-t border-slate-100">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <span class="text-indigo-600 font-bold uppercase tracking-wider text-sm mb-2 block">Testimoni</span>
                <h2 class="text-3xl md:text-5xl font-extrabold tracking-tight text-slate-900 mb-6">Apa Kata Mereka?</h2>
                 <p class="text-lg text-slate-600">lapango telah membantu banyak komunitas olahraga dan pemilik lapangan di berbagai daerah.</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-6xl mx-auto">
                <?php $__empty_1 = true; $__currentLoopData = $testimonials; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $review): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="bg-white p-8 rounded-3xl shadow-xl shadow-slate-200/50 border border-slate-100 hover:-translate-y-2 transition-all duration-300">
                    <div class="flex text-amber-400 mb-6 text-xl space-x-1">
                        <?php for($i = 1; $i <= 5; $i++): ?>
                            <?php if($i <= $review->rating): ?>
                                <i class="fas fa-star"></i>
                            <?php else: ?>
                                <i class="fas fa-star text-slate-200"></i>
                            <?php endif; ?>
                        <?php endfor; ?>
                    </div>
                    <p class="text-slate-700 italic leading-relaxed mb-6 font-medium">"<?php echo e($review->comment); ?>"</p>
                    <div class="flex items-center gap-4">
                        <?php
                            $colors = [
                                ['bg' => 'bg-indigo-100', 'text' => 'text-indigo-600'],
                                ['bg' => 'bg-purple-100', 'text' => 'text-purple-600'],
                                ['bg' => 'bg-pink-100', 'text' => 'text-pink-600'],
                                ['bg' => 'bg-blue-100', 'text' => 'text-blue-600'],
                                ['bg' => 'bg-emerald-100', 'text' => 'text-emerald-600'],
                            ];
                            $color = $colors[$index % count($colors)];
                        ?>
                        
                        
                        <div class="w-12 h-12 <?php echo e($color['bg']); ?> rounded-full flex items-center justify-center <?php echo e($color['text']); ?> font-bold text-xl uppercase">
                            <?php echo e(substr($review->user->name ?? 'U', 0, 1)); ?>

                        </div>

                        <div>
                            <div class="font-bold text-slate-900"><?php echo e($review->user->name ?? 'Pelanggan'); ?></div>
                            <div class="text-sm text-slate-500">Penyewa <?php echo e($review->lapangan->name ?? 'Lapangan'); ?></div>
                        </div>
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="col-span-full text-center py-10">
                        <p class="text-slate-500">Belum ada ulasan positif dari pelanggan saat ini.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- FAQ Section with Accordions -->
    <section class="py-20 sm:py-32 bg-white">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8 max-w-3xl">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-5xl font-extrabold tracking-tight text-slate-900 mb-6">Pertanyaan Populer</h2>
                <p class="text-lg text-slate-600">Masih bingung? Temukan jawaban cepat di bawah ini.</p>
            </div>
            
            <div class="space-y-4">
                <!-- FAQ Item 1 -->
                <div x-data="{ open: false }" class="bg-slate-50 rounded-2xl border border-slate-200 overflow-hidden hover:border-indigo-300 transition-colors">
                    <button @click="open = !open" class="flex items-center justify-between w-full p-6 text-left focus:outline-none">
                        <span class="text-lg font-bold text-slate-800">Apa itu lapango?</span>
                        <div class="w-8 h-8 rounded-full bg-white shadow flex items-center justify-center text-indigo-500 transform transition-transform duration-300" :class="{ 'rotate-180 bg-indigo-500 text-white': open }">
                            <i class="fas fa-chevron-down"></i>
                        </div>
                    </button>
                    <div x-show="open" x-collapse x-transition.duration.300ms class="px-6 pb-6 text-slate-600 leading-relaxed text-base">
                        lapango adalah platform promosi dan direktori lapangan olahraga yang membantu pemilik lapangan mendigitalisasi usahanya serta memudahkan pengguna umum untuk mencari, membandingkan, dan memesan lapangan secara online.
                    </div>
                </div>

                <!-- FAQ Item 2 -->
                <div x-data="{ open: false }" class="bg-slate-50 rounded-2xl border border-slate-200 overflow-hidden hover:border-indigo-300 transition-colors">
                    <button @click="open = !open" class="flex items-center justify-between w-full p-6 text-left focus:outline-none">
                        <span class="text-lg font-bold text-slate-800">Siapa saja yang dapat mendaftar?</span>
                        <div class="w-8 h-8 rounded-full bg-white shadow flex items-center justify-center text-indigo-500 transform transition-transform duration-300" :class="{ 'rotate-180 bg-indigo-500 text-white': open }">
                            <i class="fas fa-chevron-down"></i>
                        </div>
                    </button>
                    <div x-show="open" x-collapse x-transition.duration.300ms class="px-6 pb-6 text-slate-600 leading-relaxed text-base">
                        Platform ini terbuka untuk umum. Baik Anda seorang pemilik, pengelola fasilitas olahraga, maupun masyarakat pecinta olahraga yang ingin menyewa lapangan, semua dapat mendaftar dengan membuat akun secara gratis.
                    </div>
                </div>

                <!-- FAQ Item 3 -->
                <div x-data="{ open: false }" class="bg-slate-50 rounded-2xl border border-slate-200 overflow-hidden hover:border-indigo-300 transition-colors">
                    <button @click="open = !open" class="flex items-center justify-between w-full p-6 text-left focus:outline-none">
                        <span class="text-lg font-bold text-slate-800">Bagaimana cara memanaskan (mendaftarkan) lapangan saya?</span>
                        <div class="w-8 h-8 rounded-full bg-white shadow flex items-center justify-center text-indigo-500 transform transition-transform duration-300" :class="{ 'rotate-180 bg-indigo-500 text-white': open }">
                            <i class="fas fa-chevron-down"></i>
                        </div>
                    </button>
                    <div x-show="open" x-collapse x-transition.duration.300ms class="px-6 pb-6 text-slate-600 leading-relaxed text-base">
                        Sangat mudah! Anda cukup menghubungi tim admin kami melalui tombol "Daftarkan Lapangan" di bawah ini. Tim kami akan segera melakukan verifikasi dan memastikan lapangan Anda online dalam hitungan jam.
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action Banner -->
    <section class="py-24 relative overflow-hidden">
        <!-- SVG background inside CTA -->
        <div class="absolute inset-0 bg-indigo-900 border-t border-indigo-800"></div>
        <div class="absolute right-0 top-0 opacity-10">
            <svg width="404" height="404" fill="none" viewBox="0 0 404 404"><defs><pattern id="85737c0e-0916-41d7-917f-596dc7edfa27" x="0" y="0" width="20" height="20" patternUnits="userSpaceOnUse"><rect x="0" y="0" width="4" height="4" fill="currentColor"></rect></pattern></defs><rect width="404" height="404" fill="url(#85737c0e-0916-41d7-917f-596dc7edfa27)"></rect></svg>
        </div>

        <div class="container mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
            <div class="max-w-3xl mx-auto">
                <h2 class="text-4xl md:text-5xl font-extrabold text-white mb-6 drop-shadow-md tracking-tight">
                    Tingkatkan Omzet Lapangan <br/><span class="text-indigo-300">Mulai Hari Ini</span>
                </h2>
                <p class="text-xl text-indigo-100 font-light mb-10 max-w-2xl mx-auto">
                    Bergabunglah dengan ratusan pengusaha fasilitas olahraga lainnya yang telah mempercayakan operasional bisnisnya bersama kami.
                </p>
                <div class="flex flex-col sm:flex-row justify-center gap-4">
                    <a href="https://wa.me/6289526054970?text=Halo%20Admin%20lapango,%20saya%20tertarik%20untuk%20mendaftarkan%20lapangan%20saya." target="_blank" class="bg-white text-indigo-900 hover:bg-slate-50 px-10 py-5 rounded-full text-xl font-bold transition shadow-2xl hover:shadow-white/20 transform hover:-translate-y-1 flex items-center justify-center gap-3">
                        <i class="fab fa-whatsapp text-green-500 text-2xl"></i> Daftarkan Lapangan
                    </a>
                </div>
            </div>
        </div>
    </section>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $attributes = $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $component = $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php /**PATH C:\laragon\www\hantumalam\resources\views/lapango/info.blade.php ENDPATH**/ ?>