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
            <?php echo e(__('Laporan & Rekap')); ?>

        </h2>
     <?php $__env->endSlot(); ?>

    <div class="py-10 px-4 sm:px-6 lg:px-8 bg-gray-50/50 min-h-screen">
        <div class="max-w-7xl mx-auto">
            
            
            <div class="mb-8">
                <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">Analisis Laporan</h1>
                <p class="text-gray-500 font-medium mt-1 text-sm">Pantau statistik pendapatan dan jumlah pesanan lapangan Anda.</p>
            </div>

            
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-8">
                <h4 class="text-xl font-bold text-gray-900 mb-5">Filter Laporan</h4>
                <form action="<?php echo e(route('owner.laporan.index')); ?>" method="GET" class="flex flex-col md:flex-row items-end gap-4">
                    <div class="flex-1 min-w-0">
                        <label for="start_date" class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Dari Tanggal</label>
                        <input type="date" name="start_date" id="start_date" value="<?php echo e($startDate); ?>"
                               class="w-full rounded-xl border-gray-200 py-2.5 px-4 shadow-sm focus:ring-2 focus:ring-indigo-500/10 focus:border-indigo-500 font-medium text-gray-700 transition-colors">
                    </div>
                    <div class="flex-1 min-w-0">
                        <label for="end_date" class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Sampai Tanggal</label>
                        <input type="date" name="end_date" id="end_date" value="<?php echo e($endDate); ?>"
                               class="w-full rounded-xl border-gray-200 py-2.5 px-4 shadow-sm focus:ring-2 focus:ring-indigo-500/10 focus:border-indigo-500 font-medium text-gray-700 transition-colors">
                    </div>
                    <div>
                        <button type="submit" class="w-full md:w-auto inline-flex items-center justify-center px-6 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-bold rounded-xl shadow-md shadow-indigo-100 transition-all transform hover:-translate-y-0.5 active:translate-y-0 text-sm">
                            <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" /></svg>
                            Filter
                        </button>
                    </div>
                </form>
            </div>

            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
                
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex items-center space-x-4 border-l-4 border-blue-500">
                    <div class="p-3 bg-blue-50 rounded-xl">
                        <svg class="w-7 h-7 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-gray-500 uppercase tracking-wider">Booking Dibayar</p>
                        <p class="text-3xl font-black text-gray-900"><?php echo e($stats['totalBookingsPaid']); ?></p>
                    </div>
                </div>
                
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex items-center space-x-4 border-l-4 border-emerald-500">
                    <div class="p-3 bg-emerald-50 rounded-xl">
                        <svg class="w-7 h-7 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v.01M12 6v-1m0-1v-1m-1 11h2M3 12h18M3 12a9 9 0 0018 0H3z" /></svg>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-gray-500 uppercase tracking-wider">Total Pendapatan</p>
                        <p class="text-3xl font-black text-gray-900">Rp<?php echo e(number_format($stats['totalPendapatan'], 0, ',', '.')); ?></p>
                    </div>
                </div>
                
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex items-center space-x-4 border-l-4 border-purple-500">
                    <div class="p-3 bg-purple-50 rounded-xl">
                        <svg class="w-7 h-7 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-gray-500 uppercase tracking-wider">Rata-rata Booking</p>
                        <p class="text-3xl font-black text-gray-900"><?php echo e(number_format($stats['totalBookingsPaid'] / max(1, count($rekapBulan)), 1)); ?></p>
                    </div>
                </div>
            </div>

            
            <div class="flex flex-col sm:flex-row items-center gap-3 mb-8">
                <a href="<?php echo e(route('owner.laporan.export.pdf', ['start_date' => $startDate, 'end_date' => $endDate])); ?>" target="_blank" class="inline-flex items-center justify-center px-5 py-2.5 bg-red-50 hover:bg-red-100 text-red-600 font-bold rounded-xl border border-red-100 transition-colors text-sm shadow-sm">
                    <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 14l-7 7m0 0l-7-7m7 7V3" /></svg>
                    Export PDF
                </a>
                <a href="<?php echo e(route('owner.laporan.export.excel', ['start_date' => $startDate, 'end_date' => $endDate])); ?>" class="inline-flex items-center justify-center px-5 py-2.5 bg-emerald-50 hover:bg-emerald-100 text-emerald-600 font-bold rounded-xl border border-emerald-100 transition-colors text-sm shadow-sm">
                    <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 14l-7 7m0 0l-7-7m7 7V3" /></svg>
                    Export Excel
                </a>
            </div>

            
            <div class="mt-8 bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                <div class="p-6">
                    <h2 class="text-lg font-bold text-gray-900">Rekapitulasi Per Bulan</h2>
                    <p class="text-xs text-gray-500 mt-1">Ikhtisar total booking dan pendapatan bulanan.</p>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-100">
                        <thead class="bg-gray-50/80">
                            <tr>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Bulan</th>
                                <th scope="col" class="px-6 py-4 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">Jumlah Booking</th>
                                <th scope="col" class="px-6 py-4 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Pendapatan</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-50">
                            <?php $__empty_1 = true; $__currentLoopData = $rekapBulan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr class="hover:bg-gray-50/50 transition-colors duration-150">
                                    <td class="px-6 py-5 whitespace-nowrap text-sm font-medium text-gray-900"><?php echo e($data['bulan']); ?></td>
                                    <td class="px-6 py-5 whitespace-nowrap text-center text-sm font-bold text-indigo-600"><?php echo e($data['jumlah_booking']); ?></td>
                                    <td class="px-6 py-5 whitespace-nowrap text-right text-sm font-bold text-gray-900">Rp<?php echo e(number_format($data['pendapatan'], 0, ',', '.')); ?></td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="3" class="px-6 py-20 text-center">
                                        <div class="flex flex-col items-center">
                                            <div class="bg-gray-50 p-6 rounded-full mb-4 border border-gray-100">
                                                <svg class="w-12 h-12 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2z" /></svg>
                                            </div>
                                            <p class="text-xl font-black text-gray-300 uppercase tracking-widest italic">Belum Ada Data Bulanan</p>
                                        </div>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            
            <div class="mt-8 bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                <div class="p-6">
                    <h2 class="text-lg font-bold text-gray-900">Rekapitulasi Per Lapangan</h2>
                    <p class="text-xs text-gray-500 mt-1">Ikhtisar total booking dan pendapatan per lapangan.</p>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-100">
                        <thead class="bg-gray-50/80">
                            <tr>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Nama Lapangan</th>
                                <th scope="col" class="px-6 py-4 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">Jenis</th>
                                <th scope="col" class="px-6 py-4 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">Jumlah Booking</th>
                                <th scope="col" class="px-6 py-4 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Pendapatan</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-50">
                            <?php $__empty_1 = true; $__currentLoopData = $rekapLapangan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr class="hover:bg-gray-50/50 transition-colors duration-150">
                                    <td class="px-6 py-5 whitespace-nowrap text-sm font-bold text-gray-900"><?php echo e($data['nama_lapangan']); ?></td>
                                    <td class="px-6 py-5 whitespace-nowrap text-center text-sm font-medium text-gray-600"><?php echo e($data['jenis']); ?></td>
                                    <td class="px-6 py-5 whitespace-nowrap text-center text-sm font-bold text-blue-600"><?php echo e($data['jumlah_booking']); ?></td>
                                    <td class="px-6 py-5 whitespace-nowrap text-right text-sm font-bold text-gray-900">Rp<?php echo e(number_format($data['pendapatan'], 0, ',', '.')); ?></td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="4" class="px-6 py-20 text-center">
                                        <div class="flex flex-col items-center">
                                            <div class="bg-gray-50 p-6 rounded-full mb-4 border border-gray-100">
                                                <svg class="w-12 h-12 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 14l6-6m-5.5.5h.01m4.99 5h.01M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16l3.5-2 3.5 2 3.5-2 3.5 2z" /></svg>
                                            </div>
                                            <p class="text-xl font-black text-gray-300 uppercase tracking-widest italic">Belum Ada Data Lapangan</p>
                                        </div>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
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
<?php /**PATH C:\laragon\www\hantumalam\resources\views/owner/laporan/index.blade.php ENDPATH**/ ?>