<header id="main-header" class="bg-white dark:bg-tazkia-darkCard shadow-sm sticky top-0 z-40 transition-colors">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            <!-- Left Actions & Brand -->
            <div class="flex items-center gap-4">
                <button onclick="toggleSidebar()"
                    class="w-10 h-10 rounded-xl bg-gray-100 dark:bg-white/10 border border-gray-200 dark:border-white/20 flex items-center justify-center text-tazkia-navy dark:text-white hover:bg-gray-200 dark:hover:bg-white/20 transition"
                    title="Menu Navigasi">
                    <i class="fa-solid fa-bars text-lg"></i>
                </button>
                <!-- Logo & Brand -->
                <a href="<?php echo e(url('/')); ?>" class="flex items-center gap-3 cursor-pointer">
                    <img src="<?php echo e(asset('images/Logo_-_Univ_Tazkia-1.png')); ?>"
                        onerror="this.onerror=null; this.src='https://placehold.co/120x40/ffffff/132c5a?text=Logo+Tazkia'"
                        alt="Universitas Tazkia Logo" class="h-8 md:h-10 w-auto object-contain">
                    <div class="pl-3 border-l-2 border-gray-300 dark:border-white/30">
                        <h1 class="font-bold text-lg leading-tight tracking-wide"><span
                                class="text-tazkia-navy dark:text-white">QUR'AN</span> <span
                                class="text-tazkia-orange">TAZKIA</span></h1>
                    </div>
                </a>
            </div>

            <!-- Right Actions: Dark Mode -->
            <div class="flex items-center gap-2 md:gap-3">
                <button onclick="toggleDarkMode()" id="darkModeBtn"
                    class="text-tazkia-navy dark:text-yellow-400 hover:text-tazkia-navyLight dark:hover:text-white/80 transition p-2 rounded-full hover:bg-gray-100 dark:hover:bg-white/20"
                    title="Ganti Mode Gelap / Terang">
                    <i id="darkModeIcon" class="fa-solid fa-moon text-xl"></i>
                </button>

                <!-- Header Auth -->
                <?php if(auth()->guard()->guest()): ?>
                    <a href="<?php echo e(url('/login')); ?>" id="header-login-btn"
                        class="flex items-center gap-2 bg-tazkia-navy text-white px-3 md:px-4 py-1.5 md:py-2 rounded-xl text-xs md:text-sm font-bold hover:bg-tazkia-navyLight transition shadow-sm">
                        <i class="fa-solid fa-right-to-bracket"></i> Login
                    </a>
                <?php else: ?>
                    <form method="POST" action="<?php echo e(url('/logout')); ?>" class="inline">
                        <?php echo csrf_field(); ?>
                        <button type="submit" id="header-logout-btn"
                            class="flex items-center gap-2 bg-red-50 text-red-600 px-3 md:px-4 py-1.5 md:py-2 rounded-xl text-xs md:text-sm font-bold hover:bg-red-100 transition shadow-sm">
                            <i class="fa-solid fa-right-from-bracket"></i> Logout
                        </button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</header>
<?php /**PATH C:\Users\tazkia1\Herd\aplikasi-tazkia\resources\views/components/header.blade.php ENDPATH**/ ?>