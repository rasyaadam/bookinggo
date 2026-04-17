<!DOCTYPE html>
<html lang="en" class="antialiased">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'Lapango Admin'); ?></title>

    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <style>
        .active-nav-link {
            background-image: linear-gradient(to right, #4f46e5, #6366f1); /* bg-indigo-600 to bg-indigo-500 */
            box-shadow: 0 4px 6px -1px rgba(79, 70, 229, 0.5), 0 2px 4px -2px rgba(79, 70, 229, 0.5);
        }
        .active-nav-link span, .active-nav-link svg {
            color: white;
        }
        [x-cloak] { display: none !important; }
    </style>
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body class="bg-gray-100 font-sans">

    <div x-data="{ sidebarOpen: false }" class="flex h-screen bg-slate-100">
        <!-- Sidebar -->
        <aside 
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" 
            class="fixed inset-y-0 left-0 z-30 w-64 bg-slate-800 text-gray-300 transform transition-transform duration-300 ease-in-out lg:translate-x-0 lg:static lg:inset-0">
            
            <!-- Logo -->
            <div class="flex items-center justify-center p-6 bg-slate-900">
                <a href="<?php echo e(route('admin.dashboard')); ?>" class="text-white text-2xl font-bold tracking-wider">
                    Lapango
                </a>
            </div>

            <!-- User Profile -->
            <?php if(auth()->guard()->check()): ?>
            <div class="px-4 py-4 mt-2">
                <div class="flex items-center">
                    <img class="h-10 w-10 rounded-full object-cover" src="https://ui-avatars.com/api/?name=<?php echo e(urlencode(Auth::user()->name)); ?>&color=FFFFFF&background=4f46e5" alt="User Avatar">
                    <div class="ml-3">
                        <p class="text-sm font-semibold text-white"><?php echo e(Auth::user()->name); ?></p>
                        <p class="text-xs text-slate-400"><?php echo e(Auth::user()->role); ?></p>
                    </div>
                </div>
            </div>
            <?php endif; ?>
            
            <!-- Navigation -->
            <nav class="mt-4 flex-1">
                <a href="<?php echo e(route('admin.dashboard')); ?>" class="flex items-center mt-2 py-2.5 px-6 rounded-lg text-sm transition duration-200 hover:bg-slate-700 <?php echo e(request()->is('admin/dashboard*') ? 'active-nav-link' : ''); ?>">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                    <span class="mx-3 font-medium">Dashboard</span>
                </a>
                <a href="<?php echo e(route('admin.owners.index')); ?>" class="flex items-center mt-2 py-2.5 px-6 rounded-lg text-sm transition duration-200 hover:bg-slate-700 <?php echo e(request()->is('admin/owners*') ? 'active-nav-link' : ''); ?>">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    <span class="mx-3 font-medium">Kelola Owner</span>
                </a>
                <a href="<?php echo e(route('admin.users.index')); ?>" class="flex items-center mt-2 py-2.5 px-6 rounded-lg text-sm transition duration-200 hover:bg-slate-700 <?php echo e(request()->is('admin/users*') ? 'active-nav-link' : ''); ?>">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                    <span class="mx-3 font-medium">Kelola User</span>
                </a>
                <a href="<?php echo e(route('admin.lapangan.index')); ?>" class="flex items-center mt-2 py-2.5 px-6 rounded-lg text-sm transition duration-200 hover:bg-slate-700 <?php echo e(request()->is('admin/verifikasi-lapangan*') ? 'active-nav-link' : ''); ?>">
                   <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                    <span class="mx-3 font-medium">Verifikasi Lapangan</span>
                    
                    
                    <?php if(isset($pendingFieldsCount) && $pendingFieldsCount > 0): ?>
                        <span class="ml-auto inline-flex items-center justify-center px-2 py-1 text-xs font-bold leading-none text-white bg-red-600 rounded-full shadow-lg animate-pulse">
                            <?php echo e($pendingFieldsCount); ?>

                        </span>
                    <?php endif; ?>
                </a>
                <a href="<?php echo e(route('admin.bookings.index')); ?>" class="flex items-center mt-2 py-2.5 px-6 rounded-lg text-sm transition duration-200 hover:bg-slate-700 <?php echo e(request()->routeIs('admin.bookings.index') ? 'active-nav-link' : ''); ?>">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                    <span class="mx-3 font-medium">Rekapan Owner</span>
                </a>
                <a href="<?php echo e(route('admin.bookings.transactions')); ?>" class="flex items-center mt-2 py-2.5 px-6 rounded-lg text-sm transition duration-200 hover:bg-slate-700 <?php echo e(request()->routeIs('admin.bookings.transactions') ? 'active-nav-link' : ''); ?>">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    <span class="mx-3 font-medium">Semua Transaksi</span>
                </a>

            </nav>
        </aside>

        <!-- Main content -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Top navbar -->
            <header class="flex justify-between items-center p-4 bg-white border-b border-gray-200">
                <div class="flex items-center">
                    <button @click="sidebarOpen = true" class="text-gray-500 focus:outline-none lg:hidden">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M4 6H20M4 12H20M4 18H11Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                        </svg>
                    </button>
                    <h1 class="text-xl font-semibold text-gray-800 ml-4"><?php echo $__env->yieldContent('title'); ?></h1>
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
                                                <p class="text-sm text-gray-600"><?php echo e(data_get($notification->data, 'message', 'Anda memiliki notifikasi baru.')); ?></p>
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
                                <a href="#" onclick="event.preventDefault(); document.getElementById('mark-all-read-form-admin').submit();" class="w-full text-center block px-4 py-2 text-sm text-blue-600 hover:bg-gray-100 rounded">Tandai semua sudah dibaca</a>
                                <form id="mark-all-read-form-admin" method="POST" action="<?php echo e(route('notifications.markAllAsRead')); ?>" style="display: none;">
                                    <?php echo csrf_field(); ?>
                                </form>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <?php if(auth()->guard()->check()): ?>
                    <div x-data="{ dropdownOpen: false }" class="relative">
                        <button @click="dropdownOpen = !dropdownOpen" class="relative block h-9 w-9 rounded-full overflow-hidden border-2 border-gray-300 focus:outline-none focus:border-indigo-500">
                            <img class="h-full w-full object-cover" src="https://ui-avatars.com/api/?name=<?php echo e(urlencode(Auth::user()->name)); ?>&color=FFFFFF&background=4f46e5" alt="Your avatar">
                        </button>
                        <div x-show="dropdownOpen" @click.away="dropdownOpen = false" class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-xl z-20" x-cloak>
                            <a href="<?php echo e(route('profile.edit')); ?>" class="block px-4 py-2 text-sm text-gray-700 hover:bg-indigo-600 hover:text-white">Profil</a>
                            <form method="POST" action="<?php echo e(route('logout')); ?>">
                                <?php echo csrf_field(); ?>
                                <a href="<?php echo e(route('logout')); ?>" onclick="event.preventDefault(); this.closest('form').submit();" class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-indigo-600 hover:text-white">
                                    Keluar
                                </a>
                            </form>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
            </header>

            <main class="flex-1 overflow-x-hidden overflow-y-auto">
                <div class="container mx-auto px-6 py-8">
                    <?php echo $__env->yieldContent('content'); ?>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\laragon\www\hantumalam\resources\views/layouts/admin.blade.php ENDPATH**/ ?>