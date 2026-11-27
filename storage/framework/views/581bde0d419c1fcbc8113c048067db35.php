<?php $__env->startSection('title', ($book->name ?? 'Buku Hadits') . ' - Tazkia'); ?>

<?php $__env->startSection('content'); ?>
<div class="view-section max-w-4xl mx-auto">

    
    <div class="mb-6 flex items-center gap-4">
        <a href="<?php echo e(route('hadist.index')); ?>"
            class="w-10 h-10 rounded-full bg-white dark:bg-tazkia-darkCard shadow flex items-center justify-center text-gray-500 hover:text-tazkia-navy dark:text-gray-400 dark:hover:text-white transition border border-gray-100 dark:border-gray-700">
            <i class="fa-solid fa-arrow-left"></i>
        </a>
        <div class="flex-1 min-w-0">
            <p class="text-xs text-tazkia-orange font-bold uppercase tracking-wider mb-0.5">Buku Hadits</p>
            <h1 class="text-xl md:text-2xl font-bold text-tazkia-navy dark:text-white"><?php echo e($book->name); ?></h1>
            <?php if($book->name_arabic): ?>
                <p class="font-arabic text-lg text-gray-500 dark:text-gray-400"><?php echo e($book->name_arabic); ?></p>
            <?php endif; ?>
        </div>
    </div>

    
    <div class="bg-gradient-to-r from-tazkia-navy to-tazkia-navyLight rounded-2xl p-5 mb-6 text-white shadow-md relative overflow-hidden">
        <i class="fa-solid fa-scroll absolute -bottom-4 -right-4 text-[120px] opacity-10 pointer-events-none"></i>
        <div class="relative z-10 flex items-center justify-between">
            <div>
                <p class="text-blue-200 text-xs font-bold uppercase tracking-wider mb-1">Total Hadits</p>
                <p class="text-3xl font-bold"><?php echo e(number_format($totalHadits)); ?></p>
            </div>
            <div class="text-right">
                <p class="text-blue-200 text-xs font-bold uppercase tracking-wider mb-1">Total Kitab</p>
                <p class="text-3xl font-bold"><?php echo e(count($kitabList)); ?></p>
            </div>
        </div>
    </div>

    
    <h2 class="font-bold text-lg text-tazkia-navy dark:text-white mb-4">
        <i class="fa-solid fa-list-ul text-tazkia-orange mr-2"></i>Daftar Kitab
    </h2>

    <?php if(count($kitabList) > 0): ?>
    <div class="space-y-2">
        <?php $__currentLoopData = $kitabList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kitab): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <a href="<?php echo e(route('hadist.kitab', [$book->id, $kitab->url_id])); ?>"
            class="block bg-white dark:bg-tazkia-darkCard rounded-2xl p-4 border border-gray-100 dark:border-gray-700 shadow-sm hover:border-tazkia-orange hover:shadow-md transition-all group">
            <div class="flex items-center gap-3">
                <div
                    class="w-8 h-8 rounded-full bg-blue-50 dark:bg-gray-800 text-tazkia-navy dark:text-blue-400 font-bold text-xs flex items-center justify-center shrink-0 group-hover:bg-tazkia-orange group-hover:text-white transition-colors">
                    <?php echo e($loop->iteration); ?>

                </div>
                <div class="flex-1 min-w-0">
                    <p class="font-semibold text-sm text-gray-800 dark:text-white leading-snug group-hover:text-tazkia-navy dark:group-hover:text-tazkia-orange transition-colors">
                        <?php echo e($kitab->name ?? 'Kitab '.$loop->iteration); ?>

                    </p>
                    <?php if($kitab->name_arabic): ?>
                        <p class="font-arabic text-sm text-gray-400 dark:text-gray-500 text-right mt-0.5">
                            <?php echo e(Str::limit($kitab->name_arabic, 60)); ?>

                        </p>
                    <?php endif; ?>
                </div>
                <i class="fa-solid fa-chevron-right text-gray-300 dark:text-gray-600 group-hover:text-tazkia-orange group-hover:translate-x-1 transition-all text-xs shrink-0"></i>
            </div>
        </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
    <?php else: ?>
    <div class="text-center py-16 text-gray-400">
        <i class="fa-solid fa-book text-5xl mb-4"></i>
        <p class="font-medium">Tidak ada kitab dalam buku ini</p>
    </div>
    <?php endif; ?>

    <div class="h-10"></div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\tazkia1\Herd\aplikasi-tazkia\resources\views/hadist/book.blade.php ENDPATH**/ ?>