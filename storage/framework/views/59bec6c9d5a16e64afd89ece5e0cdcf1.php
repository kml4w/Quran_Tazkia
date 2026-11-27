<?php $__env->startSection('title', 'Cari Hadits - Tazkia'); ?>

<?php $__env->startSection('content'); ?>
<div class="view-section max-w-4xl mx-auto">

    
    <div class="mb-6 flex items-center gap-4">
        <a href="<?php echo e(route('hadist.index')); ?>"
            class="w-10 h-10 rounded-full bg-white dark:bg-tazkia-darkCard shadow flex items-center justify-center text-gray-500 hover:text-tazkia-navy dark:text-gray-400 dark:hover:text-white transition border border-gray-100 dark:border-gray-700">
            <i class="fa-solid fa-arrow-left"></i>
        </a>
        <h1 class="text-xl font-bold text-tazkia-navy dark:text-white">Hasil Pencarian</h1>
    </div>

    
    <form action="<?php echo e(route('hadist.search')); ?>" method="GET" class="mb-6">
        <div class="relative flex items-center w-full shadow-sm rounded-full bg-white dark:bg-tazkia-darkCard border border-gray-200 dark:border-gray-700 focus-within:border-tazkia-orange transition-all overflow-hidden">
            <i class="fa-solid fa-magnifying-glass absolute left-5 text-gray-400 pointer-events-none"></i>
            <input type="text" name="q" value="<?php echo e($query); ?>"
                class="w-full py-3.5 pl-12 pr-4 outline-none text-gray-700 dark:text-white placeholder-gray-400 text-sm bg-transparent"
                placeholder="Cari hadits (min. 3 karakter)..." autofocus>
            <button type="submit"
                class="absolute right-2 bg-tazkia-navy text-white px-4 py-1.5 rounded-full text-xs font-bold hover:bg-tazkia-navyLight transition">
                Cari
            </button>
        </div>
    </form>

    
    <?php if($query): ?>
        <p class="text-sm text-gray-500 dark:text-gray-400 mb-5">
            <?php if($results->count() > 0): ?>
                Ditemukan <strong class="text-tazkia-navy dark:text-white"><?php echo e($results->count()); ?></strong> hadits untuk kata kunci "<strong class="text-tazkia-orange"><?php echo e($query); ?></strong>"
                <?php if($results->count() === 30): ?>
                    <span class="text-xs">(menampilkan 30 pertama)</span>
                <?php endif; ?>
            <?php else: ?>
                Tidak ditemukan hadits untuk "<strong class="text-tazkia-orange"><?php echo e($query); ?></strong>"
            <?php endif; ?>
        </p>

        <div class="space-y-4">
            <?php $__empty_1 = true; $__currentLoopData = $results; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $h): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="bg-white dark:bg-tazkia-darkCard rounded-2xl p-5 border border-gray-100 dark:border-gray-700 shadow-sm hover:shadow-md hover:border-tazkia-orange transition-all">
                
                <div class="flex items-center justify-between mb-3">
                    <div class="flex items-center gap-2">
                        <span class="inline-flex items-center justify-center w-7 h-7 rounded-full bg-tazkia-navy text-white text-xs font-bold">
                            <?php echo e($h->number_hadits ?? '—'); ?>

                        </span>
                        <span class="text-xs font-semibold text-tazkia-orange">
                            <?php echo e($h->kitab_name ?? 'Hadits'); ?>

                        </span>
                    </div>
                </div>

                
                <?php if($h->arabic): ?>
                <div class="mb-3 pb-3 border-b border-gray-50 dark:border-gray-800">
                    <p class="font-arabic text-lg text-right text-gray-800 dark:text-gray-200 leading-loose" dir="rtl">
                        <?php echo e($h->arabic); ?>

                    </p>
                </div>
                <?php endif; ?>

                
                <?php if($h->indonesia): ?>
                <p class="text-sm text-gray-600 dark:text-gray-300 leading-relaxed">
                    <?php echo e(Str::limit($h->indonesia, 300)); ?>

                </p>
                <?php endif; ?>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="text-center py-16 text-gray-400">
                <i class="fa-solid fa-magnifying-glass text-5xl mb-4"></i>
                <p class="font-medium text-lg">Hadits tidak ditemukan</p>
                <p class="text-sm mt-2">Coba kata kunci lain atau gunakan kata yang lebih umum</p>
            </div>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <div class="text-center py-16 text-gray-400">
            <i class="fa-solid fa-scroll text-5xl mb-4 text-tazkia-orange/40"></i>
            <p class="font-medium text-gray-500 dark:text-gray-400">Ketik kata kunci untuk mencari hadits</p>
            <p class="text-xs mt-2">Contoh: "niat", "puasa", "shalat"</p>
        </div>
    <?php endif; ?>

    <div class="h-10"></div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\tazkia1\Herd\aplikasi-tazkia\resources\views/hadist/search.blade.php ENDPATH**/ ?>