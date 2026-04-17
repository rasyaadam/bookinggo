<?php if($owners->hasPages()): ?>
<div class="px-6 py-4 border-t border-gray-200">
    <div class="flex items-center justify-between">
        <div class="text-sm text-gray-700">
            Menampilkan 
            <span class="font-medium"><?php echo e($owners->firstItem() ?? 0); ?></span> 
            sampai 
            <span class="font-medium"><?php echo e($owners->lastItem() ?? 0); ?></span> 
            dari 
            <span class="font-medium"><?php echo e($owners->total() ?? 0); ?></span> 
            owner
        </div>
        <div class="flex items-center space-x-2">
            
            <?php if($owners->onFirstPage()): ?>
                <span class="px-3 py-1.5 border border-gray-300 rounded-lg text-sm font-medium text-gray-400 cursor-not-allowed">
                    Previous
                </span>
            <?php else: ?>
                <a href="<?php echo e($owners->previousPageUrl()); ?>" 
                   @click.prevent="loadPage('<?php echo e($owners->previousPageUrl()); ?>')"
                   class="px-3 py-1.5 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50 transition">
                    Previous
                </a>
            <?php endif; ?>

            
            <?php $__currentLoopData = $owners->getUrlRange(1, $owners->lastPage()); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $page => $url): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php if($page == $owners->currentPage()): ?>
                    <span class="px-3 py-1.5 bg-indigo-600 text-white rounded-lg text-sm font-medium">
                        <?php echo e($page); ?>

                    </span>
                <?php else: ?>
                    <a href="<?php echo e($url); ?>" 
                       @click.prevent="loadPage('<?php echo e($url); ?>')"
                       class="px-3 py-1.5 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50 transition">
                        <?php echo e($page); ?>

                    </a>
                <?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            
            <?php if($owners->hasMorePages()): ?>
                <a href="<?php echo e($owners->nextPageUrl()); ?>" 
                   @click.prevent="loadPage('<?php echo e($owners->nextPageUrl()); ?>')"
                   class="px-3 py-1.5 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50 transition">
                    Next
                </a>
            <?php else: ?>
                <span class="px-3 py-1.5 border border-gray-300 rounded-lg text-sm font-medium text-gray-400 cursor-not-allowed">
                    Next
                </span>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php endif; ?>
<?php /**PATH C:\laragon\www\hantumalam\resources\views/admin/owners/partials/pagination.blade.php ENDPATH**/ ?>