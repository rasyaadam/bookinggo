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
        <h2 class="font-bold text-2xl text-slate-800 leading-tight tracking-tight">
            <?php echo e(__('Lapangan Saya')); ?>

        </h2>
     <?php $__env->endSlot(); ?>

    <div class="p-6">
        <div class="max-w-7xl mx-auto">
            <!-- Modern Container -->
            <div class="bg-white shadow-lg shadow-slate-200/50 rounded-2xl border border-gray-100 overflow-hidden">
                <div class="p-6 sm:p-8">

                    <!-- Header Section -->
                    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center mb-8 space-y-4 sm:space-y-0">
                        <div>
                            <h3 class="text-xl font-black text-slate-800 tracking-tight">Daftar Lapangan</h3>
                            <p class="text-sm text-slate-500 mt-1">Kelola informasi dan status seluruh lapangan Anda.</p>
                        </div>
                        <a href="<?php echo e(route('owner.lapangan.create')); ?>" class="inline-flex items-center px-5 py-2.5 bg-gradient-to-br from-indigo-500 to-indigo-600 border border-transparent rounded-xl font-bold text-sm text-white shadow-sm shadow-indigo-500/30 hover:shadow-md hover:-translate-y-0.5 hover:from-indigo-600 hover:to-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition-all duration-300">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                            Tambah Lapangan
                        </a>
                    </div>

                    <?php if(session('success')): ?>
                        <div class="mb-6 p-4 bg-emerald-50 border border-emerald-100 text-emerald-700 rounded-xl text-sm font-medium flex items-center shadow-sm" role="alert">
                            <svg class="w-5 h-5 mr-2 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <?php echo e(session('success')); ?>

                        </div>
                    <?php endif; ?>

                    <!-- Table Section -->
                    <div class="overflow-x-auto rounded-xl border border-slate-200 shadow-sm">
                        <table class="min-w-full divide-y divide-slate-200">
                            <thead class="bg-slate-50">
                                <tr>
                                    <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase tracking-widest">Foto</th>
                                    <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase tracking-widest">Nama & Jenis</th>
                                    <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase tracking-widest">Harga/Jam</th>
                                    <th scope="col" class="px-6 py-4 text-left text-xs font-bold text-slate-500 uppercase tracking-widest">Status</th>
                                    <th scope="col" class="px-6 py-4 text-right text-xs font-bold text-slate-500 uppercase tracking-widest">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-slate-100">
                                <?php $__empty_1 = true; $__currentLoopData = $lapangans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lapangan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <tr class="hover:bg-slate-50/50 transition-colors duration-200 group">
                                        <td class="px-6 py-5 whitespace-nowrap">
                                            <div class="relative w-28 h-20 group-hover:scale-105 transition-transform duration-300 rounded-xl overflow-hidden shadow-sm border border-slate-100">
                                                <img src="<?php echo e(url('/storage/' . $lapangan->image)); ?>" alt="<?php echo e($lapangan->name); ?>" class="w-full h-full object-cover" loading="lazy">
                                                <div class="absolute inset-0 rounded-xl ring-1 ring-inset ring-black/10"></div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-5 whitespace-nowrap">
                                            <div class="flex flex-col">
                                                <span class="text-base font-bold text-slate-800"><?php echo e($lapangan->name); ?></span>
                                                <span class="mt-1 inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-slate-100 text-slate-500 border border-slate-200 uppercase tracking-wider w-max">
                                                    <?php echo e($lapangan->type); ?>

                                                </span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-5 whitespace-nowrap">
                                            <div class="text-sm font-black text-emerald-600 bg-emerald-50 px-3 py-1.5 rounded-lg inline-block border border-emerald-100">
                                                Rp <?php echo e(number_format($lapangan->price_per_hour, 0, ',', '.')); ?>

                                            </div>
                                        </td>
                                        <td class="px-6 py-5 whitespace-nowrap">
                                            <div class="flex items-center space-x-2">
                                                <?php
                                                    $statusData = match($lapangan->status) {
                                                        'approved', 'verified' => ['class' => 'bg-emerald-50 text-emerald-700 border-emerald-200', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>'],
                                                        'rejected' => ['class' => 'bg-rose-50 text-rose-700 border-rose-200', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>'],
                                                        default => ['class' => 'bg-amber-50 text-amber-700 border-amber-200', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>'],
                                                    };
                                                ?>
                                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold border <?php echo e($statusData['class']); ?>">
                                                    <svg class="w-3.5 h-3.5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><?php echo $statusData['icon']; ?></svg>
                                                    <?php echo e(['pending' => 'Menunggu', 'approved' => 'Disetujui', 'rejected' => 'Ditolak', 'inactive' => 'Tidak Aktif'][$lapangan->status] ?? ucfirst($lapangan->status)); ?>

                                                </span>

                                                <?php if($lapangan->status == 'rejected' && $lapangan->rejection_reason): ?>
                                                    <button type="button" onclick="showRejectionReasonModal('<?php echo e(e($lapangan->rejection_reason)); ?>')" class="px-2 py-1 text-[10px] font-bold text-slate-500 bg-white border border-slate-200 rounded-md hover:bg-slate-50 hover:text-slate-700 transition-colors uppercase tracking-wider" title="Lihat Alasan">
                                                        Cek Alasan
                                                    </button>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                        <td class="px-6 py-5 whitespace-nowrap text-right">
                                            <div class="flex items-center justify-end space-x-2 opacity-80 group-hover:opacity-100 transition-opacity">

                                                <?php if(in_array($lapangan->status, ['approved', 'verified'])): ?>
                                                <a href="<?php echo e(route('owner.lapangan.offlineBooking', $lapangan)); ?>" class="p-2 text-indigo-500 hover:text-indigo-700 hover:bg-indigo-50 rounded-lg transition-all" title="Booking Offline / Kasir">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                                </a>
                                                <?php endif; ?>
                                                
                                                <a href="<?php echo e(route('owner.lapangan.edit', $lapangan)); ?>" class="p-2 text-amber-500 hover:text-amber-700 hover:bg-amber-50 rounded-lg transition-all" title="Ubah">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                                </a>
                                                
                                                <form action="<?php echo e(route('owner.lapangan.destroy', $lapangan)); ?>" method="POST" class="inline-block" onsubmit="return confirm('Hapus lapangan ini secara permanen?');">
                                                    <?php echo csrf_field(); ?>
                                                    <?php echo method_field('DELETE'); ?>
                                                    <button type="submit" class="p-2 text-rose-500 hover:text-rose-700 hover:bg-rose-50 rounded-lg transition-all" title="Hapus">
                                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <tr>
                                        <td colspan="5" class="px-6 py-16 text-center">
                                            <div class="flex flex-col items-center justify-center space-y-4">
                                                <div class="w-16 h-16 bg-slate-50 text-slate-300 flex items-center justify-center rounded-2xl border-2 border-dashed border-slate-200">
                                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h6m-6 4h6m-6 4h6"></path></svg>
                                                </div>
                                                <div>
                                                    <p class="text-sm font-bold text-slate-600">Belum ada Lapangan</p>
                                                    <p class="text-sm text-slate-400 mt-1 max-w-sm mx-auto">Anda belum menambahkan lapangan satupun. Daftarkan lapangan Anda sekarang untuk disewakan.</p>
                                                </div>
                                                <a href="<?php echo e(route('owner.lapangan.create')); ?>" class="mt-2 text-sm font-semibold text-indigo-600 hover:text-indigo-800 hover:underline">Tambah Lapangan Pertama</a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                    
                    <?php if($lapangans->hasPages()): ?>
                    <div class="mt-6">
                        <?php echo e($lapangans->links()); ?>

                    </div>
                    <?php endif; ?>

                </div>
            </div>
        </div>
    </div>

    <!-- Rejection Reason Modal (Modernized) -->
    <div id="rejectionReasonModal" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm overflow-y-auto h-full w-full hidden z-50 transition-opacity flex items-center justify-center">
        <div class="relative mx-auto p-6 border-0 w-full max-w-md shadow-2xl rounded-2xl bg-white transform transition-all">
            <div class="flex justify-between items-start mb-4">
                <div class="flex items-center space-x-3">
                    <div class="bg-rose-100 p-2 rounded-full text-rose-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                    </div>
                    <h3 class="text-lg font-bold text-slate-800">Alasan Penolakan</h3>
                </div>
                <button onclick="document.getElementById('rejectionReasonModal').classList.add('hidden')" class="text-slate-400 hover:text-slate-600 hover:bg-slate-100 p-1 rounded-full transition-colors">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            
            <div class="bg-slate-50 p-4 rounded-xl border border-slate-100 mb-4">
                <p id="rejectionReasonText" class="text-sm text-slate-600 font-medium leading-relaxed"></p>
            </div>
            
            <div class="bg-amber-50 p-4 rounded-xl border border-amber-100 mb-6 flex items-start space-x-3">
                <div class="text-amber-500 mt-0.5">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <div>
                    <h4 class="text-sm font-bold text-amber-800">Petunjuk Perbaikan</h4>
                    <p class="text-xs text-amber-700 mt-1 leading-relaxed">
                        Silakan perbaiki data lapangan Anda dengan menekan tombol <strong>Edit <i class="text-amber-500 fas fa-edit mx-1"></i>(Pensil Kuning)</strong>. <br><br>Setelah memperbarui dan menyimpan data lapangan, statusnya akan otomatis berubah menjadi <strong>"Menunggu Verifikasi"</strong> agar dapat ditinjau ulang oleh Admin.
                    </p>
                </div>
            </div>
            
            <button type="button" onclick="document.getElementById('rejectionReasonModal').classList.add('hidden')" class="w-full px-4 py-2.5 bg-slate-800 text-white text-sm font-bold rounded-xl shadow-sm hover:bg-slate-900 hover:shadow-md transition-all">
                Tutup
            </button>
        </div>
    </div>

    <script>
        function showRejectionReasonModal(reason) {
            document.getElementById('rejectionReasonText').innerText = reason;
            document.getElementById('rejectionReasonModal').classList.remove('hidden');
        }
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
<?php /**PATH C:\laragon\www\hantumalam\resources\views/owner/lapangan/index.blade.php ENDPATH**/ ?>