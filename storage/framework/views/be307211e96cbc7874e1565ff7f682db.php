<table class="min-w-full divide-y divide-gray-200">
    <thead class="bg-gray-50">
        <tr>
            <th class="px-6 py-3 text-left">
                <input type="checkbox" 
                       @click="toggleSelectAll()"
                       :checked="selectedOwners.length === owners.data.length && owners.data.length > 0"
                       class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
            </th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Owner</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kontak</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Lapangan</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Bergabung</th>
            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
        </tr>
    </thead>
    <tbody class="bg-white divide-y divide-gray-200">
        <?php $__empty_1 = true; $__currentLoopData = $owners; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $owner): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr class="hover:bg-gray-50 transition-colors">
            <!-- Checkbox -->
            <td class="px-6 py-4 whitespace-nowrap">
                <input type="checkbox" 
                       value="<?php echo e($owner->id); ?>"
                       @change="toggleOwnerSelection(<?php echo e($owner->id); ?>)"
                       :checked="selectedOwners.includes(<?php echo e($owner->id); ?>)"
                       class="owner-checkbox rounded border-gray-300 text-indigo-600 focus:ring-indigo-500">
            </td>
            
            <!-- Owner Info -->
            <td class="px-6 py-4 whitespace-nowrap">
                <div class="flex items-center">
                    <?php
                        $colors = ['bg-indigo-500', 'bg-pink-500', 'bg-blue-500', 'bg-green-500', 'bg-purple-500', 'bg-yellow-500', 'bg-red-500', 'bg-teal-500'];
                        $colorIndex = ord(substr($owner->name, 0, 1)) % count($colors);
                        $bgColor = $colors[$colorIndex];
                    ?>
                    <div class="w-10 h-10 rounded-full <?php echo e($bgColor); ?> flex items-center justify-center text-white font-semibold">
                        <?php echo e(strtoupper(substr($owner->name, 0, 1))); ?>

                    </div>
                    <div class="ml-4">
                        <div class="text-sm font-medium text-gray-900"><?php echo e($owner->name); ?></div>
                        <div class="text-xs text-gray-500">ID: OWN<?php echo e(str_pad($owner->id, 3, '0', STR_PAD_LEFT)); ?></div>
                    </div>
                </div>
            </td>
            
            <!-- Contact -->
            <td class="px-6 py-4 whitespace-nowrap">
                <div class="text-sm text-gray-900"><?php echo e($owner->email); ?></div>
                <div class="text-xs text-gray-500"><?php echo e($owner->phone ?? 'No phone'); ?></div>
            </td>
            
            <!-- Venue Count -->
            <td class="px-6 py-4 whitespace-nowrap">
                <div class="flex items-center">
                    <?php
                        $venueCount = $owner->venues_count ?? 0;
                        $percentage = min(100, ($venueCount / 10) * 100);
                    ?>
                    <div class="w-24 bg-gray-200 rounded-full h-2 mr-3">
                        <div class="bg-indigo-600 h-2 rounded-full transition-all duration-500" style="width: <?php echo e($percentage); ?>%"></div>
                    </div>
                    <span class="text-sm font-medium text-gray-900"><?php echo e($venueCount); ?></span>
                </div>
                <div class="text-xs text-gray-500 mt-1"><?php echo e($venueCount); ?> lapangan</div>
            </td>
            
            <!-- Status -->
            <td class="px-6 py-4 whitespace-nowrap">
                <div class="flex items-center">
                    <button @click="toggleOwnerStatus(<?php echo e($owner->id); ?>)"
                            class="px-3 py-1 rounded-full text-xs font-semibold transition <?php echo e($owner->status ? 'bg-emerald-100 text-emerald-800 hover:bg-emerald-200' : 'bg-rose-100 text-rose-800 hover:bg-rose-200'); ?>">
                        <?php echo e($owner->status ? 'Active' : 'Inactive'); ?>

                    </button>
                </div>
            </td>
            
            <!-- Join Date -->
            <td class="px-6 py-4 whitespace-nowrap">
                <div class="text-sm text-gray-900"><?php echo e($owner->created_at->format('d M Y')); ?></div>
                <div class="text-xs text-gray-500"><?php echo e($owner->created_at->diffForHumans()); ?></div>
            </td>
            
            <!-- Actions -->
            <td class="px-6 py-4 whitespace-nowrap">
                <div class="flex items-center space-x-2">
                    <button @click="openEditModal(<?php echo e($owner->id); ?>)"
                            class="text-indigo-600 hover:text-indigo-900 p-1.5 rounded hover:bg-indigo-50 transition"
                            title="Edit">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H9a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M11 5a2 2 0 012 2v1h5a2 2 0 012 2v7a2 2 0 01-2 2h-5a2 2 0 01-2-2v-1m0-4v6"/>
                        </svg>
                    </button>
                    
                    <button @click="confirmDelete(<?php echo e($owner->id); ?>, '<?php echo e(addslashes($owner->name)); ?>')"
                            class="text-rose-600 hover:text-rose-900 p-1.5 rounded hover:bg-rose-50 transition"
                            title="Delete">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                    </button>
                </div>
            </td>
        </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr>
            <td colspan="7" class="px-6 py-12 text-center">
                <div class="text-gray-400">
                    <svg class="w-16 h-16 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <p class="text-lg font-medium text-gray-600 mb-2">Tidak ada owner ditemukan</p>
                    <p class="text-gray-500">Coba ubah filter pencarian atau tambah owner baru</p>
                </div>
            </td>
        </tr>
        <?php endif; ?>
    </tbody>
</table>
<?php /**PATH C:\laragon\www\hantumalam\resources\views/admin/owners/partials/owners_table.blade.php ENDPATH**/ ?>