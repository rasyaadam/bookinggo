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
        <h2 class="font-bold text-2xl text-gray-900 leading-tight tracking-tight">
            <?php echo e(__('Detail Reservasi')); ?>

        </h2>
     <?php $__env->endSlot(); ?>

    <div class="py-10 px-4 sm:px-6 lg:px-8 bg-gray-50/50">
        <div class="max-w-4xl mx-auto">
            
            
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100">
                <div class="p-6 md:p-10 space-y-8">

                    
                    <?php if(session('success')): ?>
                        <div class="p-4 bg-white border border-emerald-100 text-emerald-700 rounded-2xl shadow-sm flex items-center animate-fade-in">
                            <div class="bg-emerald-100 p-2 rounded-xl mr-4"><svg class="h-5 w-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" /></svg></div>
                            <span class="font-bold"><?php echo e(session('success')); ?></span>
                        </div>
                    <?php endif; ?>
                    <?php if(session('error')): ?>
                        <div class="p-4 bg-white border border-rose-100 text-rose-700 rounded-2xl shadow-sm flex items-center animate-fade-in">
                            <div class="bg-rose-100 p-2 rounded-xl mr-4"><svg class="h-5 w-5 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12" /></svg></div>
                            <span class="font-bold"><?php echo e(session('error')); ?></span>
                        </div>
                    <?php endif; ?>

                    
                    <div class="flex justify-between items-center pb-6 border-b border-gray-100">
                        <div>
                            <h3 class="text-xl font-black text-gray-900 tracking-tight">Booking #<?php echo e($booking->id); ?></h3>
                            <p class="text-xs font-medium text-gray-400 mt-1">
                                Dibuat pada <?php echo e($booking->created_at->isoFormat('dddd, D MMMM Y, HH:mm')); ?>

                            </p>
                        </div>
                        <?php
                            $statusClass = '';
                            $currentStatus = $booking->status;
                            switch ($currentStatus) {
                                case 'selesai':
                                case 'paid':
                                case 'dibayar':
                                case 'dikonfirmasi':
                                case 'confirmed': $statusClass = 'bg-green-100 text-green-700 border-green-200'; break;
                                case 'pending_payment':
                                case 'pending': $statusClass = 'bg-yellow-100 text-yellow-700 border-yellow-200'; break;
                                case 'ditolak':
                                case 'cancelled_by_owner':
                                case 'cancelled': $statusClass = 'bg-rose-100 text-rose-700 border-rose-200'; break;
                                default: $statusClass = 'bg-gray-100 text-gray-700 border-gray-200';
                            }
                        ?>
                        <span class="px-4 py-2 text-sm font-bold rounded-full uppercase tracking-wider border <?php echo e($statusClass); ?>">
                            <?php echo e(['completed' => 'Selesai', 'paid' => 'Lunas', 'pending' => 'Menunggu', 'dp_paid' => 'DP Dibayar', 'ditolak' => 'Ditolak', 'cancelled' => 'Dibatalkan', 'dikonfirmasi' => 'Dikonfirmasi', 'pending_payment' => 'Menunggu Pembayaran', 'cancelled_by_owner' => 'Dibatalkan Oleh Owner'][$currentStatus] ?? str_replace('_', ' ', $currentStatus)); ?>

                        </span>
                    </div>

                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-x-10 gap-y-8">
                        <div class="space-y-1.5">
                            <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Lapangan</p>
                            <p class="text-base font-extrabold text-gray-900"><?php echo e($booking->lapangan->name); ?> (<?php echo e($booking->lapangan->type); ?>)</p>
                            <p class="text-xs font-medium text-gray-500"><?php echo e($booking->lapangan->alamat); ?></p>
                        </div>
                        <div class="space-y-1.5">
                            <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Pelanggan</p>
                            <p class="text-base font-extrabold text-gray-900"><?php echo e($booking->customer_name); ?></p>
                            <p class="text-xs font-medium text-gray-500"><?php echo e($booking->customer_phone); ?></p>
                        </div>
                        <div class="space-y-1.5">
                            <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Tanggal</p>
                            <p class="text-base font-extrabold text-gray-900"><?php echo e(\Carbon\Carbon::parse($booking->tanggal_booking)->isoFormat('dddd, D MMMM YYYY')); ?></p>
                        </div>
                        <div class="space-y-1.5">
                            <p class="text-xs font-bold text-gray-400 uppercase tracking-wider">Waktu</p>
                            <p class="text-base font-extrabold text-gray-900"><?php echo e(\Carbon\Carbon::parse($booking->jam_mulai)->format('H:i')); ?> - <?php echo e(\Carbon\Carbon::parse($booking->jam_selesai)->format('H:i')); ?></p>
                        </div>
                    </div>

                    
                    <div class="bg-gray-50/70 rounded-2xl p-6 border border-gray-100">
                        <h4 class="text-sm font-bold text-gray-500 uppercase tracking-wider mb-5">Rincian Pembayaran</h4>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                            <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100">
                                <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider mb-1">Total Biaya</p>
                                <p class="text-2xl font-black text-gray-900">Rp<?php echo e(number_format($booking->total_harga, 0, ',', '.')); ?></p>
                            </div>
                            <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100">
                                <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider mb-1">Sudah Dibayar</p>
                                <p class="text-2xl font-black text-emerald-600">Rp<?php echo e(number_format($booking->dp_paid_amount ?? 0, 0, ',', '.')); ?></p>
                            </div>
                            <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100">
                                <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider mb-1">Sisa</p>
                                <p class="text-2xl font-black <?php echo e($remainingAmount > 0 ? 'text-rose-600' : 'text-emerald-600'); ?>">
                                    <?php if($remainingAmount > 0): ?>
                                        Rp<?php echo e(number_format($remainingAmount, 0, ',', '.')); ?>

                                    <?php else: ?>
                                        LUNAS
                                    <?php endif; ?>
                                </p>
                            </div>
                        </div>
                    </div>

                    
                    <?php if($booking->refund_status): ?>
                    <div class="bg-orange-50/50 rounded-2xl p-6 border border-orange-100">
                        <div class="flex items-center justify-between">
                            <div>
                                <h5 class="text-sm font-bold text-orange-800 uppercase tracking-wider mb-2">Informasi Refund</h5>
                                <div class="grid grid-cols-1 gap-1 text-xs text-orange-700 font-medium">
                                    <p><strong>Status:</strong> <span class="px-2 py-0.5 rounded-full bg-orange-100 text-orange-800 font-bold border border-orange-200"><?php echo e(ucfirst($booking->refund_status)); ?></span></p>
                                    <p><strong>Jumlah:</strong> <span class="font-bold">Rp<?php echo e(number_format($booking->refund_amount, 0, ',', '.')); ?></span></p>
                                    <p><strong>Alasan:</strong> <span class="font-bold"><?php echo e($booking->refund_reason); ?></span></p>
                                </div>
                            </div>
                            <?php if($booking->refund_status === 'pending'): ?>
                                <form action="<?php echo e(route('owner.bookings.complete-refund', $booking->id)); ?>" method="POST" onsubmit="return confirm('Konfirmasi dana sudah dikembalikan?')">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit" class="px-5 py-2.5 bg-orange-500 text-white text-xs font-bold rounded-xl shadow-lg shadow-orange-100 hover:bg-orange-600 transition transform hover:-translate-y-0.5 active:translate-y-0">
                                        SELESAIKAN REFUND
                                    </button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endif; ?>

                    
                    <div class="space-y-6">
                        <?php if(in_array($booking->status, ['pending_payment', 'payment_submitted', 'dp_paid', 'paid'])): ?>
                            <div class="bg-rose-50/40 p-6 rounded-2xl border border-rose-100">
                                <h5 class="text-base font-bold text-rose-800 mb-3">Batalkan & Ajukan Refund</h5>
                                <p class="text-xs text-rose-600 font-medium mb-4">Membatalkan booking akan memicu proses refund jika pembayaran sudah dilakukan.</p>
                                <form action="<?php echo e(route('owner.bookings.cancel-refund', $booking->id)); ?>" method="POST" onsubmit="return confirm('Yakin ingin membatalkan booking ini?')">
                                    <?php echo csrf_field(); ?>
                                    <div class="mb-4">
                                        <label for="refund_reason" class="block text-[10px] font-black text-rose-500 uppercase tracking-wider mb-1.5 ml-1">Alasan Pembatalan</label>
                                        <textarea name="refund_reason" id="refund_reason" rows="2" required class="w-full text-sm font-bold border-rose-200 rounded-xl focus:ring-4 focus:ring-rose-500/10 focus:border-rose-500 placeholder-rose-300" placeholder="Contoh: Perbaikan lapangan..."></textarea>
                                    </div>
                                    <button type="submit" class="w-full px-6 py-3 bg-rose-600 text-white font-bold rounded-xl shadow-lg shadow-rose-200 hover:bg-rose-700 transition transform hover:-translate-y-1 active:translate-y-0 text-sm">
                                        Batalkan & Refund
                                    </button>
                                </form>
                            </div>
                        <?php endif; ?>

                        <div class="flex items-center justify-end gap-4">
                            <?php if(in_array($booking->status, ['pending_payment', 'payment_submitted'])): ?>
                                <form action="<?php echo e(route('owner.bookings.reject', $booking->id)); ?>" method="POST" onsubmit="return confirm('Tolak booking ini?')">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit" class="px-5 py-2.5 bg-gray-100 text-gray-700 text-xs font-bold rounded-xl hover:bg-gray-200 transition">
                                        Tolak Booking
                                    </button>
                                </form>
                                <form action="<?php echo e(route('owner.bookings.confirm', $booking->id)); ?>" method="POST" onsubmit="return confirm('Konfirmasi booking ini?')">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit" class="px-6 py-3 bg-indigo-600 text-white font-bold rounded-xl shadow-md shadow-indigo-100 hover:bg-indigo-700 transition transform hover:-translate-y-0.5">
                                        Konfirmasi Booking
                                    </button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            
            
            <div class="mt-8 text-center">
                <a href="<?php echo e(route('owner.bookings.index')); ?>" class="inline-flex items-center justify-center px-6 py-3 bg-gray-100 hover:bg-gray-200 text-gray-600 text-sm font-bold rounded-xl transition-all duration-200">
                    <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
                    Kembali ke Daftar Booking
                </a>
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
<?php /**PATH C:\laragon\www\hantumalam\resources\views/owner/bookings/show.blade.php ENDPATH**/ ?>