@extends('admin.layouts.app')

@section('title', 'Rekap Skor Kuis - Admin Console Tazkia')
@section('admin_title', 'Rekapitulasi Skor & Pengerjaan Kuis (BL-031)')

@section('content')
<div class="space-y-6">

    <!-- Header & Action Bar -->
    <div class="bg-white dark:bg-tazkia-darkCard rounded-3xl p-6 shadow-xs border border-slate-100 dark:border-slate-800 flex flex-col lg:flex-row items-start lg:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-tazkia-navy dark:text-white flex items-center gap-2">
                <i class="fa-solid fa-chart-bar text-tazkia-orange"></i>
                Rekap Skor & Evaluasi Kuis
            </h2>
            <p class="text-xs text-slate-400 dark:text-slate-500 mt-1">
                Pantau performa pengerjaan kuis pengguna, statistik rata-rata skor, dan unduh laporan CSV.
            </p>
        </div>

        <!-- Filter & Export Form -->
        <form action="{{ route('admin.quiz.skor') }}" method="GET" class="flex flex-wrap items-center gap-3 w-full lg:w-auto">
            <!-- Filter Kuis -->
            <select name="quiz_id" onchange="this.form.submit()"
                    class="px-3 py-2 rounded-xl text-xs bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-800 dark:text-white focus:outline-none focus:ring-2 focus:ring-tazkia-orange">
                <option value="">Semua Paket Kuis</option>
                @foreach($allQuizzes as $q)
                    <option value="{{ $q->id }}" {{ request('quiz_id') == $q->id ? 'selected' : '' }}>
                        {{ $q->title }} (L{{ $q->level_required }})
                    </option>
                @endforeach
            </select>

            <!-- Search Input -->
            <div class="relative flex-1 sm:w-64">
                <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama / email pengguna..."
                       class="w-full pl-9 pr-4 py-2 rounded-xl text-xs bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-800 dark:text-white focus:outline-none focus:ring-2 focus:ring-tazkia-orange">
            </div>

            <!-- Export CSV Button -->
            <a href="{{ route('admin.quiz.skor.export', ['quiz_id' => request('quiz_id')]) }}"
               class="px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-md transition flex items-center gap-1.5 shrink-0">
                <i class="fa-solid fa-file-excel"></i>
                <span>Ekspor CSV</span>
            </a>
        </form>
    </div>

    <!-- Quiz Stat Summary Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        @forelse($quizStats->take(4) as $stat)
            <div class="bg-white dark:bg-tazkia-darkCard rounded-2xl p-5 shadow-xs border border-slate-100 dark:border-slate-800 flex items-center justify-between">
                <div>
                    <span class="text-[10px] font-extrabold uppercase text-slate-400 block truncate max-w-[140px]">
                        {{ $stat->quiz->title ?? 'Kuis' }}
                    </span>
                    <div class="text-xl font-black text-tazkia-navy dark:text-white mt-1">
                        {{ number_format($stat->avg_score, 1) }}%
                    </div>
                    <p class="text-[11px] text-slate-400 mt-0.5">
                        <i class="fa-solid fa-users text-tazkia-orange"></i> {{ $stat->total_pengerjaan }} kali dikerjakan
                    </p>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-orange-50 dark:bg-orange-950/40 text-tazkia-orange flex items-center justify-center text-lg shrink-0">
                    <i class="fa-solid fa-award"></i>
                </div>
            </div>
        @empty
            <div class="col-span-full bg-white dark:bg-tazkia-darkCard rounded-2xl p-4 text-center text-xs text-slate-400 border border-slate-100 dark:border-slate-800">
                Belum ada data pengerjaan kuis.
            </div>
        @endforelse
    </div>

    <!-- Attempt Records Table -->
    <div class="bg-white dark:bg-tazkia-darkCard rounded-3xl shadow-xs border border-slate-100 dark:border-slate-800 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-700 dark:text-slate-200">
                <thead class="bg-slate-50 dark:bg-slate-800/80 text-slate-400 font-bold uppercase border-b border-slate-100 dark:border-slate-800">
                    <tr>
                        <th class="py-4 px-6">Pengguna</th>
                        <th class="py-4 px-6">Paket Kuis</th>
                        <th class="py-4 px-6 text-center">Skor Hasil</th>
                        <th class="py-4 px-6 text-center">XP Didapat</th>
                        <th class="py-4 px-6 text-right">Waktu Selesai</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    @forelse($attempts as $att)
                        <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-800/50 transition">
                            <!-- Pengguna -->
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-full bg-tazkia-navy text-white flex items-center justify-center font-bold text-xs shadow-2xs">
                                        {{ strtoupper(substr($att->user->name ?? 'G', 0, 1)) }}
                                    </div>
                                    <div>
                                        <div class="font-bold text-tazkia-navy dark:text-white text-sm">
                                            {{ $att->user->name ?? 'Pengguna Tamu' }}
                                        </div>
                                        <div class="text-[11px] text-slate-400">
                                            {{ $att->user->email ?? '-' }}
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <!-- Paket Kuis -->
                            <td class="py-4 px-6 font-bold text-slate-800 dark:text-slate-200">
                                {{ $att->quiz->title ?? ('Kuis ID #'.$att->quiz_id) }}
                            </td>

                            <!-- Skor -->
                            <td class="py-4 px-6 text-center">
                                @php
                                    $badgeBg = $att->score >= 80 ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950/60 dark:text-emerald-300' : ($att->score >= 60 ? 'bg-amber-100 text-amber-800 dark:bg-amber-950/60 dark:text-amber-300' : 'bg-rose-100 text-rose-800 dark:bg-rose-950/60 dark:text-rose-300');
                                @endphp
                                <span class="px-3 py-1 rounded-full text-xs font-black {{ $badgeBg }}">
                                    {{ $att->score }}%
                                </span>
                            </td>

                            <!-- XP -->
                            <td class="py-4 px-6 text-center font-bold text-tazkia-orange">
                                <i class="fa-solid fa-trophy text-amber-500 mr-1"></i> +{{ $att->xp_earned }} XP
                            </td>

                            <!-- Waktu -->
                            <td class="py-4 px-6 text-right text-slate-400 text-[11px]">
                                {{ $att->created_at ? $att->created_at->isoFormat('D MMMM YYYY, HH:mm') : '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-12 text-center text-slate-400">
                                <i class="fa-solid fa-chart-line text-3xl mb-2 block opacity-40"></i>
                                Belum ada catatan pengerjaan kuis.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($attempts->hasPages())
            <div class="p-4 border-t border-slate-100 dark:border-slate-800">
                {{ $attempts->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
