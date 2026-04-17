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
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            <?php echo e(__('Booking Offline - ') . $lapangan->name); ?>

        </h2>
     <?php $__env->endSlot(); ?>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-200">
                <div class="p-6 text-gray-900">
                    
                    <div class="mb-6">
                        <a href="<?php echo e(route('owner.lapangan.index')); ?>" class="text-blue-600 hover:text-blue-800 flex items-center mb-4 transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd" />
                            </svg>
                            Kembali ke Daftar Lapangan
                        </a>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                        <!-- Sisi Kiri: Pilih Tanggal -->
                        <div class="space-y-6">
                            <div class="bg-slate-50 p-6 rounded-xl border border-slate-200">
                                <h3 class="text-lg font-semibold text-slate-800 mb-4 flex items-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    Pilih Tanggal
                                </h3>
                                <form action="<?php echo e(route('owner.lapangan.offlineBooking', $lapangan)); ?>" method="GET" id="dateForm">
                                    <input type="date" name="tanggal" value="<?php echo e($selectedDate); ?>" 
                                           onchange="this.form.submit()"
                                           min="<?php echo e(date('Y-m-d')); ?>"
                                           class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                </form>
                            </div>

                            <div class="bg-blue-50 p-6 rounded-xl border border-blue-200">
                                <h4 class="font-semibold text-blue-800 mb-2">Informasi</h4>
                                <p class="text-sm text-blue-700">
                                    Gunakan fitur ini untuk membooking lapangan atas nama pelanggan yang datang langsung (offline). Slot yang Anda pilih akan otomatis tidak tersedia untuk pelanggan online.
                                </p>
                            </div>
                        </div>

                        <!-- Sisi Kanan: Pilih Slot & Form Pelanggan -->
                        <div class="md:col-span-2">
                            <form action="<?php echo e(route('owner.bookings.storeOffline')); ?>" method="POST">
                                <?php echo csrf_field(); ?>
                                <input type="hidden" name="lapangan_id" value="<?php echo e($lapangan->id); ?>">
                                <input type="hidden" name="tanggal" value="<?php echo e($selectedDate); ?>">

                                <div class="mb-8">
                                    <div class="flex items-center justify-between mb-6">
                                        <div>
                                            <h3 class="text-2xl font-black text-slate-900 tracking-tight">Slot Waktu Tersedia</h3>
                                            <p class="text-sm text-slate-500 font-medium mt-1">Pilih jam main untuk pelanggan offline.</p>
                                        </div>
                                        <div class="flex items-center text-[10px] text-slate-400 font-black uppercase tracking-[0.2em] gap-4">
                                            <span class="flex items-center"><span class="w-2.5 h-2.5 bg-emerald-500 rounded-full mr-2 shadow-sm shadow-emerald-100"></span>Tersedia</span>
                                            <span class="flex items-center"><span class="w-2.5 h-2.5 bg-rose-500 rounded-full mr-2 shadow-sm shadow-rose-100"></span>Terisi</span>
                                            <span class="flex items-center"><span class="w-2.5 h-2.5 bg-slate-200 rounded-full mr-2 shadow-sm shadow-slate-100"></span>Berlalu</span>
                                        </div>
                                    </div>
                                    
                                    <?php if($jadwals->isEmpty()): ?>
                                        <div class="p-12 bg-slate-50 border-2 border-dashed border-slate-200 rounded-[2rem] text-center">
                                            <i class="fas fa-calendar-times text-4xl text-slate-200 mb-4 block"></i>
                                            <p class="text-slate-400 font-black text-xs uppercase tracking-widest"><?php echo e(empty($selectedDate) ? 'Pilih tanggal terlebih dahulu' : 'Jadwal tidak tersedia'); ?></p>
                                        </div>
                                    <?php else: ?>
                                        <div class="grid grid-cols-3 sm:grid-cols-4 lg:grid-cols-6 gap-3">
                                            <?php $__currentLoopData = $jadwals; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $slot): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                <?php
                                                    $isPast = isset($slot['is_past']) && $slot['is_past'];
                                                    $isBooked = $slot['is_booked'];
                                                    $isDisabled = $isBooked || $isPast;
                                                ?>
                                                <div class="relative group">
                                                    <input type="checkbox" name="jadwal_id[]" value="<?php echo e($slot['id']); ?>" 
                                                           id="slot-<?php echo e($slot['id']); ?>"
                                                           data-price="<?php echo e($slot['harga']); ?>"
                                                           data-start="<?php echo e($slot['start_time']); ?>"
                                                           data-end="<?php echo e($slot['end_time']); ?>"
                                                           class="peer sr-only slot-checkbox" <?php echo e($isDisabled ? 'disabled' : ''); ?>>
                                                    
                                                    <label for="slot-<?php echo e($slot['id']); ?>" 
                                                           class="relative flex flex-col items-center justify-center p-4 aspect-square rounded-[1.5rem] border-2 transition-all duration-300 cursor-pointer text-center overflow-hidden
                                                           <?php if($isPast): ?>
                                                               bg-slate-100 border-slate-200 text-slate-400 cursor-not-allowed
                                                           <?php elseif($isBooked): ?>
                                                               bg-rose-500 border-rose-600 text-white cursor-not-allowed
                                                           <?php else: ?>
                                                               bg-emerald-500 border-emerald-600 text-white hover:bg-emerald-600 shadow-sm peer-checked:bg-slate-900 peer-checked:border-slate-950 peer-checked:shadow-xl peer-checked:shadow-slate-200 peer-checked:scale-[0.98]
                                                           <?php endif; ?>">
                                                        
                                                        <span class="text-xs font-black transition-colors leading-tight <?php echo e($isPast ? 'text-slate-400' : 'text-white'); ?>"
                                                              id="label-time-<?php echo e($slot['id']); ?>">
                                                            <?php echo e($slot['start_time']); ?> - <?php echo e($slot['end_time']); ?>

                                                        </span>

                                                        <div class="mt-2 flex flex-col items-center">
                                                            <?php if($isPast): ?>
                                                                <span class="text-[9px] font-black uppercase tracking-tighter text-slate-500">BERLALU</span>
                                                            <?php elseif($isBooked): ?>
                                                                <span class="text-[9px] font-black uppercase tracking-tighter text-rose-100">TERISI</span>
                                                            <?php else: ?>
                                                                <span class="text-[10px] font-black tracking-tight <?php echo e($isDisabled ? 'text-slate-300' : 'text-emerald-100 peer-checked:text-slate-400 group-hover:text-white'); ?>">
                                                                    Rp <?php echo e(number_format($slot['harga'], 0, ',', '.')); ?>

                                                                </span>
                                                            <?php endif; ?>
                                                        </div>

                                                        
                                                        <div class="absolute top-2 right-2 opacity-0 peer-checked:opacity-100 transition-opacity">
                                                            <i class="fas fa-check-circle text-emerald-300 text-[10px]"></i>
                                                        </div>
                                                    </label>
                                                </div>
                                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                        </div>
                                    <?php endif; ?>

                                    
                                    <div id="sequential-error" class="mt-6 mb-6 p-4 bg-rose-50 border border-rose-100 rounded-2xl hidden animate-pulse">
                                        <div class="flex items-center gap-3 text-rose-600">
                                            <i class="fas fa-exclamation-circle text-lg"></i>
                                            <span class="text-xs font-black uppercase tracking-widest">Waktu harus berurutan & tanpa jeda!</span>
                                        </div>
                                    </div>
                                </div>

                                
                                <div id="booking-summary" class="mb-8 rounded-[2rem] overflow-hidden border border-indigo-100 shadow-xl shadow-indigo-900/5 hidden">
                                    <div class="bg-indigo-600 p-5 flex items-center justify-between">
                                        <div class="flex items-center gap-4">
                                            <div class="w-12 h-12 bg-white/20 backdrop-blur-md rounded-2xl flex items-center justify-center text-white">
                                                <i class="fas fa-receipt text-xl"></i>
                                            </div>
                                            <div>
                                                <p class="text-[10px] font-black text-indigo-200 uppercase tracking-widest leading-none mb-1.5">Offline Checkout</p>
                                                <h4 class="text-white text-lg font-black leading-none"><span id="total-slots">0</span> Slot Terpilih</h4>
                                            </div>
                                        </div>
                                        <div class="text-right">
                                            <p class="text-[10px] font-black text-indigo-200 uppercase tracking-widest leading-none mb-1.5">Total Harga</p>
                                            <p class="text-white text-3xl font-black leading-none">Rp <span id="display-total">0</span></p>
                                        </div>
                                    </div>
                                    <div class="bg-white p-4 flex flex-wrap gap-2 border-t border-indigo-50" id="selected-times-container">
                                        
                                    </div>
                                </div>

                                <div class="bg-white p-6 rounded-xl border border-gray-200 shadow-sm">
                                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Informasi Pelanggan Offline</h3>
                                    
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700">Nama Pelanggan (Wajib)</label>
                                            <input type="text" name="customer_name_offline" required
                                                   placeholder="Contoh: Bpk. Budi"
                                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700">Nomor WhatsApp (Opsional)</label>
                                            <input type="text" name="customer_phone_offline"
                                                   placeholder="0812xxxxxxxx"
                                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                        </div>
                                    </div>

                                    <div class="mt-6 flex justify-end">
                                        <button type="submit" id="submit-btn"
                                                class="px-8 py-3 bg-gradient-to-r from-indigo-600 to-blue-600 text-white font-bold rounded-lg shadow-lg hover:from-indigo-700 hover:to-blue-700 transition-all transform hover:scale-105 disabled:opacity-50 disabled:cursor-not-allowed disabled:transform-none"
                                                <?php if($jadwals->isEmpty()): ?> disabled <?php endif; ?>>
                                            Proses Booking Offline
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const checkboxes = document.querySelectorAll('.slot-checkbox');
            const summaryDiv = document.getElementById('booking-summary');
            const totalSlotsSpan = document.getElementById('total-slots');
            const displayTotalSpan = document.getElementById('display-total');
            const selectedTimesContainer = document.getElementById('selected-times-container');

            const errorDiv = document.getElementById('sequential-error');
            const submitBtn = document.getElementById('submit-btn');
            const initialDisabled = submitBtn.disabled;

            function updateSummary() {
                let selectedSlots = [];
                let totalPrice = 0;

                checkboxes.forEach(cb => {
                    if (cb.checked) {
                        selectedSlots.push({
                            start: cb.getAttribute('data-start'),
                            end: cb.getAttribute('data-end'),
                            price: parseFloat(cb.getAttribute('data-price'))
                        });
                        totalPrice += parseFloat(cb.getAttribute('data-price'));
                    }
                });

                // Urutkan berdasarkan waktu mulai
                selectedSlots.sort((a, b) => a.start.localeCompare(b.start));

                // Update Selected Times Chips
                selectedTimesContainer.innerHTML = '';
                selectedSlots.forEach(slot => {
                    const chip = document.createElement('span');
                    chip.className = 'inline-flex items-center gap-1.5 px-3 py-1.5 bg-indigo-50 text-indigo-700 text-[10px] font-black rounded-full border border-indigo-100 uppercase tracking-tighter';
                    chip.innerHTML = `<i class="fas fa-clock text-[9px]"></i> ${slot.start} – ${slot.end}`;
                    selectedTimesContainer.appendChild(chip);
                });

                // Validasi urutan
                let isSequential = true;
                if (selectedSlots.length > 1) {
                    for (let i = 0; i < selectedSlots.length - 1; i++) {
                        if (selectedSlots[i].end !== selectedSlots[i+1].start) {
                            isSequential = false;
                            break;
                        }
                    }
                }

                if (selectedSlots.length > 0) {
                    summaryDiv.classList.remove('hidden');
                    totalSlotsSpan.textContent = selectedSlots.length;
                    displayTotalSpan.textContent = totalPrice.toLocaleString('id-ID');
                    
                    if (!isSequential) {
                        errorDiv.classList.remove('hidden');
                        submitBtn.disabled = true;
                    } else {
                        errorDiv.classList.add('hidden');
                        submitBtn.disabled = initialDisabled;
                    }
                } else {
                    summaryDiv.classList.add('hidden');
                    errorDiv.classList.add('hidden');
                    submitBtn.disabled = initialDisabled;
                }
            }

            checkboxes.forEach(cb => {
                cb.addEventListener('change', updateSummary);
            });
        });
    </script>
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
<?php /**PATH C:\laragon\www\hantumalam\resources\views/owner/lapangan/offline-booking.blade.php ENDPATH**/ ?>