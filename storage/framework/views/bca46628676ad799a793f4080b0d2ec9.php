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
    <div x-data="{ 
            selectedLocation: '<?php echo e($selectedLocation ?? ''); ?>',
            selectedType: '<?php echo e($selectedType ?? ''); ?>',
            selectedLapanganId: '<?php echo e($selectedLapanganId ?? 'all'); ?>',
            selectedStartDate: '<?php echo e($selectedStartDate ?? date('Y-m-d')); ?>',
            selectedEndDate: '<?php echo e($selectedEndDate ?? date('Y-m-d')); ?>',
            allLapangans: <?php echo e($allLapangans->map(fn($l) => ['id' => $l->id, 'name' => $l->name, 'location' => trim(explode(',', $l->alamat)[0]), 'type' => $l->type])->toJson()); ?>,
            maxDateRangeDays: <?php echo e(App\Http\Controllers\Pelanggan\JadwalController::MAX_DATE_RANGE_DAYS); ?>,
            
            // Komputasi tanggal maksimal yang bisa dipilih untuk start_date
            get maxStartDate() {
                let today = new Date();
                let maxPossibleStartDate = new Date(today.setDate(today.getDate() + this.maxDateRangeDays -1));
                return maxPossibleStartDate.toISOString().split('T')[0];
            },

            // Komputasi tanggal maksimal yang bisa dipilih untuk end_date berdasarkan selectedStartDate
            get maxEndDate() {
                if (!this.selectedStartDate) return '';
                let startDate = new Date(this.selectedStartDate);
                let maxEndDate = new Date(startDate.setDate(startDate.getDate() + this.maxDateRangeDays -1));
                return maxEndDate.toISOString().split('T')[0];
            }
        }" 
        class="bg-gray-50 min-h-screen">
        
        
        <section class="bg-gradient-to-br from-indigo-700 to-indigo-800 text-white pt-16 pb-32 relative overflow-hidden">
            
            <div class="absolute top-0 right-0 -mr-24 -mt-24 w-80 h-80 bg-white/3 rounded-full blur-3xl opacity-60"></div>
            <div class="absolute bottom-0 left-0 -ml-24 -mb-24 w-72 h-72 bg-indigo-400/10 rounded-full blur-2xl opacity-70"></div>

            <div class="container mx-auto px-4 relative z-10 pt-8">
                <div class="text-center mb-8">
                    <h1 class="text-3xl md:text-5xl font-extrabold tracking-tight text-shadow-lg">Cari Jadwal Lapangan</h1>
                </div>

                
                <div class="max-w-6xl mx-auto bg-white p-2 md:p-3 rounded-[2rem] shadow-2xl border border-white/20 backdrop-filter backdrop-blur-sm overflow-hidden group">
                    <form action="<?php echo e(route('jadwal.index')); ?>" method="GET" class="flex flex-col lg:flex-row items-center w-full lg:divide-x lg:divide-gray-100">
                        
                        
                        <div class="relative w-full lg:flex-1 group/item px-2 py-1 lg:py-0">
                            <div class="absolute inset-y-0 left-4 flex items-center pointer-events-none">
                                <i class="fas fa-map-marker-alt text-indigo-400 group-hover/item:text-indigo-600 transition-colors"></i>
                            </div>
                            <select name="location" x-model="selectedLocation" @change="selectedLapanganId = ''"
                                class="w-full bg-transparent border-none focus:ring-0 py-4 pl-10 pr-4 text-sm font-bold text-gray-800 appearance-none cursor-pointer">
                                <option value="">Semua Lokasi</option>
                                <?php $__currentLoopData = $locations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $loc): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($loc); ?>"><?php echo e($loc); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>

                        
                        <div class="relative w-full lg:flex-1 group/item px-2 py-1 lg:py-0">
                            <div class="absolute inset-y-0 left-4 flex items-center pointer-events-none">
                                <i class="fas fa-volleyball-ball text-indigo-400 group-hover/item:text-indigo-600 transition-colors"></i>
                            </div>
                            <select name="type" x-model="selectedType" @change="selectedLapanganId = ''"
                                class="w-full bg-transparent border-none focus:ring-0 py-4 pl-10 pr-4 text-sm font-bold text-gray-800 appearance-none cursor-pointer">
                                <option value="">Semua Olahraga</option>
                                <?php $__currentLoopData = $types; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($type); ?>"><?php echo e($type); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>

                        
                        <div class="relative w-full lg:flex-1 group/item px-2 py-1 lg:py-0">
                            <div class="absolute inset-y-0 left-4 flex items-center pointer-events-none">
                                <i class="fas fa-running text-indigo-400 group-hover/item:text-indigo-600 transition-colors"></i>
                            </div>
                            <select name="lapangan_id" x-model="selectedLapanganId"
                                class="w-full bg-transparent border-none focus:ring-0 py-4 pl-10 pr-4 text-sm font-bold text-gray-800 appearance-none cursor-pointer">
                                <option value="all">Semua Lapangan</option>
                                <template x-for="field in allLapangans" :key="field.id">
                                    <option 
                                        x-show="(!selectedLocation || field.location === selectedLocation) && (!selectedType || field.type === selectedType)" 
                                        :value="field.id" 
                                        :selected="field.id == selectedLapanganId"
                                        x-text="field.name">
                                    </option>
                                </template>
                            </select>
                        </div>

                        
                        <div class="flex items-center w-full lg:flex-[1.8] px-4 py-2 lg:py-0 group/item">
                            <div class="relative flex-1">
                                <p class="absolute -top-1 left-9 text-[9px] font-black text-slate-400 uppercase tracking-widest pointer-events-none">Mulai</p>
                                <div class="absolute inset-y-0 left-2 flex items-center pointer-events-none pt-2">
                                    <i class="fas fa-calendar-alt text-indigo-400 group-hover/item:text-indigo-600 transition-colors text-xs"></i>
                                </div>
                                <input type="date" name="start_date" x-model="selectedStartDate"
                                    class="w-full bg-transparent border-none focus:ring-0 pt-6 pb-2 pl-9 pr-2 text-[11px] font-black text-gray-800 cursor-pointer"
                                    min="<?php echo e(date('Y-m-d')); ?>"
                                    :max="maxStartDate"
                                    @change="if (new Date(selectedEndDate) < new Date(selectedStartDate) || new Date(selectedEndDate) > new Date(maxEndDate)) selectedEndDate = selectedStartDate">
                            </div>
                            
                            <div class="px-2 pt-4"><i class="fas fa-arrow-right text-[10px] text-slate-200"></i></div>

                            <div class="relative flex-1">
                                <p class="absolute -top-1 left-2 text-[9px] font-black text-slate-400 uppercase tracking-widest pointer-events-none">Selesai</p>
                                <input type="date" name="end_date" x-model="selectedEndDate"
                                    class="w-full bg-transparent border-none focus:ring-0 pt-6 pb-2 px-2 text-[11px] font-black text-gray-800 cursor-pointer"
                                    :min="selectedStartDate" 
                                    :max="maxEndDate">
                            </div>
                        </div>

                        
                        <div class="flex gap-2 w-full lg:w-auto p-2">
                            <button type="submit" 
                                class="flex-1 lg:flex-none bg-indigo-600 hover:bg-white hover:text-indigo-600 border-2 border-transparent hover:border-indigo-600 text-white font-black py-4 px-8 rounded-2xl shadow-xl shadow-indigo-200 transition-all hover:scale-105 active:scale-95 flex items-center justify-center whitespace-nowrap uppercase text-[10px] tracking-widest">
                                <i class="fas fa-search mr-2"></i> Cari
                            </button>
                            <a href="<?php echo e(route('jadwal.index')); ?>" 
                                class="flex-none bg-slate-50 hover:bg-slate-100 text-slate-400 hover:text-slate-600 py-4 px-4 rounded-2xl border border-slate-100 transition-all flex items-center justify-center" title="Reset Filter">
                                <i class="fas fa-undo text-sm"></i>
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </section>

        
        <?php if(auth()->check() && !empty($pendingCheckouts)): ?>
            <div class="container mx-auto px-4 mt-6">
                <div class="max-w-6xl mx-auto p-5 bg-gradient-to-r from-amber-50 to-orange-50 border-l-4 border-amber-500 rounded-r-3xl shadow-sm flex flex-col md:flex-row items-center gap-5 transition-all duration-300">
                    <div class="w-14 h-14 bg-amber-100/50 rounded-2xl flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-receipt text-amber-600 text-xl"></i>
                    </div>
                    <div class="text-center md:text-left flex-1 border-r border-amber-100/50 pr-6 mr-6 hidden md:block">
                        <h4 class="text-amber-900 font-black text-base flex items-center gap-2">
                           Booking Belum Selesai!
                           <span class="bg-amber-200/50 text-amber-800 text-[8px] font-black px-2 py-0.5 rounded-full uppercase tracking-widest"><?php echo e(count($pendingCheckouts)); ?> Pesanan</span>
                        </h4>
                        <p class="text-amber-700/80 font-medium text-xs">Selesaikan pembayaran Anda di halaman Booking Saya agar jadwal aman.</p>
                    </div>
                    <div class="text-center md:text-left flex-1 md:hidden">
                        <h4 class="text-amber-900 font-black text-base">Ada Booking Belum Selesai</h4>
                        <p class="text-amber-700/80 font-medium text-[10px] mt-1">Selesaikan di halaman Booking Saya.</p>
                    </div>
                    <div class="flex-shrink-0 ml-auto">
                        <a href="<?php echo e(route('booking.myBooking')); ?>" class="inline-flex items-center gap-2 bg-amber-600 hover:bg-amber-700 text-white text-[9px] font-black px-5 py-2.5 rounded-xl uppercase tracking-widest shadow-lg shadow-amber-200/50 transition-all hover:scale-105 active:scale-95">
                            Lihat Booking Saya <i class="fas fa-external-link-alt"></i>
                        </a>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        
        <div class="container mx-auto px-4 mt-8 pb-20 relative z-20">
            
            <?php if($isSearch): ?>
                
                <?php if(count($dateBar) > 1): ?>
                    <div class="max-w-5xl mx-auto mb-10 overflow-hidden">
                        <div class="flex items-center justify-between mb-4 px-1">
                            <h3 class="text-[11px] font-black text-slate-400 uppercase tracking-[0.25em]">Cek Jadwal Tanggal Lain</h3>
                            <div class="h-[1px] flex-1 bg-slate-100 mx-4"></div>
                            <span class="text-[10px] font-bold text-indigo-500 bg-indigo-50 px-3 py-1 rounded-full uppercase tracking-wider"><?php echo e(count($dateBar)); ?> Hari</span>
                        </div>
                        
                        
                        <div class="flex gap-3 overflow-x-auto pb-6 -mx-4 px-4 sm:mx-0 sm:px-0 scrollbar-hide" id="dateBarScroll">
                            <?php $__currentLoopData = $dateBar; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <a href="<?php echo e(request()->fullUrlWithQuery(['active_date' => $d['date']])); ?>" 
                                   class="flex-shrink-0 flex flex-col items-center justify-center min-w-[75px] py-4 px-4 rounded-[1.5rem] border-2 transition-all duration-300 transform <?php echo e($d['is_active'] ? 'bg-indigo-600 border-indigo-600 text-white shadow-2xl shadow-indigo-400/40 -translate-y-1 scale-110' : 'bg-white border-slate-100 text-slate-500 hover:border-indigo-300 hover:shadow-lg hover:shadow-indigo-100/50 hover:-translate-y-0.5'); ?>">
                                    <span class="text-[9px] font-black uppercase tracking-[0.15em] mb-1 <?php echo e($d['is_active'] ? 'text-indigo-200' : 'text-slate-400'); ?>"><?php echo e($d['dayName']); ?></span>
                                    <span class="text-2xl font-black leading-none mb-1"><?php echo e($d['dayNumber']); ?></span>
                                    <span class="text-[9px] font-black uppercase tracking-wider <?php echo e($d['is_active'] ? 'text-indigo-100' : 'text-slate-400'); ?>"><?php echo e($d['monthName']); ?></span>
                                </a>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                        <style>
                            #dateBarScroll::-webkit-scrollbar { display: none; }
                            #dateBarScroll { -ms-overflow-style: none; scrollbar-width: none; }
                        </style>
                    </div>
                <?php endif; ?>

                <?php if($aggregatedResults->count() > 0): ?>
                    <div x-transition:enter.duration.300ms.ease-out.from-scale-95.opacity-0 
                         x-transition:leave.duration.300ms.ease-in.scale-95.opacity-0
                         class="max-w-5xl mx-auto">
                        
                        
                        <?php $__currentLoopData = $aggregatedResults; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dailyData): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div x-data="{ 
                                isOpen: false, 
                                selectedSlots: [], 
                                totalPrice: 0,
                                slotsAreSequential: true,
                                message: '',

                                toggleSlot(slot) {
                                    const index = this.selectedSlots.findIndex(s => s.id === slot.id);
                                    if (index > -1) {
                                        this.selectedSlots.splice(index, 1);
                                    } else {
                                        this.selectedSlots.push(slot);
                                    }
                                    
                                    // Selalu urutkan slot yang dipilih berdasarkan waktu
                                    this.selectedSlots.sort((a, b) => a.time.localeCompare(b.time));
                                    
                                    this.validateSlots();
                                    this.calculateTotal();
                                },

                                validateSlots() {
                                    this.message = '';
                                    if (this.selectedSlots.length <= 1) {
                                        this.slotsAreSequential = true;
                                        return;
                                    }
                                    
                                    // Periksa jeda antar slot (Logika sama dengan Detail Lapangan)
                                    for (let i = 0; i < this.selectedSlots.length - 1; i++) {
                                        const currentSlot = this.selectedSlots[i];
                                        const nextSlot = this.selectedSlots[i+1];
                                        
                                        // Mengambil jam selesai dari slot saat ini dan membandingkan dengan jam mulai slot berikutnya
                                        // Karena di jadwal.index formatnya '07:00 - 08:00', kita perlu sedikit penyesuaian parsing
                                        const currentEnd = currentSlot.time.split(' - ')[1];
                                        const nextStart = nextSlot.time.split(' - ')[0];
                                        
                                        if (currentEnd !== nextStart) {
                                            this.slotsAreSequential = false;
                                            this.message = 'Pilihan jam harus berurutan dan tidak boleh ada jeda.';
                                            return;
                                        }
                                    }
                                    this.slotsAreSequential = true;
                                },

                                calculateTotal() {
                                    this.totalPrice = this.selectedSlots.reduce((sum, slot) => sum + slot.harga, 0);
                                },

                                formatDuration(numberOfSlots) {
                                    return numberOfSlots + ' jam';
                                }
                            }" 
                            class="mb-12 bg-white rounded-3xl shadow-xl overflow-hidden border border-gray-100">
                            <div class="p-6 md:p-10">
                                
                                <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 mb-8 pb-8 border-b border-gray-100">
                                    <div class="flex flex-col md:flex-row items-center gap-6">
                                        <div class="w-20 h-20 md:w-24 md:h-24 rounded-2xl overflow-hidden flex-shrink-0 shadow-md border border-gray-100">
                                            <img src="<?php echo e($dailyData['lapangan']->image_url); ?>" alt="<?php echo e($dailyData['lapangan']->name); ?>" class="w-full h-full object-cover">
                                        </div>
                                        <div>
                                            <div class="inline-flex items-center px-3 py-1 bg-indigo-50 text-indigo-700 rounded-full text-xs font-bold uppercase tracking-wider mb-3">
                                                <?php echo e($dailyData['lapangan']->type); ?>

                                            </div>
                                            <h2 class="text-3xl font-black text-gray-900 leading-none mb-1"><?php echo e($dailyData['lapangan']->name); ?></h2>
                                            <p class="text-gray-500 text-sm flex items-center">
                                                <i class="fas fa-map-marker-alt mr-2 text-indigo-500"></i> <?php echo e($dailyData['lapangan']->alamat); ?>

                                            </p>
                                        </div>
                                    </div>
                                    <div class="text-center md:text-right mt-4 md:mt-0">
                                        <p class="text-sm font-bold text-gray-400 uppercase tracking-widest mb-1">Jadwal Untuk:</p>
                                        <p class="text-xl font-extrabold text-indigo-600"><?php echo e($dailyData['displayDate']); ?></p>
                                    </div>
                                </div>

                                
                                <div class="flex justify-between items-center mb-6 cursor-pointer" @click="isOpen = !isOpen">
                                    <h3 class="text-xl font-bold text-gray-800">
                                        Ketersediaan:
                                        <?php if($dailyData['is_unavailable']): ?>
                                            <span class="text-rose-500">Tutup</span>
                                        <?php elseif(count($dailyData['slots']) > 0 && collect($dailyData['slots'])->where('is_booked', false)->count() > 0): ?>
                                            <span class="text-indigo-600">Terbuka (<?php echo e(collect($dailyData['slots'])->where('is_booked', false)->count()); ?> slot)</span>
                                        <?php elseif(count($dailyData['slots']) > 0 && collect($dailyData['slots'])->where('is_booked', false)->count() == 0): ?>
                                            <span class="text-yellow-500">Penuh</span>
                                        <?php else: ?>
                                            <span class="text-gray-500">Tidak Ada Jadwal</span>
                                        <?php endif; ?>
                                    </h3>
                                    <?php if(count($dailyData['slots']) > 0 || $dailyData['is_unavailable']): ?>
                                        <button class="px-4 py-2 bg-indigo-50 text-indigo-700 rounded-xl font-bold text-sm hover:bg-indigo-100 transition-colors" x-text="isOpen ? 'Tutup Jadwal' : 'Lihat Jadwal'">
                                        </button>
                                    <?php endif; ?>
                                </div>

                                <div x-show="isOpen" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 scale-y-0" x-transition:enter-end="opacity-100 scale-y-100"
                                     x-transition:leave="transition ease-in duration-300" x-transition:leave-start="opacity-100 scale-y-100" x-transition:leave-end="opacity-0 scale-y-0"
                                     class="origin-top">
                                    
                                    <?php if($dailyData['is_unavailable']): ?>
                                        <div class="text-center py-16 bg-rose-50 rounded-3xl border border-rose-100 shadow-sm">
                                            <i class="fas fa-calendar-times text-3xl text-rose-500 mb-4"></i>
                                            <h3 class="text-xl font-bold text-gray-800 mb-2"><?php echo e($dailyData['override_message']); ?></h3>
                                        </div>
                                    <?php elseif(count($dailyData['slots']) > 0): ?>
                                        
                                        <form action="<?php echo e(route('booking.create')); ?>" method="GET">
                                            <input type="hidden" name="lapangan" value="<?php echo e($dailyData['lapangan']->id); ?>">
                                            <input type="hidden" name="tanggal" value="<?php echo e($dailyData['date']); ?>">

                                            <div class="flex flex-wrap items-center text-[10px] text-slate-400 font-bold uppercase tracking-widest gap-x-4 gap-y-2 mb-4 bg-slate-50/50 p-3 rounded-xl border border-slate-100/50">
                                                <span class="flex items-center"><span class="w-2.5 h-2.5 bg-emerald-500 rounded-full mr-1.5 shadow-sm shadow-emerald-200"></span>Tersedia</span>
                                                <span class="flex items-center"><span class="w-2.5 h-2.5 bg-rose-500 rounded-full mr-1.5 shadow-sm shadow-rose-200"></span>Terisi</span>
                                                <span class="flex items-center"><span class="w-2.5 h-2.5 bg-sky-500 rounded-full mr-1.5 shadow-sm shadow-sky-200"></span>Libur</span>
                                                <span class="flex items-center"><span class="w-2.5 h-2.5 bg-slate-200 rounded-full mr-1.5 shadow-sm shadow-slate-100"></span>Berlalu</span>
                                            </div>

                                            <div class="grid grid-cols-4 sm:grid-cols-6 md:grid-cols-8 lg:grid-cols-10 gap-2">
                                                <?php $__currentLoopData = $dailyData['slots']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $slot): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <?php if($slot['is_booked']): ?>
                                                        
                                                        <div class="flex flex-col items-center justify-center p-3 aspect-square rounded-xl bg-rose-500 border border-rose-600 text-white cursor-not-allowed text-center opacity-90 shadow-sm">
                                                            <span class="text-xs font-bold mb-1 text-center"><?php echo e($slot['time']); ?></span>
                                                            <span class="px-1.5 py-0.5 bg-black/10 text-[8px] font-black rounded uppercase tracking-wider text-rose-100 text-center">TERISI</span>
                                                        </div>
                                                    <?php elseif(isset($slot['status']) && $slot['status'] === 'off'): ?>
                                                        
                                                        <div class="flex flex-col items-center justify-center p-3 aspect-square rounded-xl bg-sky-500 border border-sky-600 text-white cursor-not-allowed text-center opacity-90 shadow-sm">
                                                            <span class="text-xs font-bold mb-1 text-center"><?php echo e($slot['time']); ?></span>
                                                            <span class="px-1.5 py-0.5 bg-black/10 text-[8px] font-black rounded uppercase tracking-wider text-sky-100 text-center">LIBUR</span>
                                                        </div>
                                                    <?php elseif(isset($slot['is_past']) && $slot['is_past']): ?>
                                                        
                                                        <div class="flex flex-col items-center justify-center p-3 aspect-square rounded-xl bg-slate-100 text-slate-400 border border-slate-200 cursor-not-allowed text-center">
                                                            <span class="text-xs font-bold mb-1 text-center text-slate-400"><?php echo e($slot['time']); ?></span>
                                                            <span class="px-1.5 py-0.5 bg-black/5 text-[8px] font-black rounded uppercase tracking-wider text-slate-500 text-center">BERLALU</span>
                                                        </div>
                                                     <?php else: ?>
                                                        
                                                        <label class="relative group flex flex-col items-center justify-center p-3 aspect-square rounded-xl border transition-all duration-300 cursor-pointer shadow-sm text-center"
                                                            :class="selectedSlots.filter(s => s.id === '<?php echo e($slot['id']); ?>').length > 0 
                                                                ? 'bg-indigo-600 border-indigo-700 shadow-xl shadow-indigo-100 scale-[0.98]' 
                                                                : 'bg-emerald-500 border-emerald-600 hover:bg-emerald-600 shadow-emerald-100'">
                                                            
                                                            <input type="checkbox" name="jadwal_id[]" value="<?php echo e($slot['id']); ?>" class="hidden" 
                                                                :checked="selectedSlots.filter(s => s.id === '<?php echo e($slot['id']); ?>').length > 0"
                                                                @change="toggleSlot({ id: '<?php echo e($slot['id']); ?>', time: '<?php echo e($slot['time']); ?>', harga: <?php echo e($slot['harga']); ?> })">
                                                            
                                                            <span class="text-xs font-bold transition-colors mb-1 leading-tight text-white">
                                                                <?php echo e($slot['time']); ?>

                                                            </span>
                                                            <span class="text-[9px] font-black tracking-tight transition-colors text-emerald-100 group-hover:text-white"
                                                                :class="selectedSlots.filter(s => s.id === '<?php echo e($slot['id']); ?>').length > 0 ? 'text-indigo-100' : ''">
                                                                Rp<?php echo e(number_format($slot['harga'], 0, ',', '.')); ?>

                                                            </span>
                                                        </label>
                                                    <?php endif; ?>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </div>

                                            
                                            <div x-show="message" class="mt-6 p-4 bg-rose-50 border-l-4 border-rose-500 text-rose-700 rounded-r-xl" x-cloak>
                                                <div class="flex items-center">
                                                    <i class="fas fa-exclamation-triangle mr-3"></i>
                                                    <span class="text-sm font-bold" x-text="message"></span>
                                                </div>
                                            </div>

                                            
                                            <div x-show="selectedSlots.length > 0" class="mt-10 p-6 bg-indigo-50 rounded-3xl border border-indigo-100 flex flex-col md:flex-row items-center justify-between gap-6" x-cloak>
                                                <div class="flex-1">
                                                    <div class="mb-3">
                                                        <p class="text-xs font-bold text-indigo-400 uppercase tracking-widest mb-2">Jam yang dipilih:</p>
                                                        <div class="flex flex-wrap gap-2">
                                                            <template x-for="slot in selectedSlots" :key="slot.id">
                                                                <span class="px-2 py-1 bg-white text-indigo-700 text-[10px] font-black rounded-lg shadow-sm border border-indigo-100" x-text="slot.time"></span>
                                                            </template>
                                                        </div>
                                                    </div>
                                                    <div>
                                                        <p class="text-sm font-medium text-indigo-900">
                                                            Total (<span x-text="formatDuration(selectedSlots.length)"></span>):
                                                            <span class="text-2xl font-black ml-1" x-text="'Rp ' + totalPrice.toLocaleString('id-ID')"></span>
                                                        </p>
                                                    </div>
                                                </div>
                                                <button type="submit" 
                                                    :disabled="selectedSlots.length === 0 || !slotsAreSequential"
                                                    class="w-full md:w-auto px-10 py-4 bg-indigo-600 text-white font-black rounded-2xl shadow-xl shadow-indigo-200 hover:bg-indigo-700 transform transition hover:scale-105 active:scale-95 disabled:opacity-50 disabled:cursor-not-allowed">
                                                    BOOKING SEKARANG <i class="fas fa-arrow-right ml-2"></i>
                                                </button>
                                            </div>
                                        </form>
                                    <?php else: ?>
                                        <div class="text-center py-16 bg-gray-50 rounded-3xl border border-dashed border-gray-200">
                                            <h3 class="text-xl font-bold text-gray-800 mb-2">Belum Ada Jadwal Aktif</h3>
                                        </div>
                                    <?php endif; ?>

                                    <div class="mt-8 flex justify-center">
                                        <a href="<?php echo e(route('lapangan.show', $dailyData['lapangan']->id)); ?>" class="text-indigo-600 font-bold hover:underline text-sm">
                                            <i class="fas fa-info-circle mr-2"></i> Lihat Detail Lapangan & Fasilitas
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php echo e($aggregatedResults->links()); ?>

                </div>
                <?php else: ?>
                    
                    <div class="max-w-4xl mx-auto text-center pt-20">
                        <div class="inline-flex items-center justify-center w-24 h-24 rounded-full bg-white shadow-lg text-rose-300 mb-6">
                            <i class="fas fa-search-minus text-4xl"></i>
                        </div>
                        <h3 class="text-xl font-bold text-gray-700 mb-2">Tidak Ada Lapangan Ditemukan</h3>
                        <p class="text-gray-500 text-sm max-w-md mx-auto">
                            Maaf, kami tidak dapat menemukan lapangan yang sesuai dengan kriteria lokasi dan tipe olahraga yang Anda pilih.
                        </p>
                    </div>
                <?php endif; ?>
            <?php else: ?>
                
                <div class="max-w-4xl mx-auto text-center pt-24">
                    <div class="inline-flex items-center justify-center w-20 h-20 rounded-full bg-white shadow-lg text-indigo-400 mb-6 border border-indigo-50">
                        <i class="fas fa-calendar-alt text-3xl animate-pulse"></i>
                    </div>
                    <h3 class="text-2xl font-black text-gray-800 mb-2">Siap untuk Main?</h3>
                    <p class="text-gray-500 text-sm max-w-sm mx-auto leading-relaxed">
                        Pilih lokasi dan tanggal di atas untuk mencari ketersediaan lapangan.
                    </p>
                </div>
            <?php endif; ?>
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
<?php /**PATH C:\laragon\www\hantumalam\resources\views/pelanggan/jadwal/index.blade.php ENDPATH**/ ?>