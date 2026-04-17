<?php if (isset($component)) { $__componentOriginalcd7cc2f65dff84c3cb28492747597462 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalcd7cc2f65dff84c3cb28492747597462 = $attributes; } ?>
<?php $component = App\View\Components\OwnerLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('owner-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\OwnerLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
     <?php $__env->slot('header', null, []); ?> 
        <h2 class="font-bold text-xl text-gray-800 leading-tight">
            <?php echo e(__('Kelola Jadwal & Jam Operasional')); ?>

        </h2>
     <?php $__env->endSlot(); ?>

    <div class="py-6 px-4 sm:px-6 lg:px-8 bg-gray-50/50 min-h-screen">
        <div class="max-w-7xl mx-auto">
            
            
            <div class="mb-6 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                <div>
                    <h3 class="text-2xl font-extrabold text-gray-900 tracking-tight">
                        Waktu Operasional
                    </h3>
                    <p class="text-gray-500 text-sm font-medium">Atur jadwal rutin dan pengecualian lapangan Anda.</p>
                </div>
                
                
                <div class="w-full lg:w-72">
                    <form action="<?php echo e(route('owner.jadwal.index')); ?>" method="GET" id="lapanganForm">
                        <label for="lapangan_id" class="block text-[10px] font-black text-gray-500 mb-1 uppercase tracking-widest ml-1">Pilih Lapangan</label>
                        <div class="relative">
                            <select name="lapangan_id" id="lapangan_id" onchange="this.form.submit()" 
                                    class="block w-full rounded-xl border-gray-200 shadow-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 bg-white py-2 px-3 text-sm font-bold text-gray-700 appearance-none transition-all cursor-pointer">
                                <?php $__currentLoopData = $lapangans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lapangan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($lapangan->id); ?>" <?php echo e($selectedLapanganId == $lapangan->id ? 'selected' : ''); ?>>
                                        <?php echo e($lapangan->name); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-gray-400">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <?php if(session('success')): ?>
                <div class="mb-6 p-3 bg-white border border-emerald-100 text-emerald-700 rounded-xl shadow-sm flex items-center animate-fade-in">
                    <div class="bg-emerald-100 p-1.5 rounded-lg mr-3">
                        <svg class="h-4 w-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                    </div>
                    <span class="font-bold text-sm"><?php echo e(session('success')); ?></span>
                </div>
            <?php endif; ?>

            <?php if($errors->any()): ?>
                <div class="mb-6 p-4 bg-white border border-rose-100 rounded-xl shadow-sm text-rose-700 animate-fade-in flex items-start">
                    <div class="bg-rose-100 p-1.5 rounded-lg mr-3 flex-shrink-0 mt-0.5">
                        <svg class="h-4 w-4 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    </div>
                    <div>
                        <h4 class="font-bold text-sm mb-1">Terdapat kesalahan pada isian Anda:</h4>
                        <ul class="list-disc pl-5 text-sm space-y-1">
                            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li><?php echo e($error); ?></li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    </div>
                </div>
            <?php endif; ?>

            
            <div x-data="{ activeTab: '<?php echo e(session('activeTab', 'rutin')); ?>', overrideStatus: 'unavailable' }" class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                
                <div class="flex p-1.5 bg-gray-50 border-b border-gray-100">
                    <button @click="activeTab = 'rutin'" 
                            :class="activeTab === 'rutin' ? 'bg-white text-indigo-600 shadow-sm ring-1 ring-black/5' : 'text-gray-500 hover:text-gray-700 hover:bg-gray-100/50'"
                            class="flex-1 py-2.5 px-4 rounded-xl font-bold text-xs tracking-wider uppercase transition-all duration-300 flex items-center justify-center gap-2">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                        Rutin
                    </button>
                    <button @click="activeTab = 'override'" 
                            :class="activeTab === 'override' ? 'bg-white text-orange-600 shadow-sm ring-1 ring-black/5' : 'text-gray-500 hover:text-gray-700 hover:bg-gray-100/50'"
                            class="flex-1 py-2.5 px-4 rounded-xl font-bold text-xs tracking-wider uppercase transition-all duration-300 flex items-center justify-center gap-2">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                        Libur / Khusus
                    </button>
                </div>

                <div class="p-6">
                    
                    <div x-show="activeTab === 'rutin'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4">
                        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">

                            
                            <div class="lg:col-span-4">
                                <div x-data="{
                                    rawHarga: <?php echo e(isset($selectedLapangan) && $selectedLapangan ? intval($selectedLapangan->price_per_hour) : 0); ?>,
                                    rawHargaKhusus: 0,
                                    hargaKhususAktif: false,
                                    get fmtHarga() { return this.rawHarga ? new Intl.NumberFormat('id-ID').format(this.rawHarga) : ''; },
                                    get fmtHargaKhusus() { return this.rawHargaKhusus ? new Intl.NumberFormat('id-ID').format(this.rawHargaKhusus) : ''; },
                                    updateHarga(v) {
                                        let n = v.replace(/[^0-9]/g, '');
                                        this.rawHarga = n ? parseInt(n) : 0;
                                        $refs.displayHarga.value = this.fmtHarga;
                                    },
                                    updateHargaKhusus(v) {
                                        let n = v.replace(/[^0-9]/g, '');
                                        this.rawHargaKhusus = n ? parseInt(n) : 0;
                                        $refs.displayHargaKhusus.value = this.fmtHargaKhusus;
                                    }
                                }" class="bg-gray-50 p-5 rounded-2xl border border-gray-100">

                                    <div class="flex items-center mb-5">
                                        <div class="bg-indigo-600 p-2 rounded-lg shadow-md shadow-indigo-100 mr-3">
                                            <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4" /></svg>
                                        </div>
                                        <h4 class="text-base font-bold text-gray-900">Tambah Jadwal</h4>
                                    </div>

                                            <form action="<?php echo e(route('owner.jadwal.storeRutin')); ?>" method="POST" class="space-y-4"
                                        x-data="{
                                            rawHarga: <?php echo e(isset($selectedLapangan) && $selectedLapangan ? intval($selectedLapangan->price_per_hour) : 0); ?>,
                                            rawHargaKhusus: '',
                                            hargaKhususAktif: false,
                                            jamMulai: '08:00',
                                            jamSelesai: '22:00',
                                            hkMulai: '18:00',
                                            hkSelesai: '22:00',
                                            get fmtHarga() { return this.rawHarga ? new Intl.NumberFormat('id-ID').format(this.rawHarga) : ''; },
                                            get fmtHargaKhusus() { return this.rawHargaKhusus ? new Intl.NumberFormat('id-ID').format(this.rawHargaKhusus) : ''; },
                                            updateHarga(v) {
                                                let n = v.replace(/[^0-9]/g, '');
                                                this.rawHarga = n ? parseInt(n) : 0;
                                                $refs.displayHarga.value = this.fmtHarga;
                                            },
                                            updateHargaKhusus(v) {
                                                let n = v.replace(/[^0-9]/g, '');
                                                this.rawHargaKhusus = n ? parseInt(n) : '';
                                                $refs.displayHargaKhusus.value = this.fmtHargaKhusus;
                                            },
                                            // Menghitung persentase posisi untuk timeline
                                            getPos(time) {
                                                if(!time) return 0;
                                                let [h, m] = time.split(':').map(Number);
                                                let totalM = h * 60 + m;
                                                let startM = 0; // 00:00
                                                let endM = 24 * 60; // 24:00
                                                return ((totalM - startM) / (endM - startM)) * 100;
                                            }
                                        }"
                                        x-init="$watch('jamSelesai', value => { if(hargaKhususAktif) hkSelesai = value; });
                                               $watch('hargaKhususAktif', value => { if(value) hkSelesai = jamSelesai; })">
                                        <?php echo csrf_field(); ?>
                                        <input type="hidden" name="lapangan_id" value="<?php echo e($selectedLapanganId); ?>">

                                        
                                        <div>
                                            <label class="block text-[10px] font-black text-gray-400 mb-1 uppercase tracking-widest ml-1">Pilih Hari Operasional</label>
                                            <select name="hari" class="w-full rounded-xl border-gray-200 py-2.5 px-4 shadow-sm focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 font-bold text-sm text-gray-700 transition-all">
                                                <?php $__empty_1 = true; $__currentLoopData = $hariTersedia; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $val => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                                    <option value="<?php echo e($val); ?>"><?php echo e($label); ?></option>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                                    <option value="" disabled selected>Semua hari sudah diatur</option>
                                                <?php endif; ?>
                                            </select>
                                        </div>

                                        
                                        <div class="bg-white p-4 rounded-2xl border border-gray-100 shadow-sm space-y-3">
                                            <div class="flex items-center gap-2 mb-1">
                                                <div class="w-6 h-6 bg-indigo-100 rounded-lg flex items-center justify-center text-indigo-600">
                                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                                </div>
                                                <p class="text-[10px] font-black text-gray-900 uppercase tracking-widest">Jam Operasional & Harga Dasar</p>
                                            </div>

                                            <div class="grid grid-cols-2 gap-3">
                                                <div>
                                                    <label class="block text-[9px] font-black text-gray-400 mb-1 uppercase tracking-widest ml-1 text-center">Buka</label>
                                                    <input type="time" name="jam_mulai" x-model="jamMulai" class="w-full rounded-xl border-gray-200 py-2 px-3 shadow-sm focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 font-bold text-xs text-gray-700 text-center">
                                                </div>
                                                <div>
                                                    <label class="block text-[9px] font-black text-gray-400 mb-1 uppercase tracking-widest ml-1 text-center">Tutup</label>
                                                    <input type="time" name="jam_selesai" x-model="jamSelesai" class="w-full rounded-xl border-gray-200 py-2 px-3 shadow-sm focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 font-bold text-xs text-gray-700 text-center">
                                                </div>
                                            </div>

                                            <div>
                                                <label class="block text-[9px] font-black text-gray-400 mb-1 uppercase tracking-widest ml-1 text-center">Harga Dasar (Rp/Jam)</label>
                                                <div class="relative">
                                                    <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-gray-400 font-bold text-xs">Rp</span>
                                                    <input type="text" x-ref="displayHarga" :value="fmtHarga"
                                                        @input="updateHarga($event.target.value)"
                                                        placeholder="80.000"
                                                        class="w-full pl-9 pr-4 rounded-xl border-gray-200 py-2.5 shadow-sm focus:ring-4 focus:ring-indigo-500/10 focus:border-indigo-500 font-bold text-sm text-gray-900 transition-all">
                                                    <input type="hidden" name="harga" :value="rawHarga">
                                                </div>
                                            </div>
                                        </div>

                                        
                                        <div class="space-y-3 pt-2">
                                            <div class="flex items-center justify-between px-1">
                                                <div class="flex items-center gap-2">
                                                    <div class="w-6 h-6 bg-violet-100 rounded-lg flex items-center justify-center text-violet-600">
                                                        <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                                                    </div>
                                                    <p class="text-[10px] font-black text-gray-900 uppercase tracking-widest">Strategi Harga Khusus</p>
                                                </div>
                                                <label class="relative inline-flex items-center cursor-pointer">
                                                    <input type="checkbox" x-model="hargaKhususAktif" class="sr-only peer">
                                                    <div class="w-9 h-5 bg-gray-200 peer-focus:outline-none ring-0 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-violet-600"></div>
                                                </label>
                                            </div>

                                            <div x-show="hargaKhususAktif" x-cloak
                                                x-transition:enter="transition ease-out duration-300"
                                                x-transition:enter-start="opacity-0 translate-y-3"
                                                class="bg-violet-50 border-2 border-violet-100 rounded-2xl p-4 space-y-4">
                                                
                                                
                                                <div class="space-y-2">
                                                    <div class="flex justify-between items-center">
                                                        <p class="text-[9px] font-black text-violet-600 uppercase tracking-widest">Preview Timeline</p>
                                                        <p class="text-[8px] text-violet-400 font-bold italic">00:00 - 24:00</p>
                                                    </div>
                                                    <div class="relative h-4 bg-gray-200 rounded-full overflow-hidden border border-gray-300/50 shadow-inner">
                                                        
                                                        <div class="absolute h-full bg-indigo-400/80 transition-all duration-500"
                                                            :style="`left: ${getPos(jamMulai)}%; width: ${getPos(jamSelesai) - getPos(jamMulai)}%`"
                                                            title="Jam Operasional"></div>
                                                        
                                                        
                                                        <div class="absolute h-full bg-violet-600 shadow-[0_0_10px_rgba(139,92,246,0.5)] transition-all duration-500 flex items-center justify-center"
                                                            :style="`left: ${getPos(hkMulai)}%; width: ${getPos(hkSelesai) - getPos(hkMulai)}%`"
                                                            x-show="hkMulai && hkSelesai">
                                                            <div class="w-[1px] h-3 bg-white/30 animate-pulse"></div>
                                                        </div>
                                                    </div>
                                                    <div class="flex justify-between text-[8px] font-bold text-gray-400 tracking-tighter uppercase">
                                                        <span x-text="jamMulai"></span>
                                                        <span x-text="jamSelesai"></span>
                                                    </div>
                                                </div>

                                                <div class="grid grid-cols-2 gap-3">
                                                    <div>
                                                        <label class="block text-[9px] font-black text-violet-500 mb-1 uppercase tracking-widest ml-1">Mulai Jam</label>
                                                        <input type="time" name="harga_khusus_jam_mulai" x-model="hkMulai"
                                                            class="w-full rounded-xl border-violet-200 bg-white py-2 px-3 shadow-sm focus:ring-4 focus:ring-violet-400/20 focus:border-violet-500 font-bold text-xs text-gray-700 transition-all">
                                                    </div>
                                                    <div>
                                                        <label class="block text-[9px] font-black text-violet-500 mb-1 uppercase tracking-widest ml-1">Sampai Jam</label>
                                                        <input type="time" name="harga_khusus_jam_selesai" x-model="hkSelesai"
                                                            class="w-full rounded-xl border-violet-200 bg-white py-2 px-3 shadow-sm focus:ring-4 focus:ring-violet-400/20 focus:border-violet-500 font-bold text-xs text-gray-700 transition-all">
                                                    </div>
                                                </div>

                                                <div>
                                                    <label class="block text-[9px] font-black text-violet-500 mb-1 uppercase tracking-widest ml-1">Nominal Harga Khusus</label>
                                                    <div class="relative">
                                                        <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-violet-400 font-bold text-xs">Rp</span>
                                                        <input type="text" x-ref="displayHargaKhusus" :value="fmtHargaKhusus"
                                                            @input="updateHargaKhusus($event.target.value)"
                                                            placeholder="0"
                                                            class="w-full pl-9 pr-4 rounded-xl border-violet-200 bg-white py-2.5 shadow-sm focus:ring-4 focus:ring-violet-400/20 focus:border-violet-500 font-bold text-sm text-gray-900 transition-all">
                                                        <input type="hidden" name="harga_khusus" :value="rawHargaKhusus">
                                                    </div>
                                                </div>

                                                <div>
                                                    <label class="block text-[9px] font-black text-violet-500 mb-1 uppercase tracking-widest ml-1">Label <span class="font-normal text-violet-400 normal-case">(Misal: Jam Malam)</span></label>
                                                    <input type="text" name="harga_khusus_label"
                                                        placeholder="Malam / Weekend / Prime..."
                                                        class="w-full rounded-xl border-violet-200 bg-white py-2.5 px-4 shadow-sm focus:ring-4 focus:ring-violet-400/20 focus:border-violet-500 text-xs font-bold text-gray-700 transition-all">
                                                </div>

                                                <div class="bg-violet-600 rounded-xl p-3 shadow-lg shadow-violet-100">
                                                    <p class="text-[10px] text-white font-medium leading-relaxed italic">
                                                        "Sistem secara otomatis akan menerapkan harga khusus pada rentang jam yang Anda pilih di atas."
                                                    </p>
                                                </div>
                                            </div>
                                            <input type="hidden" name="harga_khusus_aktif" :value="hargaKhususAktif ? '1' : '0'">
                                        </div>

                                        <button type="submit" <?php if(empty($hariTersedia)): ?> disabled <?php endif; ?>
                                            class="w-full <?php echo e(empty($hariTersedia) ? 'bg-gray-300 cursor-not-allowed text-gray-500' : 'bg-indigo-600 hover:bg-indigo-700 active:scale-[0.98] text-white shadow-xl shadow-indigo-100'); ?> py-3.5 px-4 rounded-2xl font-black text-xs transition-all duration-300 transform uppercase tracking-widest flex items-center justify-center gap-2">
                                            <?php if(empty($hariTersedia)): ?>
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" /></svg>
                                                Semua Hari Terisi
                                            <?php else: ?>
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" /></svg>
                                                Aktifkan Jadwal & Harga
                                            <?php endif; ?>
                                        </button>
                                    </form>
                                </div>
                            </div>

                            
                            <div class="lg:col-span-8">
                                <div class="flex items-center justify-between mb-5">
                                    <h4 class="text-lg font-bold text-gray-900 tracking-tight">Jadwal Aktif</h4>
                                    <span class="px-3 py-1 bg-gray-100 text-gray-500 text-[10px] font-black rounded-full uppercase tracking-widest">Mingguan</span>
                                </div>
                                
                                <div class="space-y-4">
                                    <?php $__currentLoopData = ['senin', 'selasa', 'rabu', 'kamis', 'jumat', 'sabtu', 'minggu']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $day): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <?php
                                            $isWeekend = in_array($day, ['sabtu', 'minggu']);
                                        ?>
                                        <div class="bg-white border border-gray-100 rounded-2xl overflow-hidden shadow-sm hover:shadow-md transition-all duration-300">
                                            <div class="bg-gray-50/80 px-4 py-2 flex justify-between items-center border-b border-gray-50">
                                                <span class="font-black text-gray-900 uppercase tracking-widest text-[10px] flex items-center">
                                                    <div class="w-1.5 h-1.5 rounded-full <?php echo e($isWeekend ? 'bg-violet-500' : 'bg-indigo-500'); ?> mr-2 shadow-sm"></div>
                                                    <?php echo e($day); ?>

                                                    <?php if($isWeekend): ?>
                                                        <span class="ml-2 text-[8px] font-black text-violet-500 bg-violet-50 border border-violet-100 px-1.5 py-0.5 rounded-full uppercase">Weekend</span>
                                                    <?php endif; ?>
                                                </span>
                                            </div>
                                            <div class="p-4">
                                                <?php if(isset($jadwalRutin[$day])): ?>
                                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                                        <?php $__currentLoopData = $jadwalRutin[$day]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $j): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                        <?php
                                                            // Cek apakah jadwal ini punya harga khusus
                                                            $hargaKhususJadwal = \App\Models\HargaKhusus::where('lapangan_id', $j->lapangan_id)
                                                                ->where('hari', $day)->where('is_active', true)->get();
                                                        ?>
                                                            <div class="flex items-center justify-between bg-white border border-gray-100 rounded-xl p-3 hover:border-indigo-200 hover:bg-indigo-50/10 transition-all group">
                                                                <div class="space-y-1 flex-1 min-w-0">
                                                                    <div class="flex items-center text-gray-900">
                                                                        <svg class="mr-1.5 text-indigo-400 flex-shrink-0" style="width:14px;height:14px;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                                                        <span class="text-xs font-black tracking-tight text-gray-800"><?php echo e(substr($j->jam_mulai, 0, 5)); ?> - <?php echo e(substr($j->jam_selesai, 0, 5)); ?></span>
                                                                    </div>
                                                                    
                                                                    <div class="flex items-center text-indigo-600 font-black text-xs ml-5">
                                                                        Rp <?php echo e(number_format($j->harga, 0, ',', '.')); ?>

                                                                        <span class="text-[9px] text-gray-400 font-medium ml-1.5 uppercase tracking-tighter cursor-help" title="Harga standar untuk jam operasional ini">/ Jam (Normal)</span>
                                                                    </div>
                                                                    
                                                                    <?php if($hargaKhususJadwal->count() > 0): ?>
                                                                        <div class="mt-2 space-y-1 ml-5">
                                                                            <?php $__currentLoopData = $hargaKhususJadwal; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $hk): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                            <div class="flex items-center group/hk">
                                                                                <div class="flex items-center gap-1.5 text-[10px] font-black text-white bg-violet-600 px-2.5 py-1 rounded-lg shadow-sm shadow-violet-100 border border-violet-700">
                                                                                    <svg class="w-3 h-3 text-violet-200" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                                                                    <span><?php echo e(substr($hk->jam_mulai,0,5)); ?> - <?php echo e(substr($hk->jam_selesai,0,5)); ?></span>
                                                                                    <span class="mx-1 opacity-40">|</span>
                                                                                    <span>Rp <?php echo e(number_format($hk->harga, 0, ',', '.')); ?></span>
                                                                                    <?php if($hk->label): ?>
                                                                                        <span class="ml-1 px-1.5 py-0.5 bg-white/20 rounded-md text-[8px] uppercase"><?php echo e($hk->label); ?></span>
                                                                                    <?php endif; ?>
                                                                                </div>
                                                                            </div>
                                                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                                        </div>
                                                                    <?php endif; ?>
                                                                </div>
                                                                <div class="flex items-center gap-1 flex-shrink-0 ml-2">
                                                                    <a href="<?php echo e(route('owner.jadwal.editRutin', $j->id)); ?>" class="p-1.5 text-gray-400 hover:text-indigo-600 hover:bg-indigo-50 rounded-lg transition-all">
                                                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                                                                    </a>
                                                                    <form action="<?php echo e(route('owner.jadwal.destroyRutin', $j->id)); ?>" method="POST" class="inline-block" onsubmit="return confirm('Hapus jadwal ini beserta harga khususnya?');">
                                                                        <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                                                        <button type="submit" class="p-1.5 text-gray-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition-all">
                                                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                                                        </button>
                                                                    </form>
                                                                </div>
                                                            </div>
                                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                    </div>
                                                <?php else: ?>
                                                    <p class="text-[10px] font-bold text-gray-300 uppercase tracking-tighter italic text-center py-2">Tidak ada jadwal</p>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    
                    <div x-show="activeTab === 'override'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4">
                         <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                            
                            <div class="lg:col-span-4">
                                <div class="bg-orange-50/30 p-5 rounded-2xl border border-orange-100">
                                    <div class="flex items-center mb-5">
                                        <div class="bg-orange-500 p-2 rounded-lg shadow-md shadow-orange-100 mr-3">
                                            <svg class="w-4 h-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                                        </div>
                                        <h4 class="text-base font-bold text-gray-900">Atur Libur</h4>
                                    </div>

                                    <form action="<?php echo e(route('owner.jadwal.storeOverride')); ?>" method="POST" class="space-y-4">
                                        <?php echo csrf_field(); ?>
                                        <input type="hidden" name="lapangan_id" value="<?php echo e($selectedLapanganId); ?>">
                                        
                                        <div class="grid grid-cols-2 gap-3" x-data="{ start_date: '', end_date: '' }">
                                            <div>
                                                <label class="block text-[10px] font-black text-gray-400 mb-1 uppercase tracking-widest ml-1">Mulai</label>
                                                <input type="date" name="start_date" x-model="start_date" class="w-full rounded-lg border-gray-200 py-2 px-3 shadow-sm focus:ring-2 focus:ring-orange-500/10 focus:border-orange-500 font-bold text-[10px] text-gray-700" required>
                                            </div>
                                            <div>
                                                <label class="block text-[10px] font-black text-gray-400 mb-1 uppercase tracking-widest ml-1">Selesai</label>
                                                <input type="date" name="end_date" x-model="end_date" :min="start_date" class="w-full rounded-lg border-gray-200 py-2 px-3 shadow-sm focus:ring-2 focus:ring-orange-500/10 focus:border-orange-500 font-bold text-[10px] text-gray-700" required>
                                            </div>
                                        </div>

                                        <div>
                                            <label class="block text-[10px] font-black text-gray-400 mb-1 uppercase tracking-widest ml-1">Status</label>
                                            <select name="status" x-model="overrideStatus" class="w-full rounded-lg border-gray-200 py-2 px-3 shadow-sm focus:ring-2 focus:ring-orange-500/10 focus:border-orange-500 font-bold text-xs text-gray-700">
                                                <option value="unavailable">Tutup</option>
                                                <option value="available">Jam Khusus</option>
                                            </select>
                                        </div>

                                        <div class="grid grid-cols-2 gap-3 animate-fade-in" x-show="overrideStatus === 'available'">
                                            <div>
                                                <label class="block text-[10px] font-black text-gray-400 mb-1 uppercase tracking-widest ml-1">Jam Mulai</label>
                                                <input type="time" name="jam_mulai" class="w-full rounded-lg border-gray-200 py-2 px-3 shadow-sm text-xs">
                                            </div>
                                            <div>
                                                <label class="block text-[10px] font-black text-gray-400 mb-1 uppercase tracking-widest ml-1">Jam Selesai</label>
                                                <input type="time" name="jam_selesai" class="w-full rounded-lg border-gray-200 py-2 px-3 shadow-sm text-xs">
                                            </div>
                                        </div>

                                        <div>
                                            <label class="block text-[10px] font-black text-gray-400 mb-1 uppercase tracking-widest ml-1">Alasan</label>
                                            <textarea name="description" placeholder="Renovasi/Libur" class="w-full rounded-lg border-gray-200 py-2 px-3 shadow-sm focus:ring-2 focus:ring-orange-500/10 focus:border-orange-500 font-bold text-xs" rows="2"></textarea>
                                        </div>

                                        <button type="submit" class="w-full bg-orange-500 hover:bg-orange-600 text-white py-2.5 px-4 rounded-xl font-bold text-xs shadow-lg shadow-orange-100 transition-all duration-200 transform active:scale-95 uppercase tracking-widest">
                                            Simpan
                                        </button>
                                    </form>
                                </div>
                            </div>

                            
                            <div class="lg:col-span-8">
                                <div class="flex items-center justify-between mb-5">
                                    <h4 class="text-lg font-bold text-gray-900 tracking-tight">Pengecualian</h4>
                                    <span class="px-3 py-1 bg-orange-50 text-orange-600 text-[10px] font-black rounded-full uppercase tracking-widest border border-orange-100">Kustom</span>
                                </div>

                                <div class="bg-white border border-gray-100 rounded-2xl overflow-hidden shadow-sm">
                                    <table class="min-w-full divide-y divide-gray-50">
                                        <thead class="bg-gray-50/50">
                                            <tr>
                                                <th scope="col" class="px-6 py-3 text-left text-[10px] font-black text-gray-500 uppercase tracking-widest">Periode</th>
                                                <th scope="col" class="px-6 py-3 text-center text-[10px] font-black text-gray-500 uppercase tracking-widest">Status</th>
                                                <th scope="col" class="px-6 py-3 text-right text-[10px] font-black text-gray-500 uppercase tracking-widest">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-gray-50 bg-white">
                                            <?php $__empty_1 = true; $__currentLoopData = $overrides; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $o): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                                <tr class="hover:bg-gray-50/30 transition duration-200 group">
                                                    <td class="px-6 py-4 whitespace-nowrap">
                                                        <div class="flex items-center">
                                                            <div class="bg-gray-100 p-2 rounded-lg mr-3 group-hover:bg-white transition-colors">
                                                                <svg class="w-4 h-4 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                                                            </div>
                                                            <div class="flex flex-col">
                                                                <span class="font-bold text-gray-900 text-[11px] tracking-tight">
                                                                    <?php echo e($o->start_date->translatedFormat('d M')); ?> - <?php echo e($o->end_date->translatedFormat('d M Y')); ?>

                                                                </span>
                                                                <p class="text-[9px] font-bold text-gray-400 uppercase tracking-tighter truncate max-w-[150px] italic"><?php echo e($o->description ?? 'Libur'); ?></p>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="px-6 py-4 text-center whitespace-nowrap">
                                                        <?php if($o->status == 'available'): ?>
                                                            <span class="px-2.5 py-1 bg-emerald-100 text-emerald-700 text-[9px] font-black rounded-full uppercase border-2 border-emerald-200 shadow-sm">Buka</span>
                                                        <?php else: ?>
                                                            <span class="px-2.5 py-1 bg-rose-100 text-rose-700 text-[9px] font-black rounded-full uppercase border-2 border-rose-200 shadow-sm">Tutup</span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td class="px-6 py-4 text-right whitespace-nowrap">
                                                        <div class="flex items-center justify-end gap-1.5">
                                                            <a href="<?php echo e(route('owner.jadwal.editOverride', $o->id)); ?>" class="p-2 text-indigo-500 hover:bg-indigo-50 hover:text-indigo-700 rounded-xl transition-all shadow-sm border border-transparent hover:border-indigo-100" title="Edit">
                                                                <svg style="width:16px;height:16px;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                                                            </a>
                                                            <form action="<?php echo e(route('owner.jadwal.destroyOverride', $o->id)); ?>" method="POST" class="inline-block" onsubmit="return confirm('Hapus pengecualian ini?');">
                                                                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                                                <button type="submit" class="p-2 text-rose-500 hover:bg-rose-50 hover:text-rose-700 rounded-xl transition-all shadow-sm border border-transparent hover:border-rose-100" title="Hapus">
                                                                    <svg style="width:16px;height:16px;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                                                </button>
                                                            </form>
                                                        </div>
                                                    </td>
                                                </tr>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                                <tr>
                                                    <td colspan="3" class="px-6 py-10 text-center">
                                                        <p class="text-[10px] font-black text-gray-300 uppercase tracking-widest italic">Tidak ada pengecualian</p>
                                                    </td>
                                                </tr>
                                            <?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalcd7cc2f65dff84c3cb28492747597462)): ?>
<?php $attributes = $__attributesOriginalcd7cc2f65dff84c3cb28492747597462; ?>
<?php unset($__attributesOriginalcd7cc2f65dff84c3cb28492747597462); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalcd7cc2f65dff84c3cb28492747597462)): ?>
<?php $component = $__componentOriginalcd7cc2f65dff84c3cb28492747597462; ?>
<?php unset($__componentOriginalcd7cc2f65dff84c3cb28492747597462); ?>
<?php endif; ?>
<?php /**PATH C:\laragon\www\hantumalam\resources\views/owner/jadwal/index.blade.php ENDPATH**/ ?>