<div id="sidebar-overlay" class="fixed inset-0 bg-black/50 z-50 hidden transition-opacity"
    onclick="toggleSidebar()"></div>
<aside id="sidebar-menu"
    class="fixed top-0 left-0 h-full w-80 bg-white dark:bg-tazkia-darkCard dark:text-white shadow-2xl z-50 transform -translate-x-full transition-transform duration-300 ease-in-out flex flex-col">
    <div
        class="p-6 border-b border-gray-100 dark:border-gray-700 flex justify-between items-center bg-tazkia-navy text-white">
        <div class="flex items-center gap-3">
            <div class="w-12 h-12 bg-white rounded flex items-center justify-center p-1 shrink-0">
                <img src="<?php echo e(asset('images/Logo_-_Univ_Tazkia-1.png')); ?>" alt="Tazkia Logo" class="w-full h-full object-contain">
            </div>
            <div>
                <h3 class="font-bold text-base leading-tight">Qur'an Tazkia</h3>
                <p class="text-xs text-blue-200">Program 5T</p>
            </div>
        </div>
        <button onclick="toggleSidebar()"
            class="w-8 h-8 rounded-full bg-white/10 flex items-center justify-center hover:bg-white/20 transition">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>
    <div class="flex-1 overflow-y-auto p-4 space-y-2 font-medium">
        <a href="<?php echo e(url('/')); ?>"
            class="w-full text-left px-4 py-3 rounded-xl hover:bg-blue-50 dark:hover:bg-gray-700 text-gray-700 dark:text-gray-200 hover:text-tazkia-navy dark:hover:text-white flex items-center gap-3 transition">
            <i class="fa-solid fa-house w-5 text-tazkia-orange"></i> Beranda
        </a>
        <a href="<?php echo e(route('quran.index')); ?>"
            class="w-full text-left px-4 py-3 rounded-xl hover:bg-blue-50 dark:hover:bg-gray-700 text-gray-700 dark:text-gray-200 hover:text-tazkia-navy dark:hover:text-white flex items-center gap-3 transition">
            <i class="fa-solid fa-book-open w-5 text-tazkia-orange"></i> Al-Qur'an
        </a>
        <a href="<?php echo e(route('kuis.index')); ?>"
            class="w-full text-left px-4 py-3 rounded-xl hover:bg-blue-50 dark:hover:bg-gray-700 text-gray-700 dark:text-gray-200 hover:text-tazkia-navy dark:hover:text-white flex items-center gap-3 transition">
            <i class="fa-solid fa-clipboard-question w-5 text-tazkia-orange"></i> Kuis Harian
        </a>
        <a href="#"
            class="w-full text-left px-4 py-3 rounded-xl hover:bg-blue-50 dark:hover:bg-gray-700 text-gray-700 dark:text-gray-200 hover:text-tazkia-navy dark:hover:text-white flex items-center gap-3 transition">
            <i class="fa-solid fa-hand-holding-dollar w-5 text-tazkia-orange"></i> Donasi & Wakaf
        </a>
        <a href="<?php echo e(route('tajwid.index')); ?>"
            class="w-full text-left px-4 py-3 rounded-xl hover:bg-blue-50 dark:hover:bg-gray-700 text-gray-700 dark:text-gray-200 hover:text-tazkia-navy dark:hover:text-white flex items-center gap-3 transition">
            <i class="fa-solid fa-graduation-cap w-5 text-tazkia-orange"></i> Panduan Tajwid
        </a>
        <a href="#"
            class="w-full text-left px-4 py-3 rounded-xl hover:bg-blue-50 dark:hover:bg-gray-700 text-gray-700 dark:text-gray-200 hover:text-tazkia-navy dark:hover:text-white flex items-center gap-3 transition">
            <i class="fa-solid fa-scale-balanced w-5 text-tazkia-orange"></i> Ayat Hadist Ekonomi
        </a>
        <a href="#"
            class="w-full text-left px-4 py-3 rounded-xl hover:bg-blue-50 dark:hover:bg-gray-700 text-gray-700 dark:text-gray-200 hover:text-tazkia-navy dark:hover:text-white flex items-center gap-3 transition">
            <i class="fa-solid fa-book-bookmark w-5 text-tazkia-orange"></i> Hadist Pilihan
        </a>
        <a href="#"
            class="w-full text-left px-4 py-3 rounded-xl hover:bg-blue-50 dark:hover:bg-gray-700 text-gray-700 dark:text-gray-200 hover:text-tazkia-navy dark:hover:text-white flex items-center gap-3 transition">
            <i class="fa-solid fa-circle-info w-5 text-tazkia-orange"></i> About (Tentang Kami)
        </a>
    </div>
    <div class="p-4 border-t border-gray-100 dark:border-gray-700 text-center text-xs text-gray-400">
        Quran Tazkia v2.8 &bull; 2026
    </div>
</aside>
<?php /**PATH C:\Users\tazkia1\Herd\aplikasi-tazkia\resources\views/components/sidebar.blade.php ENDPATH**/ ?>