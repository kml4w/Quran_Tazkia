<?php

use App\Http\Controllers\Auth\GoogleAuthController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookmarkController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HadistController;
use App\Http\Controllers\QuranController;
use App\Http\Controllers\TajwidController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index'])->name('home');

// Hadist Routes
Route::get('/hadist', [HadistController::class, 'index'])->name('hadist.index');
Route::get('/hadist/cari', [HadistController::class, 'search'])->name('hadist.search');
Route::get('/hadist/buku/{bookId}', [HadistController::class, 'showBook'])->name('hadist.book')
    ->where('bookId', '[0-9]+');
Route::get('/hadist/buku/{bookId}/kitab/{kitabId}', [HadistController::class, 'showKitab'])->name('hadist.kitab')
    ->where('bookId', '[0-9]+')
    ->where('kitabId', '[0-9\-]+');



Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    Route::get('/auth/google', [GoogleAuthController::class, 'redirect'])->name('google.login');
    Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])->name('google.callback');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

use App\Http\Controllers\QuizController;
use App\Http\Controllers\SetorHafalanController;

Route::get('/quran', [QuranController::class, 'index'])->name('quran.index');
Route::get('/quran/setor-hafalan/{surah}/{ayah}', [SetorHafalanController::class, 'show'])->name('quran.setor-hafalan');
Route::get('/quran/setor-hafalan-surahs', [SetorHafalanController::class, 'surahList'])->name('quran.setor-hafalan.surahs');
Route::post('/quran/setor-hafalan/analyze', [SetorHafalanController::class, 'analyze'])->name('quran.setor-hafalan.analyze');
Route::post('/quran/setor-hafalan/fuzzy-match', [SetorHafalanController::class, 'fuzzyMatch'])->name('quran.setor-hafalan.fuzzy-match');
Route::get('/quran/mushaf-page/{page}', [QuranController::class, 'loadMushafPage'])->name('quran.mushafPage');
Route::get('/quran/surah-verses/{id}', [QuranController::class, 'loadSurahVerses'])->name('quran.surahVerses');
Route::get('/quran/tafsir/{surah}/{ayah}', [QuranController::class, 'getTafsir'])->name('quran.tafsir');
Route::get('/quran/tahsin/{surah}/{ayah}', [QuranController::class, 'getTahsin'])->name('quran.tahsin');
Route::get('/quran/tatbhiq/{surah}/{ayah}', [QuranController::class, 'getTatbhiq'])->name('quran.tatbhiq');
Route::get('/panduan-tajwid', [TajwidController::class, 'index'])->name('tajwid.index');
Route::get('/kuis', [QuizController::class, 'index'])->name('kuis.index');
Route::get('/kuis/leaderboard', [QuizController::class, 'leaderboard'])->name('kuis.leaderboard');
Route::get('/kuis/tajwid', [QuizController::class, 'tajwid'])->name('kuis.tajwid');
Route::get('/kuis/mufradat', [QuizController::class, 'mufradat'])->name('kuis.mufradat');
Route::get('/kuis/tebak-ayat', [QuizController::class, 'tebakAyat'])->name('kuis.tebakAyat');
Route::get('/kuis/{quiz}', [QuizController::class, 'show'])->name('kuis.show');
Route::post('/kuis/{quiz}/submit', [QuizController::class, 'submit'])->name('kuis.submit');
Route::get('/kuis/{quiz}/result', [QuizController::class, 'result'])->name('kuis.result');
Route::get('/quran/{surah}', [QuranController::class, 'show'])->name('quran.show');

Route::middleware('auth')->group(function () {
    Route::post('/bookmark/toggle', [BookmarkController::class, 'toggleBookmark'])->name('bookmark.toggle');
    Route::post('/tracker/update', [BookmarkController::class, 'updateTracker'])->name('tracker.update');
    Route::post('/settings/city', [DashboardController::class, 'updateCity'])->name('settings.city');
});

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\QuizAdminController;
use App\Http\Controllers\Admin\UserAdminController;

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/chart-kuis', [AdminDashboardController::class, 'chartKuis'])->name('chartKuis');

    // Quiz Admin Routes
    Route::get('/quiz', [QuizAdminController::class, 'index'])->name('quiz.index');
    Route::get('/quiz/create', [QuizAdminController::class, 'create'])->name('quiz.create');
    Route::post('/quiz', [QuizAdminController::class, 'store'])->name('quiz.store');
    Route::get('/quiz/{quiz}/edit', [QuizAdminController::class, 'edit'])->name('quiz.edit');
    Route::put('/quiz/{quiz}', [QuizAdminController::class, 'update'])->name('quiz.update');
    Route::delete('/quiz/{quiz}', [QuizAdminController::class, 'destroy'])->name('quiz.destroy');
    Route::get('/quiz/{quiz}/questions', [QuizAdminController::class, 'questions'])->name('quiz.questions');
    Route::post('/quiz/{quiz}/questions', [QuizAdminController::class, 'storeQuestion'])->name('quiz.questions.store');
    Route::put('/quiz/questions/{question}', [QuizAdminController::class, 'updateQuestion'])->name('quiz.questions.update');
    Route::delete('/quiz/questions/{question}', [QuizAdminController::class, 'destroyQuestion'])->name('quiz.questions.destroy');

    // Skor Kuis & CSV Export
    Route::get('/quiz-skor', [QuizAdminController::class, 'skor'])->name('quiz.skor');
    Route::get('/quiz-skor/export', [QuizAdminController::class, 'exportSkorCsv'])->name('quiz.skor.export');

    // User Management Routes
    Route::get('/users', [UserAdminController::class, 'index'])->name('users.index');
    Route::post('/users/{user}/toggle-status', [UserAdminController::class, 'toggleStatus'])->name('users.toggle-status');
    Route::post('/users/{user}/toggle-role', [UserAdminController::class, 'toggleRole'])->name('users.toggle-role');
});
