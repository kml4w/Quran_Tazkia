<?php $__env->startSection('content'); ?>
<div class="view-section max-w-4xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <a href="/"
            class="flex items-center gap-2 text-gray-500 dark:text-gray-300 hover:text-tazkia-navy dark:hover:text-white font-medium bg-white dark:bg-tazkia-darkCard px-4 py-2 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 transition-colors text-sm">
            <i class="fa-solid fa-arrow-left"></i> Beranda
        </a>
        <div class="relative flex-1 max-w-sm ml-4">
            <input type="text" id="directorySearchInput"
                class="w-full py-2.5 pl-4 pr-10 rounded-xl outline-none text-gray-700 dark:text-white text-sm bg-white dark:bg-tazkia-darkCard border border-gray-200 dark:border-gray-700 focus:border-tazkia-orange"
                placeholder="Cari Surah...">
        </div>
    </div>

    <!-- Tab Switcher -->
    <div class="mb-6 flex gap-3 flex-wrap">
        <button class="index-tab bg-tazkia-navy text-white font-semibold py-2 px-6 rounded-xl text-sm transition shadow-sm">Surah</button>
        <button class="index-tab bg-white dark:bg-tazkia-darkCard border border-gray-200 dark:border-gray-700 text-gray-700 dark:text-gray-300 hover:bg-gray-50 font-semibold py-2 px-6 rounded-xl text-sm transition shadow-sm">Juz</button>
        <button class="index-tab bg-white dark:bg-tazkia-darkCard border border-gray-200 dark:border-gray-700 text-gray-700 dark:text-gray-300 hover:bg-gray-50 font-semibold py-2 px-6 rounded-xl text-sm transition shadow-sm">Halaman</button>
        <button class="index-tab bg-white dark:bg-tazkia-darkCard border border-gray-200 dark:border-gray-700 text-gray-700 dark:text-gray-300 hover:bg-gray-50 font-semibold py-2 px-6 rounded-xl text-sm transition shadow-sm">Index Ayat</button>
    </div>

    <div id="list-surah" class="space-y-3">
        <?php $__currentLoopData = $surahs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $surah): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <a href="<?php echo e(route('quran.show', $surah['number'])); ?>" class="surah-card group bg-white dark:bg-tazkia-darkCard rounded-2xl flex items-center justify-between p-4 cursor-pointer shadow-sm border border-gray-100 dark:border-gray-700 hover:shadow-md transition-all">
            <div class="flex items-center gap-4">
                <div class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0 bg-tazkia-navy dark:bg-gray-800 group-hover:bg-tazkia-orange transition-colors">
                    <span class="font-bold text-white text-xs"><?php echo e($surah['number']); ?></span>
                </div>
                <div>
                    <h4 class="surah-name font-bold text-gray-800 dark:text-white text-base group-hover:text-tazkia-navy transition-colors"><?php echo e($surah['name_english']); ?></h4>
                    <div class="flex items-center gap-2 mt-0.5">
                        <span class="text-[10px] uppercase font-bold tracking-wider px-2 py-0.5 bg-blue-50 dark:bg-gray-800 text-tazkia-navy dark:text-blue-300 rounded"><?php echo e($surah['revelation_place']); ?></span>
                        <span class="text-xs text-gray-400 font-medium"><?php echo e($surah['verses_count']); ?> Ayat</span>
                    </div>
                </div>
            </div>
            <div class="font-arabic text-xl text-gray-700 dark:text-gray-200"><?php echo e($surah['name_arabic']); ?></div>
        </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</div>

<script>
function filterDirectory(query) {
    if (!query) query = '';
    // Hapus spasi dan tanda baca agar pencarian lebih fleksibel (misal: "annas" cocok dengan "An-Nas")
    const q = query.toLowerCase().replace(/[^a-z0-9]/g, '');
    
    document.querySelectorAll('.surah-card').forEach(card => {
        const textContent = (card.innerText || card.textContent || '').toLowerCase().replace(/[^a-z0-9]/g, '');
        if (textContent.includes(q)) {
            card.style.display = 'flex';
        } else {
            card.style.display = 'none';
        }
    });
}

document.addEventListener('DOMContentLoaded', () => {
    const searchInput = document.getElementById('directorySearchInput');
    if (searchInput) {
        // Gunakan addEventListener untuk 'input' agar lebih reliable di semua browser/HP
        searchInput.addEventListener('input', function(e) {
            filterDirectory(e.target.value);
        });

        // Cek jika ada query parameter
        const urlParams = new URLSearchParams(window.location.search);
        const search = urlParams.get('search');
        if (search) {
            searchInput.value = search;
            filterDirectory(search);
        }
    }
});
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\tazkia1\Herd\aplikasi-tazkia\resources\views/quran/index.blade.php ENDPATH**/ ?>