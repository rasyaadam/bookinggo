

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
            <?php echo e(__('Detail Lapangan')); ?>

        </h2>
     <?php $__env->endSlot(); ?>

    <div class="py-12 bg-gray-50">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            
            <?php if(session('success')): ?>
                <div class="mb-6 p-4 bg-green-100 text-green-700 border border-green-300 rounded-lg shadow-sm">
                    <?php echo e(session('success')); ?>

                </div>
            <?php endif; ?>
            <?php if(session('error')): ?>
                <div class="mb-6 p-4 bg-red-100 text-red-700 border border-red-300 rounded-lg shadow-sm">
                    <?php echo e(session('error')); ?>

                </div>
            <?php endif; ?>
            <?php if($errors->any()): ?>
                <div class="mb-6 p-4 bg-red-100 text-red-700 border border-red-300 rounded-lg shadow-sm">
                    <ul class="list-disc list-inside">
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><?php echo e($error); ?></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>
            <?php endif; ?>
            
            <?php if(!$lapangan->has_active_jadwal): ?>
                <div class="mb-8 p-6 bg-gradient-to-r from-rose-50 to-orange-50 border-l-4 border-rose-500 rounded-r-2xl shadow-sm flex flex-col md:flex-row items-center gap-6 animate-pulse">
                    <div class="w-16 h-16 bg-rose-100 rounded-full flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-calendar-times text-rose-600 text-2xl"></i>
                    </div>
                    <div class="text-center md:text-left">
                        <h4 class="text-rose-900 font-black text-lg">Jadwal Belum Tersedia</h4>
                        <p class="text-rose-700/80 font-medium text-sm">Pemilik lapangan belum mengaktifkan jadwal operasional. Lapangan ini belum bisa dipesan untuk sementara waktu. Silakan hubungi pemilik untuk informasi lebih lanjut.</p>
                    </div>
                    <div class="flex-shrink-0 ml-auto hidden md:block">
                        <span class="bg-rose-600 text-white text-[10px] font-black px-4 py-2 rounded-full uppercase tracking-widest shadow-lg shadow-rose-200">Segera Hadir</span>
                    </div>
                </div>
            <?php endif; ?>

            
            <?php if(auth()->check() && !empty($pendingCheckouts)): ?>
                <div class="mb-8 p-6 bg-gradient-to-r from-amber-50 to-orange-50 border-l-4 border-amber-500 rounded-r-2xl shadow-sm flex flex-col md:flex-row items-center gap-6 group hover:shadow-md transition-all duration-300">
                    <div class="w-16 h-16 bg-amber-100/50 rounded-2xl flex items-center justify-center flex-shrink-0 shadow-sm group-hover:bg-amber-100 transition-colors">
                        <i class="fas fa-receipt text-amber-600 text-2xl group-hover:scale-110 transition-transform"></i>
                    </div>
                    <div class="text-center md:text-left flex-1 border-r border-amber-100/50 pr-6 mr-6 hidden md:block">
                        <h4 class="text-amber-900 font-black text-lg flex items-center gap-2">
                           Booking Belum Selesai!
                           <span class="bg-amber-200/50 text-amber-800 text-[9px] font-black px-2 py-0.5 rounded-full uppercase tracking-widest"><?php echo e(count($pendingCheckouts)); ?> Pesanan</span>
                        </h4>
                        <p class="text-amber-700/80 font-medium text-sm">Anda masih memiliki bookingan yang menunggu pembayaran. Silakan selesaikan pesanan Anda untuk memastikan jadwal aman.</p>
                    </div>
                    <div class="text-center md:text-left flex-1 md:hidden">
                        <h4 class="text-amber-900 font-black text-lg">Ada Booking Belum Selesai</h4>
                        <p class="text-amber-700/80 font-medium text-xs mt-1">Selesaikan pembayaran Anda di halaman Booking Saya.</p>
                    </div>
                    <div class="flex-shrink-0 ml-auto pt-4 md:pt-0">
                        <a href="<?php echo e(route('booking.myBooking')); ?>" class="inline-flex items-center gap-2 bg-amber-600 hover:bg-amber-700 text-white text-[10px] font-black px-6 py-3 rounded-xl uppercase tracking-widest shadow-lg shadow-amber-200/50 transition-all hover:-translate-y-0.5 active:translate-y-0">
                            <i class="fas fa-external-link-alt text-[10px]"></i>
                            Lihat Booking Saya
                        </a>
                    </div>
                </div>
            <?php endif; ?>
            
            
            <div class="flex flex-col lg:flex-row lg:space-x-8">

                
                <div class="w-full lg:w-3/5">
                    
                    
                    <div class="mb-8">
                        <div class="aspect-w-16 aspect-h-9 rounded-xl overflow-hidden shadow-lg bg-slate-100">
                            <img src="<?php echo e($lapangan->image_url); ?>" alt="<?php echo e($lapangan->name); ?>" class="w-full h-full object-cover" loading="lazy">
                        </div>
                        
                    </div>

                    
                    <div x-data="{ activeTab: 'deskripsi' }" class="bg-white p-6 sm:p-8 rounded-lg shadow-md">
                        <div class="border-b border-gray-200">
                            <nav class="-mb-px flex space-x-6" aria-label="Tabs">
                                <button @click="activeTab = 'deskripsi'" :class="activeTab === 'deskripsi' ? 'border-indigo-500 text-indigo-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'" class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm focus:outline-none transition-colors duration-200">
                                    Deskripsi
                                </button>
                                <button @click="activeTab = 'fasilitas'" :class="activeTab === 'fasilitas' ? 'border-indigo-500 text-indigo-600 font-bold' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 font-medium'" class="whitespace-nowrap py-4 px-1 border-b-2 text-sm focus:outline-none transition-all">
                                    Fasilitas
                                </button>
                                <button @click="activeTab = 'galeri'" :class="activeTab === 'galeri' ? 'border-indigo-500 text-indigo-600 font-bold' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 font-medium'" class="whitespace-nowrap py-4 px-1 border-b-2 text-sm focus:outline-none transition-all">
                                    Galeri
                                </button>
                                <button @click="activeTab = 'alamat'" :class="activeTab === 'alamat' ? 'border-indigo-500 text-indigo-600 font-bold' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 font-medium'" class="whitespace-nowrap py-4 px-1 border-b-2 text-sm focus:outline-none transition-all">
                                    Alamat
                                </button>
                                <button @click="activeTab = 'ulasan'" :class="activeTab === 'ulasan' ? 'border-indigo-500 text-indigo-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'" class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm focus:outline-none transition-colors duration-200">
                                    Ulasan
                                </button>
                            </nav>
                        </div>

                        <div class="mt-6">
                            
                            <div x-show="activeTab === 'deskripsi'" class="prose max-w-none text-gray-600">
                                <p><?php echo e($lapangan->description ?? 'Tidak ada deskripsi untuk lapangan ini.'); ?></p>
                            </div>

                            
                            <div x-show="activeTab === 'fasilitas'">
                                <?php
                                    $facilitiesArray = $lapangan->fasilitas ?? [];
                                ?>
                                <?php if(!empty($facilitiesArray)): ?>
                                    <ul class="grid grid-cols-2 gap-x-4 gap-y-2 text-gray-700">
                                        <?php $__currentLoopData = $facilitiesArray; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $facility): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <li class="flex items-center">
                                                <svg class="w-5 h-5 text-indigo-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                                <?php echo e(trim($facility)); ?>

                                            </li>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </ul>
                                <?php else: ?>
                                    <p class="text-gray-500">Tidak ada informasi fasilitas yang tersedia.</p>
                                <?php endif; ?>
                            </div>

                            
                            <div x-show="activeTab === 'galeri'" 
                                 x-transition:enter="transition ease-out duration-300"
                                 x-transition:enter-start="opacity-0 transform scale-95"
                                 x-transition:enter-end="opacity-100 transform scale-100"
                                 class="mt-4">
                                <?php if(count($lapangan->all_image_urls) > 0): ?>
                                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-4" x-data="{ openImage: null }">
                                        <?php $__currentLoopData = $lapangan->all_image_urls; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $imgUrl): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <div class="relative aspect-square rounded-xl overflow-hidden cursor-pointer group shadow-sm hover:shadow-xl transition-all duration-500 border border-gray-100"
                                                 @click="openImage = '<?php echo e($imgUrl); ?>'">
                                                <img src="<?php echo e($imgUrl); ?>" 
                                                     class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110 bg-slate-100"
                                                     loading="lazy" decoding="async">
                                                <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                                    <i class="fas fa-search-plus text-white text-2xl"></i>
                                                </div>
                                            </div>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                                        
                                        <template x-teleport="body">
                                            <div x-show="openImage" 
                                                 class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-gray-900/90 backdrop-blur-sm"
                                                 @keydown.escape.window="openImage = null"
                                                 @click="openImage = null"
                                                 x-transition:enter="transition ease-out duration-300"
                                                 x-transition:enter-start="opacity-0"
                                                 x-transition:enter-end="opacity-100"
                                                 x-transition:leave="transition ease-in duration-200"
                                                 x-transition:leave-start="opacity-100"
                                                 x-transition:leave-end="opacity-0">
                                                <div class="relative max-w-5xl w-full max-h-[90vh] flex items-center justify-center">
                                                    <img :src="openImage" class="max-w-full max-h-[85vh] object-contain rounded-2xl shadow-2xl border-4 border-white/10">
                                                    <button class="absolute -top-12 right-0 text-white text-3xl hover:scale-110 transition-transform focus:outline-none">
                                                        <i class="fas fa-times"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </template>
                                    </div>
                                <?php else: ?>
                                    <div class="flex flex-col items-center justify-center py-16 bg-gray-50 rounded-2xl border-2 border-dashed border-gray-200">
                                        <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center shadow-sm mb-4">
                                            <i class="fas fa-images text-gray-300 text-2xl"></i>
                                        </div>
                                        <p class="text-gray-400 font-bold uppercase tracking-widest text-xs">Belum ada dokumentasi foto</p>
                                    </div>
                                <?php endif; ?>
                            </div>

                            
                            <div x-show="activeTab === 'alamat'" x-transition class="space-y-6">
                                <div class="bg-indigo-50/50 p-6 rounded-3xl border border-indigo-100 flex flex-col md:flex-row items-center md:items-start gap-6 relative overflow-hidden group">
                                    <div class="absolute -right-4 -bottom-4 w-32 h-32 bg-white rounded-full opacity-30 group-hover:scale-125 transition-transform duration-700"></div>
                                    
                                    
                                    <div class="w-16 h-16 bg-white rounded-2xl flex items-center justify-center flex-shrink-0 shadow-sm border border-indigo-100">
                                        <i class="fas fa-map-marked-alt text-2xl text-indigo-600"></i>
                                    </div>

                                    <div class="text-center md:text-left flex-1 relative z-10">
                                        <h4 class="text-slate-900 font-black text-xl mb-1">Lokasi Detail</h4>
                                        <p class="text-slate-600 font-bold mb-1"><?php echo e($lapangan->alamat ?? 'Alamat lengkap belum ditambahkan oleh pemilik'); ?></p>
                                        <p class="text-slate-500 text-sm font-medium mb-4"><?php echo e($lapangan->district); ?>, <?php echo e($lapangan->regency); ?></p>
                                        
                                        <?php if($lapangan->google_maps_url): ?>
                                            <a href="<?php echo e($lapangan->google_maps_url); ?>" target="_blank" 
                                               class="inline-flex items-center gap-2.5 px-6 py-3.5 bg-indigo-600 text-white rounded-2xl font-black text-xs uppercase tracking-widest hover:bg-indigo-700 transition-all shadow-xl shadow-indigo-100 active:scale-[0.98]">
                                                <i class="fas fa-directions text-base"></i>
                                                Buka di Google Maps
                                            </a>
                                        <?php else: ?>
                                            <div class="inline-flex items-center gap-2 text-slate-400 text-[10px] font-black uppercase tracking-widest">
                                                <i class="fas fa-info-circle"></i>
                                                Peta belum dikaitkan
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                
                                
                                <div class="flex items-start gap-3 p-4 bg-amber-50 rounded-2xl border border-amber-100/50">
                                    <i class="fas fa-lightbulb text-amber-500 mt-1"></i>
                                    <p class="text-amber-800 text-xs font-medium leading-relaxed">
                                        Gunakan <b>Google Maps</b> untuk navigasi yang lebih akurat dan menemukan rute tercepat menuju lokasi lapangan.
                                    </p>
                                </div>
                            </div>

                            
                            <div x-show="activeTab === 'ulasan'" x-transition class="mt-6">
                                <?php echo $__env->make('pelanggan.booking.partials.review-section', [
                                    'lapangan' => $lapangan, 
                                    'reviews' => $reviews, 
                                    'userHasBookedAndNotReviewed' => $userHasBookedAndNotReviewed,
                                    'hasCompletedBooking' => $hasCompletedBooking,
                                    'hasAlreadyReviewed' => $hasAlreadyReviewed
                                ], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                            </div>
                        </div>
                    </div>
                </div>

                
                <div class="w-full lg:w-2/5 mt-8 lg:mt-0">
                    <div class="lg:sticky lg:top-24">
                        <div class="bg-white rounded-xl shadow-lg p-6" x-data="bookingCard()">
                            
                            
                            <h1 class="text-2xl font-bold text-gray-900"><?php echo e($lapangan->name); ?></h1>
                            <div class="flex items-center mt-2 space-x-2 text-sm text-gray-600">
                                <?php if($reviewCount > 0): ?>
                                    <div class="flex items-center">
                                        <svg class="w-4 h-4 text-yellow-500" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                                        <span class="ml-1 font-semibold"><?php echo e(number_format($averageRating, 1)); ?></span>
                                        <span class="mx-1">·</span>
                                        <span><?php echo e($reviewCount); ?> ulasan</span>
                                    </div>
                                <?php else: ?>
                                    <span class="text-gray-500">Belum ada ulasan</span>
                                <?php endif; ?>
                                <span class="text-gray-300">|</span>
                                <div class="flex items-center">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                    <span class="ml-1"><?php echo e($lapangan->short_alamat); ?></span>
                                </div>
                            </div>
                            
                            <hr class="my-5">
                            
                            
                            <?php if($lapangan->owner): ?>
                                <?php
                                    $ownerFieldCount = $lapangan->owner->lapangans()->count();
                                    $ownerInitial = strtoupper(substr($lapangan->owner->name, 0, 1));
                                ?>
                                <a href="<?php echo e(route('venue.owner.show', $lapangan->owner->id)); ?>" class="block mb-5 group">
                                    <div class="relative rounded-2xl overflow-hidden border border-indigo-100/80 shadow-md shadow-indigo-100/40 transition-all duration-300 group-hover:shadow-xl group-hover:shadow-indigo-200/50 group-hover:-translate-y-0.5">
                                        
                                        <div class="bg-gradient-to-r from-indigo-600 via-violet-600 to-purple-600 px-4 pt-3 pb-7">
                                            <p class="text-[9px] font-black text-indigo-200 uppercase tracking-[0.2em]">Dikelola Oleh</p>
                                        </div>
                                        
                                        
                                        <div class="bg-white px-4 pb-4">
                                            
                                            <div class="flex items-end gap-3 -mt-6 mb-3">
                                                <div class="relative flex-shrink-0">
                                                    <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-indigo-500 to-violet-600 flex items-center justify-center text-white font-black text-2xl shadow-lg shadow-indigo-300/50 border-2 border-white ring-2 ring-indigo-100 transition-transform duration-300 group-hover:scale-105">
                                                        <?php echo e($ownerInitial); ?>

                                                    </div>
                                                    
                                                    <div class="absolute -bottom-1 -right-1 bg-sky-500 text-white rounded-full p-[3px] border-2 border-white shadow-sm">
                                                        <svg class="w-2.5 h-2.5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/></svg>
                                                    </div>
                                                </div>
                                                
                                                <div class="pb-1">
                                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 bg-indigo-50 border border-indigo-100 rounded-full text-[10px] font-bold text-indigo-600">
                                                        <svg class="w-2.5 h-2.5" fill="currentColor" viewBox="0 0 20 20"><path d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-.293.707L13 10.414V17a1 1 0 01-.553.894l-4 2A1 1 0 017 19v-8.586L3.293 6.707A1 1 0 013 6V4z"/></svg>
                                                        <?php echo e($ownerFieldCount); ?> Lapangan
                                                    </span>
                                                </div>
                                            </div>

                                            
                                            <div class="flex items-center justify-between">
                                                <div>
                                                    <p class="font-black text-slate-900 text-base leading-tight truncate group-hover:text-indigo-700 transition-colors"><?php echo e($lapangan->owner->name); ?></p>
                                                    <p class="text-[10px] text-slate-400 font-medium mt-0.5">Pemilik Terverifikasi</p>
                                                </div>
                                                <div class="w-8 h-8 rounded-full bg-indigo-50 flex items-center justify-center group-hover:bg-indigo-600 transition-all duration-300">
                                                    <svg class="w-4 h-4 text-indigo-500 group-hover:text-white group-hover:translate-x-0.5 transition-all duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            <?php endif; ?>

                            <p class="text-3xl font-black text-indigo-600 tracking-tight">
                                Rp <?php echo e(number_format($lapangan->price_per_hour, 0, ',', '.')); ?>

                                <span class="text-base font-medium text-slate-500 tracking-normal ml-0.5">/ jam</span>
                            </p>
                            
                            <div class="mt-5 space-y-6">
                                <?php if($lapangan->has_active_jadwal): ?>
                                    
                                    <div>
                                        <label for="tanggal_booking" class="block text-sm font-semibold text-slate-700 mb-1.5">Pilih Tanggal</label>
                                        <div class="relative">
                                            <i class="fas fa-calendar-alt absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 pointer-events-none"></i>
                                            <input type="date" id="tanggal_booking" name="tanggal"
                                                x-model="selectedDate"
                                                x-ref="tanggal_booking"
                                                @change="fetchJadwals()"
                                                class="w-full pl-11 pr-4 py-3 rounded-xl border-slate-200 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 transition-all text-sm"
                                                min="<?php echo e(Carbon\Carbon::today()->format('Y-m-d')); ?>">
                                        </div>
                                    </div>
                                    
                                    
                                    <div>
                                        <div class="flex items-center justify-between mb-2.5">
                                            <label class="text-sm font-semibold text-slate-700">Pilih Jam Tersedia</label>
                                            <div class="flex flex-wrap items-center text-[9px] text-slate-400 font-bold uppercase tracking-widest gap-x-3 gap-y-1">
                                                <span class="flex items-center"><span class="w-2 h-2 bg-emerald-500 rounded-full mr-1"></span>Tersedia</span>
                                                <span class="flex items-center"><span class="w-2 h-2 bg-rose-500 rounded-full mr-1"></span>Terisi</span>
                                                <span class="flex items-center"><span class="w-2 h-2 bg-sky-500 rounded-full mr-1"></span>Libur</span>
                                                <span class="flex items-center"><span class="w-2 h-2 bg-slate-200 rounded-full mr-1"></span>Berlalu</span>
                                            </div>
                                        </div>

                                        
                                        <div x-show="loading" class="flex flex-col justify-center items-center py-10 text-indigo-600 bg-slate-50 rounded-2xl border border-slate-100">
                                            <svg class="animate-spin h-7 w-7 text-indigo-600 mb-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                            </svg>
                                            <span class="text-[10px] font-black tracking-[0.2em] uppercase">Memuat Jadwal Terkini</span>
                                        </div>

                                        
                                        <div x-show="message" class="p-4 mb-4 text-xs font-semibold text-center text-red-700 bg-red-50 border border-red-100 rounded-xl animate-pulse" x-cloak>
                                            <span x-text="message"></span>
                                        </div>

                                        <div x-show="!loading && jadwalsData.length > 0" class="grid grid-cols-3 sm:grid-cols-4 md:grid-cols-5 gap-2" x-cloak>
                                            <template x-for="jadwal in jadwalsData" :key="jadwal.id">
                                                <div class="relative">
                                                    
                                                    <label
                                                        :class="{
                                                            'bg-slate-100 text-slate-400 border-slate-200 cursor-not-allowed': jadwal.is_past,
                                                            'bg-rose-500 border-rose-600 text-white opacity-90 cursor-not-allowed': (jadwal.is_booked && !jadwal.is_past),
                                                            'bg-sky-500 border-sky-600 text-white opacity-90 cursor-not-allowed': (jadwal.status === 'off' && !jadwal.is_past && !jadwal.is_booked),
                                                            'bg-slate-900 border-slate-950 text-white shadow-xl shadow-slate-200 scale-[0.98]': isSelected(jadwal.id) && !jadwal.is_past && !jadwal.is_booked && jadwal.status === 'aktif',
                                                            'bg-emerald-500 border-emerald-600 text-white hover:bg-emerald-600 shadow-sm': !isSelected(jadwal.id) && !jadwal.is_past && !jadwal.is_booked && jadwal.status === 'aktif'
                                                        }"
                                                        class="relative group flex flex-col items-center justify-center p-3 aspect-square rounded-xl border transition-all duration-300 cursor-pointer text-center">
                                                        
                                                        <input type="checkbox"
                                                            name="jadwal_id[]"
                                                            :value="jadwal.id"
                                                            @click="toggleSlot(jadwal)"
                                                            :disabled="jadwal.is_booked || jadwal.status !== 'aktif' || jadwal.is_past"
                                                            class="sr-only">
                                                            
                                                        
                                                        <span class="text-xs font-bold transition-colors leading-tight text-white"
                                                            :class="jadwal.is_past ? 'text-slate-400' : ''"
                                                            x-text="`${jadwal.start_time} - ${jadwal.end_time}`">
                                                        </span>

                                                        
                                                        <template x-if="jadwal.is_booked && !jadwal.is_past">
                                                            <span class="text-[9px] font-black rounded uppercase tracking-wider text-rose-100 mt-1">TERISI</span>
                                                        </template>
                                                        <template x-if="jadwal.is_past">
                                                            <span class="text-[9px] font-black rounded uppercase tracking-wider text-slate-500 mt-1">BERLALU</span>
                                                        </template>
                                                        <template x-if="!jadwal.is_booked && !jadwal.is_past && jadwal.status === 'aktif'">
                                                            <span class="text-[10px] font-black tracking-tight transition-colors mt-1"
                                                                :class="isSelected(jadwal.id) ? 'text-slate-400' : 'text-emerald-100 group-hover:text-white'"
                                                                x-text="`Rp ${Number(jadwal.harga).toLocaleString('id-ID')}`">
                                                            </span>
                                                        </template>
                                                        <template x-if="jadwal.status === 'off' && !jadwal.is_booked && !jadwal.is_past">
                                                            <span class="text-[9px] font-black rounded uppercase tracking-wider text-sky-100 mt-1">LIBUR</span>
                                                        </template>
                                                    </label>
                                                </div>
                                            </template>
                                        </div>

                                        <div x-show="!loading && jadwalsData.length === 0 && !message" class="p-8 text-center bg-slate-50 border-2 border-dashed border-slate-200 rounded-2xl shadow-inner" x-cloak>
                                            <i class="fas fa-calendar-times text-3xl text-slate-300 mb-3 block"></i>
                                            <p class="text-slate-500 text-xs font-bold uppercase tracking-wider">Jadwal tidak tersedia</p>
                                        </div>
                                    </div>
                                    
                                    <?php if(auth()->guard()->check()): ?>
                                        <form action="<?php echo e(route('booking.create')); ?>" method="GET" x-show="isLoggedIn" class="pt-4 border-t border-slate-100 mt-2">
                                            <input type="hidden" name="lapangan" value="<?php echo e($lapangan->id); ?>">
                                            <input type="hidden" name="tanggal" :value="selectedDate">
                                            
                                            
                                            <template x-for="slot in selectedSlots" :key="slot.id">
                                                <input type="hidden" name="jadwal_id[]" :value="slot.id">
                                            </template>

                                            
                                            <div class="rounded-2xl overflow-hidden mb-5 border border-indigo-100 shadow-lg shadow-indigo-50" x-show="selectedSlots.length > 0" x-cloak x-transition>
                                                
                                                <div class="bg-gradient-to-r from-indigo-600 to-indigo-500 p-4 flex items-center justify-between">
                                                    <div>
                                                        <p class="text-indigo-200 text-[10px] font-black uppercase tracking-[0.2em]">Ringkasan Booking</p>
                                                        <p class="text-white font-black text-lg leading-tight mt-0.5" x-text="formatDuration(selectedSlots.length)"></p>
                                                    </div>
                                                    <div class="bg-white/20 backdrop-blur-sm w-11 h-11 rounded-xl flex items-center justify-center">
                                                        <i class="fas fa-calendar-check text-white text-lg"></i>
                                                    </div>
                                                </div>
                                                
                                                <div class="bg-white px-4 py-3 flex flex-wrap gap-1.5 border-b border-slate-100">
                                                    <template x-for="slot in selectedSlots" :key="slot.id">
                                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 bg-indigo-50 text-indigo-700 text-xs font-bold rounded-full border border-indigo-100">
                                                            <i class="fas fa-clock text-[9px]"></i>
                                                            <span x-text="`${slot.start_time} – ${slot.end_time}`"></span>
                                                        </span>
                                                    </template>
                                                </div>
                                                
                                                <div class="bg-white px-4 py-4 flex justify-between items-center">
                                                    <div>
                                                        <p class="text-slate-400 text-[10px] uppercase tracking-widest font-bold">Total Pembayaran</p>
                                                        <p class="text-indigo-700 font-black text-2xl leading-tight" x-text="`Rp ${totalPrice.toLocaleString('id-ID')}`"></p>
                                                    </div>
                                                    <div class="text-right">
                                                        <p class="text-slate-400 text-[10px] font-medium">@ <span x-text="`Rp ${(totalPrice/selectedSlots.length).toLocaleString('id-ID')}`"></span>/jam</p>
                                                    </div>
                                                </div>
                                            </div>

                                            
                                            <div x-show="!slotsAreSequential && selectedSlots.length > 1" class="mb-4 px-4 py-3 bg-red-50 border border-red-100 rounded-xl flex items-center gap-3 text-red-600 text-xs font-semibold" x-cloak>
                                                <i class="fas fa-exclamation-circle text-base flex-shrink-0"></i>
                                                <span>Pilihan jam harus berurutan dan tidak ada jeda.</span>
                                            </div>

                                            
                                            <button type="submit" 
                                                    :disabled="selectedSlots.length === 0 || !slotsAreSequential"
                                                    class="group w-full inline-flex items-center justify-center gap-3 px-8 py-4 bg-indigo-600 rounded-2xl font-black text-white text-sm uppercase tracking-[0.15em] hover:bg-indigo-700 focus:outline-none focus:ring-4 focus:ring-indigo-200 disabled:opacity-30 disabled:pointer-events-none transition-all duration-300 shadow-xl shadow-indigo-200/50 active:scale-[0.97]">
                                                <i class="fas fa-check-circle"></i>
                                                <span>Booking Sekarang</span>
                                                <i class="fas fa-arrow-right text-xs group-hover:translate-x-1 transition-transform"></i>
                                            </button>
                                        </form>
                                    <?php else: ?>
                                        
                                        <div x-show="selectedSlots.length > 0 && slotsAreSequential" x-transition class="mt-6 p-6 text-center bg-white rounded-3xl border border-slate-100 shadow-xl shadow-slate-100/50 relative overflow-hidden group" x-cloak>
                                            <div class="absolute -right-4 -top-4 w-24 h-24 bg-indigo-50 rounded-full opacity-50 group-hover:scale-150 transition-transform duration-700"></div>
                                            <div class="relative z-10">
                                                <div class="w-14 h-14 bg-indigo-600 text-white rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-xl shadow-indigo-100">
                                                    <i class="fas fa-lock-open text-xl"></i>
                                                </div>
                                                <h4 class="text-slate-800 font-black text-lg mb-2">Tinggal Selangkah Lagi</h4>
                                                <p class="text-slate-500 text-sm font-medium leading-relaxed mb-5 px-2">Slot <span class="text-indigo-600 font-bold" x-text="selectedSlots.length + ' slot'"></span> yang kamu pilih sudah siap. Silakan <b>masuk ke akunmu</b> terlebih dahulu untuk melanjutkan proses booking dengan aman.</p>
                                                
                                                <a :href="buildLoginUrl()" 
                                                class="inline-flex items-center justify-center gap-2 w-full py-4 bg-indigo-600 text-white rounded-2xl font-black text-sm hover:bg-indigo-700 transition-all shadow-lg active:scale-[0.98] group-hover:shadow-indigo-200">
                                                    <i class="fas fa-sign-in-alt group-hover:translate-x-1 transition-transform"></i>
                                                    Login & Lanjutkan Booking
                                                </a>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                <?php else: ?>
                                    
                                    <div class="p-10 text-center bg-slate-50 rounded-2xl border-2 border-dashed border-slate-200">
                                        <div class="w-16 h-16 bg-white rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-sm">
                                            <i class="fas fa-calendar-times text-rose-500 text-2xl"></i>
                                        </div>
                                        <h4 class="text-slate-900 font-bold mb-2">Booking Dinonaktifkan</h4>
                                        <p class="text-slate-500 text-xs font-medium leading-relaxed">
                                            Maaf, sistem pemesanan online untuk lapangan ini sedang ditutup karena jadwal belum dikelola.
                                        </p>
                                        <div class="mt-6">
                                            <a href="<?php echo e(route('lapangan.index')); ?>" class="inline-flex items-center gap-2 text-indigo-600 text-xs font-black uppercase tracking-widest hover:text-indigo-700 transition-colors">
                                                <i class="fas fa-search"></i>
                                                Cari Lapangan Lain
                                            </a>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>
>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php $__env->startPush('scripts'); ?>
    <script>
        function bookingCard() {
            return {
                isLoggedIn: <?php echo e(auth()->check() ? 'true' : 'false'); ?>,
                lapanganId: <?php echo e($lapangan->id); ?>,
                selectedDate: '<?php echo e($selectedDate ? \Carbon\Carbon::parse($selectedDate)->format('Y-m-d') : ''); ?>',
                selectedSlots: [],
                totalPrice: 0,
                pricePerHour: <?php echo e($lapangan->price_per_hour); ?>,
                jadwalsData: [],
                loading: false,
                message: '',
                slotsAreSequential: true, // Properti untuk melacak status validasi

                init() {
                    // Baca tanggal dari URL params (bisa dari redirect setelah login)
                    const urlParams = new URLSearchParams(window.location.search);
                    const tanggalParam = urlParams.get('tanggal');
                    if (tanggalParam && !this.selectedDate) {
                        this.selectedDate = tanggalParam;
                    }

                    if (this.selectedDate) {
                        // Fetch jadwals, setelah selesai auto-select slot dari URL (jika ada)
                        this.fetchJadwals().then(() => {
                            const slotIds = [];
                            for (const [key, value] of urlParams.entries()) {
                                if (key.startsWith('slots')) {
                                    slotIds.push(value);
                                }
                            }
                            
                            if (slotIds.length > 0) {
                                slotIds.forEach(id => {
                                    const jadwal = this.jadwalsData.find(j => j.id == id);
                                    if (jadwal && !jadwal.is_booked && !jadwal.is_past && jadwal.status === 'aktif') {
                                        this.selectedSlots.push(jadwal);
                                    }
                                });
                                this.selectedSlots.sort((a, b) => a.start_time.localeCompare(b.start_time));
                                this.validateSlots();
                                this.calculateTotal();
                            }
                        });
                    }
                },

                // Bangun URL login lengkap dengan tanggal + slot yang dipilih
                buildLoginUrl() {
                    let redirectBase = '<?php echo e(route('lapangan.show', $lapangan)); ?>';
                    let params = [];
                    if (this.selectedDate) params.push('tanggal=' + this.selectedDate);
                    this.selectedSlots.forEach(slot => params.push('slots[]=' + encodeURIComponent(slot.id)));
                    const redirectUrl = redirectBase + (params.length ? '?' + params.join('&') : '');
                    return '<?php echo e(route('login')); ?>?redirect=' + encodeURIComponent(redirectUrl);
                },

                // Method untuk mengambil jadwal via AJAX
                async fetchJadwals() {
                    if (!this.selectedDate) return;
                    
                    this.loading = true;
                    this.selectedSlots = [];
                    this.validateSlots(); // Panggil validasi setelah jadwal di-reset
                    this.calculateTotal();
                    this.message = '';

                    try {
                        const dateParts = this.selectedDate.split('-');
                        const formattedDate = `${dateParts[2]}-${dateParts[1]}-${dateParts[0]}`;

                        const response = await fetch(`/api/lapangan/${this.lapanganId}/available-time-slots?date=${formattedDate}`);
                        const data = await response.json();

                        if (response.ok) {
                            this.jadwalsData = data.schedules;
                            if (this.jadwalsData.length === 0) {
                                this.message = data.message || 'Lapangan tutup pada tanggal ini.';
                            }
                        } else {
                            this.message = data.message || 'Terjadi kesalahan saat memuat jadwal.';
                            this.jadwalsData = [];
                        }
                    } catch (error) {
                        console.error('Error fetching jadwal:', error);
                        this.message = 'Terjadi kesalahan jaringan atau server.';
                        this.jadwalsData = [];
                    } finally {
                        this.loading = false;
                    }
                },

                toggleSlot(slot) {
                    const index = this.selectedSlots.findIndex(s => s.id === slot.id);
                    if (index > -1) {
                        this.selectedSlots.splice(index, 1);
                    } else {
                        this.selectedSlots.push(slot);
                    }
                    // Selalu urutkan slot yang dipilih untuk tampilan dan validasi
                    this.selectedSlots.sort((a, b) => a.start_time.localeCompare(b.start_time));
                    
                    this.validateSlots();
                    this.calculateTotal();
                },
                
                // Fungsi baru untuk validasi urutan slot
                validateSlots() {
                
                    if (this.message === 'Pilihan jam harus berurutan dan tidak boleh ada jeda.') {
                        this.message = '';
                    }

                    if (this.selectedSlots.length <= 1) {
                        this.slotsAreSequential = true;
                        return;
                    }
                    
                    // Periksa jeda antar slot
                    for (let i = 0; i < this.selectedSlots.length - 1; i++) {
                        const currentSlot = this.selectedSlots[i];
                        const nextSlot = this.selectedSlots[i+1];
                        
                        if (currentSlot.end_time !== nextSlot.start_time) {
                            this.slotsAreSequential = false;
                            this.message = 'Pilihan jam harus berurutan dan tidak boleh ada jeda.';
                            return; // Ditemukan jeda, validasi gagal
                        }
                    }

                    // Jika loop selesai tanpa menemukan jeda, berarti pilihan valid
                    this.slotsAreSequential = true;
                },

                isSelected(slotId) {
                    return this.selectedSlots.some(s => s.id === slotId);
                },

                formatDuration(numberOfSlots) {
                    const totalMinutes = numberOfSlots * 60;
                    const hours = Math.floor(totalMinutes / 60);
                    const minutes = totalMinutes % 60;
                    
                    let result = '';
                    if (hours > 0) result += `${hours} jam `;
                    if (minutes > 0) result += `${minutes} menit`;
                    return result.trim() || '0 jam';
                },

                calculateTotal() {
                    this.totalPrice = this.selectedSlots.reduce((sum, slot) => sum + slot.harga, 0);
                }
            }
        }
    </script>
    <?php $__env->stopPush(); ?>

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
<?php /**PATH C:\laragon\www\hantumalam\resources\views/pelanggan/booking/show-lapangan.blade.php ENDPATH**/ ?>