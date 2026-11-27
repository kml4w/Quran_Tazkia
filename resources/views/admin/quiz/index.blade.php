@extends('admin.layouts.app')

@section('title', 'Kelola Kuis - Admin Console Tazkia')
@section('admin_title', 'Kelola Paket Kuis & Soal (BL-030)')

@section('content')
<div class="space-y-6">

    <!-- Action Header Bar -->
    <div class="bg-white dark:bg-tazkia-darkCard rounded-3xl p-6 shadow-xs border border-slate-100 dark:border-slate-800 flex flex-col md:flex-row items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-tazkia-navy dark:text-white flex items-center gap-2">
                <i class="fa-solid fa-puzzle-piece text-tazkia-orange"></i>
                Daftar Paket Kuis
            </h2>
            <p class="text-xs text-slate-400 dark:text-slate-500 mt-1">
                Kelola level kuis, materi, durasi, poin XP, dan soal-soal kuis.
            </p>
        </div>

        <div class="flex items-center gap-3 w-full md:w-auto">
            <!-- Search Form -->
            <form action="{{ route('admin.quiz.index') }}" method="GET" class="flex-1 md:w-64">
                <div class="relative">
                    <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kuis / kategori..."
                           class="w-full pl-9 pr-4 py-2 rounded-xl text-xs bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-800 dark:text-white focus:outline-none focus:ring-2 focus:ring-tazkia-orange">
                </div>
            </form>

            <a href="{{ route('admin.quiz.create') }}"
               class="px-4 py-2.5 rounded-xl bg-tazkia-orange hover:bg-tazkia-orangeLight text-white font-bold text-xs shadow-md transition flex items-center gap-1.5 shrink-0">
                <i class="fa-solid fa-plus"></i>
                <span>Tambah Paket Kuis</span>
            </a>
        </div>
    </div>

    <!-- Quizzes Table Container -->
    <div class="bg-white dark:bg-tazkia-darkCard rounded-3xl shadow-xs border border-slate-100 dark:border-slate-800 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-700 dark:text-slate-200">
                <thead class="bg-slate-50 dark:bg-slate-800/80 text-slate-400 font-bold uppercase border-b border-slate-100 dark:border-slate-800">
                    <tr>
                        <th class="py-4 px-6">Level</th>
                        <th class="py-4 px-6">Judul Kuis & Kategori</th>
                        <th class="py-4 px-6">Tipe Kuis</th>
                        <th class="py-4 px-6">Jumlah Soal</th>
                        <th class="py-4 px-6">Poin XP & Durasi</th>
                        <th class="py-4 px-6 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    @forelse($quizzes as $q)
                        <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-800/50 transition">
                            <!-- Level Required -->
                            <td class="py-4 px-6 font-bold">
                                <span class="w-8 h-8 rounded-full bg-tazkia-navy text-white flex items-center justify-center font-extrabold text-xs shadow-2xs">
                                    L{{ $q->level_required }}
                                </span>
                            </td>

                            <!-- Judul & Kategori -->
                            <td class="py-4 px-6">
                                <div class="font-bold text-sm text-tazkia-navy dark:text-white">{{ $q->title }}</div>
                                <div class="text-[11px] text-slate-400 font-medium flex items-center gap-1 mt-0.5">
                                    <span class="px-2 py-0.5 rounded bg-slate-100 dark:bg-slate-800 font-semibold">{{ $q->category }}</span>
                                </div>
                            </td>

                            <!-- Tipe Kuis -->
                            <td class="py-4 px-6">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold uppercase tracking-wider bg-blue-50 dark:bg-blue-950/60 text-blue-700 dark:text-blue-300">
                                    {{ $q->type }}
                                </span>
                            </td>

                            <!-- Jumlah Soal -->
                            <td class="py-4 px-6 font-bold">
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold {{ $q->questions_count > 0 ? 'bg-emerald-100 text-emerald-800 dark:bg-emerald-950/60 dark:text-emerald-300' : 'bg-rose-100 text-rose-800 dark:bg-rose-950/60 dark:text-rose-300' }}">
                                    <i class="fa-solid fa-list-check"></i>
                                    {{ $q->questions_count }} Soal
                                </span>
                            </td>

                            <!-- Poin XP & Durasi -->
                            <td class="py-4 px-6">
                                <div class="font-bold text-tazkia-orange flex items-center gap-1">
                                    <i class="fa-solid fa-trophy text-amber-500"></i> +{{ $q->points }} XP
                                </div>
                                <div class="text-[11px] text-slate-400 mt-0.5">
                                    <i class="fa-regular fa-clock"></i> {{ $q->duration_minutes }} Menit
                                </div>
                            </td>

                            <!-- Action Buttons -->
                            <td class="py-4 px-6 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <!-- Kelola Soal -->
                                    <a href="{{ route('admin.quiz.questions', $q->id) }}"
                                       class="px-3 py-1.5 rounded-xl bg-emerald-50 dark:bg-emerald-950/40 text-emerald-700 dark:text-emerald-300 font-bold hover:bg-emerald-100 transition flex items-center gap-1"
                                       title="Kelola Soal Kuis">
                                        <i class="fa-solid fa-list text-xs"></i>
                                        <span>Soal</span>
                                    </a>

                                    <!-- Edit Kuis -->
                                    <a href="{{ route('admin.quiz.edit', $q->id) }}"
                                       class="w-8 h-8 rounded-xl bg-blue-50 dark:bg-blue-950/40 text-blue-600 dark:text-blue-300 hover:bg-blue-100 transition flex items-center justify-center"
                                       title="Edit Paket Kuis">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                    </a>

                                    <!-- Delete Kuis -->
                                    <form action="{{ route('admin.quiz.destroy', $q->id) }}" method="POST"
                                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus kuis {{ $q->title }} beserta seluruh soalnya?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="w-8 h-8 rounded-xl bg-rose-50 dark:bg-rose-950/40 text-rose-600 dark:text-rose-400 hover:bg-rose-100 transition flex items-center justify-center"
                                                title="Hapus Kuis">
                                            <i class="fa-solid fa-trash-can"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-slate-400">
                                <i class="fa-solid fa-folder-open text-3xl mb-2 block opacity-40"></i>
                                Belum ada data paket kuis. Klik <strong>Tambah Paket Kuis</strong> untuk membuat kuis baru.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($quizzes->hasPages())
            <div class="p-4 border-t border-slate-100 dark:border-slate-800">
                {{ $quizzes->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
