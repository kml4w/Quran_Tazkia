<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class SetorHafalanController extends Controller
{
    /**
     * Tampilkan halaman setor hafalan untuk Surah dan Ayat spesifik.
     */
    public function show($surah, $ayah)
    {
        $surahId = (int) $surah;
        $ayahNumber = (int) $ayah;

        // Cache data surah selama 24 jam
        $data = Cache::remember('quran_surah_'.$surahId, 60 * 60 * 24, function () use ($surahId) {
            $response = Http::get("https://ummahapi.com/api/quran/surah/{$surahId}");

            return $response->json()['data'] ?? null;
        });

        if (! $data || ! isset($data['surah'])) {
            abort(404, 'Surah tidak ditemukan');
        }

        $surahInfo = $data['surah'];
        $verses = collect($data['verses'] ?? []);
        $targetVerse = $verses->firstWhere('ayah', $ayahNumber);

        if (! $targetVerse) {
            // Fallback jika nomor ayat tidak ada di list
            $targetVerse = [
                'ayah' => $ayahNumber,
                'arabic' => $verses->first()['arabic'] ?? '',
                'latin' => '',
                'translations' => ['indonesian' => ''],
            ];
        }

        // Find which page the target verse belongs to
        $pageNumber = 1;
        $versesPagingData = Cache::remember("quran_v4_chapter_pages_{$surahId}", 60 * 60 * 24, function () use ($surahId) {
            $url = "https://api.quran.com/api/v4/verses/by_chapter/{$surahId}?fields=page_number&per_page=500";

            return Http::get($url)->json()['verses'] ?? [];
        });

        $matchedPagingVerse = collect($versesPagingData)->firstWhere('verse_number', $ayahNumber);
        if ($matchedPagingVerse && isset($matchedPagingVerse['page_number'])) {
            $pageNumber = $matchedPagingVerse['page_number'];
        } else {
            // fallback to getStartingPageForSurah logic
            $pageNumber = $this->getStartingPageForSurah($surahId);
        }

        // Read quran_pages.json to map all 604 pages to their first Surah and first Ayah
        $allPagesMapping = [];
        $mappingPath = storage_path('app/quran_pages.json');
        if (file_exists($mappingPath)) {
            $mapping = json_decode(file_get_contents($mappingPath), true);
            foreach ($mapping as $p => $surahsMap) {
                // Get the first surah on this page
                $firstSurahId = array_key_first($surahsMap);
                // Get the first ayah of that surah on this page
                $firstAyahNum = $surahsMap[$firstSurahId][0] ?? 1;
                $allPagesMapping[$p] = [
                    'surah' => $firstSurahId,
                    'ayah' => $firstAyahNum,
                ];
            }
        }

        $pageData = $this->getPageData($pageNumber);

        return view('quran.setor_hafalan', [
            'surah' => $surahInfo,
            'surahId' => $surahId,
            'startAyah' => $ayahNumber,
            'ayahNumber' => $ayahNumber,
            'verse' => $targetVerse,
            'allVerses' => $verses->values()->all(),
            'pageData' => $pageData,
            'allPagesMapping' => $allPagesMapping,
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

        ksort($lines);

        return [
            'page' => $page,
            'juz' => $juz,
            'surahs' => $pageSurahs,
            'surah_names_arabic' => $pageSurahNames,
            'lines' => $lines,
        ];
    }

    /**
     * Kembalikan JSON daftar seluruh 114 surah untuk dropdown navigator setor hafalan.
     */
    public function surahList()
    {
        $surahs = Cache::remember('quran_surahs', 60 * 60 * 24, function () {
            $response = Http::get('https://ummahapi.com/api/quran/surahs');

            return $response->json()['data']['surahs'] ?? [];
        });

        return response()->json(['surahs' => $surahs]);
    }

    /**
     * Endpoint ringan untuk evaluasi fuzzy per-kata dari final transcript JS.
     */
    public function fuzzyMatch(Request $request)
    {
        $request->validate([
            'surah_id' => 'required|integer',
            'ayah_number' => 'required|integer',
            'transcript' => 'nullable|string|max:2000',
        ]);

        $surahId = (int) $request->input('surah_id');
        $ayahNumber = (int) $request->input('ayah_number');
        $transcript = trim((string) $request->input('transcript', ''));

        $data = Cache::remember('quran_surah_'.$surahId, 60 * 60 * 24, function () use ($surahId) {
            return Http::get("https://ummahapi.com/api/quran/surah/{$surahId}")->json()['data'] ?? null;
        });

        $verses = collect($data['verses'] ?? []);
        $targetVerse = $verses->firstWhere('ayah', $ayahNumber);
        $targetArabic = $targetVerse['arabic'] ?? '';

        $targetWords = array_values(array_filter(explode(' ', $targetArabic)));
        $spokenWords = array_values(array_filter(explode(' ', $this->normalizeArabicText($transcript))));
        $normalTarget = array_map([$this, 'normalizeArabicText'], $targetWords);

        $results = [];
        foreach ($targetWords as $idx => $word) {
            $normWord = $normalTarget[$idx];
            $bestScore = 0.0;

            foreach ($spokenWords as $spoken) {
                $score = $this->fuzzyWordMatch($normWord, $spoken);
                if ($score > $bestScore) {
                    $bestScore = $score;
                }
            }

            // Detect tajwid type from original (un-normalized) word
            $hasGhunnah = preg_match('/[\x{0646}\x{0645}]\x{0651}/u', $word)
                || str_contains($word, 'اللَّهِ');
            $hasMad = preg_match('/[\x{0627}\x{0648}\x{064A}]{2}/u', $word)
                || preg_match('/\x{0670}/u', $word);

            if ($bestScore >= 0.75) {
                if ($hasGhunnah) {
                    $status = 'ghunnah';
                    $note = 'Ghunnah (Biru)';
                } elseif ($hasMad) {
                    $status = 'mad';
                    $note = 'Mad (Kuning)';
                } else {
                    $status = 'correct';
                    $note = 'Sempurna (Hijau)';
                }
            } elseif ($bestScore >= 0.55) {
                $status = 'partial';
                $note = 'Kurang Tepat (Kuning)';
            } elseif ($bestScore >= 0.40) {
                $status = 'incorrect';
                $note = 'Kurang Tepat (Merah)';
            } else {
                $status = 'missing';
                $note = 'Belum terbaca';
            }

            $results[] = [
                'index' => $idx + 1,
                'word' => $word,
                'score' => round($bestScore, 3),
                'status' => $status,
                'note' => $note,
            ];
        }

        $correctCount = collect($results)->whereIn('status', ['correct', 'ghunnah', 'mad'])->count();
        $total = count($targetWords);
        $score = $total > 0 ? round(($correctCount / $total) * 100) : 0;

        return response()->json([
            'status' => 'success',
            'accuracy_score' => $score,
            'words' => $results,
        ]);
    }

    /**
     * Endpoint API / AJAX untuk analisis koreksi Tajwid dari rekaman suara / teks hafalan.
     * Menggunakan fuzzy matching untuk akurasi lebih tinggi.
     */
    public function analyze(Request $request)
    {
        $request->validate([
            'surah_id' => 'required|integer',
            'ayah_number' => 'required|integer',
            'transcript' => 'nullable|string',
            'audio' => 'nullable|file|mimes:webm,mp3,wav,ogg,m4a|max:10240',
        ]);

        $surahId = (int) $request->input('surah_id');
        $ayahNumber = (int) $request->input('ayah_number');
        $userTranscript = trim((string) $request->input('transcript', ''));

        $data = Cache::remember('quran_surah_'.$surahId, 60 * 60 * 24, function () use ($surahId) {
            return Http::get("https://ummahapi.com/api/quran/surah/{$surahId}")->json()['data'] ?? null;
        });

        $verses = collect($data['verses'] ?? []);
        $targetVerse = $verses->firstWhere('ayah', $ayahNumber);
        $targetArabic = $targetVerse['arabic'] ?? '';

        $targetWords = array_values(array_filter(explode(' ', $targetArabic)));
        $spokenWords = array_values(array_filter(explode(' ', $this->normalizeArabicText($userTranscript))));

        $analyzedWords = [];
        $htmlSpans = [];

        foreach ($targetWords as $index => $word) {
            $normWord = $this->normalizeArabicText($word);
            $bestScore = 0.0;

            foreach ($spokenWords as $spoken) {
                $sc = $this->fuzzyWordMatch($normWord, $spoken);
                if ($sc > $bestScore) {
                    $bestScore = $sc;
                }
            }

            $hasGhunnah = preg_match('/[\x{0646}\x{0645}]\x{0651}/u', $word)
                || str_contains($word, 'اللَّهِ');
            $hasMad = preg_match('/[\x{0627}\x{0648}\x{064A}]{2}/u', $word)
                || preg_match('/\x{0670}/u', $word);

            if ($bestScore >= 0.75) {
                if ($hasGhunnah) {
                    $status = 'ghunnah';
                    $cssClass = 'text-blue-500 font-bold drop-shadow-xs';
                    $note = 'Dengung / Ghunnah (Tajwid Tepat)';
                } elseif ($hasMad) {
                    $status = 'tajwid_notice';
                    $cssClass = 'text-amber-500 font-semibold';
                    $note = 'Mad / Panjang Bacaan Sesuai';
                } else {
                    $status = 'correct';
                    $cssClass = 'text-green-500 font-medium';
                    $note = 'Makhraj & Pelafalan Benar';
                }
            } elseif ($bestScore >= 0.55) {
                $status = 'partial';
                $cssClass = 'text-amber-500 font-semibold';
                $note = 'Kurang Tepat / Perlu Diperbaiki';
            } elseif ($bestScore >= 0.40) {
                $status = 'incorrect';
                $cssClass = 'text-red-500 font-bold bg-red-50 dark:bg-red-950/40 px-1 rounded';
                $note = 'Makhraj / Pelafalan Kurang Tepat';
            } else {
                $status = 'missing';
                $cssClass = 'text-red-500 underline decoration-dashed';
                $note = 'Terlewat / Belum terbaca';
            }

            $analyzedWords[] = [
                'index' => $index + 1,
                'word' => $word,
                'score' => round($bestScore, 3),
                'status' => $status,
                'class' => $cssClass,
                'note' => $note,
            ];

            $htmlSpans[] = "<span class=\"{$cssClass} inline-block mx-1 transition-all duration-200 hover:scale-110 cursor-pointer\" title=\"{$note}\">{$word}</span>";
        }

        $correctCount = collect($analyzedWords)->whereIn('status', ['correct', 'ghunnah', 'tajwid_notice'])->count();
        $totalWords = count($targetWords);
        $score = $totalWords > 0 ? round(($correctCount / $totalWords) * 100) : 100;

        return response()->json([
            'status' => 'success',
            'target_arabic' => $targetArabic,
            'user_transcript' => $userTranscript ?: '(Hasil analisis sinyal suara rekaman)',
            'accuracy_score' => $score,
            'words' => $analyzedWords,
            'html' => implode(' ', $htmlSpans),
            'summary' => [
                'total_words' => $totalWords,
                'correct_words' => $correctCount,
                'feedback' => $score >= 85
                    ? 'Masya Allah! Hafalan dan tajwid Anda sangat baik.'
                    : ($score >= 60
                        ? 'Alhamdulillah, hafalan cukup baik. Perhatikan lagi makhraj dan hukum tajwid bergaris merah/biru.'
                        : 'Tetap semangat! Silakan ulangi hafalan dengan menyimak bacaan target.'),
            ],
        ]);
    }

    // ─── Arabic Text Helpers ──────────────────────────────────────────────────

    /**
     * Full normalization of Arabic text for fuzzy comparison:
     * - Strips all diacritics (harakat, shadda, sukun)
     * - Normalizes Alif variants → ا
     * - Normalizes Ta Marbutah → ه
     * - Normalizes Alef Maqsura → ي
     * - Collapses repeated letters from STT mad stretching (جووووع → جوع)
     * - Removes kashida (tatweel)
     */
    private function normalizeArabicText(string $text): string
    {
        if (! $text) {
            return '';
        }

        // Strip diacritics U+064B – U+065F and U+0670 (superscript alif)
        $text = preg_replace('/[\x{064B}-\x{065F}\x{0670}]/u', '', $text);
        // Remove kashida / tatweel
        $text = preg_replace('/\x{0640}/u', '', $text);
        // Normalize Alif variants (أ إ آ ء ؤ ئ) → ا
        $text = preg_replace('/[\x{0623}\x{0625}\x{0622}\x{0621}\x{0624}\x{0626}\x{0671}]/u', 'ا', $text);
        // Ta Marbutah → Ha
        $text = preg_replace('/\x{0629}/u', 'ه', $text);
        // Alef Maqsura → Ya
        $text = preg_replace('/\x{0649}/u', 'ي', $text);
        // Collapse 3+ identical consecutive chars → 2 (handles STT mad repetitions)
        $text = preg_replace('/(.)\1{2,}/u', '$1$1', $text);

        return trim($text);
    }

    /**
     * Levenshtein-based similarity score [0..1].
     * Uses PHP native levenshtein() which works on byte strings;
     * for Arabic (multibyte) we use a character-array approach.
     */
    private function levenshteinSimilarity(string $a, string $b): float
    {
        if ($a === $b) {
            return 1.0;
        }

        $aChars = preg_split('//u', $a, -1, PREG_SPLIT_NO_EMPTY);
        $bChars = preg_split('//u', $b, -1, PREG_SPLIT_NO_EMPTY);
        $la = count($aChars);
        $lb = count($bChars);

        if ($la === 0 || $lb === 0) {
            return 0.0;
        }

        // Build DP table
        $dp = [];
        for ($i = 0; $i <= $la; $i++) {
            $dp[$i][0] = $i;
        }
        for ($j = 0; $j <= $lb; $j++) {
            $dp[0][$j] = $j;
        }
        for ($i = 1; $i <= $la; $i++) {
            for ($j = 1; $j <= $lb; $j++) {
                $dp[$i][$j] = $aChars[$i - 1] === $bChars[$j - 1]
                    ? $dp[$i - 1][$j - 1]
                    : 1 + min($dp[$i - 1][$j], $dp[$i][$j - 1], $dp[$i - 1][$j - 1]);
            }
        }

        $dist = $dp[$la][$lb];
        $maxLen = max($la, $lb);

        return 1.0 - ($dist / $maxLen);
    }

    /**
     * Dice's Coefficient using character bigrams.
     * Handles short Arabic words well.
     */
    private function diceCoefficient(string $a, string $b): float
    {
        if ($a === $b) {
            return 1.0;
        }

        $aChars = preg_split('//u', $a, -1, PREG_SPLIT_NO_EMPTY);
        $bChars = preg_split('//u', $b, -1, PREG_SPLIT_NO_EMPTY);

        if (count($aChars) < 2 || count($bChars) < 2) {
            return ($aChars[0] ?? '') === ($bChars[0] ?? '') ? 0.5 : 0.0;
        }

        $bigrams = fn (array $chars): array => array_count_values(
            array_map(fn ($i) => $chars[$i].$chars[$i + 1], range(0, count($chars) - 2))
        );

        $bgA = $bigrams($aChars);
        $bgB = $bigrams($bChars);
        $hits = 0;

        foreach ($bgA as $bg => $cnt) {
            if (isset($bgB[$bg])) {
                $hits += min($cnt, $bgB[$bg]);
            }
        }

        $totalBigrams = (count($aChars) - 1) + (count($bChars) - 1);

        return $totalBigrams > 0 ? (2 * $hits) / $totalBigrams : 0.0;
    }

    /**
     * Combined fuzzy score: max(Levenshtein, Dice).
     * Containment bonus: if one word is inside the other → 0.88.
     *
     * @param  string  $target  Already normalized target word
     * @param  string  $spoken  Already normalized spoken word
     */
    private function fuzzyWordMatch(string $target, string $spoken): float
    {
        if ($target === $spoken) {
            return 1.0;
        }
        if (str_contains($target, $spoken) || str_contains($spoken, $target)) {
            return 0.88;
        }

        $lev = $this->levenshteinSimilarity($target, $spoken);
        $dice = $this->diceCoefficient($target, $spoken);

        return max($lev, $dice);
    }
}
