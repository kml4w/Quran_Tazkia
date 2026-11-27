<header class="h-16 bg-white dark:bg-tazkia-darkCard border-b border-gray-100 dark:border-gray-700 px-4 md:px-8 flex items-center justify-between shadow-xs sticky top-0 z-40">
    <div class="flex items-center gap-3">
        <!-- Mobile Sidebar Drawer Toggle Button -->
        <button id="admin-sidebar-mobile-toggle" @click="sidebarOpen = true" class="md:hidden w-9 h-9 rounded-xl bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300 flex items-center justify-center">
            <i class="fa-solid fa-bars text-lg"></i>
        </button>

        <h1 class="font-bold text-base md:text-xl text-tazkia-navy dark:text-white flex items-center gap-2">
            @yield('admin_title', 'Dashboard Admin')
        </h1>
    </div>

    <div class="flex items-center gap-3">
        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-amber-100 dark:bg-amber-950/40 text-amber-800 dark:text-amber-300">
            <span class="w-2 h-2 rounded-full bg-amber-500 animate-ping"></span>
            Role: Administrator
        </span>
    </div>
</header>
