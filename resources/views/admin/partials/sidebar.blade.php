<div :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
     class="fixed inset-y-0 left-0 z-50 w-64 bg-tazkia-navy text-white transition-transform duration-300 ease-in-out md:translate-x-0 md:static md:inset-0 flex flex-col justify-between shadow-2xl">

    <!-- Top Sidebar Brand & Logo -->
    <div>
        <div class="h-16 flex items-center justify-between px-6 border-b border-white/10">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 font-bold text-lg text-white">
                <img src="{{ asset('Logo_-_Univ_Tazkia-1.png') }}" alt="Logo Tazkia" class="w-8 h-8 object-contain">
                <span>Admin Console</span>
            </a>
            <button @click="sidebarOpen = false" class="md:hidden text-white/70 hover:text-white">
                <i class="fa-solid fa-xmark text-xl"></i>
            </button>
        </div>

        <!-- Navigation Links -->
        <nav class="p-4 space-y-1.5 font-medium text-sm">
            @php
                $currentRoute = Route::currentRouteName();
            @endphp

            <!-- Dashboard / Ringkasan -->
            <a href="{{ route('admin.dashboard') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-2xl transition-all duration-200 {{ str_contains($currentRoute, 'admin.dashboard') ? 'bg-tazkia-orange text-white font-bold shadow-lg shadow-orange-500/20' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                <i class="fa-solid fa-chart-pie text-lg"></i>
                <span>Ringkasan Platform</span>
            </a>

            <!-- Kelola Kuis & Soal -->
            <a href="{{ route('admin.quiz.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-2xl transition-all duration-200 {{ str_contains($currentRoute, 'admin.quiz') && !str_contains($currentRoute, 'skor') ? 'bg-tazkia-orange text-white font-bold shadow-lg shadow-orange-500/20' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                <i class="fa-solid fa-puzzle-piece text-lg"></i>
                <span>Kelola Kuis</span>
            </a>

            <!-- Kelola Skor & Rekap Kuis -->
            <a href="{{ route('admin.quiz.skor') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-2xl transition-all duration-200 {{ str_contains($currentRoute, 'admin.quiz.skor') ? 'bg-tazkia-orange text-white font-bold shadow-lg shadow-orange-500/20' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                <i class="fa-solid fa-trophy text-lg"></i>
                <span>Kelola Skor Kuis</span>
            </a>


            <!-- Kelola Pengguna -->
            <a href="{{ route('admin.users.index') }}"
               class="flex items-center gap-3 px-4 py-3 rounded-2xl transition-all duration-200 {{ str_contains($currentRoute, 'admin.users') ? 'bg-tazkia-orange text-white font-bold shadow-lg shadow-orange-500/20' : 'text-blue-100 hover:bg-white/10 hover:text-white' }}">
                <i class="fa-solid fa-users text-lg"></i>
                <span>Kelola Pengguna</span>
            </a>

            <div class="pt-4 pb-2 text-[11px] font-bold text-white/40 uppercase tracking-wider px-4">
                Navigasi Publik
            </div>

            <a href="{{ route('home') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-2xl text-blue-200 hover:bg-white/10 hover:text-white transition">
                <i class="fa-solid fa-house text-base"></i>
                <span>Kembali ke Web</span>
            </a>
            <a href="{{ route('kuis.index') }}" class="flex items-center gap-3 px-4 py-2.5 rounded-2xl text-blue-200 hover:bg-white/10 hover:text-white transition">
                <i class="fa-solid fa-gamepad text-base"></i>
                <span>Katalog Kuis Publik</span>
            </a>
        </nav>
    </div>

    <!-- Bottom Admin User Profile & Logout -->
    <div class="p-4 border-t border-white/10 bg-black/10 space-y-2">
        <div class="flex items-center gap-3 px-2 py-1">
            <div class="w-9 h-9 rounded-full bg-tazkia-orange text-white font-bold flex items-center justify-center text-sm shadow-xs shrink-0">
                {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
            </div>
            <div class="overflow-hidden text-xs">
                <p class="font-bold text-white truncate">{{ auth()->user()->name ?? 'Admin Tazkia' }}</p>
                <p class="text-white/60 truncate">{{ auth()->user()->email ?? 'admin@tazkia.ac.id' }}</p>
            </div>
        </div>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="w-full mt-2 py-2 px-3 rounded-xl bg-white/10 hover:bg-rose-600 text-white font-semibold text-xs transition flex items-center justify-center gap-2">
                <i class="fa-solid fa-arrow-right-from-bracket"></i>
                <span>Logout</span>
            </button>
        </form>
    </div>

</div>
