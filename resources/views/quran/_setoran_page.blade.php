@if($pageData)
<div class="mushaf-page-card bg-[#FDFBF7] dark:bg-tazkia-darkCard border border-[#D4C3A3] outline outline-2 outline-offset-2 outline-[#D4C3A3] dark:border-gray-700 dark:outline-gray-700 rounded-lg p-3 sm:p-6 md:p-12 mb-12 shadow-sm relative mx-1 w-full overflow-x-auto"
     data-page="{{ $pageData['page'] }}"
     data-juz="{{ $pageData['juz'] }}"
     data-surah="{{ implode(' / ', $pageData['surah_names_arabic']) ?? implode(', ', $pageData['surahs']) }}">

    <!-- Page Header (Surah Name, Page, & Juz) -->
    <div class="flex justify-between items-center text-[#C1AA7F] font-bold mb-4 md:mb-8 text-sm md:text-base px-2 relative font-arabic" dir="rtl">
        <div class="group cursor-pointer" onclick="typeof toggleQuranSettingsSidebar === 'function' && toggleQuranSettingsSidebar()" title="Buka Navigasi">
            <span class="px-2 py-1 rounded transition-colors flex items-center gap-1 group-hover:bg-[#C1AA7F]/10 dark:group-hover:bg-gray-800">
                سورة {{ implode(' / ', $pageData['surah_names_arabic']) }}
                <i class="fa-solid fa-chevron-down text-[10px] opacity-0 group-hover:opacity-100 transition-opacity"></i>
            </span>
        </div>
        <div class="absolute left-1/2 -translate-x-1/2 group cursor-pointer" onclick="typeof toggleQuranSettingsSidebar === 'function' && toggleQuranSettingsSidebar()" title="Buka Navigasi">
            <span class="px-3 py-1 rounded transition-colors text-lg md:text-xl flex items-center gap-1 group-hover:bg-[#C1AA7F]/10 dark:group-hover:bg-gray-800" dir="ltr">
                <i class="fa-solid fa-chevron-down text-[10px] opacity-0 group-hover:opacity-100 transition-opacity"></i>
                {{ strtr($pageData['page'], ['0'=>'٠','1'=>'١','2'=>'٢','3'=>'٣','4'=>'٤','5'=>'٥','6'=>'٦','7'=>'٧','8'=>'٨','9'=>'٩']) }}
            </span>
        </div>
        <div class="group cursor-pointer" onclick="typeof toggleQuranSettingsSidebar === 'function' && toggleQuranSettingsSidebar()" title="Buka Navigasi">
            <span class="px-2 py-1 rounded transition-colors flex items-center gap-1 group-hover:bg-[#C1AA7F]/10 dark:group-hover:bg-gray-800">
                <i class="fa-solid fa-chevron-down text-[10px] opacity-0 group-hover:opacity-100 transition-opacity"></i>
                الجزء {{ strtr($pageData['juz'], ['0'=>'٠','1'=>'١','2'=>'٢','3'=>'٣','4'=>'٤','5'=>'٥','6'=>'٦','7'=>'٧','8'=>'٨','9'=>'٩']) }}
            </span>
        </div>
    </div>

    @php
        $allWordsFlat = [];
        foreach ($pageData['lines'] as $lineNum => $lineWords) {
            foreach ($lineWords as $w) {
                $allWordsFlat[] = array_merge($w, ['line_number' => $lineNum]);
            }
        }
        $ayahGroups = [];
        foreach ($allWordsFlat as $w) {
            $vKey    = $w['verse_key'] ?? 'unknown';
            $ayahNum = explode(':', $vKey)[1] ?? '0';
            $lNum    = $w['line_number'];
            if (! isset($ayahGroups[$vKey])) {
                $ayahGroups[$vKey] = [
                    'ayah'     => $ayahNum,
                    'surah_id' => (int) (explode(':', $vKey)[0] ?? 0),
                    'verse_key'=> $vKey,
                    'lines'    => [],
                ];
            }
            if (! isset($ayahGroups[$vKey]['lines'][$lNum])) {
                $ayahGroups[$vKey]['lines'][$lNum] = [];
            }
            $ayahGroups[$vKey]['lines'][$lNum][] = $w;
        }
        $previousSurahId = null;
        $pageNum = $pageData['page'];
    @endphp

    <div class="font-mushaf text-[20px] sm:text-[26px] md:text-[34px] lg:text-[40px] text-gray-900 dark:text-gray-100 flex flex-col gap-0 md:gap-1" dir="rtl" style="min-width: min-content;">

        @foreach($ayahGroups as $verseKey => $verseGroup)
            @php
                $vSurahId = $verseGroup['surah_id'];
                $vAyah    = $verseGroup['ayah'];
                $showBismillah = (
                    $previousSurahId !== null
                    && $previousSurahId !== $vSurahId
                    && $pageNum !== 187
                    && $vAyah == '1'
                );
                $previousSurahId = $vSurahId;
                ksort($verseGroup['lines']);
            @endphp

            @if($showBismillah)
                <div class="flex flex-col items-center justify-center my-2 md:my-4 opacity-90 w-full">
                    <div class="mb-2 text-xl sm:text-2xl md:text-3xl font-mushaf text-center text-tazkia-navy dark:text-gray-100 w-full tracking-wider flex justify-center gap-2 flex-wrap">
                        <span class="mushaf-word group relative cursor-pointer hover:text-tazkia-orange transition-colors inline-block" data-verse-key="bismillah-{{ $vSurahId }}" onclick="typeof showCustomMessage === 'function' && showCustomMessage('Terjemahan', 'Dengan nama')">
                            بِسۡمِ
                            <span class="absolute bottom-full left-1/2 -translate-x-1/2 mb-2 w-max max-w-[150px] bg-gray-800 text-white text-xs rounded py-1 px-2 opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none z-50 text-center font-sans tracking-normal" dir="ltr">Dengan nama</span>
                        </span>
                        <span class="mushaf-word group relative cursor-pointer hover:text-tazkia-orange transition-colors inline-block" data-verse-key="bismillah-{{ $vSurahId }}" onclick="typeof showCustomMessage === 'function' && showCustomMessage('Terjemahan', 'Allah')">
                            ٱللَّهِ
                            <span class="absolute bottom-full left-1/2 -translate-x-1/2 mb-2 w-max max-w-[150px] bg-gray-800 text-white text-xs rounded py-1 px-2 opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none z-50 text-center font-sans tracking-normal" dir="ltr">Allah</span>
                        </span>
                        <span class="mushaf-word group relative cursor-pointer hover:text-tazkia-orange transition-colors inline-block" data-verse-key="bismillah-{{ $vSurahId }}" onclick="typeof showCustomMessage === 'function' && showCustomMessage('Terjemahan', 'Maha Pengasih')">
                            ٱلرَّحۡمَـٰنِ
                            <span class="absolute bottom-full left-1/2 -translate-x-1/2 mb-2 w-max max-w-[150px] bg-gray-800 text-white text-xs rounded py-1 px-2 opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none z-50 text-center font-sans tracking-normal" dir="ltr">Maha Pengasih</span>
                        </span>
                        <span class="mushaf-word group relative cursor-pointer hover:text-tazkia-orange transition-colors inline-block" data-verse-key="bismillah-{{ $vSurahId }}" onclick="typeof showCustomMessage === 'function' && showCustomMessage('Terjemahan', 'Maha Penyayang')">
                            ٱلرَّحِيمِ
                            <span class="absolute bottom-full left-1/2 -translate-x-1/2 mb-2 w-max max-w-[150px] bg-gray-800 text-white text-xs rounded py-1 px-2 opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none z-50 text-center font-sans tracking-normal" dir="ltr">Maha Penyayang</span>
                        </span>
                    </div>
                </div>
            @endif

            <div id="verse-block-{{ $vAyah }}"
                 class="verse-block transition-all duration-500 rounded-lg py-0.5"
                 data-ayah="{{ $vAyah }}"
                 data-surah="{{ $vSurahId }}"
                 data-verse-key="{{ $verseKey }}">

                @foreach($verseGroup['lines'] as $lNum => $words)
                    <div class="flex {{ $pageNum <= 2 ? 'justify-center gap-x-1.5 md:gap-x-2.5' : 'justify-between' }} items-center w-full leading-[1.8] md:leading-[2]">
                        @foreach($words as $word)
                            @if($word['type'] === 'end')
                                <span class="mushaf-word inline-flex items-center justify-center w-[30px] h-[30px] sm:w-[36px] sm:h-[36px] md:w-[44px] md:h-[44px] rounded-full border-[2px] md:border-[3px] border-[#D4C3A3] dark:border-[#8C6D46] text-[#8C6D46] dark:text-[#D4C3A3] text-[14px] sm:text-[16px] md:text-[20px] mx-1 align-middle font-sans font-bold relative group cursor-pointer hover:bg-[#D4C3A3]/20 transition-colors"
                                      data-word-id="{{ $word['id'] }}"
                                      data-verse-key="{{ $word['verse_key'] }}"
                                      onclick="typeof showCustomMessage === 'function' && showCustomMessage('Ayat', '{{ addslashes($word['translation']) }}')">
                                    <span class="translate-y-[1px] md:translate-y-[2px]">{{ $word['text'] }}</span>
                                </span>
                            @else
                                <span class="mushaf-word group relative cursor-pointer hover:text-tazkia-orange transition-colors inline-block"
                                      data-word-id="{{ $word['id'] }}"
                                      data-verse-key="{{ $word['verse_key'] }}"
                                      data-ayah="{{ explode(':', $word['verse_key'])[1] ?? '' }}"
                                      data-word-text="{{ $word['text'] ?? '' }}"
                                      data-clean-word="{{ preg_replace('/[\x{064B}-\x{065F}\x{0670}]/u', '', $word['text'] ?? '') }}"
                                      onclick="typeof showCustomMessage === 'function' && showCustomMessage('Terjemahan', '{{ addslashes($word['translation']) }}')">
                                    {{ $word['text'] }}
                                    @if($word['translation'])
                                    <span class="absolute bottom-full left-1/2 -translate-x-1/2 mb-2 w-max max-w-[150px] bg-gray-800 text-white text-xs rounded py-1 px-2 opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none z-50 text-center font-sans">
                                        {{ $word['translation'] }}
                                    </span>
                                    @endif
                                </span>
                            @endif
                        @endforeach
                    </div>
                @endforeach
            </div>

        @endforeach
    </div>

    <div class="mt-8 flex justify-center text-[#C1AA7F] dark:text-gray-500 font-bold text-base md:text-lg">
        {{ $pageData['page'] }}
    </div>
</div>
@endif