<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

    <title><?php echo e(config('app.name', 'lapango')); ?> - Owner</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Scripts -->
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

    <style>
        .sidebar-link-active {
            background: linear-gradient(90deg, theme('colors.sky.500'), theme('colors.cyan.400'));
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }
    </style>
</head>
<body class="font-sans antialiased bg-slate-100">
    <div x-data="{ sidebarOpen: false }" class="relative min-h-screen md:flex">
        <!-- Mobile menu button -->
        <div class="bg-slate-900 text-gray-100 flex justify-between md:hidden">
            <a href="<?php echo e(route('owner.dashboard')); ?>" class="block p-4 text-white font-bold">lapango Owner</a>
            <button @click="sidebarOpen = !sidebarOpen" class="p-4 focus:outline-none focus:bg-slate-800">
                <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
        </div>

        <!-- Sidebar -->
        <aside
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
            class="absolute inset-y-0 left-0 bg-slate-900 text-gray-400 w-64 space-y-6 py-7 px-4 transform md:relative md:translate-x-0 transition-transform duration-300 ease-in-out z-30 shadow-lg"
        >
            <!-- Logo -->
            <a href="<?php echo e(route('owner.dashboard')); ?>" class="flex items-center space-x-2 text-white px-4">
                <span class="text-2xl font-extrabold">Lapango</span>
            </a>

            <nav class="space-y-2">
                <?php
                    $navLinks = [
                        ['name' => 'Dashboard', 'route' => 'owner.dashboard', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />', 'notification_key' => null],
                        ['name' => 'Lapangan Saya', 'route' => 'owner.lapangan.index', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h6m-6 4h6m-6 4h6" />', 'notification_key' => null],
                        ['name' => 'Jadwal & Jam (FIXED)', 'route' => 'owner.jadwal.index', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />', 'notification_key' => null],
                        ['name' => 'Ulasan Pelanggan', 'route' => 'owner.reviews.index', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" />', 'notification_key' => null],
                        ['name' => 'Booking Masuk', 'route' => 'owner.bookings.index', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />', 'notification_key' => 'pending_bookings'],
                        ['name' => 'Keuangan', 'route' => 'owner.keuangan.index', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M6 3.75A2.25 2.25 0 018.25 6v.75h7.5a2.25 2.25 0 012.25 2.25v7.5a2.25 2.25 0 01-2.25 2.25h-12a2.25 2.25 0 01-2.25-2.25v-7.5A2.25 2.25 0 016 3.75zm0 12a.75.75 0 00-.75.75v2.25c0 .414.336.75.75.75h12a.75.75 0 00.75-.75v-2.25a.75.75 0 00-.75-.75h-12zm6-3.75a.75.75 0 01.75-.75h3.75a.75.75 0 010 1.5H12.75a.75.75 0 01-.75-.75z" />', 'notification_key' => null],
                        ['name' => 'Laporan', 'route' => 'owner.laporan.index', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />', 'notification_key' => null],
                        ['name' => 'Profil', 'route' => 'owner.profile.edit', 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />', 'notification_key' => null]
                    ];
                ?>

                <?php $__currentLoopData = $navLinks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $link): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                        $isActive = Route::has($link['route']) && request()->routeIs($link['route'].'*');
                    ?>
                    <a href="<?php echo e(Route::has($link['route']) ? route($link['route']) : '#'); ?>"
                       class="flex items-center justify-between py-3 px-4 rounded-lg transition-colors duration-200 <?php echo e($isActive ? 'sidebar-link-active text-white' : 'hover:bg-slate-800'); ?>">
                        <div class="flex items-center space-x-3">
                            <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <?php echo $link['icon']; ?>

                            </svg>
                            <span class="font-medium"><?php echo e($link['name']); ?></span>
                        </div>
                        <?php if($link['notification_key'] && isset($notification_counts[$link['notification_key']]) && $notification_counts[$link['notification_key']] > 0): ?>
                            <span class="h-6 w-6 flex items-center justify-center rounded-full bg-red-600 text-xs font-bold text-white"><?php echo e($notification_counts[$link['notification_key']]); ?></span>
                        <?php endif; ?>
                    </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </nav>
        </aside>

        <!-- Main content -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <header class="flex justify-between items-center p-4 bg-white shadow-sm">
                <div class="flex items-center">
                    <button @click="sidebarOpen = true" class="text-gray-500 focus:outline-none md:hidden">
                        <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                    <h1 class="text-2xl font-semibold text-gray-800 ml-2"><?php echo e($header ?? ''); ?></h1>
                </div>

                <div class="flex items-center space-x-4">
                    <!-- Notifications Dropdown -->
                    <div x-data="{ 
                            notificationOpen: false,
                            notification_count: <?php echo e($notification_count ?? 0); ?>,
                            markAllAsRead() {
                                this.notificationOpen = !this.notificationOpen;
                                if (this.notification_count > 0) {
                                    fetch('<?php echo e(route('notifications.markAllAsRead')); ?>', {
                                        method: 'POST',
                                        headers: {
                                            'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content,
                                            'Accept': 'application/json'
                                        }
                                    }).then(response => {
                                        if (response.ok) {
                                            this.notification_count = 0;
                                        }
                                    });
                                }
                            }
                         }" 
                         class="relative">
                        <button @click="markAllAsRead()" class="relative p-2 rounded-full hover:bg-gray-100 text-gray-600 focus:outline-none">
                            <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0" />
                            </svg>
                            <template x-if="notification_count > 0">
                                <span class="absolute top-0 right-0 h-4 w-4 bg-red-600 text-white text-xs rounded-full flex items-center justify-center" x-text="notification_count"></span>
                            </template>
                        </button>
                        <div x-show="notificationOpen"
                             @click.away="notificationOpen = false"
                             x-transition:enter="transition ease-out duration-100"
                             x-transition:enter-start="transform opacity-0 scale-95"
                             x-transition:enter-end="transform opacity-100 scale-100"
                             x-transition:leave="transition ease-in duration-75"
                             x-transition:leave-start="transform opacity-100 scale-100"
                             x-transition:leave-end="transform opacity-0 scale-95"
                             class="absolute right-0 mt-2 w-80 bg-white rounded-md shadow-xl z-20"
                             style="display: none;">
                            <div class="p-4 border-b">
                                <h3 class="font-medium text-gray-800">Notifikasi</h3>
                            </div>
                            <div class="max-h-80 overflow-y-auto">
                                <?php if(isset($notifications) && $notifications->count() > 0): ?>
                                    <?php $__currentLoopData = $notifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notification): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div class="flex items-start p-4 border-b hover:bg-gray-50">
                                            <div class="flex-grow">
                                                <p class="font-semibold text-gray-800"><?php echo e(data_get($notification->data, 'title', 'Notifikasi')); ?></p>
                                                <p class="text-sm text-gray-600"><?php echo e(data_get($notification->data, 'message', 'Pemberitahuan baru.')); ?></p>
                                                <p class="text-xs text-gray-400 mt-1"><?php echo e($notification->created_at->diffForHumans()); ?></p>
                                            </div>
                                            <form method="POST" action="<?php echo e(route('notifications.destroy', $notification->id)); ?>" class="ml-2">
                                                <?php echo csrf_field(); ?>
                                                <?php echo method_field('DELETE'); ?>
                                                <button type="submit" class="text-gray-400 hover:text-red-600 focus:outline-none">
                                                    <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20"><path d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" fill-rule="evenodd"></path></svg>
                                                </button>
                                            </form>
                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                <?php else: ?>
                                    <p class="p-4 text-center text-gray-500">Tidak ada notifikasi baru</p>
                                <?php endif; ?>
                            </div>
                             <?php if(isset($notifications) && $notifications->count() > 0): ?>
                            <div class="p-2 border-t">
                                <a href="#" onclick="event.preventDefault(); document.getElementById('mark-all-read-form').submit();" class="w-full text-center block px-4 py-2 text-sm text-blue-600 hover:bg-gray-100 rounded">Tandai semua sudah dibaca</a>
                                <form id="mark-all-read-form" method="POST" action="<?php echo e(route('notifications.markAllAsRead')); ?>" style="display: none;">
                                    <?php echo csrf_field(); ?>
                                </form>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- User Dropdown -->
                    <div x-data="{ dropdownOpen: false }" class="relative">
                        <button @click="dropdownOpen = !dropdownOpen" class="flex items-center space-x-2 relative focus:outline-none p-2 rounded-full hover:bg-gray-100 transition-colors">
                            <span class="font-medium text-gray-700 hidden sm:block"><?php echo e(Auth::user()->name); ?></span>
                            <svg class="h-5 w-5 text-gray-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>

                        <div x-show="dropdownOpen"
                             @click.away="dropdownOpen = false"
                             x-transition:enter="transition ease-out duration-100"
                             x-transition:enter-start="transform opacity-0 scale-95"
                             x-transition:enter-end="transform opacity-100 scale-100"
                             x-transition:leave="transition ease-in duration-75"
                             x-transition:leave-start="transform opacity-100 scale-100"
                             x-transition:leave-end="transform opacity-0 scale-95"
                             class="absolute right-0 mt-2 w-48 bg-white rounded-md overflow-hidden shadow-xl z-10"
                             style="display: none;">
                            <a href="<?php echo e(route('profile.edit')); ?>" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Profil</a>
                            <!-- Logout Form -->
                            <form method="POST" action="<?php echo e(route('logout')); ?>" class="w-full">
                                <?php echo csrf_field(); ?>
                                <button type="submit" class="w-full text-left block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    Keluar
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>
            
            <!-- Main content -->
            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-slate-100 p-8">
                <?php if (isset($component)) { $__componentOriginalbb0843bd48625210e6e530f88101357e = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalbb0843bd48625210e6e530f88101357e = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.flash-message','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('flash-message'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalbb0843bd48625210e6e530f88101357e)): ?>
<?php $attributes = $__attributesOriginalbb0843bd48625210e6e530f88101357e; ?>
<?php unset($__attributesOriginalbb0843bd48625210e6e530f88101357e); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalbb0843bd48625210e6e530f88101357e)): ?>
<?php $component = $__componentOriginalbb0843bd48625210e6e530f88101357e; ?>
<?php unset($__componentOriginalbb0843bd48625210e6e530f88101357e); ?>
<?php endif; ?>
                <?php echo e($slot); ?>

            </main>
        </div>
    </div>
    
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\laragon\www\hantumalam\resources\views/layouts/owner.blade.php ENDPATH**/ ?>