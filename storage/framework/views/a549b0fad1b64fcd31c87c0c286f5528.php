<?php $__env->startSection('title', ($kitab->name ?? 'Kitab') . ' - ' . ($book->name ?? '') . ' - Tazkia'); ?>

<?php $__env->startSection('content'); ?>
<div class="view-section max-w-4xl mx-auto">

    
    <div class="mb-6 flex items-center gap-3">
        <a href="<?php echo e(route('hadist.book', $book->id)); ?>"
            class="w-10 h-10 rounded-full bg-white dark:bg-tazkia-darkCard shadow flex items-center justify-center text-gray-500 hover:text-tazkia-navy dark:text-gray-400 dark:hover:text-white transition border border-gray-100 dark:border-gray-700 shrink-0">
            <i class="fa-solid fa-arrow-left"></i>
        </a>
        <div class="flex-1 min-w-0">
            <p class="text-xs text-tazkia-orange font-bold truncate"><?php echo e($book->name); ?></p>
            <h1 class="text-lg md:text-xl font-bold text-tazkia-navy dark:text-white leading-tight">
                <?php echo e($kitab->name ?? 'Kitab Hadits'); ?>

            </h1>
        </div>
    </div>

    
    <?php if($kitab->name_arabic): ?>
    <div class="bg-white dark:bg-tazkia-darkCard rounded-2xl p-5 mb-5 border border-gray-100 dark:border-gray-700 shadow-sm">
        <p class="font-arabic text-2xl text-right text-gray-700 dark:text-gray-200 leading-loose">
            <?php echo e($kitab->name_arabic); ?>

        </p>
    </div>
    <?php endif; ?>

    
    <?php if(count($babList) > 0): ?>
    <div class="mb-5">
        <h2 class="font-bold text-base text-tazkia-navy dark:text-white mb-3">
            <i class="fa-solid fa-list text-tazkia-orange mr-2"></i>Daftar Bab
        </h2>
        <div class="space-y-1.5 max-h-64 overflow-y-auto scrollbar-thin pr-1">
            <?php $__currentLoopData = $babList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $bab): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php
                $babParts = explode(':', $bab->id);
                $babNum = end($babParts);
            ?>
            <div class="bg-gray-50 dark:bg-gray-800/40 rounded-xl px-4 py-2.5 border border-gray-100 dark:border-gray-700 text-sm text-gray-700 dark:text-gray-300 flex items-center gap-2">
                <span class="text-tazkia-orange font-bold shrink-0 text-xs"><?php echo e($loop->iteration); ?>.</span>
                <span class="flex-1 leading-snug"><?php echo e($bab->name); ?></span>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
    <?php endif; ?>

    
    <h2 class="font-bold text-base text-tazkia-navy dark:text-white mb-4">
        <i class="fa-solid fa-scroll text-tazkia-orange mr-2"></i>
        Hadits (<?php echo e($hadits->total()); ?> total)
    </h2>

    <div class="space-y-4 mb-6">
        <?php $__empty_1 = true; $__currentLoopData = $hadits; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $h): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="bg-white dark:bg-tazkia-darkCard rounded-2xl p-5 border border-gray-100 dark:border-gray-700 shadow-sm hover:shadow-md transition-shadow">

            
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center gap-2">
                    <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-tazkia-navy text-white text-xs font-bold shrink-0">
                        <?php echo e($h->number_hadits ?? $loop->iteration); ?>

                    </span>
                    <span class="text-[10px] font-bold uppercase tracking-wider text-gray-400 dark:text-gray-500">
                        No. <?php echo e($h->number_hadits); ?>

                    </span>
                </div>
                <?php if($h->albani): ?>
                <span class="text-[10px] font-bold px-2.5 py-1 rounded-full
                    <?php if(str_contains(strtolower($h->albani), 'shahih')): ?> bg-green-50 dark:bg-green-900/30 text-green-600 dark:text-green-400
                    <?php elseif(str_contains(strtolower($h->albani), 'hasan')): ?> bg-blue-50 dark:bg-blue-900/30 text-blue-600 dark:text-blue-400
                    <?php else: ?> bg-gray-50 dark:bg-gray-800 text-gray-500 dark:text-gray-400
                    <?php endif; ?>">
                    <?php echo e($h->albani); ?>

                </span>
                <?php endif; ?>
            </div>

            
            <?php if($h->arabic): ?>
            <div class="mb-4 pb-4 border-b border-gray-50 dark:border-gray-800">
                <p class="font-arabic text-lg md:text-xl text-right text-gray-800 dark:text-gray-200 leading-loose" dir="rtl">
                    <?php echo e($h->arabic); ?>

                </p>
            </div>
            <?php endif; ?>

            
            <?php if($h->indonesia): ?>
            <p class="text-sm text-gray-600 dark:text-gray-300 leading-relaxed">
                <?php echo e($h->indonesia); ?>

            </p>
            <?php endif; ?>

            
            <?php if($h->english): ?>
            <details class="mt-3">
                <summary class="text-xs font-semibold text-tazkia-orange cursor-pointer hover:opacity-80 transition flex items-center gap-1">
                    <i class="fa-solid fa-language"></i> Terjemahan Inggris
                </summary>
                <p class="mt-2 text-xs text-gray-500 dark:text-gray-400 italic leading-relaxed border-l-2 border-tazkia-orange pl-3">
                    <?php echo e($h->english); ?>

                </p>
            </details>
            <?php endif; ?>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="text-center py-16 text-gray-400">
            <i class="fa-solid fa-scroll text-5xl mb-4"></i>
            <p class="font-medium">Tidak ada hadits dalam kitab ini</p>
        </div>
        <?php endif; ?>
    </div>

    
    <?php if($hadits->hasPages()): ?>
    <div class="flex justify-center mt-6 mb-10">
        <?php echo e($hadits->links()); ?>

    </div>
    <?php endif; ?>

    <div class="h-10"></div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\tazkia1\Herd\aplikasi-tazkia\resources\views/hadist/kitab.blade.php ENDPATH**/ ?>