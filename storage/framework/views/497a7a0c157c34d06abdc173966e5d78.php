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
        <h2 class="font-bold text-2xl text-gray-900 leading-tight tracking-tight">
            <?php echo e(__('Detail Pesanan Anda')); ?>

        </h2>
     <?php $__env->endSlot(); ?>

    <div class="py-10 bg-slate-50 min-h-screen">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            
            <div class="flex items-center justify-between mb-2">
                <a href="<?php echo e(route('booking.myBooking')); ?>" class="inline-flex items-center text-xs font-black text-slate-400 uppercase tracking-widest hover:text-indigo-600 transition-colors">
                    <i class="fas fa-arrow-left mr-2"></i> Kembali ke Daftar Booking
                </a>
                <div class="px-3 py-1 bg-white border border-slate-200 rounded-full text-[10px] font-black text-slate-500 shadow-sm">
                    BOOKING ID: #<?php echo e($booking->id); ?>

                </div>
            </div>

            
            <?php if(session('success')): ?>
                <div class="bg-emerald-50 border border-emerald-100 text-emerald-800 rounded-2xl p-4 flex items-center gap-4 shadow-sm animate-bounce-subtle">
                    <div class="w-10 h-10 bg-emerald-500 rounded-xl flex items-center justify-center text-white flex-shrink-0">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div>
                        <p class="text-[10px] font-black uppercase tracking-widest opacity-70">Berhasil</p>
                        <p class="text-sm font-bold"><?php echo e(session('success')); ?></p>
                    </div>
                </div>
            <?php endif; ?>

            
            <div class="bg-white rounded-[2rem] shadow-xl shadow-slate-200/50 overflow-hidden border border-slate-100">
                <div class="p-8">
                    <div class="flex flex-col md:flex-row gap-8 items-start">
                        
                        <div class="w-full md:w-32 h-32 rounded-3xl overflow-hidden shadow-lg border-4 border-slate-50 flex-shrink-0">
                            <img src="<?php echo e($booking->lapangan->image_url); ?>" alt="<?php echo e($booking->lapangan->name); ?>" class="w-full h-full object-cover">
                        </div>
                        
                        
                        <div class="flex-1">
                            <div class="flex flex-wrap items-center gap-3 mb-2">
                                <span class="px-3 py-1 bg-indigo-50 text-indigo-700 text-[10px] font-black rounded-full uppercase tracking-tighter">
                                    <?php echo e($booking->lapangan->type); ?>

                                </span>
                                <?php
                                    $statusClasses = [
                                        'pending' => 'bg-amber-50 text-amber-600 border-amber-100',
                                        'paid' => 'bg-emerald-50 text-emerald-600 border-emerald-100',
                                        'dp_paid' => 'bg-blue-50 text-blue-600 border-blue-100',
                                        'cancelled' => 'bg-rose-50 text-rose-600 border-rose-100',
                                        'completed' => 'bg-indigo-50 text-indigo-600 border-indigo-100',
                                    ];
                                    $statusLabels = [
                                        'completed' => 'Selesai', 'paid' => 'Lunas', 'pending' => 'Menunggu', 'dp_paid' => 'DP Lunas', 
                                        'ditolak' => 'Ditolak', 'cancelled' => 'Batal', 'dikonfirmasi' => 'Dikonfirmasi', 
                                        'pending_payment' => 'Bayar Sekarang', 'cancelled_by_owner' => 'Batal (Owner)'
                                    ];
                                ?>
                                <span class="px-3 py-1 border rounded-full text-[10px] font-black uppercase tracking-tighter <?php echo e($statusClasses[$booking->status] ?? 'bg-slate-50 text-slate-500 border-slate-100'); ?>">
                                    <?php echo e($statusLabels[$booking->status] ?? str_replace('_', ' ', $booking->status)); ?>

                                </span>
                            </div>
                            <h1 class="text-4xl font-black text-slate-900 leading-none mb-4"><?php echo e($booking->lapangan->name); ?></h1>
                            
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 bg-slate-50 rounded-xl flex items-center justify-center text-slate-400">
                                        <i class="fas fa-calendar-day"></i>
                                    </div>
                                    <div>
                                        <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest">Tanggal Main</p>
                                        <p class="text-sm font-bold text-slate-700"><?php echo e(\Carbon\Carbon::parse($booking->tanggal_booking)->translatedFormat('l, d F Y')); ?></p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 bg-slate-50 rounded-xl flex items-center justify-center text-slate-400">
                                        <i class="fas fa-clock"></i>
                                    </div>
                                    <div>
                                        <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest">Durasi & Waktu</p>
                                        <p class="text-sm font-bold text-slate-700"><?php echo e(\Carbon\Carbon::parse($booking->jam_mulai)->format('H:i')); ?> - <?php echo e(\Carbon\Carbon::parse($booking->jam_selesai)->format('H:i')); ?></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                
                <div class="bg-slate-50/50 border-t border-slate-100 px-8 py-6 relative overflow-hidden">
                    
                    <div class="absolute -right-10 -bottom-10 opacity-5 pointer-events-none">
                        <i class="fas fa-receipt text-9xl transform rotate-12"></i>
                    </div>

                    <?php
                        $totalTerbayar = $booking->dp_paid_amount ?? 0;
                        if (in_array($booking->status, ['paid', 'completed'])) {
                            $totalTerbayar = max($totalTerbayar, $booking->total_harga);
                        }
                        $remainingAmount = max(0, $booking->total_harga - $totalTerbayar);
                    ?>

                    <div class="flex flex-col md:flex-row justify-between items-center gap-6 relative z-10">
                        <div class="flex items-center gap-6">
                            <div>
                                <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-1">Total Biaya</p>
                                <p class="text-2xl font-black text-slate-900">Rp<?php echo e(number_format($booking->total_harga, 0, ',', '.')); ?></p>
                            </div>
                            <div class="w-px h-10 bg-slate-200 hidden md:block"></div>
                            <div>
                                <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-1">Sudah Dibayar</p>
                                <p class="text-2xl font-black text-emerald-600">Rp<?php echo e(number_format($totalTerbayar, 0, ',', '.')); ?></p>
                            </div>
                        </div>

                        <?php if($remainingAmount > 0): ?>
                        <div class="text-right flex flex-col items-center md:items-end">
                            <p class="text-[10px] font-black text-rose-400 uppercase tracking-[0.2em] mb-1">Sisa Kekurangan</p>
                            <p class="text-3xl font-black text-rose-600">Rp<?php echo e(number_format($remainingAmount, 0, ',', '.')); ?></p>
                        </div>
                        <?php else: ?>
                        <div class="bg-emerald-50 px-4 py-2 rounded-2xl border border-emerald-100 flex items-center gap-2">
                            <i class="fas fa-check-double text-emerald-500"></i>
                            <span class="text-xs font-black text-emerald-700 uppercase tracking-widest">Lunas Terbayar</span>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                
                <div class="md:col-span-2 space-y-4">
                    <?php if($booking->status == 'dp_paid' && $remainingAmount > 0): ?>
                        <div class="bg-indigo-600 rounded-[2rem] p-6 text-white shadow-xl shadow-indigo-100 flex flex-col sm:flex-row items-center justify-between gap-6">
                            <div class="flex items-center gap-4 text-center sm:text-left">
                                <div class="w-12 h-12 bg-white/20 backdrop-blur-md rounded-2xl flex items-center justify-center border border-white/30">
                                    <i class="fas fa-hand-holding-usd text-2xl"></i>
                                </div>
                                <div>
                                    <h4 class="font-black leading-tight">Lunasi Sekarang</h4>
                                    <p class="text-[10px] opacity-80 uppercase tracking-widest">Pilih Metode yang diinginkan</p>
                                </div>
                            </div>
                            <div class="flex flex-col gap-2 w-full sm:w-auto">
                                <a href="<?php echo e(route('pembayaran.create', $booking->id)); ?>" class="px-6 py-3 bg-white text-indigo-600 rounded-2xl text-xs font-black uppercase tracking-widest hover:bg-slate-50 transition-colors shadow-lg text-center">
                                    Bayar Online
                                </a>
                                <form action="<?php echo e(route('booking.pay_offline', $booking->id)); ?>" method="POST" onsubmit="return confirm('Yakin ingin melakukan pelunasan di lokasi?');">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit" class="px-6 py-3 bg-indigo-700 text-white rounded-2xl text-xs font-black uppercase tracking-widest hover:bg-indigo-800 transition-colors border border-indigo-400/30 w-full">
                                        Bayar di Tempat
                                    </button>
                                </form>
                            </div>
                        </div>
                    <?php endif; ?>

                    
                    <div class="bg-white rounded-[2rem] shadow-lg shadow-slate-200/50 border border-slate-100 p-8 overflow-hidden">
                        <div class="flex items-center justify-between mb-8">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-slate-50 rounded-xl flex items-center justify-center text-slate-400">
                                    <i class="fas fa-list-ul text-sm"></i>
                                </div>
                                <h3 class="font-black text-slate-900 uppercase tracking-widest text-sm">Riwayat Pembayaran</h3>
                            </div>
                            <span class="text-[10px] font-black text-slate-400"><?php echo e($booking->pembayaran->count()); ?> Transaksi</span>
                        </div>

                        <?php if($booking->pembayaran->count() > 0): ?>
                        <div class="space-y-4">
                            <?php $__currentLoopData = $booking->pembayaran->sortByDesc('created_at'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="flex items-center justify-between p-4 bg-slate-50 rounded-2xl border border-slate-100 hover:border-slate-200 transition-colors">
                                <div class="flex items-center gap-4">
                                    <div class="w-10 h-10 <?php echo e($p->status_pembayaran == 'diterima' ? 'bg-emerald-100 text-emerald-600' : 'bg-amber-50 text-amber-600'); ?> rounded-full flex items-center justify-center">
                                        <i class="fas <?php echo e($p->status_pembayaran == 'diterima' ? 'fa-check' : 'fa-clock'); ?>"></i>
                                    </div>
                                    <div>
                                        <p class="text-sm font-black text-slate-800">Rp<?php echo e(number_format($p->jumlah_bayar, 0, ',', '.')); ?></p>
                                        <p class="text-[10px] text-slate-400 font-bold"><?php echo e($p->paymentMethod->name ?? 'Midtrans'); ?> • <?php echo e($p->created_at->format('d M Y, H:i')); ?></p>
                                    </div>
                                </div>
                                <div class="px-3 py-1 bg-white border border-slate-200 rounded-full text-[9px] font-black text-slate-500 uppercase tracking-widest">
                                    <?php echo e($p->status_pembayaran == 'diterima' ? 'LUNAS' : strtoupper($p->status_pembayaran)); ?>

                                </div>
                            </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                        <?php else: ?>
                        <div class="py-10 text-center text-slate-400">
                            <i class="fas fa-receipt text-4xl mb-3 opacity-20 block"></i>
                            <p class="text-xs font-bold font-black uppercase tracking-widest">Belum ada riwayat pembayaran</p>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>

                
                <div class="space-y-6">
                    
                    <div class="bg-white rounded-[2rem] shadow-lg shadow-slate-200/50 border border-slate-100 p-8">
                        <div class="flex items-center gap-3 mb-6">
                            <i class="fas fa-user-circle text-2xl text-slate-400"></i>
                            <h3 class="font-black text-slate-900 uppercase tracking-widest text-xs">Informasi Pemesan</h3>
                        </div>
                        <div class="space-y-3">
                            <div>
                                <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest">Nama Lengkap</p>
                                <p class="text-sm font-bold text-slate-700 leading-tight"><?php echo e($booking->user->name); ?></p>
                            </div>
                            <div>
                                <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest">Alamat Email</p>
                                <p class="text-sm font-bold text-slate-700 leading-tight"><?php echo e($booking->user->email); ?></p>
                            </div>
                            <?php if($booking->user->phone_number): ?>
                            <div>
                                <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest">No. Whatsapp</p>
                                <p class="text-sm font-bold text-slate-700 leading-tight"><?php echo e($booking->user->phone_number); ?></p>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    
                    <div class="space-y-3">
                        <a href="<?php echo e(route('booking.invoice', $booking)); ?>" target="_blank" class="w-full flex items-center justify-center gap-3 py-4 bg-white border-2 border-slate-100 rounded-[1.5rem] font-black text-slate-600 text-xs uppercase tracking-widest hover:border-indigo-600 hover:text-indigo-600 transition-all shadow-sm">
                            <i class="fas fa-file-invoice text-lg"></i>
                            Cetak Invoice
                        </a>
                        
                        <?php if (! (in_array(strtolower($booking->status), ['cancel', 'refund', 'cancelled_by_owner', 'cancelled', 'completed', 'no_show', 'refunded']))): ?>
                            <div x-data="{ open: false }">
                                <button @click="open = true" class="w-full py-4 bg-rose-50 text-rose-600 rounded-[1.5rem] font-black text-xs uppercase tracking-widest hover:bg-rose-100 transition-colors">
                                    <i class="fas fa-times-circle mr-2"></i>Batalkan Pesanan
                                </button>

                                
                                <div x-show="open" 
                                     class="fixed inset-0 z-50 flex items-center justify-center p-4"
                                     x-transition:enter="transition ease-out duration-300"
                                     x-transition:enter-start="opacity-0 scale-95"
                                     x-transition:enter-end="opacity-100 scale-100"
                                     x-transition:leave="transition ease-in duration-200"
                                     x-transition:leave-start="opacity-100 scale-100"
                                     x-transition:leave-end="opacity-0 scale-95"
                                     x-cloak>
                                    
                                    
                                    <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm" @click="open = false"></div>

                                    
                                    <div class="relative bg-white rounded-[2.5rem] shadow-2xl w-full max-w-md overflow-hidden border border-slate-100 shadow-rose-200/20">
                                        
                                        <div class="bg-rose-50 p-8 text-center relative overflow-hidden">
                                            <div class="absolute -right-6 -top-6 text-rose-100/50 pointer-events-none">
                                                <i class="fas fa-exclamation-triangle text-8xl transform rotate-12"></i>
                                            </div>
                                            <div class="w-20 h-20 bg-white rounded-3xl shadow-xl shadow-rose-100 mx-auto flex items-center justify-center text-rose-500 mb-4 border border-rose-100 relative z-10">
                                                <i class="fas fa-question-circle text-3xl"></i>
                                            </div>
                                            <h3 class="text-2xl font-black text-slate-900 leading-tight relative z-10">Yakin Ingin Batal?</h3>
                                            <p class="text-xs font-bold text-rose-600/70 mt-2 uppercase tracking-widest relative z-10">Tindakan ini tidak bisa dibatalkan</p>
                                        </div>

                                        <form action="<?php echo e(route('booking.cancel', $booking->id)); ?>" method="POST" class="p-8">
                                            <?php echo csrf_field(); ?>
                                            <?php echo method_field('DELETE'); ?>
                                            
                                            <div class="mb-6">
                                                <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-3">Alasan Pembatalan:</label>
                                                <textarea name="cancel_reason" required
                                                          class="w-full bg-slate-50 border-2 border-slate-100 rounded-2xl p-4 text-sm font-medium focus:ring-rose-500 focus:border-rose-500 transition-all placeholder:text-slate-300"
                                                          placeholder="Contoh: Ada keperluan mendadak..."
                                                          rows="3"></textarea>
                                            </div>

                                            <div class="flex flex-col gap-3">
                                                <button type="submit" class="w-full py-4 bg-rose-600 text-white rounded-2xl font-black text-xs uppercase tracking-widest shadow-lg shadow-rose-100 hover:bg-rose-700 transition-colors">
                                                    YA, KONFIRMASI PEMBATALAN
                                                </button>
                                                <button type="button" @click="open = false" class="w-full py-4 text-slate-400 text-[10px] font-black uppercase tracking-widest hover:text-slate-600 transition-colors text-center">
                                                    TIDAK, SAYA JADI MAIN
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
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
<?php /**PATH C:\laragon\www\hantumalam\resources\views/pelanggan/booking/show.blade.php ENDPATH**/ ?>