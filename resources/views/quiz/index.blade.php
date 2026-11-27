@extends('layouts.app')

@section('title', 'Kuis & Level Gamifikasi - Qur\'an Tazkia')

@section('content')
<div class="max-w-6xl mx-auto px-4 py-6">
    <!-- Header Stats Bar (Duolingo Style) -->
    <div class="bg-tazkia-navy text-white rounded-3xl p-5 md:p-6 mb-8 shadow-lg flex flex-wrap items-center justify-between gap-4">
        <div class="flex items-center gap-4">
            <div class="w-14 h-14 rounded-2xl bg-orange-500 text-white font-black text-xl flex items-center justify-center shadow">
                L{{ $userLevel }}
            </div>
            <div>
                <span class="text-xs text-blue-200 uppercase font-bold tracking-wider">Level Gamifikasi</span>
                <h2 class="text-lg md:text-xl font-bold">
                    @auth
                        {{ auth()->user()->level_name }}
                    @else
                        Modus Tamu (Tingkat {{ $userLevel }})
                    @endauth
                </h2>
            </div>
        </div>

        <!-- Duolingo Stats: Hearts, Streak, XP -->
        <div class="flex items-center gap-4 text-sm font-bold">
            <div class="flex items-center gap-1.5 bg-white/10 px-4 py-2 rounded-2xl" title="Nyawa / Hati">
                <i class="fa-solid fa-heart text-red-500 text-lg animate-pulse"></i>
                <span>5/5</span>
            </div>
            <div class="flex items-center gap-1.5 bg-white/10 px-4 py-2 rounded-2xl" title="Streak Hari Beruntun">
                <i class="fa-solid fa-fire text-orange-400 text-lg"></i>
                <span>{{ auth()->check() ? auth()->user()->streak_count : 0 }}</span>
            </div>
            <div class="flex items-center gap-1.5 bg-white/10 px-4 py-2 rounded-2xl" title="Total XP">
                <i class="fa-solid fa-trophy text-amber-300 text-lg"></i>
                <span>{{ auth()->check() ? number_format(auth()->user()->xp_total) : 0 }} XP</span>
            </div>
        </div>
    </div>

    @if(session('error'))
        <div class="bg-red-50 dark:bg-gray-800 text-red-700 dark:text-red-300 p-4 rounded-2xl mb-6 border border-red-200 dark:border-gray-700 flex items-center gap-3">
            <i class="fa-solid fa-triangle-exclamation text-xl shrink-0"></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <div class="text-center mb-10">
        <h3 class="text-3xl font-black text-tazkia-navy dark:text-white">Pilih Mode Permainan</h3>
        <p class="text-gray-500 dark:text-gray-400 mt-2 text-lg">Pilih kategori kuis yang ingin kamu mainkan hari ini</p>
    </div>

    <!-- Kategori Game Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
        <!-- Tajwid -->
        <a href="{{ route('kuis.tajwid') }}" class="group block h-full">
            <div class="bg-white dark:bg-tazkia-darkCard rounded-3xl p-6 h-full border-2 border-gray-100 dark:border-gray-700 shadow-md hover:shadow-xl hover:-translate-y-2 transition-all duration-300 flex flex-col relative overflow-hidden group-hover:border-emerald-500 dark:group-hover:border-emerald-500">
                <div class="absolute top-0 right-0 w-32 h-32 bg-emerald-500/10 rounded-bl-full -mr-8 -mt-8 transition-transform group-hover:scale-110"></div>
                <div class="w-16 h-16 bg-emerald-100 dark:bg-emerald-900/40 text-emerald-600 dark:text-emerald-400 rounded-2xl flex items-center justify-center text-3xl mb-6 shadow-sm">
                    <i class="fa-solid fa-graduation-cap"></i>
                </div>
                <h4 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">Hukum Tajwid</h4>
                <p class="text-gray-500 dark:text-gray-400 text-sm flex-grow mb-6">Pelajari hukum tajwid melalui level-level berdasarkan topik seperti Nun Mati, Mim Mati, Mad, dll. Contoh diambil langsung dari ayat Al-Quran.</p>
                <div class="mt-auto flex items-center justify-between text-emerald-600 dark:text-emerald-400 font-bold">
                    <span>Mainkan Sekarang</span>
                    <i class="fa-solid fa-arrow-right transform group-hover:translate-x-2 transition-transform"></i>
                </div>
            </div>
        </a>

        <!-- Mufradat -->
        <a href="{{ route('kuis.mufradat') }}" class="group block h-full">
            <div class="bg-white dark:bg-tazkia-darkCard rounded-3xl p-6 h-full border-2 border-gray-100 dark:border-gray-700 shadow-md hover:shadow-xl hover:-translate-y-2 transition-all duration-300 flex flex-col relative overflow-hidden group-hover:border-blue-500 dark:group-hover:border-blue-500">
                <div class="absolute top-0 right-0 w-32 h-32 bg-blue-500/10 rounded-bl-full -mr-8 -mt-8 transition-transform group-hover:scale-110"></div>
                <div class="w-16 h-16 bg-blue-100 dark:bg-blue-900/40 text-blue-600 dark:text-blue-400 rounded-2xl flex items-center justify-center text-3xl mb-6 shadow-sm">
                    <i class="fa-solid fa-language"></i>
                </div>
                <h4 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">Kosakata Mufradat</h4>
                <p class="text-gray-500 dark:text-gray-400 text-sm flex-grow mb-6">Perkaya kosakata bahasa Arab per surah. Tebak terjemahan Arab ke Indonesia dan sebaliknya untuk setiap kata dalam surah.</p>
                <div class="mt-auto flex items-center justify-between text-blue-600 dark:text-blue-400 font-bold">
                    <span>Mainkan Sekarang</span>
                    <i class="fa-solid fa-arrow-right transform group-hover:translate-x-2 transition-transform"></i>
                </div>
            </div>
        </a>

        <!-- Tebak Ayat -->
        <a href="{{ route('kuis.tebakAyat') }}" class="group block h-full">
            <div class="bg-white dark:bg-tazkia-darkCard rounded-3xl p-6 h-full border-2 border-gray-100 dark:border-gray-700 shadow-md hover:shadow-xl hover:-translate-y-2 transition-all duration-300 flex flex-col relative overflow-hidden group-hover:border-purple-500 dark:group-hover:border-purple-500">
                <div class="absolute top-0 right-0 w-32 h-32 bg-purple-500/10 rounded-bl-full -mr-8 -mt-8 transition-transform group-hover:scale-110"></div>
                <div class="w-16 h-16 bg-purple-100 dark:bg-purple-900/40 text-purple-600 dark:text-purple-400 rounded-2xl flex items-center justify-center text-3xl mb-6 shadow-sm">
                    <i class="fa-solid fa-puzzle-piece"></i>
                </div>
                <h4 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">Tebak Ayat</h4>
                <p class="text-gray-500 dark:text-gray-400 text-sm flex-grow mb-6">Lengkapi potongan ayat dari surah di Al-Quran. Uji hafalan dan ketelitian bacaan per surah dengan memilih kata yang tepat.</p>
                <div class="mt-auto flex items-center justify-between text-purple-600 dark:text-purple-400 font-bold">
                    <span>Mainkan Sekarang</span>
                    <i class="fa-solid fa-arrow-right transform group-hover:translate-x-2 transition-transform"></i>
                </div>
            </div>
        </a>
    </div>
</div>
@endsection
