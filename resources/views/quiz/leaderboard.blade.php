@extends('layouts.app')

@section('title', 'Papan Peringkat (Leaderboard) - Qur\'an Tazkia')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8">
    <div class="text-center mb-10">
        <span class="inline-block bg-orange-100 text-tazkia-orange font-bold text-xs uppercase px-4 py-1.5 rounded-full mb-3 tracking-wider">
            <i class="fa-solid fa-trophy mr-1"></i> Gamifikasi Tazkia
        </span>
        <h2 class="text-3xl md:text-4xl font-bold text-tazkia-navy dark:text-white mb-2">Papan Peringkat (Leaderboard)</h2>
        <p class="text-gray-500 dark:text-gray-300 text-sm md:text-base">Pengguna teraktif dengan perolehan XP dan streak tertinggi.</p>
    </div>

    <!-- Top 3 Podium Cards -->
    @if($topUsers->count() >= 1)
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12 items-end">
            <!-- Rank #2 (Silver) -->
            @if($topUsers->has(1))
                @php $user2 = $topUsers[1]; @endphp
                <div class="bg-white dark:bg-tazkia-darkCard rounded-3xl border border-gray-100 dark:border-gray-700 shadow-md p-6 text-center order-2 md:order-1 transform hover:-translate-y-1 transition">
                    <div class="relative inline-block mb-3">
                        <div class="w-20 h-20 rounded-full bg-slate-100 dark:bg-gray-800 border-4 border-slate-300 flex items-center justify-center text-2xl font-bold text-slate-700 overflow-hidden mx-auto">
                            @if($user2->avatar_url)
                                <img src="{{ $user2->avatar_url }}" alt="{{ $user2->name }}" class="w-full h-full object-cover">
                            @else
                                {{ strtoupper(substr($user2->name, 0, 1)) }}
                            @endif
                        </div>
                        <span class="absolute -bottom-2 right-1/2 translate-x-1/2 bg-slate-300 text-slate-900 text-xs font-black px-3 py-0.5 rounded-full shadow">#2</span>
                    </div>
                    <h4 class="font-bold text-gray-900 dark:text-white text-base truncate">{{ $user2->name }}</h4>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mb-3">{{ $user2->streak_count ?? 0 }} Hari Streak</p>
                    <div class="bg-slate-50 dark:bg-gray-800/60 rounded-xl py-2 px-4 inline-block">
                        <span class="font-bold text-tazkia-navy dark:text-blue-300 text-lg">{{ number_format($user2->xp_total ?? 0) }} XP</span>
                    </div>
                </div>
            @endif

            <!-- Rank #1 (Gold) -->
            @php $user1 = $topUsers[0]; @endphp
            <div class="bg-gradient-to-b from-amber-50 to-orange-50 dark:from-gray-800 dark:to-tazkia-darkCard rounded-3xl border-2 border-amber-400 shadow-xl p-8 text-center order-1 md:order-2 transform hover:-translate-y-2 transition relative overflow-hidden">
                <div class="absolute -top-3 left-1/2 -translate-x-1/2 bg-amber-400 text-slate-900 font-bold text-xs px-4 py-1 rounded-full shadow uppercase tracking-wider">
                    <i class="fa-solid fa-crown mr-1 text-amber-900"></i> Juara 1
                </div>
                <div class="relative inline-block mb-4 mt-2">
                    <div class="w-24 h-24 rounded-full bg-amber-100 dark:bg-gray-700 border-4 border-amber-400 flex items-center justify-center text-3xl font-bold text-amber-700 overflow-hidden mx-auto shadow-md">
                        @if($user1->avatar_url)
                            <img src="{{ $user1->avatar_url }}" alt="{{ $user1->name }}" class="w-full h-full object-cover">
                        @else
                            {{ strtoupper(substr($user1->name, 0, 1)) }}
                        @endif
                    </div>
                    <span class="absolute -bottom-2 right-1/2 translate-x-1/2 bg-amber-400 text-amber-950 text-xs font-black px-3.5 py-0.5 rounded-full shadow">#1</span>
                </div>
                <h4 class="font-bold text-gray-900 dark:text-white text-lg truncate">{{ $user1->name }}</h4>
                <p class="text-xs text-amber-700 dark:text-amber-300 mb-4 font-semibold"><i class="fa-solid fa-fire mr-1 text-orange-500"></i> {{ $user1->streak_count ?? 0 }} Hari Streak Aktivitas</p>
                <div class="bg-amber-400/20 dark:bg-amber-500/20 rounded-2xl py-3 px-6 inline-block border border-amber-300 dark:border-amber-700">
                    <span class="font-black text-amber-700 dark:text-amber-300 text-2xl">{{ number_format($user1->xp_total ?? 0) }} XP</span>
                </div>
            </div>

            <!-- Rank #3 (Bronze) -->
            @if($topUsers->has(2))
                @php $user3 = $topUsers[2]; @endphp
                <div class="bg-white dark:bg-tazkia-darkCard rounded-3xl border border-gray-100 dark:border-gray-700 shadow-md p-6 text-center order-3 transform hover:-translate-y-1 transition">
                    <div class="relative inline-block mb-3">
                        <div class="w-20 h-20 rounded-full bg-amber-100/50 dark:bg-gray-800 border-4 border-amber-700/60 flex items-center justify-center text-2xl font-bold text-amber-800 overflow-hidden mx-auto">
                            @if($user3->avatar_url)
                                <img src="{{ $user3->avatar_url }}" alt="{{ $user3->name }}" class="w-full h-full object-cover">
                            @else
                                {{ strtoupper(substr($user3->name, 0, 1)) }}
                            @endif
                        </div>
                        <span class="absolute -bottom-2 right-1/2 translate-x-1/2 bg-amber-700 text-white text-xs font-black px-3 py-0.5 rounded-full shadow">#3</span>
                    </div>
                    <h4 class="font-bold text-gray-900 dark:text-white text-base truncate">{{ $user3->name }}</h4>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mb-3">{{ $user3->streak_count ?? 0 }} Hari Streak</p>
                    <div class="bg-slate-50 dark:bg-gray-800/60 rounded-xl py-2 px-4 inline-block">
                        <span class="font-bold text-tazkia-navy dark:text-blue-300 text-lg">{{ number_format($user3->xp_total ?? 0) }} XP</span>
                    </div>
                </div>
            @endif
        </div>
    @endif

    <!-- Ranking Table (#4 onwards) -->
    <div class="bg-white dark:bg-tazkia-darkCard rounded-3xl border border-gray-100 dark:border-gray-700 shadow-lg overflow-hidden">
        <div class="p-6 border-b border-gray-100 dark:border-gray-700 flex items-center justify-between">
            <h3 class="font-bold text-lg text-tazkia-navy dark:text-white">Peringkat Pengguna</h3>
            <span class="text-xs text-gray-500 dark:text-gray-400">Diperbarui Real-time</span>
        </div>

        <div class="divide-y divide-gray-100 dark:divide-gray-700/60">
            @foreach($topUsers as $index => $u)
                <div class="p-4 md:p-5 flex items-center justify-between hover:bg-gray-50 dark:hover:bg-gray-800/50 transition">
                    <div class="flex items-center gap-4">
                        <span class="w-8 text-center font-bold text-sm text-gray-400 dark:text-gray-500">#{{ $index + 1 }}</span>
                        <div class="w-10 h-10 rounded-full bg-blue-50 dark:bg-gray-800 text-tazkia-navy dark:text-blue-300 flex items-center justify-center font-bold text-sm overflow-hidden">
                            @if($u->avatar_url)
                                <img src="{{ $u->avatar_url }}" alt="{{ $u->name }}" class="w-full h-full object-cover">
                            @else
                                {{ strtoupper(substr($u->name, 0, 1)) }}
                            @endif
                        </div>
                        <div>
                            <h5 class="font-bold text-gray-900 dark:text-white text-sm md:text-base">{{ $u->name }}</h5>
                            <span class="text-xs text-gray-500 dark:text-gray-400 flex items-center gap-1">
                                <i class="fa-solid fa-fire text-orange-500 text-xs"></i> {{ $u->streak_count ?? 0 }} hari berturut-turut
                            </span>
                        </div>
                    </div>
                    <div class="text-right">
                        <span class="font-bold text-tazkia-navy dark:text-blue-300 text-base md:text-lg block">{{ number_format($u->xp_total ?? 0) }}</span>
                        <span class="text-xs text-gray-400 uppercase tracking-wider">XP</span>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
