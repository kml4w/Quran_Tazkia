<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class DashboardController extends Controller
{
    public function index()
    {
        $leaderboard = User::orderBy('xp', 'desc')->take(10)->get();

        // Daftar Ayat Pilihan untuk "Ayat Hari Ini"
        $ayatPilihan = [
            ['surah' => 94, 'ayah' => 6, 'surah_name' => 'Al-Inshirah', 'arabic' => 'إِنَّ مَعَ الْعُسْرِ يُسْرًا', 'translation' => 'Sesungguhnya bersama kesulitan ada kemudahan.'],
            ['surah' => 2, 'ayah' => 152, 'surah_name' => 'Al-Baqarah', 'arabic' => 'فَٱذْكُرُونِىٓ أَذْكُرْكُمْ وَٱشْكُرُوا۟ لِى وَلَا تَكْفُرُونِ', 'translation' => 'Maka ingatlah kepada-Ku, Aku pun akan ingat kepadamu.'],
            ['surah' => 13, 'ayah' => 28, 'surah_name' => 'Ar-Ra\'d', 'arabic' => 'أَلَا بِذِكْرِ ٱللَّهِ تَطْمَئِنُّ ٱلْقُلُوبُ', 'translation' => 'Ketahuilah, hanya dengan mengingat Allah hati menjadi tenteram.'],
            ['surah' => 3, 'ayah' => 139, 'surah_name' => 'Ali \'Imran', 'arabic' => 'وَلَا تَهِنُوا۟ وَلَا تَحْزَنُوا۟ وَأَنتُمُ ٱلْأَعْلَوْنَ إِن كُنتُم مُّؤْمِنِينَ', 'translation' => 'Janganlah kamu bersikap lemah, dan janganlah (pula) kamu bersedih hati, padahal kamulah orang-orang yang paling tinggi (derajatnya), jika kamu orang-orang yang beriman.'],
            ['surah' => 14, 'ayah' => 7, 'surah_name' => 'Ibrahim', 'arabic' => 'لَئِن شَكَرْتُمْ لَأَزِيدَنَّكُمْ', 'translation' => 'Sesungguhnya jika kamu bersyukur, niscaya Aku akan menambah (nikmat) kepadamu.'],
            ['surah' => 2, 'ayah' => 286, 'surah_name' => 'Al-Baqarah', 'arabic' => 'لَا يُكَلِّفُ ٱللَّهُ نَفْسًا إِلَّا وُسْعَهَا', 'translation' => 'Allah tidak membebani seseorang melainkan sesuai dengan kesanggupannya.'],
            ['surah' => 55, 'ayah' => 13, 'surah_name' => 'Ar-Rahman', 'arabic' => 'فَبِأَىِّ ءَالَآءِ رَبِّكُمَا تُكَذِّبَانِ', 'translation' => 'Maka nikmat Tuhan kamu yang manakah yang kamu dustakan?'],
        ];

        // Pilih ayat berdasarkan hari dalam sebulan
        $dayOfMonth = (int) date('j');
        $ayatHariIni = $ayatPilihan[$dayOfMonth % count($ayatPilihan)];

        // Tanggal biasa dan hijriah via Aladhan API
        $hijriDate = Cache::remember('hijri_date_'.date('d-m-Y'), 60 * 60 * 24, function () {
            try {
                $response = Http::timeout(5)->get('https://api.aladhan.com/v1/gToH', [
                    'date' => date('d-m-Y'),
                ]);

                if ($response->successful()) {
                    $data = $response->json()['data']['hijri'];

                    return $data['day'].' '.$data['month']['en'].' '.$data['year'].' H';
                }
            } catch (\Exception $e) {
                // Fallback jika API error
            }

            return '';
        });

        $days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        $months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

        $gregorianDate = strtoupper($days[date('w')].', '.date('j').' '.$months[date('n') - 1].' '.date('Y'));
        $formattedDate = $hijriDate ? $gregorianDate.' &bull; '.strtoupper($hijriDate) : $gregorianDate;

        // Jadwal Sholat
        $city = 'Jakarta';
        if (Auth::check() && Auth::user()->city) {
            $city = Auth::user()->city;
        }

        $prayerTimings = Cache::remember('prayer_timings_'.Str::slug($city).'_'.date('Y-m-d'), 60 * 60 * 24, function () use ($city) {
            try {
                $response = Http::timeout(5)->get('https://api.aladhan.com/v1/timingsByCity', [
                    'city' => $city,
                    'country' => 'Indonesia',
                    'method' => 11, // MUI/Kemenag standard roughly
                ]);

                if ($response->successful()) {
                    return $response->json()['data']['timings'];
                }
            } catch (\Exception $e) {
                // Fallback
            }

            return null;
        });

        return view('welcome', compact('leaderboard', 'ayatHariIni', 'formattedDate', 'city', 'prayerTimings'));
    }

    public function updateCity(Request $request)
    {
        $request->validate([
            'city' => 'required|string|max:100',
        ]);

        if (Auth::check()) {
            $user = Auth::user();
            $user->city = $request->city;
            $user->save();

            return back()->with('success', 'Lokasi berhasil diperbarui.');
        }

        return back();
    }
}
