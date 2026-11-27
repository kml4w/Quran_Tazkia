<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Question;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class QuizAdminController extends Controller
{
    /**
     * Tampilkan Daftar Paket Kuis (Katalog Admin)
     */
    public function index(Request $request)
    {
        $query = Quiz::withCount('questions');

        if ($request->filled('search')) {
            $query->where('title', 'ilike', '%'.$request->search.'%')
                ->orWhere('category', 'ilike', '%'.$request->search.'%');
        }

        $quizzes = $query->orderBy('level_required')->paginate(15);

        return view('admin.quiz.index', compact('quizzes'));
    }

    /**
     * Form Tambah Paket Kuis Baru
     */
    public function create()
    {
        return view('admin.quiz.form', [
            'quiz' => new Quiz,
            'isEdit' => false,
        ]);
    }

    /**
     * Simpan Paket Kuis Baru
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'type' => 'required|string|in:materi,mufradat_api,game,harian',
            'description' => 'nullable|string',
            'points' => 'required|integer|min:0',
            'duration_minutes' => 'required|integer|min:1',
            'level_required' => 'required|integer|min:1',
            'icon' => 'nullable|string|max:50',
        ]);

        $quiz = Quiz::create($validated);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'tipe_aktivitas' => 'kelola_kuis',
            'deskripsi' => 'Membuat paket kuis baru: '.$quiz->title,
        ]);

        return redirect()->route('admin.quiz.questions', $quiz->id)
            ->with('success', 'Paket kuis berhasil dibuat! Silakan tambahkan soal-soal kuis di bawah ini.');
    }

    /**
     * Form Edit Paket Kuis
     */
    public function edit(Quiz $quiz)
    {
        return view('admin.quiz.form', [
            'quiz' => $quiz,
            'isEdit' => true,
        ]);
    }

    /**
     * Update Paket Kuis
     */
    public function update(Request $request, Quiz $quiz)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'type' => 'required|string|in:materi,mufradat_api,game,harian',
            'description' => 'nullable|string',
            'points' => 'required|integer|min:0',
            'duration_minutes' => 'required|integer|min:1',
            'level_required' => 'required|integer|min:1',
            'icon' => 'nullable|string|max:50',
        ]);

        $quiz->update($validated);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'tipe_aktivitas' => 'kelola_kuis',
            'deskripsi' => 'Memperbarui paket kuis: '.$quiz->title,
        ]);

        return redirect()->route('admin.quiz.index')
            ->with('success', 'Paket kuis berhasil diperbarui!');
    }

    /**
     * Hapus Paket Kuis
     */
    public function destroy(Quiz $quiz)
    {
        $title = $quiz->title;
        $quiz->questions()->delete();
        $quiz->delete();

        ActivityLog::create([
            'user_id' => auth()->id(),
            'tipe_aktivitas' => 'kelola_kuis',
            'deskripsi' => 'Menghapus paket kuis: '.$title,
        ]);

        return redirect()->route('admin.quiz.index')
            ->with('success', 'Paket kuis beserta seluruh soalnya berhasil dihapus!');
    }

    /**
     * Kelola Soal-Soal Kuis Spesifik
     */
    public function questions(Quiz $quiz)
    {
        $quiz->load('questions');

        return view('admin.quiz.questions', compact('quiz'));
    }

    /**
     * Tambah Soal Baru ke Kuis
     */
    public function storeQuestion(Request $request, Quiz $quiz)
    {
        $validated = $request->validate([
            'question_text' => 'required|string',
            'options' => 'required|array|min:2',
            'options.*' => 'required|string',
            'correct_answer' => 'required|string',
        ]);

        $question = $quiz->questions()->create([
            'question_text' => $validated['question_text'],
            'options' => array_values($validated['options']),
            'correct_answer' => $validated['correct_answer'],
        ]);

        ActivityLog::create([
            'user_id' => auth()->id(),
            'tipe_aktivitas' => 'kelola_soal',
            'deskripsi' => 'Menambahkan soal baru pada kuis '.$quiz->title,
        ]);

        return redirect()->back()->with('success', 'Soal kuis berhasil ditambahkan!');
    }

    /**
     * Update Soal Kuis
     */
    public function updateQuestion(Request $request, Question $question)
    {
        $validated = $request->validate([
            'question_text' => 'required|string',
            'options' => 'required|array|min:2',
            'options.*' => 'required|string',
            'correct_answer' => 'required|string',
        ]);

        $question->update([
            'question_text' => $validated['question_text'],
            'options' => array_values($validated['options']),
            'correct_answer' => $validated['correct_answer'],
        ]);

        return redirect()->back()->with('success', 'Soal kuis berhasil diperbarui!');
    }

    /**
     * Hapus Soal Kuis
     */
    public function destroyQuestion(Question $question)
    {
        $question->delete();

        return redirect()->back()->with('success', 'Soal kuis berhasil dihapus!');
    }

    /**
     * Kelola Skor & Rekap Pengerjaan Kuis Pengguna (BL-031)
     */
    public function skor(Request $request)
    {
        $query = QuizAttempt::with(['user', 'quiz']);

        if ($request->filled('quiz_id')) {
            $query->where('quiz_id', $request->quiz_id);
        }

        if ($request->filled('search')) {
            $query->whereHas('user', function ($q) use ($request) {
                $q->where('name', 'ilike', '%'.$request->search.'%')
                    ->orWhere('email', 'ilike', '%'.$request->search.'%');
            });
        }

        $attempts = $query->latest('created_at')->paginate(25);

        // Agregasi rata-rata skor per quiz
        $quizStats = QuizAttempt::select('quiz_id', DB::raw('COUNT(*) as total_pengerjaan'), DB::raw('AVG(score) as avg_score'))
            ->groupBy('quiz_id')
            ->with('quiz')
            ->get();

        $allQuizzes = Quiz::orderBy('title')->get();

        return view('admin.quiz.skor', compact('attempts', 'quizStats', 'allQuizzes'));
    }

    /**
     * Ekspor Rekap Skor ke CSV File Download
     */
    public function exportSkorCsv(Request $request)
    {
        $query = QuizAttempt::with(['user', 'quiz']);

        if ($request->filled('quiz_id')) {
            $query->where('quiz_id', $request->quiz_id);
        }

        $attempts = $query->latest('created_at')->get();

        $filename = 'rekap_skor_kuis_tazkia_'.date('Y-m-d_H-i-s').'.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ];

        $callback = function () use ($attempts) {
            $file = fopen('php://output', 'w');
            fwrite($file, "\xEF\xBB\xBF"); // UTF-8 BOM

            // Header CSV
            fputcsv($file, ['ID Attempt', 'Nama Pengguna', 'Email', 'Judul Kuis', 'Skor (%)', 'XP Diperoleh', 'Tanggal Pengerjaan']);

            foreach ($attempts as $att) {
                fputcsv($file, [
                    $att->id,
                    $att->user->name ?? 'Modus Tamu',
                    $att->user->email ?? '-',
                    $att->quiz->title ?? ('Kuis ID #'.$att->quiz_id),
                    $att->score,
                    $att->xp_earned,
                    $att->created_at ? $att->created_at->format('Y-m-d H:i:s') : '-',
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
