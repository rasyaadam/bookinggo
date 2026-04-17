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
            <?php echo e(__('Konfirmasi Pemesanan Lapangan')); ?>

        </h2>
     <?php $__env->endSlot(); ?>

    <div class="py-10 bg-slate-50 min-h-screen">
        <div class="max-w-xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="text-center mb-8">
                <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Detail Pemesanan</h1>
                <p class="text-slate-500 mt-2">Tinjau kembali pesanan Anda sebelum melakukan pembayaran.</p>
            </div>

            <div class="bg-white rounded-3xl shadow-xl shadow-slate-200/60 overflow-hidden border border-slate-100">
                <div class="p-8">
                    
                    <div class="mb-8 p-4 bg-rose-50 border border-rose-100 rounded-2xl flex items-center justify-between"
                         x-data="confirmationCountdown('<?php echo e($expires_at); ?>')" x-init="startTimer()">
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

                    
                    <div class="space-y-6 mb-8">
                        <div class="flex items-start gap-4">
                            <div class="w-16 h-16 rounded-2xl overflow-hidden flex-shrink-0 shadow-sm border border-slate-100">
                                <img src="<?php echo e($lapangan->image_url); ?>" alt="<?php echo e($lapangan->name); ?>" class="w-full h-full object-cover">
                            </div>
                            <div>
                                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-widest">Nama Lapangan</p>
                                <p class="text-xl font-extrabold text-slate-900 leading-tight"><?php echo e($lapangan->name); ?></p>
                                <span class="inline-block px-2 py-0.5 bg-indigo-100 text-indigo-700 text-[10px] font-black rounded-md uppercase mt-1">
                                    <?php echo e($lapangan->type); ?>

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
                                    <p class="text-sm font-bold text-slate-800"><?php echo e($displayDate); ?></p>
                                </div>
                            </div>
                            <div class="flex items-start gap-3">
                                <div class="w-10 h-10 bg-slate-50 rounded-xl flex items-center justify-center text-slate-500 flex-shrink-0">
                                    <i class="fas fa-clock"></i>
                                </div>
                                <div>
                                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Waktu</p>
                                    <p class="text-sm font-bold text-slate-800"><?php echo e($jamMulai); ?> - <?php echo e($jamSelesai); ?></p>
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
                                    <p class="text-2xl font-black text-slate-900">Rp <?php echo e(number_format($totalHarga, 0, ',', '.')); ?></p>
                                </div>
                            </div>
                            <div class="bg-indigo-600 text-white px-3 py-1 rounded-full text-[10px] font-black tracking-tighter uppercase">
                                <?php echo e($totalJam); ?> Jam
                            </div>
                        </div>
                    </div>

                    <form action="<?php echo e(route('booking.store')); ?>" method="POST" x-data="{ paymentType: 'dp' }">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="draft_id" value="<?php echo e($draft_id); ?>">

                        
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
                                        <span class="text-indigo-600 font-black text-xs">Rp <?php echo e(number_format($totalHarga * 0.5, 0, ',', '.')); ?></span>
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
                                        <span class="text-indigo-600 font-black text-xs">Rp <?php echo e(number_format($totalHarga, 0, ',', '.')); ?></span>
                                    </div>
                                    <p class="text-[11px] text-slate-500 mt-2 ml-8">Lakukan pembayaran penuh secara instan dan aman via Midtrans Payment Gateway.</p>
                                </label>
                            </div>
                            <?php $__errorArgs = ['payment_type'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <p class="mt-2 text-xs text-red-600 font-bold italic"><?php echo e($message); ?></p>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>

                        
                        <input type="hidden" name="lapangan_id" value="<?php echo e($lapangan->id); ?>">
                        <input type="hidden" name="tanggal" value="<?php echo e($selectedDate); ?>">
                        <?php $__currentLoopData = $jadwal_ids; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $id): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <input type="hidden" name="jadwal_id[]" value="<?php echo e($id); ?>">
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                        <div class="flex flex-col gap-3 mt-10">
                            <button type="submit"
                                    class="w-full flex items-center justify-center gap-3 bg-red-600 hover:bg-red-700 text-white py-4 rounded-2xl text-base font-black uppercase tracking-widest shadow-lg shadow-red-200 transition-all active:scale-[0.98]">
                                <i class="fas fa-check-circle"></i>
                                Konfirmasi & Bayar Sekarang
                            </button>
                            
                             <a href="<?php echo e(route('lapangan.show', ['lapangan' => $lapangan->id, 'tanggal' => $selectedDate])); ?>&<?php echo e(http_build_query(['slots' => $jadwal_ids])); ?>"
                                class="w-full text-center py-4 bg-slate-100 text-slate-500 rounded-2xl text-xs font-bold uppercase tracking-widest hover:bg-slate-200 transition-all">
                                 <i class="fas fa-arrow-left mr-2"></i> Kembali ke Jadwal
                             </a>
                        </div>
                    </form>
                </div>
            </div>
            
            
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

    <?php $__env->startPush('scripts'); ?>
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
<?php /**PATH C:\laragon\www\hantumalam\resources\views/pelanggan/booking/create.blade.php ENDPATH**/ ?>