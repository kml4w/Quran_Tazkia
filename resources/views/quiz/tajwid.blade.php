@extends('layouts.app')

@section('title', 'Hukum Tajwid - Kuis Qur\'an Tazkia')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-6">
    <div class="mb-6">
        <a href="{{ route('kuis.index') }}" class="text-tazkia-navy hover:text-emerald-600 font-semibold flex items-center gap-2">
            <i class="fa-solid fa-arrow-left"></i> Kembali ke Katalog Game
        </a>
    </div>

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

    <!-- Duolingo-Style Level Progression Path Tree -->
    <div class="mb-12">
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-emerald-100 text-emerald-600 mb-4 text-3xl">
                <i class="fa-solid fa-graduation-cap"></i>
            </div>
            <h3 class="text-3xl font-black text-tazkia-navy dark:text-white">Peta Level Tajwid</h3>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-2">Selesaikan kuis berurutan untuk membuka level tajwid berikutnya!</p>
        </div>

        <div class="relative max-w-md mx-auto py-4">
            <!-- Central Path Line -->
            <div class="absolute top-0 bottom-0 left-1/2 -translate-x-1/2 w-4 bg-gray-200 dark:bg-gray-700 rounded-full z-0"></div>

            <div class="space-y-16 relative z-10">
                @forelse($quizzes as $quiz)
                    @php
                        $reqLevel = $quiz->level_required;
                        $isUnlocked = ($reqLevel <= $userLevel) || !auth()->check();
                        $attempt = $userAttempts->get($quiz->id);
                        $isCompleted = $attempt ? $attempt->is_completed : false;
                        
                        // Zig-zag offset for Duolingo tree feel
                        $offsets = ['transform md:translate-x-0', 'transform md:-translate-x-12', 'transform md:translate-x-12'];
                        $offsetClass = $offsets[$loop->index % 3];
                    @endphp

                    <div class="flex flex-col items-center text-center {{ $offsetClass }}">
                        <!-- Node Button Circle -->
                        @if($isUnlocked)
                            <a href="{{ route('kuis.show', $quiz->id) }}"
                                class="w-28 h-28 rounded-full flex flex-col items-center justify-center text-white font-bold transition transform hover:scale-110 shadow-xl relative border-4 border-white dark:border-gray-900 {{ $isCompleted ? 'bg-gradient-to-tr from-emerald-600 to-teal-400' : 'bg-gradient-to-tr from-tazkia-orange to-amber-500 ring-8 ring-orange-200 dark:ring-orange-950 animate-bounce' }}">
                                @if($isCompleted)
                                    <i class="fa-solid fa-check text-3xl"></i>
                                    <span class="text-xs font-black tracking-wider uppercase mt-1">Selesai</span>
                                @else
                                    <i class="fa-solid {{ $quiz->icon ?? 'fa-graduation-cap' }} text-3xl"></i>
                                    <span class="text-xs font-black tracking-wider uppercase mt-1">L{{ $reqLevel }}</span>
                                @endif
                            </a>
                        @else
                            <div class="w-28 h-28 rounded-full bg-gray-300 dark:bg-gray-700 text-gray-500 dark:text-gray-400 flex flex-col items-center justify-center font-bold shadow border-4 border-white dark:border-gray-900 cursor-not-allowed z-10">
                                <i class="fa-solid fa-lock text-3xl mb-1"></i>
                                <span class="text-xs uppercase font-bold">Terkunci</span>
                            </div>
                        @endif

                        <!-- Level Description Pill Card -->
                        <div class="mt-4 bg-white dark:bg-tazkia-darkCard border-2 border-gray-100 dark:border-gray-700 px-5 py-4 rounded-3xl shadow-md max-w-[280px] w-full z-20 relative before:content-[''] before:absolute before:-top-2 before:left-1/2 before:-translate-x-1/2 before:w-4 before:h-4 before:bg-white before:dark:bg-tazkia-darkCard before:rotate-45 before:border-l-2 before:border-t-2 before:border-gray-100 before:dark:border-gray-700">
                            <h4 class="font-bold text-gray-900 dark:text-white text-base leading-snug">{{ $quiz->title }}</h4>
                            <div class="mt-3 text-xs font-bold text-tazkia-navy dark:text-emerald-400 flex items-center justify-center gap-3">
                                <span class="flex items-center gap-1 bg-emerald-50 dark:bg-emerald-900/30 px-2 py-1 rounded-md text-emerald-600"><i class="fa-regular fa-clock"></i> {{ $quiz->duration_minutes }}m</span>
                                <span class="flex items-center gap-1 bg-amber-50 dark:bg-amber-900/30 px-2 py-1 rounded-md text-amber-600"><i class="fa-solid fa-trophy"></i> {{ $quiz->points }} XP</span>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center text-gray-500 dark:text-gray-400 py-10 bg-white dark:bg-gray-800 rounded-2xl shadow">
                        <i class="fa-solid fa-box-open text-4xl mb-4 opacity-50"></i>
                        <p class="font-bold">Belum ada kuis Tajwid yang tersedia.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
