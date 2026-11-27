<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\QuizAttempt;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Tampilkan Ringkasan Platform (Dashboard KPI, Feed Aktivitas, Statistik Kuis)
     */
    public function index()
    {
        // KPI Stat Cards Data
        $totalUsers = User::count();
        $activeTodayUsers = User::whereDate('updated_at', now()->toDateString())->count();
        $totalQuizAttempts = QuizAttempt::count();
        $totalXpEarned = User::sum('xp');

        // Feed Aktivitas Terbaru (10 Aktivitas)
        $latestActivities = ActivityLog::with('user')
            ->latest()
            ->limit(10)
            ->get();

        // Rekap Performa Kuis Singkat
        $topQuizzes = QuizAttempt::select('quiz_id', DB::raw('COUNT(*) as total_pengerjaan'), DB::raw('AVG(score) as rata_rata_skor'))
            ->groupBy('quiz_id')
            ->orderByDesc('total_pengerjaan')
            ->with('quiz')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalUsers',
            'activeTodayUsers',
            'totalQuizAttempts',
            'totalXpEarned',
            'latestActivities',
            'topQuizzes'
        ));
    }

    /**
     * Endpoint API JSON untuk Grafik Performa Kuis 7 Hari Terakhir (Chart.js)
     */
    public function chartKuis()
    {
        $chartData = QuizAttempt::select(
            DB::raw('DATE(created_at) as tanggal'),
            DB::raw('COUNT(*) as total_pengerjaan')
        )
            ->where('created_at', '>=', now()->subDays(7))
            ->groupBy('tanggal')
            ->orderBy('tanggal', 'asc')
            ->get();

        $labels = [];
        $data = [];

        for ($i = 6; $i >= 0; $i--) {
            $dateStr = now()->subDays($i)->format('Y-m-d');
            $dayName = now()->subDays($i)->isoFormat('dddd') ?: now()->subDays($i)->format('D MMs');

            $matched = $chartData->firstWhere('tanggal', $dateStr);
            $labels[] = $dayName;
            $data[] = $matched ? (int) $matched->total_pengerjaan : 0;
        }

        return response()->json([
            'labels' => $labels,
            'datasets' => [
                [
                    'label' => 'Jumlah Pengerjaan Kuis',
                    'data' => $data,
                    'backgroundColor' => 'rgba(243, 112, 33, 0.8)',
                    'borderColor' => '#f37021',
                    'borderWidth' => 2,
                    'borderRadius' => 8,
                ],
            ],
        ]);
    }
}
