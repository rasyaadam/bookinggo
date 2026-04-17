

<div class="space-y-8">
    
    <div class="p-6 border rounded-lg bg-gray-50">
        <?php if(auth()->guard()->check()): ?>
            <?php if($userHasBookedAndNotReviewed): ?>
                <h4 class="font-semibold text-lg mb-4">Bagaimana pengalaman Anda? Tulis ulasan</h4>
                <form action="<?php echo e(route('reviews.store', $lapangan->id)); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <div class="mb-4" x-data="{ rating: 0, hoverRating: 0 }">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Rating Anda</label>
                        <div class="flex items-center space-x-1">
                            <template x-for="star in [1, 2, 3, 4, 5]">
                                <button type="button" @click="rating = star" @mouseover="hoverRating = star" @mouseleave="hoverRating = 0"
                                    class="text-gray-300 focus:outline-none transition-colors duration-150">
                                    <svg class="w-7 h-7" fill="currentColor" viewBox="0 0 20 20" :class="{ 'text-yellow-400': hoverRating >= star || rating >= star }">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                    </svg>
                                </button>
                            </template>
                        </div>
                        <input type="hidden" name="rating" x-model="rating" required>
                        <?php $__errorArgs = ['rating'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-red-500 text-sm mt-1"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <div class="mb-4">
                        <label for="comment" class="sr-only">Komentar</label>
                        <textarea id="comment" name="comment" rows="3" required
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"
                            placeholder="Bagikan detail pengalaman Anda di lapangan ini..."></textarea>
                        <?php $__errorArgs = ['comment'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-red-500 text-sm mt-1"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <div class="text-right">
                        <button type="submit"
                            class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-white text-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            Kirim Ulasan
                        </button>
                    </div>
                </form>
            <?php elseif(!$hasCompletedBooking): ?>
                <p class="text-center text-gray-600">Anda belum pernah melakukan booking lapangan ini. Silakan booking terlebih dahulu untuk bisa memberikan ulasan.</p>
            <?php elseif($hasAlreadyReviewed): ?>
                <p class="text-center text-gray-600">Anda sudah memberikan ulasan untuk lapangan ini. Terima kasih!</p>
            <?php else: ?>
                
                <p class="text-center text-gray-600">Maaf, Anda tidak dapat memberikan ulasan saat ini.</p>
            <?php endif; ?>
        <?php else: ?>
            <div class="text-center">
                <p class="text-gray-700 mb-3">Ingin menulis ulasan?</p>
                <a href="<?php echo e(route('login')); ?>"
                    class="inline-flex items-center px-6 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-white text-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    Login untuk Menulis Ulasan
                </a>
            </div>
        <?php endif; ?>
    </div>

    
    <div class="space-y-6">
        <h3 class="text-xl font-bold text-gray-900">
            Semua Ulasan (<?php echo e($reviews->total()); ?>)
        </h3>
        
        <?php $__empty_1 = true; $__currentLoopData = $reviews; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $review): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="flex space-x-4">
                <img class="h-10 w-10 rounded-full" src="https://ui-avatars.com/api/?name=<?php echo e(urlencode($review->user->name)); ?>&color=7F9CF5&background=EBF4FF" alt="<?php echo e($review->user->name); ?>">
                
                <div class="flex-1">
                    <div class="flex justify-between items-center">
                        <div>
                            <span class="font-bold text-gray-800"><?php echo e($review->user->name); ?></span>
                            <span class="text-xs text-gray-500 ml-2"><?php echo e($review->created_at->translatedFormat('d F Y')); ?></span>
                        </div>
                        <?php if($review->rating): ?>
                        <div class="flex items-center">
                             <?php for($i = 0; $i < 5; $i++): ?>
                                <svg class="w-4 h-4 <?php echo e($i < $review->rating ? 'text-yellow-400' : 'text-gray-300'); ?>" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                            <?php endfor; ?>
                        </div>
                        <?php endif; ?>
                    </div>
                    <p class="mt-2 text-gray-600 prose prose-sm max-w-none"><?php echo e($review->comment); ?></p>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="text-center py-8">
                <p class="text-gray-500">Belum ada ulasan untuk lapangan ini. Jadilah yang pertama!</p>
            </div>
        <?php endif; ?>

        
        <?php if($reviews->hasPages()): ?>
            <div class="mt-8 pt-4 border-t">
                <?php echo e($reviews->links()); ?>

            </div>
        <?php endif; ?>
    </div>
</div>
<?php /**PATH C:\laragon\www\hantumalam\resources\views/pelanggan/booking/partials/review-section.blade.php ENDPATH**/ ?>