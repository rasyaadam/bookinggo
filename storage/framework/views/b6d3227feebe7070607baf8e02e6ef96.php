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
        Kelola Ulasan Pelanggan
     <?php $__env->endSlot(); ?>

    <!-- Hero Section -->
    <div class="relative overflow-hidden mb-8 bg-gradient-to-r from-slate-900 to-indigo-900 rounded-[2rem] p-8 shadow-2xl shadow-indigo-200">
        <!-- Decorative background elements -->
        <div class="absolute top-0 right-0 -mr-16 -mt-16 w-64 h-64 bg-white/5 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 left-0 -ml-16 -mb-16 w-48 h-48 bg-indigo-500/10 rounded-full blur-2xl"></div>
        
        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="flex items-center gap-6">
                <div class="w-16 h-16 rounded-2xl bg-white/10 backdrop-blur-md border border-white/20 flex items-center justify-center text-white shadow-xl group/hero">
                    <i class="fas fa-star text-3xl animate-pulse group-hover/hero:scale-110 transition-transform"></i>
                </div>
                <div>
                    <h2 class="text-2xl md:text-3xl font-black text-white tracking-tight">
                        Ulasan Pelanggan
                    </h2>
                    <p class="text-indigo-100/80 text-sm font-medium mt-1">Pantau dan balas ulasan pelanggan untuk meningkatkan reputasi lapangan Anda.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Premium Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-10">
        
        <div class="group relative bg-white p-6 rounded-[2rem] border border-slate-100 shadow-sm hover:shadow-2xl transition-all duration-500 overflow-hidden">
            <div class="absolute top-0 right-0 -mr-4 -mt-4 w-20 h-20 bg-indigo-50 rounded-full transition-all group-hover:scale-150 duration-700"></div>
            <div class="relative z-10 flex items-center gap-6">
                <div class="w-14 h-14 rounded-2xl bg-indigo-600 text-white flex items-center justify-center shadow-lg shadow-indigo-200 transition-transform group-hover:rotate-12 shrink-0">
                    <i class="fas fa-comments text-2xl"></i>
                </div>
                <div>
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Total Ulasan</p>
                    <h3 class="text-4xl font-black text-slate-900 tracking-tighter"><?php echo e(number_format($totalReviews, 0)); ?></h3>
                </div>
            </div>
        </div>

        
        <div class="group relative bg-white p-6 rounded-[2rem] border border-slate-100 shadow-sm hover:shadow-2xl transition-all duration-500 overflow-hidden">
            <div class="absolute top-0 right-0 -mr-4 -mt-4 w-20 h-20 bg-amber-50 rounded-full transition-all group-hover:scale-150 duration-700"></div>
            <div class="relative z-10 flex items-center gap-6">
                <div class="w-14 h-14 rounded-2xl bg-amber-500 text-white flex items-center justify-center shadow-lg shadow-amber-200 transition-transform group-hover:rotate-12 shrink-0">
                    <i class="fas fa-star text-2xl"></i>
                </div>
                <div>
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Rata-rata Rating</p>
                    <div class="flex items-end gap-2">
                        <h3 class="text-4xl font-black text-slate-900 tracking-tighter"><?php echo e(number_format($averageRating, 1)); ?></h3>
                        <span class="text-slate-400 font-bold pb-1.5 tracking-wider">/ 5.0</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Review List -->
    <div class="bg-white rounded-[2rem] shadow-xl shadow-slate-200/40 border border-slate-50 overflow-hidden relative">
        <div class="p-8 border-b border-slate-100/50 flex justify-between items-center">
            <div>
                <h2 class="text-2xl font-black text-slate-900 tracking-tight">Semua Ulasan</h2>
                <p class="text-xs font-semibold text-slate-400 mt-1 uppercase tracking-widest">Daftar ulasan terbaru dari pelanggan</p>
            </div>
        </div>

        <div class="p-6 md:p-8 space-y-6 bg-slate-50/30">
            <?php $__empty_1 = true; $__currentLoopData = $reviews; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $review): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="bg-white rounded-[1.5rem] border border-slate-100 p-6 shadow-sm hover:shadow-lg transition-all duration-300 relative overflow-hidden group">
                    <div class="absolute top-0 left-0 w-1 h-full bg-slate-200 group-hover:bg-indigo-500 transition-colors duration-300"></div>
                    
                    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-5">
                        <div class="flex items-center gap-4 pl-2">
                            <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-indigo-500 to-sky-400 flex items-center justify-center font-black text-white text-lg shadow-md shadow-indigo-100 group-hover:scale-110 transition-transform duration-500">
                                <?php echo e(strtoupper(substr($review->user->name ?? 'U', 0, 1))); ?>

                            </div>
                            <div>
                                <h4 class="font-black text-slate-900 text-[15px] tracking-tight"><?php echo e($review->user->name ?? 'Pengguna Anonim'); ?></h4>
                                <p class="text-[11px] text-slate-500 font-bold mt-0.5">
                                    <span class="text-indigo-500"><?php echo e($review->lapangan->name); ?></span> &bull; 
                                    <span class="text-slate-400"><?php echo e($review->created_at->translatedFormat('d F Y, H:i')); ?></span>
                                </p>
                            </div>
                        </div>
                        <div class="flex items-center gap-1 bg-amber-50 px-3 py-1.5 rounded-xl border border-amber-100 shadow-sm shrink-0">
                            <?php for($i = 1; $i <= 5; $i++): ?>
                                <i class="fas fa-star text-[11px] <?php echo e($i <= $review->rating ? 'text-amber-500' : 'text-slate-300'); ?>"></i>
                            <?php endfor; ?>
                        </div>
                    </div>

                    <div class="pl-2">
                        <p class="text-slate-600 italic leading-relaxed text-[15px]">"<?php echo e($review->comment); ?>"</p>
                    </div>

                    
                    <?php if($review->replies->count() > 0): ?>
                        <div class="pl-2 mt-5">
                            <?php $__currentLoopData = $review->replies; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $reply): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="bg-slate-50 border border-slate-100 rounded-[1.25rem] p-5 relative ml-6">
                                    <div class="absolute -left-6 top-8 border-b-2 border-l-2 border-slate-200 w-6 h-4 rounded-bl-xl"></div>
                                    <div class="flex items-center gap-3 mb-2">
                                        <div class="w-8 h-8 rounded-full bg-slate-800 text-white flex items-center justify-center font-bold text-xs shadow-sm">
                                            <?php echo e(substr($reply->user->name ?? 'O', 0, 1)); ?>

                                        </div>
                                        <div>
                                            <span class="font-black text-slate-900 text-[13px] tracking-tight">Pemilik Lapangan (Anda)</span>
                                            <span class="text-[10px] text-slate-400 font-bold ml-2 uppercase tracking-widest"><?php echo e($reply->created_at->diffForHumans()); ?></span>
                                        </div>
                                    </div>
                                    <p class="text-slate-700 text-[14px] ml-11"><?php echo e($reply->comment); ?></p>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    <?php else: ?>
                        
                        <div class="pl-2 mt-5 border-t border-slate-100/70 pt-4" x-data="{ showReplyForm: false }">
                            <button @click="showReplyForm = !showReplyForm" class="text-[13px] font-black uppercase tracking-widest text-indigo-600 hover:text-indigo-800 transition flex items-center gap-2 group/btn">
                                <i class="fas fa-reply group-hover/btn:-translate-x-1 transition-transform"></i> Balas Ulasan Ini
                            </button>
                            
                            <div x-show="showReplyForm" x-transition.opacity class="mt-4 bg-slate-50 p-5 rounded-[1.25rem] border border-slate-200/70 shadow-inner" style="display: none;">
                                <form action="<?php echo e(route('owner.reviews.reply', $review)); ?>" method="POST">
                                    <?php echo csrf_field(); ?>
                                    <textarea name="comment" rows="3" class="w-full rounded-xl border-slate-200 focus:border-indigo-500 focus:ring-4 focus:ring-indigo-500/10 text-[14px] p-4 mb-3 shadow-sm" placeholder="Tulis balasan Anda di sini... (Contoh: Terima kasih banyak atas kunjungannya!)" required></textarea>
                                    <div class="flex justify-end gap-3">
                                        <button type="button" @click="showReplyForm = false" class="px-5 py-2.5 text-[12px] font-black uppercase tracking-widest text-slate-500 bg-white border border-slate-200 rounded-xl hover:bg-slate-50 hover:text-slate-700 transition shadow-sm">Batal</button>
                                        <button type="submit" class="px-5 py-2.5 text-[12px] font-black uppercase tracking-widest text-white bg-indigo-600 rounded-xl hover:bg-indigo-700 transition shadow-md shadow-indigo-200">Kirim Balasan</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="text-center py-20 bg-white rounded-[2rem] border-2 border-dashed border-slate-200">
                    <div class="w-24 h-24 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="far fa-star text-4xl text-slate-300"></i>
                    </div>
                    <h3 class="text-xl font-black text-slate-800 tracking-tight">Belum Ada Ulasan</h3>
                    <p class="text-slate-500 font-medium mt-2 max-w-sm mx-auto">Lapangan Anda belum menerima ulasan apa pun dari pelanggan. Segera ajak pelanggan Anda untuk memberikan ulasannya!</p>
                </div>
            <?php endif; ?>

            <!-- Pagination -->
            <?php if($reviews->hasPages()): ?>
                <div class="mt-8">
                    <?php echo e($reviews->links()); ?>

                </div>
            <?php endif; ?>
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
<?php /**PATH C:\laragon\www\hantumalam\resources\views/owner/reviews/index.blade.php ENDPATH**/ ?>