@extends('admin.layouts.app')

@section('title', 'Kelola Soal Kuis - Admin Console Tazkia')
@section('admin_title', 'Kelola Soal Kuis: '.$quiz->title)

@section('content')
<div class="space-y-6" x-data="{ showAddModal: false, editModalOpen: false, editData: { id: null, question_text: '', options: ['', '', '', ''], correct_answer: '' } }">

    <!-- Header Navigation Bar -->
    <div class="bg-white dark:bg-tazkia-darkCard rounded-3xl p-6 shadow-xs border border-slate-100 dark:border-slate-800 flex flex-col md:flex-row items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.quiz.index') }}" class="w-8 h-8 rounded-full bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-600 dark:text-slate-300 flex items-center justify-center transition">
                    <i class="fa-solid fa-arrow-left text-xs"></i>
                </a>
                <h2 class="text-xl font-bold text-tazkia-navy dark:text-white flex items-center gap-2">
                    <i class="fa-solid fa-list-check text-tazkia-orange"></i>
                    {{ $quiz->title }}
                </h2>
                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase bg-orange-100 text-tazkia-orange">
                    Level {{ $quiz->level_required }}
                </span>
            </div>
            <p class="text-xs text-slate-400 dark:text-slate-500 mt-1 pl-10">
                Total {{ $quiz->questions->count() }} soal terdaftar dalam kuis ini.
            </p>
        </div>

        <button @click="showAddModal = true"
                class="px-5 py-2.5 rounded-xl bg-tazkia-orange hover:bg-tazkia-orangeLight text-white font-bold text-xs shadow-md transition flex items-center gap-2">
            <i class="fa-solid fa-plus"></i>
            <span>Tambah Soal Baru</span>
        </button>
    </div>

    <!-- Questions Grid / List -->
    <div class="space-y-4">
        @forelse($quiz->questions as $index => $q)
            <div class="bg-white dark:bg-tazkia-darkCard rounded-2xl p-5 shadow-xs border border-slate-100 dark:border-slate-800 transition">
                <div class="flex items-start justify-between gap-4">
                    <div class="flex gap-3">
                        <span class="w-7 h-7 rounded-xl bg-tazkia-navy/10 dark:bg-slate-800 text-tazkia-navy dark:text-tazkia-orange font-black text-xs flex items-center justify-center shrink-0">
                            {{ $index + 1 }}
                        </span>
                        <div>
                            <h3 class="text-sm font-bold text-slate-800 dark:text-white leading-relaxed">
                                {{ $q->question_text }}
                            </h3>

                            <!-- Options List -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-2 mt-4">
                                @if(is_array($q->options))
                                    @foreach($q->options as $opt)
                                        @php
                                            $isCorrect = (trim($opt) === trim($q->correct_answer));
                                        @endphp
                                        <div class="px-3 py-2 rounded-xl text-xs flex items-center gap-2 border {{ $isCorrect ? 'bg-emerald-50 border-emerald-300 text-emerald-900 font-bold dark:bg-emerald-950/40 dark:border-emerald-700 dark:text-emerald-300' : 'bg-slate-50 border-slate-200 text-slate-700 dark:bg-slate-800 dark:border-slate-700 dark:text-slate-300' }}">
                                            <i class="fa-solid {{ $isCorrect ? 'fa-circle-check text-emerald-600 dark:text-emerald-400' : 'fa-circle text-slate-300 dark:text-slate-600' }}"></i>
                                            <span>{{ $opt }}</span>
                                            @if($isCorrect)
                                                <span class="ml-auto text-[10px] bg-emerald-200 dark:bg-emerald-900/60 text-emerald-800 dark:text-emerald-300 px-1.5 py-0.5 rounded font-extrabold">KUNCI</span>
                                            @endif
                                        </div>
                                    @endforeach
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex items-center gap-2 shrink-0">
                        <button @click="editData = {
                                    id: {{ $q->id }},
                                    question_text: '{{ addslashes($q->question_text) }}',
                                    options: {{ json_encode($q->options) }},
                                    correct_answer: '{{ addslashes($q->correct_answer) }}'
                                }; editModalOpen = true;"
                                class="w-8 h-8 rounded-xl bg-blue-50 dark:bg-blue-950/40 text-blue-600 dark:text-blue-300 hover:bg-blue-100 transition flex items-center justify-center"
                                title="Edit Soal">
                            <i class="fa-solid fa-pen-to-square text-xs"></i>
                        </button>

                        <form action="{{ route('admin.quiz.questions.destroy', $q->id) }}" method="POST"
                              onsubmit="return confirm('Hapus soal ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="w-8 h-8 rounded-xl bg-rose-50 dark:bg-rose-950/40 text-rose-600 dark:text-rose-400 hover:bg-rose-100 transition flex items-center justify-center"
                                    title="Hapus Soal">
                                <i class="fa-solid fa-trash-can text-xs"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="bg-white dark:bg-tazkia-darkCard rounded-3xl p-12 text-center text-slate-400 border border-slate-100 dark:border-slate-800">
                <i class="fa-solid fa-file-circle-question text-4xl text-slate-300 dark:text-slate-600 mb-3 block"></i>
                <p class="font-bold text-sm">Belum ada soal pada kuis ini.</p>
                <p class="text-xs mt-1">Klik tombol <strong>Tambah Soal Baru</strong> untuk membuat pertanyaan beserta pilihan jawaban.</p>
            </div>
        @endforelse
    </div>

    <!-- MODAL TAMBAH SOAL -->
    <div x-show="showAddModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs" x-cloak>
        <div class="bg-white dark:bg-tazkia-darkCard rounded-3xl p-6 shadow-2xl max-w-lg w-full border border-slate-100 dark:border-slate-800 space-y-4" @click.away="showAddModal = false">
            <div class="flex items-center justify-between border-b border-slate-100 dark:border-slate-800 pb-3">
                <h3 class="font-bold text-tazkia-navy dark:text-white flex items-center gap-2">
                    <i class="fa-solid fa-plus-circle text-tazkia-orange"></i>
                    Tambah Soal Baru
                </h3>
                <button @click="showAddModal = false" class="text-slate-400 hover:text-slate-600 dark:hover:text-white">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <form action="{{ route('admin.quiz.questions.store', $quiz->id) }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Pertanyaan / Teks Soal</label>
                    <textarea name="question_text" rows="3" required placeholder="Contoh: Apa arti dari kata 'الرَّحْمَنِ'?"
                              class="w-full px-4 py-2.5 text-xs rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-800 dark:text-white focus:ring-2 focus:ring-tazkia-orange focus:outline-none"></textarea>
                </div>

                <div class="space-y-2">
                    <label class="block text-xs font-bold text-slate-700 dark:text-slate-300">Pilihan Jawaban (Minimal 2)</label>
                    <div class="space-y-2">
                        <input type="text" name="options[]" required placeholder="Pilihan A" class="w-full px-3 py-2 text-xs rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-800 dark:text-white">
                        <input type="text" name="options[]" required placeholder="Pilihan B" class="w-full px-3 py-2 text-xs rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-800 dark:text-white">
                        <input type="text" name="options[]" placeholder="Pilihan C (opsional)" class="w-full px-3 py-2 text-xs rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-800 dark:text-white">
                        <input type="text" name="options[]" placeholder="Pilihan D (opsional)" class="w-full px-3 py-2 text-xs rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-800 dark:text-white">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Kunci Jawaban Benar (Ketik Sama Persis Sesuai Opsi Pilihan)</label>
                    <input type="text" name="correct_answer" required placeholder="Contoh: Maha Pengasih"
                           class="w-full px-4 py-2.5 text-xs rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-800 dark:text-white focus:ring-2 focus:ring-tazkia-orange focus:outline-none">
                </div>

                <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100 dark:border-slate-800">
                    <button type="button" @click="showAddModal = false" class="px-4 py-2 rounded-xl text-xs font-bold text-slate-500 hover:bg-slate-100 dark:hover:bg-slate-800">
                        Batal
                    </button>
                    <button type="submit" class="px-4 py-2 rounded-xl text-xs font-bold bg-tazkia-orange hover:bg-tazkia-orangeLight text-white shadow-xs">
                        Simpan Soal
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL EDIT SOAL -->
    <div x-show="editModalOpen" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs" x-cloak>
        <div class="bg-white dark:bg-tazkia-darkCard rounded-3xl p-6 shadow-2xl max-w-lg w-full border border-slate-100 dark:border-slate-800 space-y-4" @click.away="editModalOpen = false">
            <div class="flex items-center justify-between border-b border-slate-100 dark:border-slate-800 pb-3">
                <h3 class="font-bold text-tazkia-navy dark:text-white flex items-center gap-2">
                    <i class="fa-solid fa-pen-to-square text-blue-500"></i>
                    Edit Soal Kuis
                </h3>
                <button @click="editModalOpen = false" class="text-slate-400 hover:text-slate-600 dark:hover:text-white">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <form :action="'/admin/quiz/questions/' + editData.id" method="POST" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Pertanyaan / Teks Soal</label>
                    <textarea name="question_text" rows="3" required x-model="editData.question_text"
                              class="w-full px-4 py-2.5 text-xs rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-800 dark:text-white focus:ring-2 focus:ring-tazkia-orange focus:outline-none"></textarea>
                </div>

                <div class="space-y-2">
                    <label class="block text-xs font-bold text-slate-700 dark:text-slate-300">Pilihan Jawaban</label>
                    <template x-for="(opt, idx) in editData.options" :key="idx">
                        <input type="text" name="options[]" x-model="editData.options[idx]" required
                               class="w-full px-3 py-2 text-xs rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-800 dark:text-white mb-2">
                    </template>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-1">Kunci Jawaban Benar</label>
                    <input type="text" name="correct_answer" required x-model="editData.correct_answer"
                           class="w-full px-4 py-2.5 text-xs rounded-xl bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-800 dark:text-white focus:ring-2 focus:ring-tazkia-orange focus:outline-none">
                </div>

                <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-100 dark:border-slate-800">
                    <button type="button" @click="editModalOpen = false" class="px-4 py-2 rounded-xl text-xs font-bold text-slate-500 hover:bg-slate-100 dark:hover:bg-slate-800">
                        Batal
                    </button>
                    <button type="submit" class="px-4 py-2 rounded-xl text-xs font-bold bg-blue-600 hover:bg-blue-700 text-white shadow-xs">
                        Update Soal
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
