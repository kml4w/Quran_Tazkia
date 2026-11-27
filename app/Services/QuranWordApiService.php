<?php

namespace App\Services;

use App\Models\Mufradat;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class QuranWordApiService
{
    /**
     * Fetch word-by-word vocabulary for a specific surah and ayah, saving to Mufradat model.
     */
    public function fetchWordsForAyah(int $surahId, int $ayahNumber, int $level = 1): array
    {
        try {
            $response = Http::timeout(5)->get("https://api.quran.com/api/v4/verses/by_key/{$surahId}:{$ayahNumber}", [
                'words' => 'true',
                'word_fields' => 'text_uthmani,transliteration',
                'language' => 'id',
            ]);

            if ($response->successful()) {
                $data = $response->json();
                $wordsData = $data['verse']['words'] ?? [];
                $saved = [];

                foreach ($wordsData as $w) {
                    if (($w['char_type_name'] ?? '') === 'word') {
                        $kataArab = $w['text_uthmani'] ?? $w['text_indopak'] ?? '';
                        $trans = $w['transliteration']['text'] ?? '';
                        $arti = $w['translation']['text'] ?? '';

                        if ($kataArab && $arti) {
                            $muf = Mufradat::updateOrCreate(
                                [
                                    'surah_id' => $surahId,
                                    'ayah_number' => $ayahNumber,
                                    'kata_arab' => $kataArab,
                                ],
                                [
                                    'transliterasi' => $trans,
                                    'arti_indonesia' => $arti,
                                    'level' => $level,
                                ]
                            );
                            $saved[] = $muf;
                        }
                    }
                }

                return $saved;
            }
        } catch (\Exception $e) {
            Log::warning('Failed fetching Quran word API: '.$e->getMessage());
        }

        return [];
    }
}
