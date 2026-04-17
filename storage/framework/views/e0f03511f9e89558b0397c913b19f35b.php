

<?php $__env->startSection('title', 'Dashboard'); ?>

<?php $__env->startSection('content'); ?>
<div class="p-6" x-data="adminDashboardPage()" x-init="initPage()">
    <!-- Loading Overlay -->
    <div x-show="loading" class="fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center" x-cloak>
        <div class="bg-white rounded-xl p-8 flex flex-col items-center">
            <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-indigo-600 mb-4"></div>
            <p class="text-gray-700">Memuat data dashboard...</p>
        </div>
    </div>

    <!-- Quick Stats Cards (Ukuran Lebih Kecil, Tema Tetap Asli) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        
        <div class="bg-gradient-to-br from-blue-500 to-blue-600 text-white rounded-xl shadow-md p-4 flex justify-between items-center transform hover:-translate-y-1 transition-transform duration-300">
            <div>
                <p class="text-sm font-medium opacity-80 uppercase tracking-wider">Total Owner</p>
                <p class="text-2xl font-black mt-1" x-text="formatNumber(stats.totalOwner)"></p>
            </div>
            <div class="bg-white bg-opacity-20 p-2 rounded-lg">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
            </div>
        </div>

        
        <div class="bg-gradient-to-br from-green-500 to-green-600 text-white rounded-xl shadow-md p-4 flex justify-between items-center transform hover:-translate-y-1 transition-transform duration-300">
            <div>
                <p class="text-sm font-medium opacity-80 uppercase tracking-wider">Total Lapangan</p>
                <p class="text-2xl font-black mt-1" x-text="formatNumber(stats.totalLapangan)"></p>
            </div>
            <div class="bg-white bg-opacity-20 p-2 rounded-lg">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
            </div>
        </div>

        
        <div class="bg-gradient-to-br from-purple-500 to-purple-600 text-white rounded-xl shadow-md p-4 flex justify-between items-center transform hover:-translate-y-1 transition-transform duration-300">
            <div>
                <p class="text-sm font-medium opacity-80 uppercase tracking-wider">Total Booking</p>
                <p class="text-2xl font-black mt-1" x-text="formatNumber(stats.totalBooking)"></p>
            </div>
            <div class="bg-white bg-opacity-20 p-2 rounded-lg">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
            </div>
        </div>

        
        <div class="bg-gradient-to-br from-orange-500 to-orange-600 text-white rounded-xl shadow-md p-4 flex justify-between items-center transform hover:-translate-y-1 transition-transform duration-300">
            <div>
                <p class="text-sm font-medium opacity-80 uppercase tracking-wider">Total Transaksi</p>
                <p class="text-2xl font-black mt-1" x-text="formatCurrency(stats.totalTransaksi)"></p>
            </div>
            <div class="bg-white bg-opacity-20 p-2 rounded-lg">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v.01M12 6v-1m0-1v-1m-1 11h2M3 12h18M3 12a9 9 0 0018 0H3z"></path></svg>
            </div>
        </div>
    </div>

    <!-- Charts and Recent Activities -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2 space-y-8">
            <!-- Weekly Booking Chart -->
            <div class="bg-white p-6 rounded-xl shadow-lg border border-slate-100">
                <h2 class="text-xl font-semibold text-slate-700 mb-4">Statistik Booking Mingguan</h2>
                <div class="h-80">
                    <canvas id="bookingChart"></canvas>
                </div>
            </div>

            <!-- Popular Lapangan (High-End Ranking Design) -->
            <div class="bg-white p-8 rounded-3xl shadow-xl border border-slate-50 relative overflow-hidden">
                
                <div class="absolute -top-24 -right-24 w-48 h-48 bg-indigo-500/5 rounded-full blur-3xl"></div>
                
                <div class="flex justify-between items-center mb-10 relative z-10">
                    <div>
                        <h2 class="text-2xl font-black text-slate-900 tracking-tight">Lapangan Terpopuler</h2>
                        <p class="text-xs text-slate-400 font-bold mt-1 uppercase tracking-widest">Analitik performa item</p>
                    </div>
                    <div class="flex -space-x-2">
                        <div class="w-8 h-8 rounded-full border-2 border-white bg-amber-100 flex items-center justify-center text-amber-600 shadow-sm"><i class="fas fa-crown text-[10px]"></i></div>
                        <div class="w-8 h-8 rounded-full border-2 border-white bg-slate-100 flex items-center justify-center text-slate-600 shadow-sm"><i class="fas fa-medal text-[10px]"></i></div>
                    </div>
                </div>

                <div class="space-y-5 relative z-10">
                    <?php $__currentLoopData = $popularLapangans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $lapangan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="group relative flex items-center p-5 bg-slate-50/50 hover:bg-white rounded-[2rem] border border-transparent hover:border-indigo-100 hover:shadow-2xl hover:shadow-indigo-100/50 transition-all duration-500">
                            
                            <div class="flex-shrink-0 w-12 h-12 flex items-center justify-center rounded-2xl font-black text-xl shadow-sm border transition-transform group-hover:scale-110 group-hover:rotate-6
                                <?php echo e($index == 0 ? 'bg-gradient-to-br from-amber-300 to-orange-400 text-white border-amber-200' : ''); ?>

                                <?php echo e($index == 1 ? 'bg-gradient-to-br from-slate-200 to-slate-400 text-slate-700 border-slate-300' : ''); ?>

                                <?php echo e($index == 2 ? 'bg-gradient-to-br from-orange-200 to-orange-400 text-orange-800 border-orange-200' : ''); ?>

                                <?php echo e($index > 2 ? 'bg-white text-slate-400 border-slate-100' : ''); ?>">
                                <?php if($index == 0): ?>
                                    <i class="fas fa-crown text-sm absolute -top-2 -left-1 -rotate-12 text-amber-500 filter drop-shadow"></i>
                                <?php endif; ?>
                                <?php echo e($index + 1); ?>

                            </div>

                            
                            <div class="ml-5 flex-grow">
                                <div class="flex items-center gap-2">
                                    <h3 class="text-[15px] font-black text-slate-800 group-hover:text-indigo-600 transition-colors tracking-tight"><?php echo e($lapangan->name); ?></h3>
                                    <span class="px-2 py-0.5 text-[8px] font-black bg-indigo-50 text-indigo-500 rounded-lg border border-indigo-100/50 uppercase tracking-tighter"><?php echo e($lapangan->type); ?></span>
                                </div>
                                <div class="flex items-center mt-1 text-[11px] text-slate-400 font-bold tracking-tight">
                                    <div class="w-4 h-4 rounded-full bg-slate-200 flex items-center justify-center mr-1.5 overflow-hidden">
                                        <img src="https://ui-avatars.com/api/?name=<?php echo e(urlencode($lapangan->owner->name ?? 'N')); ?>&background=E2E8F0&color=64748B" class="w-full h-full object-cover">
                                    </div>
                                    <span class="text-slate-500 group-hover:text-slate-700 transition-colors"><?php echo e($lapangan->owner->name ?? 'N/A'); ?></span>
                                </div>
                            </div>

                            
                            <div class="text-right flex flex-col items-end min-w-[80px]">
                                <div class="flex items-baseline gap-1">
                                    <span class="text-xl font-black text-slate-900 leading-none"><?php echo e($lapangan->bookings_count); ?></span>
                                    <span class="text-[9px] font-black text-slate-400 uppercase tracking-widest leading-none">Book</span>
                                </div>
                                
                                
                                <div class="mt-2 w-16 h-1.5 bg-slate-100 rounded-full overflow-hidden border border-slate-200/50 p-[1px]">
                                    <?php
                                        $maxBooking = $popularLapangans->first()->bookings_count ?? 1;
                                        $width = $maxBooking > 0 ? ($lapangan->bookings_count / $maxBooking) * 100 : 0;
                                        $barColor = $index == 0 ? 'from-amber-400 to-orange-500' : ($index == 1 ? 'from-slate-400 to-slate-600' : 'from-indigo-400 to-indigo-600');
                                    ?>
                                    <div class="h-full bg-gradient-to-r <?php echo e($barColor); ?> rounded-full transition-all duration-1000 delay-300 shadow-[0_0_8px_rgba(79,70,229,0.3)]" style="width: <?php echo e($width); ?>%"></div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </div>

        <!-- Recent Activities (Timeline Design) -->
        <div class="bg-white p-6 rounded-xl shadow-lg border border-slate-100 relative group/card">
            <div class="mb-8">
                <h2 class="text-xl font-black text-slate-800 tracking-tight">Aktivitas Terbaru</h2>
                <p class="text-[10px] font-bold text-slate-400 mt-1 uppercase tracking-widest">Update sistem terakhir</p>
            </div>

            <div class="space-y-6 relative pb-16">
                <!-- Vertical Timeline Line -->
                <div class="absolute left-6 top-0 bottom-20 w-1 bg-gradient-to-b from-indigo-100 via-slate-50 to-transparent rounded-full -z-0"></div>
                
                <?php $__empty_1 = true; $__currentLoopData = $recentActivities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $activity): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="relative flex items-start gap-4 z-10 group/item">
                        <!-- Timeline Icon -->
                        <div class="flex-shrink-0 w-12 h-12 rounded-2xl bg-white border-2 border-slate-50 shadow-lg flex items-center justify-center transition-all duration-500 group-hover/item:scale-110 group-hover/item:rotate-6
                            <?php echo e($activity['color'] == 'indigo' ? 'text-indigo-600' : 'text-emerald-600'); ?>">
                            <?php if($index == 0): ?>
                                <div class="absolute -top-1 -right-1 w-3 h-3 bg-indigo-500 rounded-full border-2 border-white animate-ping"></div>
                            <?php endif; ?>
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <?php echo $activity['icon']; ?>

                            </svg>
                        </div>

                        <!-- Content Body -->
                        <div class="flex-grow">
                            <div class="bg-slate-50/40 p-4 rounded-2xl border border-transparent hover:bg-white hover:border-slate-100 hover:shadow-xl transition-all duration-500">
                                <div class="flex justify-between items-start mb-1">
                                    <p class="text-[13px] font-black text-slate-800 tracking-tight leading-none"><?php echo e($activity['title']); ?></p>
                                    <span class="flex-shrink-0 text-[8px] font-black uppercase tracking-widest text-indigo-500 bg-indigo-50 px-2 py-1 rounded-md border border-indigo-100/50">
                                        <?php echo e($activity['time']->diffForHumans()); ?>

                                    </span>
                                </div>
                                <p class="text-[11px] font-bold text-slate-400 leading-relaxed"><?php echo e($activity['desc']); ?></p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="text-center py-10">
                        <p class="text-sm text-slate-400 italic">Belum ada aktivitas baru.</p>
                    </div>
                <?php endif; ?>
            </div>

            
            <?php if(count($recentActivities) > 0): ?>
                <div class="absolute bottom-6 left-6 right-6">
                    <a href="<?php echo e(route('admin.activities.index')); ?>" class="group/btn w-full py-4 bg-white text-indigo-600 text-[11px] font-black uppercase tracking-widest rounded-2xl hover:bg-slate-900 hover:text-white transition-all duration-500 text-center flex items-center justify-center gap-3 shadow-xl border-2 border-indigo-50 shadow-indigo-100/30">
                        <span>Buka Riwayat Aktivitas</span>
                        <svg class="w-4 h-4 transform group-hover/btn:translate-x-2 transition-transform duration-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    function adminDashboardPage() {
        return {
            loading: true,
            stats: {
                totalOwner: <?php echo e($stats['totalOwner'] ?? 0); ?>,
                totalLapangan: <?php echo e($stats['totalLapangan'] ?? 0); ?>,
                totalBooking: <?php echo e($stats['totalBooking'] ?? 0); ?>,
                totalTransaksi: <?php echo e($stats['totalTransaksi'] ?? 0); ?>

            },
            chartLabels: <?php echo json_encode($chartLabels, 15, 512) ?>,
            chartData: <?php echo json_encode($chartData, 15, 512) ?>,

            initPage() {
                this.loadStats();
                this.initChart();
            },

            async loadStats() {
                try {
                    const response = await fetch(`<?php echo e(route('admin.dashboard')); ?>?stats_only=true`, {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    });
                    const data = await response.json();
                    if (data.success) {
                        this.stats = data.stats;
                        // Optional: Update chart dynamically if data changed
                    }
                } catch (error) {
                    console.error('Error loading dashboard stats:', error);
                } finally {
                    this.loading = false;
                }
            },

            formatNumber(value) {
                return value.toLocaleString('id-ID');
            },

            formatCurrency(value) {
                return new Intl.NumberFormat('id-ID', {
                    style: 'currency',
                    currency: 'IDR',
                    minimumFractionDigits: 0,
                    maximumFractionDigits: 0
                }).format(value);
            },
            
            initChart() {
                const canvas = document.getElementById('bookingChart');
                if (canvas) {
                    const ctx = canvas.getContext('2d');
                    
                    // Membuat Gradasi untuk area bawah garis
                    const gradient = ctx.createLinearGradient(0, 0, 0, 400);
                    gradient.addColorStop(0, 'rgba(79, 70, 229, 0.4)');   // Indigo pekat di atas
                    gradient.addColorStop(1, 'rgba(79, 70, 229, 0.0)');   // Transparan di bawah

                    new Chart(ctx, {
                        type: 'line',
                        data: {
                            labels: this.chartLabels,
                            datasets: [{
                                label: 'Jumlah Booking',
                                data: this.chartData,
                                fill: true,
                                backgroundColor: gradient,
                                borderColor: '#4F46E5',
                                borderWidth: 3,
                                pointBackgroundColor: '#4F46E5',
                                pointBorderColor: '#fff',
                                pointBorderWidth: 2,
                                pointRadius: 5,
                                pointHoverRadius: 8,
                                pointHoverBackgroundColor: '#4F46E5',
                                pointHoverBorderColor: '#fff',
                                pointHoverBorderWidth: 3,
                                tension: 0.4, // Membuat garis melengkung halus
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: {
                                    display: false // Sembunyikan label dataset
                                },
                                tooltip: {
                                    backgroundColor: '#1e293b', // Warna slate gelap untuk tooltip
                                    padding: 12,
                                    titleFont: { size: 14, weight: 'bold' },
                                    bodyFont: { size: 13 },
                                    displayColors: false,
                                    callbacks: {
                                        label: function(context) {
                                            return ` ${context.parsed.y} Booking Terjadi`;
                                        }
                                    }
                                }
                            },
                            scales: {
                                x: {
                                    grid: {
                                        display: false // Hapus garis grid vertikal
                                    },
                                    ticks: {
                                        font: { size: 12, weight: '500' },
                                        color: '#64748b'
                                    }
                                },
                                y: {
                                    beginAtZero: true,
                                    border: {
                                        dash: [5, 5] // Garis putus-putus untuk sumbu Y
                                    },
                                    grid: {
                                        color: '#f1f5f9' // Warna grid horizontal sangat tipis
                                    },
                                    ticks: {
                                        stepSize: 1,
                                        font: { size: 12 },
                                        color: '#64748b',
                                        padding: 10
                                    }
                                }
                            },
                            interaction: {
                                intersect: false,
                                mode: 'index',
                            },
                        }
                    });
                }
            }
        };
    }
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\hantumalam\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>