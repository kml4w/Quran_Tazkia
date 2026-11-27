@extends('admin.layouts.app')

@section('title', ($isEdit ? 'Edit' : 'Tambah') . ' Paket Kuis - Admin Console Tazkia')
@section('admin_title', ($isEdit ? 'Edit' : 'Tambah') . ' Paket Kuis (BL-030)')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">

    <!-- Header Navigation -->
    <div class="flex items-center justify-between">
        <a href="{{ route('admin.quiz.index') }}" class="text-xs font-bold text-slate-500 hover:text-tazkia-navy dark:hover:text-white flex items-center gap-1.5 transition">
            <i class="fa-solid fa-arrow-left"></i> Kembali ke Daftar Kuis
        </a>
    </div>

    <!-- Form Card -->
    <div class="bg-white dark:bg-tazkia-darkCard rounded-3xl p-6 sm:p-8 shadow-xs border border-slate-100 dark:border-slate-800 space-y-6">
        <div class="border-b border-slate-100 dark:border-slate-800 pb-4">
            <h2 class="text-lg font-bold text-tazkia-navy dark:text-white flex items-center gap-2">
                <i class="fa-solid fa-pen-to-square text-tazkia-orange"></i>
                {{ $isEdit ? 'Edit Informasi Paket Kuis' : 'Buat Paket Kuis Baru' }}
            </h2>
            <p class="text-xs text-slate-400 dark:text-slate-500 mt-1">
                Isi rincian kuis seperti judul, kategori, level required, poin XP, dan durasi.
            </p>
        </div>

        <form action="{{ $isEdit ? route('admin.quiz.update', $quiz->id) : route('admin.quiz.store') }}" method="POST" class="space-y-5">
            @csrf
            @if($isEdit)
                @method('PUT')
            @endif

            <!-- Judul Kuis -->
            <div class="space-y-1.5">
                <label class="text-xs font-bold text-slate-700 dark:text-slate-200">Judul Kuis <span class="text-rose-500">*</span></label>
                <input type="text" name="title" value="{{ old('title', $quiz->title) }}" required placeholder="Contoh: Level 1: Dasar Tajwid & Surah Al-Fatihah"
                       class="w-full px-4 py-2.5 rounded-xl text-xs bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-800 dark:text-white focus:outline-none focus:ring-2 focus:ring-tazkia-orange">
                @error('title') <p class="text-[11px] text-rose-500 font-semibold">{{ $message }}</p> @enderror
            </div>

            <!-- Grid 2 Column: Kategori & Tipe Kuis -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <!-- Kategori -->
                <div class="space-y-1.5">
                    <label class="text-xs font-bold text-slate-700 dark:text-slate-200">Kategori <span class="text-rose-500">*</span></label>
                    <input type="text" name="category" value="{{ old('category', $quiz->category) }}" required placeholder="Contoh: Hukum Tajwid & Fatihah"
                           class="w-full px-4 py-2.5 rounded-xl text-xs bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-800 dark:text-white focus:outline-none focus:ring-2 focus:ring-tazkia-orange">
                    @error('category') <p class="text-[11px] text-rose-500 font-semibold">{{ $message }}</p> @enderror
                </div>

                <!-- Tipe Kuis -->
                <div class="space-y-1.5">
                    <label class="text-xs font-bold text-slate-700 dark:text-slate-200">Tipe Kuis <span class="text-rose-500">*</span></label>
                    <select name="type" required
                            class="w-full px-4 py-2.5 rounded-xl text-xs bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-800 dark:text-white focus:outline-none focus:ring-2 focus:ring-tazkia-orange">
                        <option value="materi" {{ old('type', $quiz->type) === 'materi' ? 'selected' : '' }}>Materi Tajwid & Tafsir</option>
                        <option value="mufradat_api" {{ old('type', $quiz->type) === 'mufradat_api' ? 'selected' : '' }}>Kosakata (Mufradat Al-Qur'an)</option>
                        <option value="game" {{ old('type', $quiz->type) === 'game' ? 'selected' : '' }}>Permainan Interaktif</option>
                        <option value="harian" {{ old('type', $quiz->type) === 'harian' ? 'selected' : '' }}>Kuis Harian</option>
                    </select>
                    @error('type') <p class="text-[11px] text-rose-500 font-semibold">{{ $message }}</p> @enderror
                </div>
            </div>

            <!-- Grid 3 Column: Level Required, Poin XP, Durasi -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <!-- Level Required -->
                <div class="space-y-1.5">
                    <label class="text-xs font-bold text-slate-700 dark:text-slate-200">Level Minimal <span class="text-rose-500">*</span></label>
                    <input type="number" name="level_required" value="{{ old('level_required', $quiz->level_required ?? 1) }}" min="1" max="10" required
                           class="w-full px-4 py-2.5 rounded-xl text-xs bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-800 dark:text-white focus:outline-none focus:ring-2 focus:ring-tazkia-orange">
                    @error('level_required') <p class="text-[11px] text-rose-500 font-semibold">{{ $message }}</p> @enderror
                </div>

                <!-- Poin XP -->
                <div class="space-y-1.5">
                    <label class="text-xs font-bold text-slate-700 dark:text-slate-200">Hadiah Poin XP <span class="text-rose-500">*</span></label>
                    <input type="number" name="points" value="{{ old('points', $quiz->points ?? 20) }}" min="0" required
                           class="w-full px-4 py-2.5 rounded-xl text-xs bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-800 dark:text-white focus:outline-none focus:ring-2 focus:ring-tazkia-orange">
                    @error('points') <p class="text-[11px] text-rose-500 font-semibold">{{ $message }}</p> @enderror
                </div>

                <!-- Durasi (Menit) -->
                <div class="space-y-1.5">
                    <label class="text-xs font-bold text-slate-700 dark:text-slate-200">Durasi (Menit) <span class="text-rose-500">*</span></label>
                    <input type="number" name="duration_minutes" value="{{ old('duration_minutes', $quiz->duration_minutes ?? 5) }}" min="1" required
                           class="w-full px-4 py-2.5 rounded-xl text-xs bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-800 dark:text-white focus:outline-none focus:ring-2 focus:ring-tazkia-orange">
                    @error('duration_minutes') <p class="text-[11px] text-rose-500 font-semibold">{{ $message }}</p> @enderror
                </div>
            </div>

            <!-- Icon FontAwesome Class -->
            <div class="space-y-1.5">
                <label class="text-xs font-bold text-slate-700 dark:text-slate-200">FontAwesome Icon Class</label>
                <input type="text" name="icon" value="{{ old('icon', $quiz->icon ?? 'fa-seedling') }}" placeholder="fa-seedling, fa-language, fa-graduation-cap"
                       class="w-full px-4 py-2.5 rounded-xl text-xs bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-800 dark:text-white focus:outline-none focus:ring-2 focus:ring-tazkia-orange">
            </div>

            <!-- Deskripsi Kuis -->
            <div class="space-y-1.5">
                <label class="text-xs font-bold text-slate-700 dark:text-slate-200">Deskripsi Singkat</label>
                <textarea name="description" rows="3" placeholder="Jelaskan mengenai cakupan materi kuis ini..."
                          class="w-full px-4 py-2.5 rounded-xl text-xs bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-800 dark:text-white focus:outline-none focus:ring-2 focus:ring-tazkia-orange">{{ old('description', $quiz->description) }}</textarea>
            </div>

            <!-- Submit Buttons -->
            <div class="pt-4 border-t border-slate-100 dark:border-slate-800 flex items-center justify-end gap-3">
                <a href="{{ route('admin.quiz.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 font-bold text-xs hover:bg-slate-100 transition">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-tazkia-orange hover:bg-tazkia-orangeLight text-white font-bold text-xs shadow-md transition flex items-center gap-1.5">
                    <i class="fa-solid fa-floppy-disk"></i>
                    <span>{{ $isEdit ? 'Simpan Perubahan' : 'Lanjut Tambah Soal' }}</span>
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
