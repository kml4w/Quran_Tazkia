<?php $__env->startSection('title', 'Hadist Pilihan & Tema - Tazkia'); ?>
<?php $__env->startSection('meta_description', 'Jelajahi ribuan hadits dari berbagai kitab, tema, dan kedudukan hadits. Shahih Bukhari, Muslim, dan lebih banyak lagi.'); ?>

<?php $__env->startSection('content'); ?>
<div class="view-section max-w-5xl mx-auto min-h-[80vh]">

    
    <div class="mb-6 flex items-center gap-4">
        <a href="<?php echo e(url('/')); ?>"
            class="w-10 h-10 rounded-full bg-white dark:bg-tazkia-darkCard shadow flex items-center justify-center text-gray-500 hover:text-tazkia-navy dark:text-gray-400 dark:hover:text-white transition border border-gray-100 dark:border-gray-700">
            <i class="fa-solid fa-arrow-left"></i>
        </a>
        <div>
            <h1 class="text-2xl md:text-3xl font-bold text-tazkia-navy dark:text-white">Hadist <span class="text-tazkia-orange">&</span> Tema</h1>
            <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">Jelajahi koleksi hadits dari berbagai kitab</p>
        </div>
    </div>

    
    <div class="relative w-full max-w-lg mb-6">
        <form action="<?php echo e(route('hadist.search')); ?>" method="GET">
            <i class="fa-solid fa-magnifying-glass absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400 pointer-events-none"></i>
            <input type="text" name="q" placeholder="Cari hadits dalam bahasa Indonesia atau Arab..."
                class="w-full bg-white dark:bg-gray-800/70 border border-gray-200 dark:border-gray-700 rounded-full py-3 pl-11 pr-4 text-sm outline-none focus:border-tazkia-navy dark:focus:border-tazkia-orange transition text-gray-700 dark:text-gray-200 shadow-sm">
        </form>
    </div>

    
    <div class="flex items-center gap-2 overflow-x-auto pb-2 mb-6 scrollbar-hide">
        <button onclick="switchHadistTab('buku')" id="btn-hadist-buku"
            class="hadist-filter-btn px-5 py-2 rounded-full bg-tazkia-navy text-white text-xs font-bold whitespace-nowrap shadow-sm transition-all">
            <i class="fa-solid fa-book-open mr-1"></i> Buku Hadits
        </button>
        <button onclick="switchHadistTab('tema')" id="btn-hadist-tema"
            class="hadist-filter-btn px-5 py-2 rounded-full bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 text-gray-500 dark:text-gray-400 text-xs font-semibold whitespace-nowrap hover:bg-gray-50 dark:hover:bg-gray-700 transition shadow-sm">
            <i class="fa-solid fa-tags mr-1"></i> Tema
        </button>
        <button onclick="switchHadistTab('kedudukan')" id="btn-hadist-kedudukan"
            class="hadist-filter-btn px-5 py-2 rounded-full bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 text-gray-500 dark:text-gray-400 text-xs font-semibold whitespace-nowrap hover:bg-gray-50 dark:hover:bg-gray-700 transition shadow-sm">
            <i class="fa-solid fa-star-half-stroke mr-1"></i> Kedudukan
        </button>
    </div>

    
    <div id="hadist-content-buku" class="hadist-content-section block">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            <?php
            $bookColors = [
                'from-blue-600 to-indigo-700',
                'from-emerald-600 to-teal-700',
                'from-violet-600 to-purple-700',
                'from-rose-600 to-pink-700',
                'from-amber-600 to-orange-600',
                'from-cyan-600 to-sky-700',
                'from-lime-600 to-green-700',
                'from-fuchsia-600 to-pink-700',
                'from-red-600 to-rose-700',
                'from-teal-600 to-emerald-700',
                'from-indigo-600 to-blue-700',
                'from-yellow-600 to-amber-700',
                'from-orange-600 to-red-700',
                'from-pink-600 to-fuchsia-700',
            ];
            ?>
            <?php $__empty_1 = true; $__currentLoopData = $books; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $book): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <a href="<?php echo e(route('hadist.book', $book->id)); ?>"
                class="bg-white dark:bg-tazkia-darkCard rounded-2xl overflow-hidden shadow-sm border border-gray-100 dark:border-gray-700 hover:shadow-lg hover:-translate-y-0.5 transition-all cursor-pointer group">
                
                <div class="h-2 w-full bg-tazkia-navy"></div>
                <div class="p-5">
                    <div class="flex items-start justify-between mb-3">
                        <div
                            class="w-10 h-10 rounded-xl bg-tazkia-orange text-white font-bold text-sm flex items-center justify-center shrink-0">
                            <?php echo e($book->id); ?>

                        </div>
                        <span
                            class="bg-blue-50 dark:bg-gray-800 text-tazkia-navy dark:text-blue-300 text-[9px] font-bold px-2 py-0.5 rounded-full tracking-wider uppercase">
                            <?php echo e(number_format($book->total_hadits)); ?> hadits
                        </span>
                    </div>
                    <h3 class="font-bold text-sm text-tazkia-navy dark:text-white leading-tight mb-2 group-hover:text-tazkia-orange transition-colors">
                        <?php echo e($book->name); ?>

                    </h3>
                    <?php if($book->name_arabic): ?>
                    <p class="font-arabic text-base text-right text-gray-500 dark:text-gray-400 leading-loose truncate">
                        <?php echo e($book->name_arabic); ?>

                    </p>
                    <?php endif; ?>
                </div>
            </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="col-span-3 text-center py-10 text-gray-400">
                <i class="fa-solid fa-book-open text-4xl mb-3"></i>
                <p>Tidak ada data buku hadits</p>
            </div>
            <?php endif; ?>
        </div>
        <div class="h-6"></div>
    </div>

    
    <div id="hadist-content-tema" class="hadist-content-section hidden">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            <?php
            $temaIcons = ['fa-heart', 'fa-book', 'fa-users', 'fa-star', 'fa-mosque', 'fa-hands-praying', 'fa-coins', 'fa-handshake', 'fa-school', 'fa-leaf', 'fa-sun', 'fa-moon', 'fa-shield', 'fa-dove', 'fa-fire'];
            $temaColors = ['blue', 'rose', 'green', 'yellow', 'indigo', 'purple', 'orange', 'teal', 'red', 'cyan', 'amber', 'emerald', 'violet', 'pink', 'sky'];
            ?>
            <?php $__empty_1 = true; $__currentLoopData = $tema; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div
                class="bg-white dark:bg-tazkia-darkCard rounded-2xl p-5 shadow-sm border border-gray-100 dark:border-gray-700 hover:border-tazkia-orange hover:shadow-md transition-all cursor-pointer group">
                <div class="flex items-center gap-4">
                    <div
                        class="w-11 h-11 rounded-xl bg-tazkia-navy dark:bg-gray-800 text-white flex items-center justify-center shrink-0 group-hover:bg-tazkia-orange transition-colors">
                        <i class="fa-solid <?php echo e($temaIcons[$loop->index % count($temaIcons)]); ?>"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-base text-tazkia-navy dark:text-white leading-tight">
                            <?php echo e($t->name); ?>

                        </h3>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">Tema #<?php echo e($t->id); ?></p>
                    </div>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="col-span-3 text-center py-10 text-gray-400">
                <i class="fa-solid fa-tags text-4xl mb-3"></i>
                <p>Tidak ada data tema</p>
            </div>
            <?php endif; ?>
        </div>
        <div class="h-6"></div>
    </div>

    
    <div id="hadist-content-kedudukan" class="hadist-content-section hidden">
        <?php
        $kedudukanGradients = [
            'from-green-500 to-emerald-600',
            'from-blue-500 to-sky-600',
            'from-yellow-500 to-amber-600',
            'from-red-500 to-rose-600',
            'from-purple-500 to-violet-600',
        ];
        $kedudukanDesc = [
            'Shahih' => 'Hadits yang diriwayatkan oleh perawi yang adil dan dhabith, sanadnya bersambung hingga Rasulullah SAW.',
            'Hasan' => 'Hampir sama dengan shahih namun sedikit kurang kuat hafalan perawinya.',
            "Dha'if" => 'Hadits lemah yang kehilangan salah satu syarat hadits shahih atau hasan.',
            "Maudhu'" => 'Hadits palsu yang dibuat-buat dan dinisbatkan kepada Rasulullah SAW.',
        ];
        ?>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <?php $__empty_1 = true; $__currentLoopData = $kedudukan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div
                class="bg-white dark:bg-tazkia-darkCard rounded-2xl p-6 shadow-sm border border-gray-100 dark:border-gray-700 hover:border-tazkia-orange hover:shadow-md transition-all cursor-pointer group">
                <div class="flex items-center gap-4 mb-3">
                    <div
                        class="w-11 h-11 rounded-xl bg-tazkia-orange text-white flex items-center justify-center font-bold text-lg shrink-0">
                        <?php echo e($k->id); ?>

                    </div>
                    <div>
                        <h3 class="font-bold text-base text-tazkia-navy dark:text-white"><?php echo e($k->name); ?></h3>
                        <span class="text-[10px] font-bold tracking-wider text-tazkia-orange uppercase">Tingkatan Hadits</span>
                    </div>
                </div>
                <?php if(isset($kedudukanDesc[$k->name])): ?>
                <p class="text-sm text-gray-500 dark:text-gray-400 leading-relaxed">
                    <?php echo e($kedudukanDesc[$k->name]); ?>

                </p>
                <?php endif; ?>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="col-span-2 text-center py-10 text-gray-400">
                <i class="fa-solid fa-star-half-stroke text-4xl mb-3"></i>
                <p>Tidak ada data kedudukan</p>
            </div>
            <?php endif; ?>
        </div>
        <div class="h-6"></div>
    </div>

</div>

<script>
    function switchHadistTab(tabName) {
        document.querySelectorAll('.hadist-content-section').forEach(el => {
            el.classList.add('hidden');
            el.classList.remove('block');
        });

        const target = document.getElementById('hadist-content-' + tabName);
        if (target) {
            target.classList.remove('hidden');
            target.classList.add('block');
        }

        document.querySelectorAll('.hadist-filter-btn').forEach(btn => {
            btn.className = 'hadist-filter-btn px-5 py-2 rounded-full bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 text-gray-500 dark:text-gray-400 text-xs font-semibold whitespace-nowrap hover:bg-gray-50 dark:hover:bg-gray-700 transition shadow-sm';
        });

        const activeBtn = document.getElementById('btn-hadist-' + tabName);
        if (activeBtn) {
            activeBtn.className = 'hadist-filter-btn px-5 py-2 rounded-full bg-tazkia-navy text-white text-xs font-bold whitespace-nowrap shadow-sm transition-all';
        }
    }
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\tazkia1\Herd\aplikasi-tazkia\resources\views/hadist/index.blade.php ENDPATH**/ ?>