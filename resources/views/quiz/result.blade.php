@extends('layouts.app')

@section('title', 'Hasil Kuis - Qur\'an Tazkia')

@section('content')
<div class="max-w-2xl mx-auto px-4 py-10">
    @php
        $score = session('quiz_score', 100);
        $correct = session('quiz_correct', 3);
        $total = session('quiz_total', 3);
        $xp = session('quiz_xp', $quiz->points);
        $isGuest = session('quiz_is_guest', auth()->guest());
        $details = session('quiz_details', []);
    @endphp

    <div class="bg-white dark:bg-tazkia-darkCard rounded-3xl border border-gray-100 dark:border-gray-700 shadow-xl overflow-hidden text-center p-8 md:p-10">
        <!-- Trophy Header Icon -->
        <div class="w-24 h-24 rounded-full bg-orange-50 dark:bg-gray-800 text-tazkia-orange flex items-center justify-center text-4xl mx-auto mb-6 shadow-inner">
            @if($score >= 80)
                <i class="fa-solid fa-trophy text-amber-500 animate-bounce"></i>
            @elseif($score >= 60)
                <i class="fa-solid fa-medal text-amber-400"></i>
            @else
                <i class="fa-solid fa-star-half-stroke text-blue-500"></i>
            @endif
        </div>

        <h2 class="text-2xl md:text-3xl font-bold text-tazkia-navy dark:text-white mb-2">Hasil Evaluasi Kuis</h2>
        <p class="text-gray-500 dark:text-gray-300 text-sm mb-6">{{ $quiz->title }}</p>

        <!-- Score & XP Card -->
        <div class="grid grid-cols-2 gap-4 max-w-sm mx-auto mb-6">
            <div class="bg-blue-50/80 dark:bg-gray-800/80 rounded-2xl p-5 border border-blue-100 dark:border-gray-700">
                <span class="text-xs text-gray-500 dark:text-gray-400 font-semibold block mb-1">Skor Akhir</span>
                <span class="text-3xl md:text-4xl font-bold text-tazkia-navy dark:text-blue-300">{{ $score }}%</span>
            </div>
            <div class="bg-orange-50/80 dark:bg-gray-800/80 rounded-2xl p-5 border border-orange-100 dark:border-gray-700">
                <span class="text-xs text-gray-500 dark:text-gray-400 font-semibold block mb-1">XP Diperoleh</span>
                <span class="text-3xl md:text-4xl font-bold text-tazkia-orange">+{{ $xp }} XP</span>
            </div>
        </div>

        <!-- Guest Prompt Notice -->
        @if($isGuest)
            <div class="bg-amber-50 dark:bg-gray-800 border border-amber-200 dark:border-gray-700 rounded-2xl p-4 mb-6 text-left flex items-start gap-3">
                <i class="fa-solid fa-triangle-exclamation text-amber-600 text-xl shrink-0 mt-0.5"></i>
                <div class="text-xs md:text-sm text-amber-900 dark:text-amber-200">
                    <strong class="block mb-1 text-amber-950 dark:text-white">XP Tidak Disimpan (Modus Tamu)</strong>
                    Anda belum login sehingga perolehan <strong>+{{ $xp }} XP</strong> tidak dapat disimpan. Silakan <a href="{{ route('login') }}" class="underline font-bold text-tazkia-orange hover:text-orange-600">Login / Daftar Akun</a> untuk mulai mengumpulkan XP, naik level, dan masuk Papan Peringkat!
                </div>
            </div>
        @else
            <div class="bg-green-50 dark:bg-gray-800 border border-green-200 dark:border-gray-700 rounded-2xl p-4 mb-6 text-xs md:text-sm text-green-800 dark:text-green-200 flex items-center justify-center gap-2">
                <i class="fa-solid fa-circle-check text-green-600 text-lg"></i>
                <span>Selamat! Perolehan <strong>+{{ $xp }} XP</strong> telah berhasil disimpan ke akun Anda.</span>
            </div>
        @endif

        <p class="text-sm text-gray-600 dark:text-gray-300 mb-8">
            Anda berhasil menjawab <strong class="text-tazkia-navy dark:text-white">{{ $correct }}</strong> dari <strong class="text-tazkia-navy dark:text-white">{{ $total }}</strong> soal dengan tepat!
        </p>

        <!-- Detailed Answers Breakdown -->
        @if(count($details) > 0)
            <div class="text-left mb-8 space-y-4 pt-6 border-t border-gray-100 dark:border-gray-700">
                <h4 class="font-bold text-tazkia-navy dark:text-white text-base">Pembahasan Jawaban:</h4>
                @foreach($details as $d)
                    <div class="p-4 rounded-2xl border {{ $d['is_correct'] ? 'border-green-200 bg-green-50/50 dark:bg-green-900/20' : 'border-red-200 bg-red-50/50 dark:bg-red-900/20' }}">
                        <p class="font-semibold text-sm text-gray-900 dark:text-white mb-2">{{ $loop->iteration }}. {{ $d['question'] }}</p>
                        <p class="text-xs text-gray-600 dark:text-gray-300">
                            Jawaban Anda: <span class="font-bold {{ $d['is_correct'] ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400' }}">{{ $d['submitted'] ?? '(Tidak diisi)' }}</span>
                        </p>
                        @if(!$d['is_correct'])
                            <p class="text-xs text-gray-600 dark:text-gray-300 mt-1">
                                Jawaban Benar: <span class="font-bold text-green-600 dark:text-green-400">{{ $d['correct'] }}</span>
                            </p>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif

        <!-- Action Buttons -->
        <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
            <a href="{{ route('kuis.show', $quiz->id) }}"
                class="w-full sm:w-auto bg-gray-100 hover:bg-gray-200 dark:bg-gray-800 dark:hover:bg-gray-700 text-gray-800 dark:text-white font-semibold py-3 px-6 rounded-xl transition">
                <i class="fa-solid fa-rotate-right mr-1"></i> Coba Lagi
            </a>
            <a href="{{ route('kuis.index') }}"
                class="w-full sm:w-auto bg-tazkia-navy hover:bg-blue-900 text-white font-bold py-3 px-6 rounded-xl transition">
                Kembali ke Katalog
            </a>
            @auth
                <a href="{{ route('kuis.leaderboard') }}"
                    class="w-full sm:w-auto bg-tazkia-orange hover:bg-tazkia-orangeLight text-white font-bold py-3 px-6 rounded-xl transition">
                    <i class="fa-solid fa-trophy mr-1"></i> Papan Peringkat
                </a>
            @else
                <a href="{{ route('login') }}"
                    class="w-full sm:w-auto bg-tazkia-orange hover:bg-tazkia-orangeLight text-white font-bold py-3 px-6 rounded-xl transition">
                    <i class="fa-solid fa-right-to-bracket mr-1"></i> Login Simpan XP
                </a>
            @endauth
        </div>
    </div>
</div>
@endsection
