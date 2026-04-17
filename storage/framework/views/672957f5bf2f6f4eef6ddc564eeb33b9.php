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
     <?php $__env->slot('header', null, []); ?> 
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            <?php echo e(__('Syarat & Ketentuan')); ?>

        </h2>
     <?php $__env->endSlot(); ?>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <!-- Premium Container -->
            <div class="bg-white/80 backdrop-blur-xl overflow-hidden shadow-2xl sm:rounded-3xl border border-gray-100">
                
                <!-- Hero / Title Section -->
                <div class="relative bg-gradient-to-br from-indigo-500 to-purple-600 px-8 py-12 md:py-16 text-center overflow-hidden">
                    <!-- Decorative background shapes -->
                    <div class="absolute inset-0 bg-white/5 opacity-10 filter blur-sm"></div>
                    <div class="absolute -top-24 -right-24 w-48 h-48 bg-white/20 rounded-full blur-3xl"></div>
                    <div class="absolute -bottom-24 -left-24 w-64 h-64 bg-white/10 rounded-full blur-3xl"></div>
                    
                    <h3 class="relative text-3xl md:text-5xl font-extrabold text-white mb-4 tracking-tight shadow-sm">Syarat & Ketentuan Penggunaan</h3>
                    <p class="relative text-indigo-50 text-sm md:text-base max-w-2xl mx-auto font-medium">Selamat datang di <strong>lapango</strong> (Venue & Olahraga Mitra). Harap baca dengan saksama ketentuan yang berlaku pada platform kami.</p>
                </div>

                <!-- Content Area -->
                <div class="p-8 md:p-12 text-slate-700 leading-relaxed space-y-10">
                    
                    <!-- Section 1 -->
                    <div class="group">
                        <div class="flex items-center gap-4 mb-4">
                            <div class="flex items-center justify-center w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-600 font-bold text-xl group-hover:scale-110 group-hover:bg-indigo-600 group-hover:text-white transition-all duration-300 shadow-sm">
                                1
                            </div>
                            <h4 class="text-2xl font-bold text-slate-800 group-hover:text-indigo-600 transition-colors duration-300">Definisi</h4>
                        </div>
                        <div class="pl-16 space-y-3">
                            <div class="flex items-start gap-3">
                                <svg class="w-5 h-5 text-indigo-500 mt-1 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                <p><strong class="text-slate-900">Platform:</strong> Merujuk pada situs web dan layanan lapango.</p>
                            </div>
                            <div class="flex items-start gap-3">
                                <svg class="w-5 h-5 text-indigo-500 mt-1 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                <p><strong class="text-slate-900">Pengguna:</strong> Siapa saja yang mengakses atau menggunakan platform, termasuk Pelanggan dan Owner.</p>
                            </div>
                            <div class="flex items-start gap-3">
                                <svg class="w-5 h-5 text-indigo-500 mt-1 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                <p><strong class="text-slate-900">Owner:</strong> Pihak yang memiliki atau mengelola venue olahraga dan mendaftarkannya di platform kami.</p>
                            </div>
                            <div class="flex items-start gap-3">
                                <svg class="w-5 h-5 text-indigo-500 mt-1 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                <p><strong class="text-slate-900">Pelanggan:</strong> Pihak yang melakukan booking atau penyewaan venue melalui platform kami.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Section 2 -->
                    <div class="group">
                        <div class="flex items-center gap-4 mb-4">
                            <div class="flex items-center justify-center w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-600 font-bold text-xl group-hover:scale-110 group-hover:bg-indigo-600 group-hover:text-white transition-all duration-300 shadow-sm">
                                2
                            </div>
                            <h4 class="text-2xl font-bold text-slate-800 group-hover:text-indigo-600 transition-colors duration-300">Booking dan Pembayaran</h4>
                        </div>
                        <div class="p-6 ml-4 rounded-2xl bg-slate-50 border border-slate-100 text-slate-600 hover:shadow-md transition-shadow duration-300 leading-relaxed text-justify">
                            Proses booking dianggap sah setelah Pelanggan menyelesaikan proses pemesanan dan melakukan pembayaran sesuai dengan total harga yang tertera. Pembayaran harus diverifikasi oleh Owner atau Admin agar booking dapat dikonfirmasi. 
                            <span class="block mt-4 font-medium text-amber-700 bg-amber-50 p-4 rounded-xl border border-amber-200 shadow-sm flex items-start gap-3">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                                Semua transaksi bersifat final kecuali ada pembatalan dari pihak Owner.
                            </span>
                        </div>
                    </div>

                    <!-- Section 3 -->
                    <div class="group">
                        <div class="flex items-center gap-4 mb-4">
                            <div class="flex items-center justify-center w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-600 font-bold text-xl group-hover:scale-110 group-hover:bg-indigo-600 group-hover:text-white transition-all duration-300 shadow-sm">
                                3
                            </div>
                            <h4 class="text-2xl font-bold text-slate-800 group-hover:text-indigo-600 transition-colors duration-300">Kewajiban Pengguna</h4>
                        </div>
                        <div class="p-6 ml-4 rounded-2xl bg-slate-50 border border-slate-100 text-slate-600 hover:shadow-md transition-shadow duration-300 leading-relaxed text-justify">
                            Pengguna setuju untuk tidak menggunakan platform untuk tujuan ilegal atau yang dilarang oleh syarat ini. Pengguna bertanggung jawab penuh atas informasi yang diberikan, termasuk data diri dan bukti pembayaran.
                        </div>
                    </div>

                    <!-- Section 4 -->
                    <div class="group">
                        <div class="flex items-center gap-4 mb-4">
                            <div class="flex items-center justify-center w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-600 font-bold text-xl group-hover:scale-110 group-hover:bg-indigo-600 group-hover:text-white transition-all duration-300 shadow-sm">
                                4
                            </div>
                            <h4 class="text-2xl font-bold text-slate-800 group-hover:text-indigo-600 transition-colors duration-300">Batasan Tanggung Jawab</h4>
                        </div>
                        <div class="p-6 ml-4 rounded-2xl bg-slate-50 border border-slate-100 text-slate-600 hover:shadow-md transition-shadow duration-300 leading-relaxed text-justify">
                            <strong class="text-slate-900">lapango</strong> adalah platform yang menghubungkan Owner dan Pelanggan. Kami tidak bertanggung jawab atas kualitas layanan venue, perselisihan yang terjadi di lokasi, atau kerugian apa pun yang timbul dari penggunaan venue. Semua keluhan terkait fasilitas atau layanan harus disampaikan langsung kepada Owner.
                        </div>
                    </div>

                    <!-- Section 5 -->
                    <div class="group">
                        <div class="flex items-center gap-4 mb-4">
                            <div class="flex items-center justify-center w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-600 font-bold text-xl group-hover:scale-110 group-hover:bg-indigo-600 group-hover:text-white transition-all duration-300 shadow-sm">
                                5
                            </div>
                            <h4 class="text-2xl font-bold text-slate-800 group-hover:text-indigo-600 transition-colors duration-300">Perubahan Ketentuan</h4>
                        </div>
                        <div class="p-6 ml-4 rounded-2xl bg-slate-50 border border-slate-100 text-slate-600 hover:shadow-md transition-shadow duration-300 leading-relaxed text-justify">
                            Kami berhak untuk mengubah syarat dan ketentuan ini kapan saja. Perubahan akan berlaku segera setelah diposting di halaman ini. Penggunaan platform secara berkelanjutan setelah perubahan merupakan persetujuan Anda terhadap syarat dan ketentuan yang baru.
                        </div>
                    </div>

                    <hr class="my-8 border-slate-200">
                    
                    <!-- Footer Info -->
                    <div class="flex flex-col sm:flex-row items-center justify-between text-sm text-slate-500 bg-slate-50 p-5 rounded-2xl border border-slate-100 gap-4">
                        <div class="flex items-center gap-3">
                            <div class="p-2 bg-indigo-100 rounded-lg text-indigo-600">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </div>
                            <span class="font-medium">Pembaruan Terakhir Syarat & Ketentuan</span>
                        </div>
                        <div class="bg-white px-4 py-2 rounded-lg border border-slate-200 shadow-sm font-semibold text-indigo-600">
                            <?php echo e(\Carbon\Carbon::now()->translatedFormat('d F Y')); ?>

                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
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
<?php /**PATH C:\laragon\www\hantumalam\resources\views/syarat.blade.php ENDPATH**/ ?>