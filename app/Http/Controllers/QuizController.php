<?php

namespace App\Http\Controllers;

use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class QuizController extends Controller
{
    public function index()
    {
        $userAttempts = collect();
        if (Auth::check()) {
            $userAttempts = QuizAttempt::where('user_id', Auth::id())
                ->get()
                ->keyBy('quiz_id');
        }

        // Summary counts per game_type
        $tajwidTotal = Quiz::where('game_type', 'tajwid')->count();
        $tajwidDone  = Auth::check()
            ? $userAttempts->filter(fn ($a) => Quiz::find($a->quiz_id)?->game_type === 'tajwid')->count()
            : 0;

        $mufradatTotal = Quiz::where('game_type', 'mufradat')->count();
        $mufradatDone  = Auth::check()
            ? $userAttempts->filter(fn ($a) => Quiz::find($a->quiz_id)?->game_type === 'mufradat')->count()
            : 0;

        $tebakTotal = Quiz::where('game_type', 'tebak_ayat')->count();
        $tebakDone  = Auth::check()
            ? $userAttempts->filter(fn ($a) => Quiz::find($a->quiz_id)?->game_type === 'tebak_ayat')->count()
            : 0;

        $userLevel  = Auth::check() ? Auth::user()->level : 1;

        return view('quiz.index', compact(
            'tajwidTotal', 'tajwidDone',
            'mufradatTotal', 'mufradatDone',
            'tebakTotal', 'tebakDone',
            'userAttempts', 'userLevel'
        ));
    }

    public function tajwid()
    {
        // All tajwid quizzes ordered by level_required
        $quizzes = Quiz::where('game_type', 'tajwid')
            ->orderBy('level_required')
            ->get();

        $userAttempts = collect();
        if (Auth::check()) {
            $userAttempts = QuizAttempt::where('user_id', Auth::id())
                ->get()
                ->keyBy('quiz_id');
        }

        $userLevel = Auth::check() ? Auth::user()->level : 99;

        return view('quiz.tajwid', compact('quizzes', 'userAttempts', 'userLevel'));
    }

    public function mufradat()
    {
        // All mufradat quizzes
        $quizzes = Quiz::where('game_type', 'mufradat')
            ->orderBy('surah_id')
            ->orderBy('level_required')
            ->get();

        $userAttempts = collect();
        if (Auth::check()) {
            $userAttempts = QuizAttempt::where('user_id', Auth::id())
                ->get()
                ->keyBy('quiz_id');
        }

        $userLevel = Auth::check() ? Auth::user()->level : 99;

        return view('quiz.mufradat', compact('quizzes', 'userAttempts', 'userLevel'));
    }

    public function tebakAyat()
    {
        // All tebak_ayat quizzes
        $quizzes = Quiz::where('game_type', 'tebak_ayat')
            ->orderBy('surah_id')
            ->orderBy('level_required')
            ->get();

        $userAttempts = collect();
        if (Auth::check()) {
            $userAttempts = QuizAttempt::where('user_id', Auth::id())
                ->get()
                ->keyBy('quiz_id');
        }

        $userLevel = Auth::check() ? Auth::user()->level : 99;

        return view('quiz.tebak_ayat', compact('quizzes', 'userAttempts', 'userLevel'));
    }

    public function show(Quiz $quiz)
    {
        $userLevel = Auth::check() ? Auth::user()->level : 1;

        // Check if level is locked for this user
        if ($quiz->level_required > $userLevel && Auth::check()) {
            return redirect()->route('kuis.index')
                ->with('error', "Level {$quiz->level_required} masih terkunci. Selesaikan level sebelumnya untuk membuka!");
        }

        $quiz->load('questions');

        return view('quiz.show', compact('quiz'));
    }

    public function submit(Request $request, Quiz $quiz)
    {
        $quiz->load('questions');
        $userAnswers = $request->input('answers', []);

        $totalQuestions = $quiz->questions->count();
        $correctCount = 0;
        $details = [];

        foreach ($quiz->questions as $question) {
            $submittedAnswer = $userAnswers[$question->id] ?? null;
            $isCorrect = ($submittedAnswer === $question->correct_answer);

            if ($isCorrect) {
                $correctCount++;
            }

            $details[] = [
                'question_id' => $question->id,
                'question' => $question->question_text,
                'submitted' => $submittedAnswer,
                'correct' => $question->correct_answer,
                'is_correct' => $isCorrect,
            ];
        }

        $score = $totalQuestions > 0 ? (int) round(($correctCount / $totalQuestions) * 100) : 0;
        $xpEarned = ($score >= 60) ? $quiz->points : (int) round(($score / 100) * $quiz->points);
        $isGuest = ! Auth::check();

        if (Auth::check()) {
            $user = Auth::user();

            QuizAttempt::create([
                'user_id' => $user->id,
                'quiz_id' => $quiz->id,
                'score' => $score,
                'xp_earned' => $xpEarned,
                'is_completed' => true,
            ]);

            // Award XP to user
            $user->xp = ($user->xp ?? 0) + $xpEarned;

            // Increment streak if active today
            $today = now()->toDateString();
            $lastLoginDate = $user->last_login_date ? (string) $user->last_login_date : null;
            if ($lastLoginDate !== $today) {
                $user->streak = ($user->streak ?? 0) + 1;
                $user->last_login_date = $today;
            }
            $user->save();
        }

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'score' => $score,
                'correct_count' => $correctCount,
                'total_questions' => $totalQuestions,
                'xp_earned' => $xpEarned,
                'is_guest' => $isGuest,
                'details' => $details,
            ]);
        }

        return redirect()->route('kuis.result', ['quiz' => $quiz->id])
            ->with([
                'quiz_score' => $score,
                'quiz_correct' => $correctCount,
                'quiz_total' => $totalQuestions,
                'quiz_xp' => $xpEarned,
                'quiz_is_guest' => $isGuest,
                'quiz_details' => $details,
            ]);
    }

    public function result(Quiz $quiz)
    {
        return view('quiz.result', compact('quiz'));
    }

    public function leaderboard()
    {
        if (! Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu untuk melihat Papan Peringkat.');
        }

        $topUsers = User::orderByDesc('xp')->take(20)->get();

        return view('quiz.leaderboard', compact('topUsers'));
    }
}
