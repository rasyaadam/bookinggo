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
    <div class="bg-slate-50 min-h-screen pb-20">
        
        <div class="relative h-64 md:h-80 bg-gradient-to-br from-indigo-600 via-indigo-700 to-slate-900 overflow-hidden">
            
            <div class="absolute top-4 left-4 sm:top-6 sm:left-6 md:top-8 md:left-8 z-20">
                <a href="<?php echo e(url()->previous()); ?>" class="inline-flex items-center gap-2 px-4 py-2 bg-white/10 hover:bg-white/20 text-white text-sm font-semibold rounded-full backdrop-blur-md border border-white/20 transition-all shadow-sm group">
                    <svg class="w-5 h-5 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                    Kembali
                </a>
            </div>

            
            <div class="absolute inset-0 opacity-20">
                <div class="absolute top-0 -left-20 w-80 h-80 bg-white rounded-full blur-3xl"></div>
                <div class="absolute bottom-0 -right-20 w-80 h-80 bg-indigo-400 rounded-full blur-3xl"></div>
            </div>
            
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-full flex items-end">
                <div class="pb-8 md:pb-12 flex flex-col md:flex-row items-center md:items-end gap-6 w-full text-center md:text-left">
                    
                    <div class="relative z-10 -mb-1 md:mb-0">
                        <div class="w-24 h-24 md:w-32 md:h-32 rounded-3xl bg-white p-1.5 shadow-2xl rotate-3 transform hover:rotate-0 transition-transform duration-500">
                            <div class="w-full h-full rounded-2xl bg-indigo-50 flex items-center justify-center border-2 border-indigo-100">
                                <span class="text-3xl md:text-5xl font-black text-indigo-600">
                                    <?php echo e(substr($owner->name, 0, 1)); ?>

                                </span>
                            </div>
                        </div>
                        <div class="absolute -bottom-2 -right-2 bg-emerald-500 text-white p-1.5 rounded-full border-4 border-white shadow-lg animate-bounce">
                            <svg class="w-4 h-4 md:w-5 md:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path></svg>
                        </div>
                    </div>

                    
                    <div class="flex-grow space-y-2">
                        <div class="flex flex-col md:flex-row items-center md:items-end gap-2 md:gap-4">
                            <h1 class="text-3xl md:text-4xl font-black text-white tracking-tight">
                                <?php echo e($owner->name); ?>

                            </h1>
                            <span class="px-3 py-1 bg-white/10 backdrop-blur-md text-white text-[10px] md:text-xs font-bold rounded-full border border-white/20 uppercase tracking-widest mb-1.5">
                                Verified Owner
                            </span>
                        </div>
                        <div class="flex items-center justify-center md:justify-start gap-4 text-indigo-100/80 font-medium text-sm md:text-base">
                            <span class="flex items-center gap-1.5" title="Total Lapangan">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                                <?php echo e($lapangans->count()); ?> Lapangan
                            </span>
                            <span class="w-1 h-1 bg-white/30 rounded-full"></span>
                            <span class="flex items-center gap-1.5" title="Total Booking Selesai">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                <?php echo e($total_bookings); ?> Booking
                            </span>
                            <span class="w-1 h-1 bg-white/30 rounded-full"></span>
                            <span class="flex items-center gap-1.5">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                Bergabung <?php echo e($owner->created_at->translatedFormat('d F Y')); ?>

                            </span>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-12">
            <div class="grid lg:grid-cols-4 gap-8">
                
                <div class="lg:col-span-1 space-y-6">
                    <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-100">
                        <h3 class="text-lg font-bold text-slate-800 mb-4 flex items-center gap-2">
                            <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            Informasi Kontak
                        </h3>
                        <div class="space-y-4">
                            <?php if($owner->phone): ?>
                                <div class="p-3 bg-slate-50 rounded-2xl border border-slate-100">
                                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-0.5">WhatsApp / Telepon</p>
                                    <p class="text-sm font-bold text-slate-700"><?php echo e($owner->phone); ?></p>
                                </div>
                            <?php endif; ?>
                            <div class="p-3 bg-slate-50 rounded-2xl border border-slate-100">
                                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-0.5">Email</p>
                                <p class="text-sm font-bold text-slate-700 truncate"><?php echo e($owner->email); ?></p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-indigo-600 rounded-3xl p-6 shadow-lg shadow-indigo-500/20 text-white overflow-hidden relative">
                         
                        <div class="absolute -right-4 -bottom-4 opacity-10">
                            <svg class="w-24 h-24" fill="currentColor" viewBox="0 0 24 24"><path d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                        </div>
                        <h3 class="text-sm font-bold text-indigo-100/80 uppercase tracking-widest mb-1">Status Keanggotaan</h3>
                        <p class="text-2xl font-black mb-4">Elite Partner</p>
                        <div class="inline-flex items-center gap-2 bg-white/20 px-3 py-1 rounded-full text-xs font-bold backdrop-blur-sm">
                            <span class="w-2 h-2 bg-emerald-400 rounded-full animate-pulse"></span>
                            Aktif & Terpercaya
                        </div>
                    </div>
                </div>

                
                <div class="lg:col-span-3 space-y-8">
                    <div class="flex items-center justify-between">
                        <div>
                            <h2 class="text-2xl font-black text-slate-900 tracking-tight">Lapangan yang Dikelola</h2>
                            <p class="text-slate-500 font-medium">Temukan lapangan terbaik dari owner <?php echo e($owner->name); ?></p>
                        </div>
                    </div>

                    <?php if($lapangans->isNotEmpty()): ?>
                        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6 md:gap-8">
                            <?php $__currentLoopData = $lapangans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lapangan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="flex flex-col bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition-shadow duration-300 <?php echo e(!$lapangan->has_active_jadwal ? 'opacity-80' : ''); ?>">
                                    <a href="<?php echo e(route('lapangan.show', $lapangan)); ?>" class="block aspect-video relative">
                                        <img src="<?php echo e($lapangan->image_url); ?>" alt="<?php echo e($lapangan->name); ?>" class="w-full h-full object-cover hover:scale-105 transition-transform duration-300 <?php echo e(!$lapangan->has_active_jadwal ? 'grayscale' : ''); ?>" loading="lazy">
                                        <?php if(!$lapangan->has_active_jadwal): ?>
                                            <div class="absolute inset-0 bg-black/20 flex items-center justify-center">
                                                <span class="bg-rose-600 text-white text-[10px] font-bold px-3 py-1 rounded-full uppercase tracking-wider">Belum Ada Jadwal</span>
                                            </div>
                                        <?php endif; ?>
                                    </a>
                                    <div class="p-6 flex-grow flex flex-col relative text-left">
                                        <div class="flex-grow">
                                            <div class="flex items-center justify-between mb-2">
                                                <span class="inline-block bg-emerald-100 text-emerald-700 text-xs font-semibold px-2 py-1 rounded-full"><?php echo e($lapangan->type); ?></span>
                                                <?php if(!$lapangan->has_active_jadwal): ?>
                                                    <span class="text-rose-600 text-[10px] font-bold uppercase tracking-tighter">Segera Hadir</span>
                                                <?php endif; ?>
                                            </div>
                                            <h3 class="text-xl font-semibold text-slate-900 mb-1 leading-tight"><?php echo e($lapangan->name); ?></h3>
                                            
                                            <div class="flex items-center text-slate-500 text-[11px] font-bold uppercase tracking-wider mb-3">
                                                <i class="fas fa-map-marker-alt mr-1.5 text-rose-500"></i>
                                                <?php echo e($lapangan->short_alamat); ?>

                                            </div>

                                            <div class="flex items-center mb-3">
                                                <?php if($lapangan->average_rating > 0): ?>
                                                    <?php
                                                        $rating = $lapangan->average_rating;
                                                        $max_stars = 5;
                                                        $full_stars = floor($rating);
                                                        $decimal_part = $rating - $full_stars;
                                                        $has_half_star = ($decimal_part >= 0.3 && $decimal_part < 0.7);
                                                        $empty_stars = $max_stars - $full_stars - ($has_half_star ? 1 : 0);
                                                    ?>

                                                    <?php for($i = 0; $i < $full_stars; $i++): ?>
                                                        <i class="fas fa-star text-yellow-400 text-sm"></i>
                                                    <?php endfor; ?>
                                                    <?php if($has_half_star): ?>
                                                        <i class="fas fa-star-half-alt text-yellow-400 text-sm"></i>
                                                    <?php endif; ?>
                                                    <?php for($i = 0; $i < $empty_stars; $i++): ?>
                                                        <i class="far fa-star text-yellow-400 text-sm"></i>
                                                    <?php endfor; ?>
                                                    <span class="text-yellow-500 font-semibold ml-1 text-sm"><?php echo e(number_format($rating, 1)); ?></span>

                                                    <?php if(isset($lapangan->reviews) && $lapangan->reviews->count() > 0): ?>
                                                        <span class="text-slate-600 text-sm ml-2">(<?php echo e($lapangan->reviews->count()); ?> ulasan)</span>
                                                    <?php else: ?>
                                                        <span class="text-slate-600 text-sm ml-2">(Belum ada ulasan)</span>
                                                    <?php endif; ?>
                                                <?php else: ?>
                                                    <?php for($i = 0; $i < 5; $i++): ?>
                                                        <i class="far fa-star text-yellow-400 text-sm"></i>
                                                    <?php endfor; ?>
                                                    <span class="text-slate-600 text-sm ml-2">(Belum ada ulasan)</span>
                                                <?php endif; ?>
                                            </div>
                                            
                                            <?php if(isset($lapangan->bookings_count) && $lapangan->bookings_count > 0): ?>
                                                <p class="text-slate-500 text-xs mb-2">
                                                    <i class="fas fa-calendar-check mr-1 text-indigo-400"></i>
                                                    <span class="font-semibold text-indigo-600"><?php echo e($lapangan->bookings_count); ?></span> kali dipesan
                                                </p>
                                            <?php endif; ?>

                                            <p class="text-slate-800 font-bold text-lg mb-4">
                                                Rp <?php echo e(number_format($lapangan->price_per_hour, (int) $lapangan->price_per_hour == $lapangan->price_per_hour ? 0 : 2, ',', '.')); ?>

                                                <span class="text-sm font-normal text-slate-600">/ jam</span>
                                            </p>
                                            <p class="text-slate-600 text-sm mb-4 line-clamp-2"><?php echo e(Str::limit($lapangan->description, 100)); ?></p>
                                        </div>
                                        <div class="mt-4 flex gap-x-3">
                                            <a href="<?php echo e(route('lapangan.show', $lapangan)); ?>" class="flex-1 text-center bg-slate-200 text-slate-800 py-2.5 px-4 rounded-lg hover:bg-slate-300 transition font-semibold text-sm">
                                                <?php echo e($lapangan->has_active_jadwal ? 'Lihat Detail' : 'Jadwal Belum Ada'); ?>

                                            </a>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    <?php else: ?>
                        <div class="flex flex-col items-center justify-center py-20 bg-white rounded-[2rem] border-2 border-dashed border-slate-200">
                            <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mb-4">
                                <svg class="w-10 h-10 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 002-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                            </div>
                            <h3 class="text-xl font-bold text-slate-800">Belum Ada Lapangan</h3>
                            <p class="text-slate-400 max-w-xs text-center mt-2">Owner ini belum mempublikasikan lapangan atau sedang dalam proses verifikasi.</p>
                        </div>
                    <?php endif; ?>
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

<?php /**PATH C:\laragon\www\hantumalam\resources\views/owner/profile.blade.php ENDPATH**/ ?>