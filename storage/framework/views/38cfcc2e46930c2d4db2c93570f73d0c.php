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
            <?php echo e(__('Manajemen Booking Lapangan')); ?>

        </h2>
     <?php $__env->endSlot(); ?>

    <div class="py-8 px-4 sm:px-6 lg:px-8 bg-gray-50/50 min-h-screen" x-data="{ 
        showRefundModal: false, 
        refundActionUrl: '', 
        bookingId: '',
        openRefundModal(id, url) {
            this.bookingId = id;
            this.refundActionUrl = url;
            this.showRefundModal = true;
        }
    }">
        <div class="max-w-7xl mx-auto">
            
            
            <div class="mb-8 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">Daftar Reservasi</h1>
                    <p class="text-gray-500 font-medium mt-1 text-sm">Kelola semua pemesanan lapangan yang masuk dan pantau status pembayarannya secara real-time.</p>
                </div>
            </div>

            
            <?php if(session('success')): ?>
                <div class="mb-6 p-4 bg-white border border-emerald-100 text-emerald-700 rounded-2xl shadow-sm flex items-center animate-fade-in">
                    <div class="bg-emerald-100 p-2 rounded-xl mr-4">
                        <svg class="h-5 w-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" /></svg>
                    </div>
                    <span class="font-bold"><?php echo e(session('success')); ?></span>
                </div>
            <?php endif; ?>
            <?php if(session('error')): ?>
                <div class="mb-6 p-4 bg-white border border-rose-100 text-rose-700 rounded-2xl shadow-sm flex items-center animate-fade-in">
                    <div class="bg-rose-100 p-2 rounded-xl mr-4">
                        <svg class="h-5 w-5 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12" /></svg>
                    </div>
                    <span class="font-bold"><?php echo e(session('error')); ?></span>
                </div>
            <?php endif; ?>

            <?php if(session('whatsapp_customer_link')): ?>
                <div class="bg-indigo-50 border border-indigo-100 text-indigo-700 px-6 py-4 rounded-2xl relative mb-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4" role="alert">
                    <div class="flex items-center">
                        <div class="bg-indigo-100 p-2 rounded-xl mr-4">
                            <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path></svg>
                        </div>
                        <p class="font-medium text-sm">Pembayaran dikonfirmasi! Segera hubungi pelanggan untuk detail lebih lanjut.</p>
                    </div>
                    <a href="<?php echo e(session('whatsapp_customer_link')); ?>" target="_blank" class="inline-flex items-center justify-center px-6 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-xl text-xs shadow-lg shadow-indigo-200 transition-all transform hover:-translate-y-0.5 active:translate-y-0">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4-4m0 0l-4-4m4 4H3"></path></svg>
                        Hubungi Pelanggan
                    </a>
                </div>
            <?php endif; ?>

            
            <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-100">
                        <thead class="bg-gray-50/80">
                            <tr>
                                <th scope="col" class="px-6 py-4 text-left text-[10px] font-black text-gray-400 uppercase tracking-widest">Detail Pesanan</th>
                                <th scope="col" class="px-6 py-4 text-left text-[10px] font-black text-gray-400 uppercase tracking-widest">Pemesan</th>
                                <th scope="col" class="px-6 py-4 text-center text-[10px] font-black text-gray-400 uppercase tracking-widest">Biaya</th>
                                <th scope="col" class="px-6 py-4 text-center text-[10px] font-black text-gray-400 uppercase tracking-widest">Status</th>
                                <th scope="col" class="px-6 py-4 text-right text-[10px] font-black text-gray-400 uppercase tracking-widest">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-50">
                            <?php $__empty_1 = true; $__currentLoopData = $bookings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $booking): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr class="hover:bg-gray-50/50 transition-colors duration-150 group">
                                    
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="flex flex-col">
                                                <div class="flex items-center gap-2">
                                                    <span class="text-sm font-bold text-gray-900 group-hover:text-indigo-600 transition-colors"><?php echo e($booking->lapangan->name); ?></span>
                                                    <span class="px-2 py-0.5 bg-gray-100 text-[10px] font-bold text-gray-500 rounded-md uppercase tracking-tight"><?php echo e($booking->lapangan->type); ?></span>
                                                </div>
                                                <div class="mt-1.5 space-y-1">
                                                    <div class="flex items-center text-xs text-gray-500">
                                                        <svg class="mr-1.5 text-indigo-400" style="width: 14px; height: 14px; flex-shrink: 0;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                                                        <span class="font-medium text-gray-600 line-clamp-1"><?php echo e(\Carbon\Carbon::parse($booking->tanggal_booking)->locale('id')->isoFormat('dddd, D MMM Y')); ?></span>
                                                    </div>
                                                    <div class="flex items-center text-xs text-gray-500">
                                                        <svg class="mr-1.5 text-rose-400" style="width: 14px; height: 14px; flex-shrink: 0;" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                                        <span class="font-bold text-gray-700 line-clamp-1"><?php echo e(\Carbon\Carbon::parse($booking->jam_mulai)->format('H:i')); ?> - <?php echo e(\Carbon\Carbon::parse($booking->jam_selesai)->format('H:i')); ?></span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </td>

                                    
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex flex-col">
                                            <span class="text-sm font-bold text-gray-900"><?php echo e($booking->customer_name); ?></span>
                                            <span class="text-[11px] text-gray-500 mt-0.5 font-medium"><?php echo e($booking->customer_phone); ?></span>
                                            <div class="mt-2">
                                                <?php if($booking->booking_type === 'offline'): ?>
                                                    <span class="inline-flex items-center px-2 py-0.5 bg-emerald-50 text-emerald-600 border border-emerald-100 rounded-lg text-[9px] font-black uppercase tracking-wider">
                                                        <svg class="w-2.5 h-2.5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
                                                        Manual
                                                    </span>
                                                <?php else: ?>
                                                    <span class="inline-flex items-center px-2 py-0.5 bg-indigo-50 text-indigo-600 border border-indigo-100 rounded-lg text-[9px] font-black uppercase tracking-wider">
                                                        <svg class="w-2.5 h-2.5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9" /></svg>
                                                        Web
                                                    </span>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </td>

                                    
                                    <td class="px-6 py-4 whitespace-nowrap text-center">
                                        <span class="text-sm font-black text-gray-900 tracking-tight">Rp <?php echo e(number_format($booking->total_harga, 0, ',', '.')); ?></span>
                                    </td>

                                    
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex flex-col items-center gap-1.5">
                                            
                                            <?php
                                                $statusClass = '';
                                                switch ($booking->status) {
                                                    case 'selesai':
                                                    case 'paid':
                                                    case 'dibayar':
                                                    case 'dikonfirmasi':
                                                    case 'confirmed': $statusClass = 'bg-green-100 text-green-700 border-green-200'; break;
                                                    case 'dp_paid':
                                                    case 'dp_dibayar': $statusClass = 'bg-blue-100 text-blue-700 border-blue-200'; break;
                                                    case 'pending_payment':
                                                    case 'pending_offline':
                                                    case 'pending': $statusClass = 'bg-yellow-100 text-yellow-700 border-yellow-200'; break;
                                                    case 'ditolak':
                                                    case 'cancelled': $statusClass = 'bg-rose-100 text-rose-700 border-rose-200'; break;
                                                    default: $statusClass = 'bg-gray-100 text-gray-700 border-gray-200'; break;
                                                }

                                                $paymentStatusText = '';
                                                $paymentClass = '';
                                                
                                                if (in_array($booking->status, ['selesai', 'paid', 'dibayar', 'dikonfirmasi', 'confirmed'])) {
                                                    $paymentStatusText = 'Lunas';
                                                    $paymentClass = 'bg-green-50 text-green-600 border-green-100';
                                                } elseif ($booking->dp_paid_amount > 0 && $booking->dp_paid_amount < $booking->total_harga) {
                                                    $paymentStatusText = 'DP';
                                                    $paymentClass = 'bg-blue-50 text-blue-600 border-blue-100';
                                                } else {
                                                    $paymentStatusText = 'Pending';
                                                    $paymentClass = 'bg-orange-50 text-orange-600 border-orange-100';
                                                }
                                            ?>
                                            <span class="px-3 py-1 text-[10px] font-black rounded-full uppercase tracking-widest border-2 shadow-sm <?php echo e($statusClass); ?>">
                                                <?php echo e(['completed' => 'Selesai', 'paid' => 'Lunas', 'pending' => 'Menunggu', 'dp_paid' => 'DP Dibayar', 'ditolak' => 'Ditolak', 'cancelled' => 'Dibatalkan', 'dikonfirmasi' => 'Dikonfirmasi'][$booking->status] ?? str_replace('_', ' ', $booking->status)); ?>

                                            </span>
                                            
                                            <div class="mt-1 flex items-center justify-center">
                                                <span class="px-2 py-0.5 <?php echo e($paymentClass); ?> text-[9px] font-black rounded-md uppercase tracking-wider border shadow-sm">
                                                    <?php echo e($paymentStatusText); ?>

                                                </span>
                                            </div>
                                        </div>
                                    </td>

                                    
                                    <td class="px-6 py-4 whitespace-nowrap text-right">
                                        <div class="flex items-center justify-end gap-1.5">
                                            
                                            <a href="<?php echo e(route('owner.bookings.show', $booking->id)); ?>" class="p-2 text-blue-500 hover:bg-blue-50 hover:text-blue-700 rounded-xl transition-all" title="Detail">
                                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                                            </a>

                                            
                                            <?php
                                                $remainingAmount = $booking->total_harga - ($booking->dp_paid_amount ?? 0);
                                                $canPayOffline = $remainingAmount > 0 && !in_array($booking->status, ['ditolak', 'cancelled', 'cancelled_by_owner', 'payment_rejected']);
                                            ?>
                                            <?php if($canPayOffline): ?>
                                                <form action="<?php echo e(route('owner.bookings.confirmOfflinePayment', $booking->id)); ?>" method="POST" onsubmit="return confirm('Konfirmasi pelunasan cash Rp <?php echo e(number_format($remainingAmount, 0, ',', '.')); ?>?')" class="inline-block">
                                                    <?php echo csrf_field(); ?>
                                                    <button type="submit" class="p-2 text-emerald-500 hover:bg-emerald-50 hover:text-emerald-700 rounded-xl transition-all" title="Pelunasan">
                                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                                    </button>
                                                </form>
                                            <?php endif; ?>

                                            
                                            <?php
                                                $bookingStartTime = \Carbon\Carbon::parse($booking->tanggal_booking . ' ' . $booking->jam_mulai);
                                                $isPast = $bookingStartTime->isPast();
                                            ?>

                                            <?php if(!$isPast): ?>
                                                <?php if($booking->refund_status === 'pending'): ?>
                                                    <form action="<?php echo e(route('owner.bookings.complete-refund', $booking->id)); ?>" method="POST" onsubmit="return confirm('Dana sudah dikembalikan?')" class="inline-block">
                                                        <?php echo csrf_field(); ?>
                                                        <button type="submit" class="p-2 text-orange-500 hover:bg-orange-50 hover:text-orange-700 rounded-xl transition-all" title="Selesaikan Refund">
                                                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                                        </button>
                                                    </form>
                                                <?php elseif(in_array($booking->status, ['paid', 'dibayar', 'dikonfirmasi', 'completed', 'dp_paid', 'payment_verified', 'full_payment_submitted']) && $booking->refund_status !== 'pending'): ?>
                                                    <button type="button" @click="openRefundModal(<?php echo e($booking->id); ?>, '<?php echo e(route('owner.bookings.cancel-refund', $booking->id)); ?>')" class="p-2 text-rose-500 hover:bg-rose-50 hover:text-rose-700 rounded-xl transition-all" title="Refund">
                                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                                    </button>
                                                <?php elseif(in_array($booking->status, ['pending_payment', 'payment_submitted', 'pending'])): ?>
                                                    <form action="<?php echo e(route('owner.bookings.reject', $booking->id)); ?>" method="POST" onsubmit="return confirm('Tolak pesanan?')" class="inline-block">
                                                        <?php echo csrf_field(); ?>
                                                        <button type="submit" class="p-2 text-rose-500 hover:bg-rose-50 hover:text-rose-700 rounded-xl transition-all" title="Tolak">
                                                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                                                        </button>
                                                    </form>
                                                <?php endif; ?>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="5" class="px-6 py-20 text-center">
                                        <div class="flex flex-col items-center">
                                            <div class="bg-gray-50 p-6 rounded-full mb-4">
                                                <svg class="w-12 h-12 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 002-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                                            </div>
                                            <p class="text-xl font-black text-gray-300 uppercase tracking-widest italic">Belum Ada Reservasi</p>
                                        </div>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                
                <?php if($bookings->hasPages()): ?>
                    <div class="px-6 py-4 bg-gray-50/50 border-t border-gray-100">
                        <?php echo e($bookings->links()); ?>

                    </div>
                <?php endif; ?>
            </div>
        </div>

        
        <div x-show="showRefundModal" 
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 z-50 overflow-y-auto" style="display: none;">
            <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
                <div class="fixed inset-0 transition-opacity bg-gray-900/60 backdrop-blur-sm" @click="showRefundModal = false"></div>
                <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
                <div class="inline-block overflow-hidden text-left align-bottom transition-all transform bg-white rounded-3xl shadow-2xl sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                    <form :action="refundActionUrl" method="POST">
                        <?php echo csrf_field(); ?>
                        <div class="px-8 py-10 bg-white">
                            <div class="sm:flex sm:items-start">
                                <div class="flex items-center justify-center flex-shrink-0 w-12 h-12 mx-auto bg-rose-100 rounded-2xl sm:mx-0 sm:h-12 sm:w-12">
                                    <svg class="w-6 h-6 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                                </div>
                                <div class="mt-3 text-center sm:mt-0 sm:ml-5 sm:text-left">
                                    <h3 class="text-2xl font-black text-gray-900 tracking-tight leading-6">
                                        Batalkan Booking #<span x-text="bookingId"></span>
                                    </h3>
                                    <div class="mt-4">
                                        <p class="text-sm text-gray-500 font-medium leading-relaxed">
                                            Konfirmasi pembatalan. Dana akan dikembalikan ke pelanggan. Silakan berikan alasan pembatalan.
                                        </p>
                                        <div class="mt-4">
                                            <label for="modal_refund_reason" class="block text-[10px] font-black text-gray-400 uppercase tracking-widest mb-2 ml-1">Alasan Pembatalan</label>
                                            <textarea name="refund_reason" id="modal_refund_reason" rows="3" required 
                                                class="w-full border-gray-200 rounded-2xl focus:ring-4 focus:ring-rose-500/10 focus:border-rose-500 placeholder-gray-300 text-sm font-semibold" 
                                                placeholder="Berikan alasan yang jelas..."></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="px-8 py-6 bg-gray-50/50 flex flex-col sm:flex-row-reverse gap-3">
                            <button type="submit" class="w-full sm:w-auto px-8 py-3 bg-rose-600 hover:bg-rose-700 text-white text-sm font-black rounded-2xl shadow-xl shadow-rose-200 transition-all transform hover:-translate-y-1 active:translate-y-0 uppercase tracking-widest">
                                YA, BATALKAN
                            </button>
                            <button type="button" @click="showRefundModal = false" class="w-full sm:w-auto px-8 py-3 bg-white border border-gray-200 text-gray-600 text-sm font-bold rounded-2xl hover:bg-gray-100 transition-all">
                                KEMBALI
                            </button>
                        </div>
                    </form>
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
<?php /**PATH C:\laragon\www\hantumalam\resources\views/owner/bookings/index.blade.php ENDPATH**/ ?>