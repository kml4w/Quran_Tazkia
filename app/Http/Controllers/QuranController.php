<?php

namespace App\Http\Controllers;

use App\Models\Bookmark;
use App\Models\Tafsir;
use App\Models\Tatbhiq;
use App\Models\Tracker;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class QuranController extends Controller
{
    public function index()
    {
        // Cache the surah list for 24 hours
        $surahs = Cache::remember('quran_surahs', 60 * 60 * 24, function () {
            $response = Http::get('https://ummahapi.com/api/quran/surahs');

            return $response->json()['data']['surahs'] ?? [];
        });

        return view('quran.index', compact('surahs'));
    }

    public function show($id)
    {
        // Cache individual surah for 24 hours
        $data = Cache::remember('quran_surah_'.$id, 60 * 60 * 24, function () use ($id) {
            $response = Http::get("https://ummahapi.com/api/quran/surah/{$id}");

            return $response->json()['data'] ?? null;
        });

        if (! $data || ! isset($data['surah'])) {
            abort(404, 'Surah tidak ditemukan');
        }

        // Fetch word-by-word data from api.quran.com to get Indonesian translation on hover for Mode Ayat
        $wordsData = Cache::remember('quran_v4_chapter_words_'.$id, 60 * 60 * 24, function () use ($id) {
            $url = "https://api.quran.com/api/v4/verses/by_chapter/{$id}?words=true&word_fields=text_qpc_hafs,translation&language=id&per_page=500";

            return Http::get($url)->json()['verses'] ?? [];
        });

        if (isset($data['verses'])) {
            foreach ($data['verses'] as &$verse) {
                $ayahNumber = $verse['ayah'];
                $matchedVerse = collect($wordsData)->firstWhere('verse_number', $ayahNumber);
                $verse['words'] = $matchedVerse['words'] ?? [];
            }
        }

        // Determine starting page for Mushaf mode
        $startPage = $this->getStartingPageForSurah($id);

        // Pre-load the first 5 pages for the Mushaf view
        $mushafPages = [];
        if ($startPage > 0) {
            for ($p = $startPage; $p < $startPage + 5 && $p <= 604; $p++) {
                $mushafPages[] = $this->getPageData($p);
            }
        }

        $allSurahs = Cache::remember('quran_surahs', 60 * 60 * 24, function () {
            $response = Http::get('https://ummahapi.com/api/quran/surahs');

            return $response->json()['data']['surahs'] ?? [];
        });

        $userBookmarks = [];
        $userTracker = null;
        if (Auth::check()) {
            $userBookmarks = Bookmark::where('user_id', Auth::id())
                ->where('surah_id', $id)
                ->pluck('verse_number')
                ->toArray();

            $userTracker = Tracker::where('user_id', Auth::id())->first();
        }

        return view('quran.show', [
            'surah' => $data['surah'],
            'allSurahs' => $allSurahs,
            'verses' => collect($data['verses']),
            'allVerses' => $data['verses'], // Keep this for audio player if needed
            'mushafPages' => $mushafPages,
            'startPage' => $startPage,
            'userBookmarks' => $userBookmarks,
            'userTracker' => $userTracker,
        ]);
    }

    public function loadMushafPage($page)
    {
        if ($page < 1 || $page > 604) {
            return response()->json(['error' => 'Halaman tidak valid'], 400);
        }

        $pageData = $this->getPageData($page);

        // Return HTML fragment
        return view('quran._mushaf_page', ['pageData' => $pageData])->render();
    }

    public function loadSurahVerses($id)
    {
        $data = Cache::remember('quran_surah_'.$id, 60 * 60 * 24, function () use ($id) {
            $response = Http::get("https://ummahapi.com/api/quran/surah/{$id}");

            return $response->json()['data'] ?? null;
        });

        if (! $data || ! isset($data['surah'])) {
            return response()->json(['error' => 'Surah tidak ditemukan'], 404);
        }

        $wordsData = Cache::remember('quran_v4_chapter_words_'.$id, 60 * 60 * 24, function () use ($id) {
            $url = "https://api.quran.com/api/v4/verses/by_chapter/{$id}?words=true&word_fields=text_qpc_hafs,translation&language=id&per_page=500";

            return Http::get($url)->json()['verses'] ?? [];
        });

        if (isset($data['verses'])) {
            foreach ($data['verses'] as &$verse) {
                $ayahNumber = $verse['ayah'];
                $matchedVerse = collect($wordsData)->firstWhere('verse_number', $ayahNumber);
                $verse['words'] = $matchedVerse['words'] ?? [];
            }
        }

        return view('quran._verses', [
            'verses' => collect($data['verses']),
            'surahId' => $id,
        ])->render();
    }

    public function getTafsir($surah, $ayah, Request $request)
    {
        $tafsirKey = $request->query('key', 'kemenag');

        // 1. Cek apakah tafsir ini sudah ada di Database
        $existingTafsir = Tafsir::where('surah_id', $surah)
            ->where('ayah_number', $ayah)
            ->where('tafsir_key', $tafsirKey)
            ->first();

        if ($existingTafsir) {
            return response()->json([
                'status' => 'success',
                'source' => 'database',
                'surah' => (int) $surah,
                'ayah' => (int) $ayah,
                'tafsir_key' => $existingTafsir->tafsir_key,
                'author_name' => $existingTafsir->author_name,
                'language' => $existingTafsir->language,
                'text' => $existingTafsir->text,
            ]);
        }

        // 2. Jika belum ada di database, ambil data dari API (equran.id atau quran.com)
        $text = '';
        $authorName = '';
        $language = 'id';

        if (in_array($tafsirKey, ['kemenag', 'muyassar', 'jalalain'])) {
            $language = 'id';
            try {
                $response = Http::timeout(10)->get("https://equran.id/api/v2/tafsir/{$surah}");
                if ($response->successful()) {
                    $data = $response->json();
                    $tafsirList = $data['data']['tafsir'] ?? [];
                    $matched = collect($tafsirList)->firstWhere('ayat', (int) $ayah);
                    if ($matched) {
                        $text = $matched['teks'] ?? '';
                    }
                }
            } catch (\Exception $e) {
                // Fallback
            }

            if ($tafsirKey === 'kemenag') {
                $authorName = 'Tafsir Kemenag RI (Tahlili)';
            } elseif ($tafsirKey === 'muyassar') {
                $authorName = 'Tafsir Muyassar Kemenag';
            } elseif ($tafsirKey === 'jalalain') {
                $authorName = 'Tafsir Jalalain Indonesia';
            }
        } else {
            // Mapping ID Quran.com API v4
            $quranComIdMap = [
                'ibn-kathir-en' => 169,
                'tazkirul-quran-en' => 817,
                'maarif-ul-quran' => 168,
                'ibn-kathir-ar' => 14,
                'muyassar-ar' => 16,
                'tabari-ar' => 15,
                'qurtubi-ar' => 90,
            ];

            $quranComId = $quranComIdMap[$tafsirKey] ?? (is_numeric($tafsirKey) ? (int) $tafsirKey : 168);

            try {
                $response = Http::timeout(10)->get("https://api.quran.com/api/v4/tafsirs/{$quranComId}/by_ayah/{$surah}:{$ayah}");
                if ($response->successful()) {
                    $tData = $response->json()['tafsir'] ?? null;
                    if ($tData) {
                        $text = $tData['text'] ?? '';
                        $authorName = $tData['resource_name'] ?? ($tData['translated_name']['name'] ?? 'Quran.com');
                        $language = ($tData['language_id'] ?? 38) == 9 ? 'ar' : 'en';
                    }
                }
            } catch (\Exception $e) {
                // Fallback
            }
        }

        if (empty($text)) {
            $text = "Tafsir untuk Surah {$surah} Ayat {$ayah} belum dapat dimuat dari sumber ini.";
        }

        // 3. Simpan hasil fetch ke Database untuk pencarian berikutnya
        $tafsir = Tafsir::create([
            'surah_id' => (int) $surah,
            'ayah_number' => (int) $ayah,
            'tafsir_key' => $tafsirKey,
            'language' => $language,
            'author_name' => $authorName,
            'text' => $text,
        ]);

        return response()->json([
            'status' => 'success',
            'source' => 'quran_api',
            'surah' => (int) $surah,
            'ayah' => (int) $ayah,
            'tafsir_key' => $tafsir->tafsir_key,
            'author_name' => $tafsir->author_name,
            'language' => $tafsir->language,
            'text' => $tafsir->text,
        ]);
    }

    public function getTahsin($surah, $ayah)
    {
        $cacheKey = "quran_tajweed_{$surah}_{$ayah}";
        $data = Cache::remember($cacheKey, 60 * 60 * 24, function () use ($surah, $ayah) {
            try {
                $response = Http::timeout(10)->get("https://api.quran.com/api/v4/quran/verses/uthmani_tajweed?verse_key={$surah}:{$ayah}");
                if ($response->successful()) {
                    return $response->json()['verses'][0] ?? null;
                }
            } catch (\Exception $e) {
                // Fallback
            }

            return null;
        });

        // Dynamic / Admin YouTube Video (Can be overridden by admin, defaults to null if not set)
        $youtubeUrl = null;

        return response()->json([
            'status' => 'success',
            'surah' => (int) $surah,
            'ayah' => (int) $ayah,
            'youtube_url' => $youtubeUrl,
            'tajweed_html' => $data['text_uthmani_tajweed'] ?? null,
        ]);
    }

    public function getTatbhiq($surah, $ayah, Request $request)
    {
        $key = $request->query('key', 'ibn-kathir');

        // 1. Cek apakah tatbhiq ini sudah ada di Database
        $existing = Tatbhiq::where('surah_id', $surah)
            ->where('ayah_number', $ayah)
            ->where('tatbhiq_key', $key)
            ->first();

        if ($existing) {
            return response()->json([
                'status' => 'success',
                'source' => 'database',
                'surah' => (int) $surah,
                'ayah' => (int) $ayah,
                'tatbhiq_key' => $existing->tatbhiq_key,
                'author_name' => $existing->author_name,
                'title' => $existing->title,
                'points' => $existing->points,
            ]);
        }

        // 2. Jika belum ada di database, buat data Tatbhiq & simpan ke DB
        $authorName = '';
        $title = '';
        $points = [];

        if ($key === 'ibn-kathir') {
            $authorName = 'Penerapan & Hikmah (Tafsir Ibnu Katsir)';
            if ($surah == 1 && $ayah == 1) {
                $title = 'Hukum Membaca Basmalah (Tafsir as-Sa\'di / Ibnu Katsir):';
                $points = [
                    'Ditekankan dan disyariatkan bagi orang yang akan membaca salah satu surat dalam al-Qur\'an, untuk memulainya dengan Basmalah. Kecuali saat membaca surat At-Taubah, maka tidak perlu membaca basmalah.',
                    'Tetap membaca basmalah secara pelan ketika membaca surat walaupun dalam sholat wajib jahriyah.',
                    'Disunnahkan untuk membaca bismillah ketika hendak makan dan minum, memakai pakaian, ketika masuk atau keluar dari masjid, ketika mengendarai kendaraan, dan setiap melakukan perkara yang baik.',
                    'Kemudian diwajibkan untuk mengucapkan bismillahi allahu akbar ketika menyembelih binatang.',
                ];
            } else {
                $title = "Prinsip Amalan & Hikmah Ayat {$ayah} (Perspektif Ibnu Katsir):";
                $points = [
                    "Mengikhlaskan niat dan perbuatan semata-mata karena Allah SWT dalam mengamalkan pesan kandungan Surah {$surah} Ayat {$ayah}.",
                    'Menjadikan petunjuk ayat ini sebagai pedoman hukum, akhlak, dan benteng ketakwaan dalam kehidupan sehari-hari.',
                    'Meneladani bimbingan para ulama salaf dalam tadabbur dan pengamalan ayat secara konsisten.',
                ];
            }
        } elseif ($key === 'muyassar') {
            $authorName = 'Penerapan & Hikmah (Tafsir Muyassar)';
            if ($surah == 1 && $ayah == 1) {
                $title = 'Hukum & Adab Membaca Basmalah (Tafsir Muyassar):';
                $points = [
                    'Memulai setiap ucapan dan perbuatan baik dengan menyebut nama Allah untuk memohon keberkahan dan pertolongan-Nya.',
                    'Menanamkan kesadaran bahwa seluruh kenikmatan dan kemudahan dalam beramal berasal dari rahmat Allah SWT.',
                    'Menjadikan kebiasaan membaca basmalah sebagai pengingat tauhid uluhiyah dalam aktivitas harian.',
                ];
            } else {
                $title = "Penerapan Praktis & Tadabbur Ayat {$ayah} (Perspektif Tafsir Muyassar):";
                $points = [
                    'Memahami makna ringkas ayat untuk kemudahan amalan harian dan hafalan.',
                    'Mengaplikasikan pesan moral ayat dalam menjaga hubungan dengan Allah dan sesama manusia.',
                    'Berdoa agar diberikan ketetapan hati untuk mempraktikkan kandungan hikmah ayat ini.',
                ];
            }
        } else { // jalalain
            $authorName = 'Penerapan & Hikmah (Tafsir Jalalain)';
            if ($surah == 1 && $ayah == 1) {
                $title = 'Kandungan Kebajikan Basmalah (Tafsir Jalalain):';
                $points = [
                    'Mengakui bahwa Allah adalah Ar-Rahman (Maha Pengasih bagi seluruh makhluk) dan Ar-Rahim (Maha Penyayang bagi orang beriman).',
                    'Mengawali aktivitas penting dengan ucapan Bismillah untuk menyempurnakan keberkahan niat.',
                    'Menjunjung tinggi keagungan Asma Allah dalam setiap urusan kehidupan.',
                ];
            } else {
                $title = "Intisari Amalan Ayat {$ayah} (Perspektif Tafsir Jalalain):";
                $points = [
                    'Mengambil intisari syariat dan pesan luhur yang terkandung dalam lafaz ayat.',
                    'Menjadikan bacaan dan ilmu dari ayat sebagai pembersih jiwa dan penyempurna ibadah.',
                    'Menyebarkan kebaikan dan ilmu yang terkandung dalam ayat kepada keluarga dan masyarakat.',
                ];
            }
        }

        // 3. Simpan hasil ke Database untuk pencarian berikutnya
        $tatbhiq = Tatbhiq::create([
            'surah_id' => (int) $surah,
            'ayah_number' => (int) $ayah,
            'tatbhiq_key' => $key,
            'author_name' => $authorName,
            'title' => $title,
            'points' => $points,
        ]);

        return response()->json([
            'status' => 'success',
            'source' => 'generated_db',
            'surah' => (int) $surah,
            'ayah' => (int) $ayah,
            'tatbhiq_key' => $tatbhiq->tatbhiq_key,
            'author_name' => $tatbhiq->author_name,
            'title' => $tatbhiq->title,
            'points' => $tatbhiq->points,
        ]);
    }

    private function getStartingPageForSurah($surah_id)
    {
        $mappingPath = storage_path('app/quran_pages.json');
        if (! file_exists($mappingPath)) {
            return 1;
        }

        $mapping = json_decode(file_get_contents($mappingPath), true);
        foreach ($mapping as $page => $surahs) {
            if (isset($surahs[$surah_id])) {
                return (int) $page;
            }
        }

        return 1;
    }

    private function getPageData($page)
    {
        $response = Cache::remember('quran_v4_page_id_'.$page, 60 * 60 * 24, function () use ($page) {
            $url = "https://api.quran.com/api/v4/verses/by_page/{$page}?words=true&word_fields=text_qpc_hafs,translation&translations=33&language=id";

            return Http::get($url)->json();
        });

        if (! isset($response['verses'])) {
            return null;
        }

        $verses = $response['verses'];
        $lines = [];
        $pageSurahs = [];
        $pageSurahNames = [];
        $juz = 1;

        foreach ($verses as $verse) {
            $surahId = (int) explode(':', $verse['verse_key'])[0];
            $juz = $verse['juz_number'];
            if (! in_array($surahId, $pageSurahs)) {
                $pageSurahs[] = $surahId;

                $surahData = Cache::remember('quran_surah_'.$surahId, 60 * 60 * 24, function () use ($surahId) {
                    $response = Http::get("https://ummahapi.com/api/quran/surah/{$surahId}");

                    return $response->json()['data'] ?? null;
                });
                $pageSurahNames[] = $surahData['surah']['name_arabic'] ?? "Surah $surahId";
            }

            foreach ($verse['words'] as $word) {
                $lineNum = $word['line_number'];
                if (! isset($lines[$lineNum])) {
                    $lines[$lineNum] = [];
                }
                $lines[$lineNum][] = [
                    'id' => $word['id'],
                    'text' => $word['text_qpc_hafs'] ?? $word['text_uthmani'] ?? $word['text'],
                    'type' => $word['char_type_name'],
                    'translation' => $word['translation']['text'] ?? '',
                    'verse_key' => $verse['verse_key'],
                ];
            }
        }

        // Sort lines numerically
        ksort($lines);

        return [
            'page' => $page,
            'juz' => $juz,
            'surahs' => $pageSurahs,
            'surah_names_arabic' => $pageSurahNames,
            'lines' => $lines,
        ];
    }
}
