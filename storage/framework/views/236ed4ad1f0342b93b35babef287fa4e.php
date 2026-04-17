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
            <?php echo e(__('Booking Saya')); ?>

        </h2>
     <?php $__env->endSlot(); ?>

    <div class="py-10 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
            
            
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
                <div>
                    <h2 class="text-4xl font-black text-slate-900 tracking-tight mb-2">Booking Saya</h2>
                    <p class="text-slate-500 font-medium">Pantau jadwal main dan status pembayaran Anda di sini.</p>
                </div>
                <div class="flex gap-4">
                    <div class="bg-white px-6 py-4 rounded-3xl shadow-sm border border-slate-100 flex items-center gap-4">
                        <div class="w-12 h-12 bg-indigo-50 rounded-2xl flex items-center justify-center text-indigo-600">
                            <i class="fas fa-calendar-check text-xl"></i>
                        </div>
                        <div>
                            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Total Pesanan</p>
                            <p class="text-2xl font-black text-slate-900"><?php echo e($bookings->total()); ?></p>
                        </div>
                    </div>
                </div>
            </div>

            
            <?php if(session('success')): ?>
                <div class="bg-indigo-50 border border-indigo-100 text-indigo-800 rounded-3xl p-5 flex items-center gap-4 shadow-sm animate-bounce-subtle">
                    <div class="w-10 h-10 bg-indigo-500 rounded-2xl flex items-center justify-center text-white flex-shrink-0 shadow-lg shadow-indigo-100">
                        <i class="fas fa-check"></i>
                    </div>
                    <p class="text-sm font-bold"><?php echo e(session('success')); ?></p>
                </div>
            <?php endif; ?>

            
            <?php if(session('customerWhatsappLink')): ?>
                <div class="bg-sky-50 border border-sky-100 text-sky-800 rounded-3xl p-5 flex items-center justify-between gap-4 shadow-sm">
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 bg-sky-500 rounded-2xl flex items-center justify-center text-white flex-shrink-0 shadow-lg shadow-sky-100">
                            <i class="fab fa-whatsapp text-xl"></i>
                        </div>
                        <p class="text-sm font-bold">Dapatkan rincian pesanan via WhatsApp!</p>
                    </div>
                    <a href="<?php echo e(session('customerWhatsappLink')); ?>" target="_blank" class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-2xl font-black text-[10px] uppercase tracking-widest transition-all shadow-lg shadow-indigo-100">
                        Kirim Sekarang
                    </a>
                </div>
            <?php endif; ?>

            
            <?php if(!empty($pendingCheckouts)): ?>
                <div class="space-y-4">
                    <div class="flex items-center gap-3">
                        <div class="w-2 h-6 bg-amber-500 rounded-full"></div>
                        <h3 class="text-lg font-black text-slate-800 uppercase tracking-widest leading-none">Menunggu Pembayaran</h3>
                    </div>
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <?php $__currentLoopData = $pendingCheckouts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pending): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="group relative bg-white rounded-[2.5rem] p-4 pr-6 border border-amber-100 shadow-xl shadow-amber-900/5 transition-all hover:scale-[1.01]"
                                 x-data="pendingCountdown('<?php echo e($pending['expires_at']); ?>')" x-init="startTimer()">
                                <div class="flex flex-col sm:flex-row gap-6">
                                    
                                    <div class="w-full sm:w-32 h-32 bg-slate-100 rounded-[1.8rem] overflow-hidden flex-shrink-0 border border-slate-50 shadow-inner">
                                        <?php $lap = \App\Models\Lapangan::find($pending['lapangan_id']); ?>
                                        <img src="<?php echo e($lap ? $lap->image_url : '#'); ?>" class="w-full h-full object-cover">
                                    </div>

                                    <div class="flex-1 flex flex-col justify-between py-1">
                                        <div>
                                            <div class="flex items-center justify-between mb-2">
                                                <span class="text-[9px] font-black text-amber-600 bg-amber-50 px-2.5 py-1 rounded-full uppercase tracking-tighter">Draft Pesanan</span>
                                                <div class="flex items-center gap-1.5">
                                                    <span class="w-2 h-2 bg-amber-500 rounded-full animate-ping"></span>
                                                    <span class="text-xs font-black text-amber-700 tabular-nums" x-text="timeLeft"></span>
                                                </div>
                                            </div>
                                            <h4 class="text-xl font-black text-slate-900 leading-tight mb-3"><?php echo e($pending['lapangan_name']); ?></h4>
                                            
                                            <div class="flex flex-wrap gap-x-4 gap-y-2">
                                                <div class="flex items-center gap-1.5 text-slate-400">
                                                    <i class="fas fa-calendar-day text-[10px]"></i>
                                                    <span class="text-[11px] font-black uppercase tracking-tighter"><?php echo e(\Carbon\Carbon::parse($pending['tanggal'])->translatedFormat('d M Y')); ?></span>
                                                </div>
                                                <div class="flex items-center gap-1.5 text-slate-400">
                                                    <i class="fas fa-clock text-[10px]"></i>
                                                    <span class="text-[11px] font-black uppercase tracking-tighter"><?php echo e(\Carbon\Carbon::parse($pending['jam_mulai'])->format('H:i')); ?>-<?php echo e(\Carbon\Carbon::parse($pending['jam_selesai'])->format('H:i')); ?></span>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="mt-5 flex items-center justify-between">
                                            <p class="text-lg font-black text-slate-900">Rp<?php echo e(number_format($pending['total_harga'], 0, ',', '.')); ?></p>
                                            <div class="flex gap-2">
                                                <button onclick="cancelDraft('<?php echo e($pending['order_id']); ?>')" class="w-10 h-10 flex items-center justify-center text-rose-400 hover:bg-rose-50 rounded-2xl transition-colors">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                                <a href="#" onclick="event.preventDefault(); resumeCheckout('<?php echo e($pending['order_id']); ?>')" 
                                                   class="px-5 py-2.5 bg-amber-500 hover:bg-amber-600 text-white rounded-2xl font-black text-[10px] uppercase tracking-widest transition-all shadow-lg shadow-amber-100">
                                                    Bayar SEKARANG
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
            <?php endif; ?>

            
            <div class="space-y-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-2 h-6 bg-indigo-500 rounded-full"></div>
                        <h3 class="text-lg font-black text-slate-800 uppercase tracking-widest leading-none">Riwayat Booking</h3>
                    </div>
                    <span class="text-xs font-black text-slate-400 uppercase tracking-widest">Terbaru</span>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <?php $__empty_1 = true; $__currentLoopData = $bookings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $booking): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="group bg-white rounded-[2.5rem] p-4 border border-slate-100 shadow-xl shadow-slate-200/50 transition-all hover:border-indigo-200 hover:scale-[1.01] relative overflow-hidden">
                            
                            <div class="absolute -right-10 -bottom-10 text-slate-50 opacity-10 pointer-events-none group-hover:text-indigo-50 transition-colors">
                                <i class="fas fa-receipt text-[10rem]"></i>
                            </div>

                            <div class="flex flex-col sm:flex-row gap-6 relative z-10">
                                
                                <div class="w-full sm:w-32 h-32 bg-slate-50 rounded-[1.8rem] overflow-hidden flex-shrink-0 border border-slate-100">
                                    <img src="<?php echo e($booking->lapangan->image_url); ?>" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                                </div>

                                <div class="flex-1 flex flex-col justify-between py-1">
                                    <div>
                                        <div class="flex items-center justify-between mb-2">
                                            <?php
                                                $statusConfigs = [
                                                    'pending_payment' => ['bg' => 'bg-amber-50', 'text' => 'text-amber-600', 'label' => 'Menunggu Pembayaran'],
                                                    'dp_paid' => ['bg' => 'bg-blue-50', 'text' => 'text-blue-600', 'label' => 'DP Dilunasi'],
                                                    'completed' => ['bg' => 'bg-indigo-50', 'text' => 'text-indigo-600', 'label' => 'Lunas & Selesai'],
                                                    'paid' => ['bg' => 'bg-indigo-50', 'text' => 'text-indigo-600', 'label' => 'Lunas'],
                                                    'cancelled' => ['bg' => 'bg-slate-50', 'text' => 'text-slate-400', 'label' => 'Dibatalkan'],
                                                    'payment_rejected' => ['bg' => 'bg-red-50', 'text' => 'text-red-600', 'label' => 'Pembayaran Ditolak'],
                                                    'cancelled_by_owner' => ['bg' => 'bg-rose-50', 'text' => 'text-rose-600', 'label' => 'Dibatalkan Owner'],
                                                ];
                                                $cfg = $statusConfigs[$booking->status] ?? ['bg' => 'bg-slate-50', 'text' => 'text-slate-500', 'label' => $booking->status];
                                            ?>
                                            <span class="px-3 py-1 <?php echo e($cfg['bg']); ?> <?php echo e($cfg['text']); ?> rounded-full text-[9px] font-black uppercase tracking-tighter shadow-sm border border-black/5">
                                                <?php echo e($cfg['label']); ?>

                                            </span>
                                            <span class="text-[9px] font-black text-slate-300 uppercase tracking-widest">ID: #<?php echo e($booking->id); ?></span>
                                        </div>
                                        <h4 class="text-xl font-black text-slate-900 mb-3 group-hover:text-indigo-600 transition-colors"><?php echo e($booking->lapangan->name); ?></h4>
                                        
                                        <div class="flex flex-wrap gap-x-4 gap-y-2">
                                            <div class="flex items-center gap-1.5 text-slate-500">
                                                <i class="fas fa-calendar-day text-[10px] text-indigo-400"></i>
                                                <span class="text-[11px] font-black uppercase tracking-tighter"><?php echo e(\Carbon\Carbon::parse($booking->tanggal_booking)->translatedFormat('d M Y')); ?></span>
                                            </div>
                                            <div class="flex items-center gap-1.5 text-slate-500">
                                                <i class="fas fa-clock text-[10px] text-indigo-400"></i>
                                                <span class="text-[11px] font-black uppercase tracking-tighter"><?php echo e(\Carbon\Carbon::parse($booking->jam_mulai)->format('H:i')); ?>-<?php echo e(\Carbon\Carbon::parse($booking->jam_selesai)->format('H:i')); ?></span>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mt-5 flex items-center justify-between">
                                        <div>
                                            <p class="text-[9px] font-black text-slate-300 uppercase tracking-widest leading-none mb-1">Total Biaya</p>
                                            <p class="text-lg font-black text-slate-900 tracking-tight">Rp<?php echo e(number_format($booking->total_harga, 0, ',', '.')); ?></p>
                                        </div>
                                        <div class="flex gap-2">
                                            

                                            <a href="<?php echo e(route('booking.show', $booking)); ?>" class="px-4 py-2 bg-slate-50 hover:bg-indigo-50 text-slate-600 hover:text-indigo-600 rounded-2xl font-black text-[9px] uppercase tracking-widest transition-all border border-slate-100 hover:border-indigo-100">
                                                Detail
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <div class="lg:col-span-2 bg-white rounded-[3rem] p-16 text-center border-2 border-dashed border-slate-100">
                            <div class="w-24 h-24 bg-slate-50 rounded-[2.5rem] flex items-center justify-center text-slate-200 mx-auto mb-6">
                                <i class="fas fa-calendar-times text-5xl"></i>
                            </div>
                            <h4 class="text-2xl font-black text-slate-900 mb-2">Belum ada booking</h4>
                            <p class="text-slate-400 font-medium mb-8">Yuk, cari lapangan favoritmu dan mulai main sekarang!</p>
                            <a href="<?php echo e(route('lapangan.index')); ?>" class="inline-flex items-center gap-3 px-8 py-4 bg-indigo-600 hover:bg-indigo-700 text-white rounded-2xl font-black text-xs uppercase tracking-[0.2em] transition-all shadow-xl shadow-indigo-100">
                                Cari Lapangan <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            
            <div class="pt-6">
                <?php echo e($bookings->links()); ?>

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

<script>
    // Alpine.js countdown timer component
    function pendingCountdown(expiresAt) {
        return {
            expiresAt: new Date(expiresAt),
            timeLeft: '',
            interval: null,

            startTimer() {
                this.updateTimer();
                this.interval = setInterval(() => this.updateTimer(), 1000);
            },

            updateTimer() {
                const now = new Date();
                const diff = this.expiresAt - now;

                if (diff <= 0) {
                    this.timeLeft = '00:00';
                    clearInterval(this.interval);
                    // Auto-hide card saat expired
                    this.$el.style.transition = 'all 0.5s';
                    this.$el.style.opacity = '0';
                    this.$el.style.transform = 'translateY(-10px)';
                    setTimeout(() => this.$el.remove(), 600);
                    return;
                }

                const minutes = Math.floor(diff / 60000);
                const seconds = Math.floor((diff % 60000) / 1000);
                this.timeLeft = `${String(minutes).padStart(2, '0')}:${String(seconds).padStart(2, '0')}`;
            }
        }
    }

    // Resume checkout: set session data via AJAX lalu redirect ke halaman checkout
    function resumeCheckout(orderId) {
        fetch('<?php echo e(route("booking.resumeCheckout")); ?>', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>'
            },
            body: JSON.stringify({ order_id: orderId })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                if(data.redirect_url) {
                    window.location.href = data.redirect_url;
                } else {
                    window.location.href = '<?php echo e(route("booking.checkout")); ?>';
                }
            } else {
                alert(data.message || 'Booking sudah expired. Silakan buat booking baru.');
                window.location.reload();
            }
        })
        .catch(() => {
            alert('Terjadi kesalahan. Silakan coba lagi.');
        });
    }

    // Membatalkan pending checkout secara manual
    function cancelDraft(orderId) {
        if (!confirm('Apakah Anda yakin ingin membatalkan pesanan sementara ini?')) {
            return;
        }

        fetch('<?php echo e(route("booking.cancelDraft")); ?>', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>'
            },
            body: JSON.stringify({ order_id: orderId })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Reload halaman untuk memperbarui daftar
                window.location.reload();
            } else {
                alert(data.message || 'Gagal membatalkan. Mungkin pesanan sudah kadaluarsa.');
                window.location.reload();
            }
        })
        .catch(() => {
            alert('Terjadi kesalahan jaringan. Silakan coba lagi.');
        });
    }
</script>
<?php /**PATH C:\laragon\www\hantumalam\resources\views/pelanggan/booking/my-bookings.blade.php ENDPATH**/ ?>