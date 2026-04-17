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
        Dashboard Owner 
     <?php $__env->endSlot(); ?>

    <!-- Section One: Welcome & Hero -->
    <div class="relative overflow-hidden mb-8 bg-gradient-to-r from-slate-900 to-indigo-900 rounded-[2rem] p-8 shadow-2xl shadow-indigo-200">
        <!-- Decorative background elements -->
        <div class="absolute top-0 right-0 -mr-16 -mt-16 w-64 h-64 bg-white/5 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 left-0 -ml-16 -mb-16 w-48 h-48 bg-indigo-500/10 rounded-full blur-2xl"></div>
        
        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="flex items-center gap-6">
                <div class="w-16 h-16 rounded-2xl bg-white/10 backdrop-blur-md border border-white/20 flex items-center justify-center text-white shadow-xl group/hero">
                    <svg class="w-8 h-8 animate-bounce group-hover/hero:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                    </svg>
                </div>
                <div>
                    <h2 class="text-2xl md:text-3xl font-black text-white tracking-tight">
                        <?php
                            $hour = date('H');
                            $greeting = 'Halo';
                            if ($hour >= 5 && $hour < 11) $greeting = 'Selamat Pagi';
                            elseif ($hour >= 11 && $hour < 15) $greeting = 'Selamat Siang';
                            elseif ($hour >= 15 && $hour < 18) $greeting = 'Selamat Sore';
                            else $greeting = 'Selamat Malam';
                        ?>
                        <?php echo e($greeting); ?>, <?php echo e(explode(' ', Auth::user()->name)[0]); ?>!
                    </h2>
                    <p class="text-indigo-100/70 text-sm font-medium mt-1">Laporan harian anda sudah siap untuk ditinjau hari ini.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Section Two: Premium Stats Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
        
        <div class="group relative bg-white p-6 rounded-[2rem] border border-slate-100 shadow-sm hover:shadow-2xl transition-all duration-500 overflow-hidden">
            <div class="absolute top-0 right-0 -mr-4 -mt-4 w-20 h-20 bg-indigo-50 rounded-full transition-all group-hover:scale-150 duration-700"></div>
            <div class="relative z-10">
                <div class="w-12 h-12 rounded-2xl bg-indigo-600 text-white flex items-center justify-center shadow-lg shadow-indigo-200 mb-4 transition-transform group-hover:rotate-12">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h6m-6 4h6m-6 4h6" />
                    </svg>
                </div>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Total Lapangan</p>
                <h3 class="text-3xl font-black text-slate-900 tracking-tighter"><?php echo e(number_format($totalLapangan, 0, ',', '.')); ?></h3>
                <div class="mt-4 flex items-center text-indigo-600 text-[10px] font-black uppercase tracking-tighter">
                    <span class="bg-indigo-50 px-2 py-0.5 rounded-full">+ <?php echo e(number_format($totalLapangan, 0)); ?> Aktif</span>
                </div>
            </div>
        </div>

        
        <div class="group relative bg-white p-6 rounded-[2rem] border border-slate-100 shadow-sm hover:shadow-2xl transition-all duration-500 overflow-hidden">
            <div class="absolute top-0 right-0 -mr-4 -mt-4 w-20 h-20 bg-sky-50 rounded-full transition-all group-hover:scale-150 duration-700"></div>
            <div class="relative z-10">
                <div class="w-12 h-12 rounded-2xl bg-sky-500 text-white flex items-center justify-center shadow-lg shadow-sky-200 mb-4 transition-transform group-hover:rotate-12">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </div>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Booking Hari Ini</p>
                <h3 class="text-3xl font-black text-slate-900 tracking-tighter"><?php echo e(number_format($bookingHariIni, 0, ',', '.')); ?></h3>
                <div class="mt-4 flex items-center text-sky-600 text-[10px] font-black uppercase tracking-tighter">
                    <span class="bg-sky-50 px-2 py-0.5 rounded-full">Update Real-time</span>
                </div>
            </div>
        </div>

        
        <div class="group relative bg-white p-6 rounded-[2rem] border border-slate-100 shadow-sm hover:shadow-2xl transition-all duration-500 overflow-hidden">
            <div class="absolute top-0 right-0 -mr-4 -mt-4 w-20 h-20 bg-rose-50 rounded-full transition-all group-hover:scale-150 duration-700"></div>
            <div class="relative z-10">
                <div class="w-12 h-12 rounded-2xl bg-rose-500 text-white flex items-center justify-center shadow-lg shadow-rose-200 mb-4 transition-transform group-hover:rotate-12">
                     <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                    </svg>
                </div>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Booking Bulan Ini</p>
                <h3 class="text-3xl font-black text-slate-900 tracking-tighter"><?php echo e(number_format($bookingBulanIni, 0, ',', '.')); ?></h3>
                <div class="mt-4 flex items-center text-rose-600 text-[10px] font-black uppercase tracking-tighter">
                    <span class="bg-rose-50 px-2 py-0.5 rounded-full">Tren Meningkat</span>
                </div>
            </div>
        </div>

        
        <div class="group relative bg-white p-6 rounded-[2rem] border border-slate-100 shadow-sm hover:shadow-2xl transition-all duration-500 overflow-hidden">
            <div class="absolute top-0 right-0 -mr-4 -mt-4 w-20 h-20 bg-indigo-50 rounded-full transition-all group-hover:scale-150 duration-700"></div>
            <div class="relative z-10">
                <div class="w-12 h-12 rounded-2xl bg-slate-900 text-white flex items-center justify-center shadow-lg shadow-slate-200 mb-4 transition-transform group-hover:rotate-12">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v.01M12 6v-1m0-1v-1m-1 11h2M3 12h18M3 12a9 9 0 0018 0H3z" />
                    </svg>
                </div>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Uang Masuk</p>
                <h3 class="text-2xl font-black text-slate-900 tracking-tighter">Rp <?php echo e(number_format($totalPendapatanRiil, 0, ',', '.')); ?></h3>
                <div class="mt-4 flex items-center text-slate-600 text-[10px] font-black uppercase tracking-tighter">
                    <span class="bg-slate-100 px-2 py-0.5 rounded-full border border-slate-200">Bulan Berjalan</span>
                </div>
            </div>
        </div>
    </div>

        </div>
    </div>

    <!-- Section Three: Analytics Charts (Josjis UI) -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-10">
        <!-- Chart: Pendapatan -->
        <div class="lg:col-span-2 bg-white p-6 sm:p-8 rounded-[2rem] border border-slate-100 shadow-sm hover:shadow-2xl transition-shadow duration-500 relative overflow-hidden group/chart1">
            <div class="absolute top-0 right-0 -mr-16 -mt-16 w-32 h-32 bg-indigo-50 rounded-full blur-3xl opacity-50 group-hover/chart1:opacity-100 transition-opacity"></div>
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-end mb-6 relative z-10 gap-4">
                <div>
                    <h3 class="text-xl font-black text-slate-800 tracking-tight">Tren Pendapatan</h3>
                    <p class="text-xs font-bold text-slate-400 mt-1 uppercase tracking-widest">
                        Bulan <?php echo e(\Carbon\Carbon::create()->month((int)$filterMonth)->translatedFormat('F')); ?> <?php echo e($filterYear); ?>

                    </p>
                </div>
                <div class="flex items-center gap-2">
                    <form action="<?php echo e(route('owner.dashboard')); ?>" method="GET" class="flex gap-2">
                        <select name="month" class="text-xs font-bold bg-slate-50 border-slate-200 text-slate-600 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 py-1.5 pl-3 pr-8 shadow-sm cursor-pointer" onchange="this.form.submit()">
                            <?php $__currentLoopData = range(1, 12); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e(str_pad($m, 2, '0', STR_PAD_LEFT)); ?>" <?php echo e($filterMonth == str_pad($m, 2, '0', STR_PAD_LEFT) ? 'selected' : ''); ?>>
                                    <?php echo e(\Carbon\Carbon::create()->month($m)->translatedFormat('F')); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                        <select name="year" class="text-xs font-bold bg-slate-50 border-slate-200 text-slate-600 rounded-lg focus:ring-indigo-500 focus:border-indigo-500 py-1.5 pl-3 pr-8 shadow-sm cursor-pointer" onchange="this.form.submit()">
                            <?php $__currentLoopData = range(date('Y') - 2, date('Y')); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $y): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($y); ?>" <?php echo e($filterYear == $y ? 'selected' : ''); ?>><?php echo e($y); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </form>
                    <div class="hidden sm:flex w-9 h-9 rounded-xl bg-indigo-50 items-center justify-center text-indigo-500 shrink-0">
                        <i class="fas fa-chart-line"></i>
                    </div>
                </div>
            </div>
            <div class="relative h-64 w-full">
                <canvas id="revenueChart"></canvas>
            </div>
        </div>

        <!-- Chart: Lapangan Terlaris -->
        <div class="lg:col-span-1 bg-white p-6 sm:p-8 rounded-[2rem] border border-slate-100 shadow-sm hover:shadow-2xl transition-shadow duration-500 relative overflow-hidden group/chart2">
            <div class="absolute top-0 right-0 -mr-16 -mt-16 w-32 h-32 bg-sky-50 rounded-full blur-3xl opacity-50 group-hover/chart2:opacity-100 transition-opacity"></div>
            <div class="flex justify-between items-start sm:items-end mb-6 relative z-10">
                <div>
                    <h3 class="text-xl font-black text-slate-800 tracking-tight">Top Lapangan</h3>
                    <p class="text-xs font-bold text-slate-400 mt-1 uppercase tracking-widest">Bulan Terpilih</p>
                </div>
                <div class="hidden sm:flex w-9 h-9 rounded-xl bg-sky-50 items-center justify-center text-sky-500 shrink-0">
                    <i class="fas fa-chart-pie"></i>
                </div>
            </div>
            <div class="relative h-64 w-full flex items-center justify-center">
                <?php if(empty($chartLapanganData)): ?>
                    <div class="text-center text-slate-400">
                        <i class="fas fa-ghost text-3xl mb-2"></i>
                        <p class="text-xs font-bold uppercase mt-2 tracking-widest">Belum Ada Data</p>
                    </div>
                <?php else: ?>
                    <canvas id="topLapanganChart"></canvas>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Main Content Area -->
    <div class="grid grid-cols-1 gap-8">
        <!-- column: Booking Terbaru -->
        <div class="w-full">
            <div class="bg-white p-8 rounded-[2.5rem] shadow-2xl shadow-slate-200/40 border border-slate-50 h-full overflow-hidden relative group/card">
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-10">
                    <div>
                        <h2 class="text-2xl font-black text-slate-900 tracking-tight flex items-center gap-2">
                            Booking Terbaru 
                            <span class="w-2 h-2 rounded-full bg-indigo-500 animate-pulse"></span>
                        </h2>
                        <p class="text-xs font-semibold text-slate-400 mt-1 uppercase tracking-widest">Update real-time transaksi masuk</p>
                    </div>
                </div>
                
                <div class="overflow-x-auto -mx-4 sm:mx-0 mb-8">
                    <table class="min-w-full">
                        <thead>
                            <tr class="bg-slate-50/80 rounded-2xl overflow-hidden shadow-sm">
                                <th scope="col" class="px-6 py-4 text-left text-[11px] font-black text-slate-400 uppercase tracking-[0.2em] rounded-l-2xl">Data Pelanggan</th>
                                <th scope="col" class="px-6 py-4 text-left text-[11px] font-black text-slate-400 uppercase tracking-[0.2em]">Item</th>
                                <th scope="col" class="px-6 py-4 text-left text-[11px] font-black text-slate-400 uppercase tracking-[0.2em]">Waktu</th>
                                <th scope="col" class="px-6 py-4 text-center text-[11px] font-black text-slate-400 uppercase tracking-[0.2em] whitespace-nowrap rounded-r-2xl">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50/50">
                            <?php $__empty_1 = true; $__currentLoopData = $recentBookings; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $booking): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr class="group hover:bg-indigo-50/20 transition-all duration-500">
                                    <td class="px-4 py-6 whitespace-nowrap">
                                        <div class="flex items-center gap-4">
                                            <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-indigo-500 to-sky-400 flex items-center justify-center text-white font-black text-xs shadow-lg shadow-indigo-100 group-hover:scale-110 transition-transform duration-500">
                                                <?php echo e(strtoupper(substr($booking->user?->name ?? 'N', 0, 2))); ?>

                                            </div>
                                            <div>
                                                <div class="text-[15px] font-black text-slate-800 tracking-tight"><?php echo e($booking->user?->name ?? 'N/A'); ?></div>
                                                <div class="text-[11px] font-bold text-indigo-500/80 mt-0.5">ID #<?php echo e(str_pad($booking->id, 5, '0', STR_PAD_LEFT)); ?></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-6 whitespace-nowrap">
                                        <div class="flex flex-col gap-1">
                                            <span class="text-[13px] font-black text-slate-700 tracking-tight"><?php echo e($booking->lapangan?->name ?? 'N/A'); ?></span>
                                            <span class="text-[10px] font-black text-slate-400 uppercase tracking-tighter">Rp <?php echo e(number_format($booking->total_harga, 0, ',', '.')); ?></span>
                                        </div>
                                    </td>
                                    <td class="px-4 py-6 whitespace-nowrap">
                                        <div class="text-[14px] text-slate-800 font-extrabold tracking-tighter"><?php echo e(\Carbon\Carbon::parse($booking->tanggal_booking)->translatedFormat('d M Y')); ?></div>
                                        <div class="inline-flex items-center gap-1.5 px-2 py-0.5 mt-1 bg-slate-50 rounded-lg text-[9px] text-slate-400 font-black uppercase tracking-widest border border-slate-100">
                                            <i class="far fa-clock"></i> <?php echo e(\Carbon\Carbon::parse($booking->jam_mulai)->format('H:i')); ?> WIB
                                        </div>
                                    </td>
                                    <td class="px-4 py-6 whitespace-nowrap text-center">
                                        <?php
                                            $badgeClass = 'bg-slate-100 text-slate-600 border-slate-200';
                                            if ($booking->status == 'dikonfirmasi' || $booking->status == 'completed' || $booking->status == 'paid') $badgeClass = 'bg-indigo-50 text-indigo-700 border-indigo-200/50 shadow-indigo-50';
                                            if ($booking->status == 'pending' || $booking->status == 'dp_paid' || $booking->status == 'partial') $badgeClass = 'bg-sky-50 text-sky-700 border-sky-200/50 shadow-sky-50';
                                            if ($booking->status == 'rejected' || $booking->status == 'cancelled' || $booking->status == 'failed') $badgeClass = 'bg-rose-50 text-rose-700 border-rose-200/50 shadow-rose-50';
                                        ?>
                                        <span class="inline-flex items-center px-4 py-2 rounded-2xl text-[9px] font-black uppercase tracking-[0.1em] border shadow-sm transition-all duration-300 <?php echo e($badgeClass); ?>">
                                            <?php echo e(['completed' => 'Selesai', 'paid' => 'Lunas', 'pending' => 'Menunggu', 'dp_paid' => 'DP Lunas', 'rejected' => 'Ditolak', 'cancelled' => 'Batal', 'dikonfirmasi' => 'Confirm'][$booking->status] ?? ucfirst(str_replace('_', ' ', $booking->status))); ?>

                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr>
                                    <td colspan="4" class="px-4 py-20 text-center">
                                        <div class="flex flex-col items-center">
                                            <div class="w-20 h-20 rounded-full bg-slate-50 flex items-center justify-center mb-6 border border-slate-100">
                                                <i class="fas fa-ghost text-3xl text-slate-200"></i>
                                            </div>
                                            <p class="text-sm font-black uppercase tracking-widest text-slate-400">Belum ada booking terbaru</p>
                                        </div>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                
                <?php if(count($recentBookings) > 0): ?>
                    <div class="mt-4">
                        <a href="<?php echo e(route('owner.bookings.index')); ?>" class="group/btn w-full py-4 bg-white text-slate-900 text-[11px] font-black uppercase tracking-widest rounded-3xl hover:bg-slate-900 hover:text-white transition-all duration-500 text-center border-2 border-slate-100 shadow-xl shadow-slate-200/20 flex items-center justify-center gap-3">
                            <span>Buka Daftar Booking Lengkap</span>
                            <svg class="w-4 h-4 transform group-hover/btn:translate-x-2 transition-transform duration-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    </div>
    </div>

    <?php $__env->startPush('scripts'); ?>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Data Pendapatan
            const revenueCtx = document.getElementById('revenueChart');
            if (revenueCtx) {
                new Chart(revenueCtx, {
                    type: 'line',
                    data: {
                        labels: <?php echo json_encode($revenueChartLabels ?? [], 15, 512) ?>,
                        datasets: [{
                            label: 'Pendapatan (Rp)',
                            data: <?php echo json_encode($revenueChartData ?? [], 15, 512) ?>,
                            borderColor: '#4f46e5', // indigo-600
                            backgroundColor: 'rgba(79, 70, 229, 0.1)',
                            borderWidth: 3,
                            pointBackgroundColor: '#ffffff',
                            pointBorderColor: '#4f46e5',
                            pointBorderWidth: 2,
                            pointRadius: 4,
                            pointHoverRadius: 6,
                            fill: true,
                            tension: 0.4
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false },
                            tooltip: {
                                backgroundColor: '#1e293b',
                                padding: 12,
                                titleFont: { size: 13, family: 'sans-serif' },
                                bodyFont: { size: 14, weight: 'bold', family: 'sans-serif' },
                                callbacks: {
                                    label: function(context) {
                                        return 'Rp ' + context.parsed.y.toLocaleString('id-ID');
                                    }
                                }
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                grid: { color: '#f1f5f9', drawBorder: false },
                                ticks: { 
                                    font: { family: 'sans-serif', size: 11 },
                                    color: '#94a3b8',
                                    callback: function(value) {
                                        if (value >= 1000000) return 'Rp ' + (value / 1000000) + 'M';
                                        if (value >= 1000) return 'Rp ' + (value / 1000) + 'k';
                                        return value;
                                    }
                                }
                            },
                            x: {
                                grid: { display: false, drawBorder: false },
                                ticks: { font: { family: 'sans-serif', size: 11 }, color: '#94a3b8' }
                            }
                        }
                    }
                });
            }

            // Data Top Lapangan
            const topLapanganCtx = document.getElementById('topLapanganChart');
            const topLapanganData = <?php echo json_encode($chartLapanganData ?? [], 15, 512) ?>;
            
            if (topLapanganCtx && topLapanganData.length > 0) {
                new Chart(topLapanganCtx, {
                    type: 'doughnut',
                    data: {
                        labels: <?php echo json_encode($chartLapanganLabels ?? [], 15, 512) ?>,
                        datasets: [{
                            data: topLapanganData,
                            backgroundColor: ['#4f46e5', '#0ea5e9', '#10b981', '#f59e0b', '#f43f5e'],
                            borderWidth: 0,
                            hoverOffset: 4
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '70%',
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: {
                                    padding: 20,
                                    usePointStyle: true,
                                    pointStyle: 'circle',
                                    font: { family: 'sans-serif', size: 11 },
                                    color: '#64748b'
                                }
                            },
                            tooltip: {
                                backgroundColor: '#1e293b',
                                padding: 12,
                                bodyFont: { size: 14, weight: 'bold', family: 'sans-serif' },
                                callbacks: {
                                    label: function(context) {
                                        return ' ' + context.parsed + ' Booking';
                                    }
                                }
                            }
                        }
                    }
                });
            }
        });
    </script>
    <?php $__env->stopPush(); ?>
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
<?php /**PATH C:\laragon\www\hantumalam\resources\views/owner/dashboard.blade.php ENDPATH**/ ?>