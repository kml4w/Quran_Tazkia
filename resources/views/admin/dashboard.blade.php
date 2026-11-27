@extends('admin.layouts.app')

@section('title', 'Dashboard Ringkasan - Admin Console Tazkia')
@section('admin_title', 'Ringkasan Platform & KPI')

@section('content')
<div class="space-y-8">

    <!-- KPI Stat Cards (4 Cards: Users, Active Today, Quiz Completed, XP Points) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
        
        <!-- Card 1: Total Pengguna -->
        <div class="bg-white dark:bg-tazkia-darkCard rounded-3xl p-6 shadow-xs border border-slate-100 dark:border-slate-800 flex items-center justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500">Total Pengguna</p>
                <h3 class="text-3xl font-extrabold text-tazkia-navy dark:text-white mt-1">{{ number_format($totalUsers) }}</h3>
                <p class="text-xs text-emerald-600 dark:text-emerald-400 font-semibold mt-2 flex items-center gap-1">
                    <i class="fa-solid fa-users"></i> Terdaftar di platform
                </p>
            </div>
            <div class="w-14 h-14 rounded-2xl bg-blue-50 dark:bg-blue-950/50 text-tazkia-navy dark:text-blue-400 flex items-center justify-center text-2xl shadow-inner">
                <i class="fa-solid fa-users-gear"></i>
            </div>
        </div>

        <!-- Card 2: Pengguna Aktif Hari Ini -->
        <div class="bg-white dark:bg-tazkia-darkCard rounded-3xl p-6 shadow-xs border border-slate-100 dark:border-slate-800 flex items-center justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500">Aktif Hari Ini</p>
                <h3 class="text-3xl font-extrabold text-tazkia-navy dark:text-white mt-1">{{ number_format($activeTodayUsers) }}</h3>
                <p class="text-xs text-blue-600 dark:text-blue-400 font-semibold mt-2 flex items-center gap-1">
                    <i class="fa-solid fa-bolt"></i> Sesi Belajar & Kuis
                </p>
            </div>
            <div class="w-14 h-14 rounded-2xl bg-emerald-50 dark:bg-emerald-950/50 text-emerald-600 dark:text-emerald-400 flex items-center justify-center text-2xl shadow-inner">
                <i class="fa-solid fa-user-check"></i>
            </div>
        </div>

        <!-- Card 3: Total Kuis Selesai -->
        <div class="bg-white dark:bg-tazkia-darkCard rounded-3xl p-6 shadow-xs border border-slate-100 dark:border-slate-800 flex items-center justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400 dark:text-slate-500">Kuis Dikerjakan</p>
                <h3 class="text-3xl font-extrabold text-tazkia-navy dark:text-white mt-1">{{ number_format($totalQuizAttempts) }}</h3>
                <p class="text-xs text-tazkia-orange font-semibold mt-2 flex items-center gap-1">
                    <i class="fa-solid fa-gamepad"></i> Pengerjaan selesai
                </p>
            </div>
            <div class="w-14 h-14 rounded-2xl bg-orange-50 dark:bg-orange-950/50 text-tazkia-orange flex items-center justify-center text-2xl shadow-inner">
                <i class="fa-solid fa-puzzle-piece"></i>
            </div>
        </div>

        <!-- Card 4: Total XP Terdistribusi -->
        <div class="bg-tazkia-navy text-white rounded-3xl p-6 shadow-md border border-tazkia-navy flex items-center justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-amber-300">Total XP Terdistribusi</p>
                <h3 class="text-3xl font-extrabold text-white mt-1">{{ number_format($totalXpEarned) }}</h3>
                <p class="text-xs text-blue-200 font-semibold mt-2 flex items-center gap-1">
                    <i class="fa-solid fa-trophy text-amber-400"></i> Gamifikasi Poin
                </p>
            </div>
            <div class="w-14 h-14 rounded-2xl bg-white/10 text-amber-400 flex items-center justify-center text-2xl shadow-inner">
                <i class="fa-solid fa-award"></i>
            </div>
        </div>

    </div>

    <!-- Main Grid: Chart & Feed Aktivitas -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Left: Performa Kuis Chart (2 Columns) -->
        <div class="lg:col-span-2 bg-white dark:bg-tazkia-darkCard rounded-3xl p-6 shadow-xs border border-slate-100 dark:border-slate-800 space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 dark:border-slate-800 pb-4">
                <div>
                    <h3 class="font-bold text-base text-tazkia-navy dark:text-white flex items-center gap-2">
                        <i class="fa-solid fa-chart-line text-tazkia-orange"></i>
                        Grafik Performa Kuis (7 Hari Terakhir)
                    </h3>
                    <p class="text-xs text-slate-400 dark:text-slate-500">Tren pengerjaan kuis pengguna setiap hari</p>
                </div>
                <button onclick="loadQuizChart()" class="text-xs text-tazkia-orange font-bold hover:underline">
                    <i class="fa-solid fa-arrows-rotate"></i> Refresh
                </button>
            </div>

            <div class="h-64 relative">
                <canvas id="quizPerformanceChart"></canvas>
            </div>
        </div>

        <!-- Right: Top Kuis Populer (1 Column) -->
        <div class="bg-white dark:bg-tazkia-darkCard rounded-3xl p-6 shadow-xs border border-slate-100 dark:border-slate-800 space-y-4">
            <div class="border-b border-slate-100 dark:border-slate-800 pb-4">
                <h3 class="font-bold text-base text-tazkia-navy dark:text-white flex items-center gap-2">
                    <i class="fa-solid fa-fire text-amber-500"></i>
                    Kuis Terpopuler
                </h3>
                <p class="text-xs text-slate-400 dark:text-slate-500">Kuis paling banyak dikerjakan</p>
            </div>

            <div class="space-y-3">
                @forelse($topQuizzes as $q)
                    <div class="p-3 rounded-2xl bg-slate-50 dark:bg-slate-800/60 border border-slate-100 dark:border-slate-700/60 flex items-center justify-between">
                        <div>
                            <h4 class="font-bold text-xs text-tazkia-navy dark:text-white line-clamp-1">
                                {{ $q->quiz->title ?? ('Kuis ID #'.$q->quiz_id) }}
                            </h4>
                            <span class="text-[10px] text-slate-400">
                                Rata-rata Skor: <strong class="text-emerald-600 dark:text-emerald-400">{{ round($q->rata_rata_skor) }}%</strong>
                            </span>
                        </div>
                        <span class="px-2.5 py-1 rounded-full bg-tazkia-orange/10 text-tazkia-orange font-extrabold text-xs shrink-0">
                            {{ $q->total_pengerjaan }}x
                        </span>
                    </div>
                @empty
                    <p class="text-xs text-slate-400 text-center py-6">Belum ada riwayat pengerjaan kuis.</p>
                @endforelse
            </div>
        </div>

    </div>

    <!-- Feed Aktivitas Terbaru -->
    <div class="bg-white dark:bg-tazkia-darkCard rounded-3xl p-6 shadow-xs border border-slate-100 dark:border-slate-800 space-y-4">
        <div class="flex items-center justify-between border-b border-slate-100 dark:border-slate-800 pb-4">
            <div>
                <h3 class="font-bold text-base text-tazkia-navy dark:text-white flex items-center gap-2">
                    <i class="fa-solid fa-list-check text-blue-500"></i>
                    Feed Aktivitas Terbaru Platform
                </h3>
                <p class="text-xs text-slate-400 dark:text-slate-500">Catatan log aktivitas pengguna & sistem secara real-time</p>
            </div>
        </div>

        <div class="divide-y divide-slate-100 dark:divide-slate-800">
            @forelse($latestActivities as $act)
                <div class="py-3 flex items-center justify-between text-xs gap-3">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-slate-100 dark:bg-slate-800 text-tazkia-navy dark:text-blue-300 flex items-center justify-center text-xs shrink-0">
                            @if(str_contains($act->tipe_aktivitas, 'kuis'))
                                <i class="fa-solid fa-gamepad text-tazkia-orange"></i>
                            @elseif(str_contains($act->tipe_aktivitas, 'registrasi'))
                                <i class="fa-solid fa-user-plus text-emerald-500"></i>
                            @else
                                <i class="fa-solid fa-info text-blue-500"></i>
                            @endif
                        </div>
                        <div>
                            <p class="font-bold text-slate-800 dark:text-slate-200">{{ $act->deskripsi }}</p>
                            <p class="text-[10px] text-slate-400">
                                {{ $act->user->name ?? 'Sistem / Pengguna' }} &bull; {{ $act->tipe_aktivitas }}
                            </p>
                        </div>
                    </div>
                    <span class="text-[10px] text-slate-400 font-mono shrink-0">
                        {{ $act->created_at->diffForHumans() }}
                    </span>
                </div>
            @empty
                <div class="text-center py-8 text-xs text-slate-400">
                    <i class="fa-solid fa-inbox text-2xl mb-2 block opacity-40"></i>
                    Belum ada log aktivitas tercatat.
                </div>
            @endforelse
        </div>
    </div>

</div>

<!-- Chart.js Script Integration -->
<script>
    let myChart = null;

    async function loadQuizChart() {
        try {
            const response = await fetch('{{ route("admin.chartKuis") }}');
            const chartData = await response.json();

            const ctx = document.getElementById('quizPerformanceChart').getContext('2d');

            if (myChart) {
                myChart.destroy();
            }

            myChart = new Chart(ctx, {
                type: 'bar',
                data: chartData,
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: { stepSize: 1 }
                        }
                    }
                }
            });
        } catch (err) {
            console.error('Failed to load quiz performance chart:', err);
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        loadQuizChart();
    });
</script>
@endsection
