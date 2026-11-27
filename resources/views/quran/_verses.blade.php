<div class="surah-separator py-10 text-center relative mt-8">
    <div class="absolute inset-0 flex items-center" aria-hidden="true">
        <div class="w-full border-t border-gray-200 dark:border-gray-800"></div>
    </div>
    <div class="relative flex justify-center">
        <span class="bg-white dark:bg-tazkia-darkCard px-4 py-1 text-sm text-gray-500 dark:text-gray-400 font-medium rounded-full border border-gray-200 dark:border-gray-700 shadow-sm">
            <i class="fa-solid fa-book-open mr-1"></i> Surah {{ $surahId }}
        </span>
    </div>
</div>

@php
    $showBismillah = !in_array((int)$surahId, [1, 9]);
@endphp
@if($showBismillah)
    <div id="bismillah-{{ $surahId }}" class="ayat-card text-center py-10 border-b border-gray-200 dark:border-gray-800 rounded-lg">
        <div class="font-arabic text-3xl md:text-5xl leading-loose text-gray-900 dark:text-white flex justify-center gap-2 sm:gap-3 flex-wrap" dir="rtl">
            <span class="group relative cursor-pointer hover:text-tazkia-orange transition-colors inline-block" onclick="showCustomMessage('Terjemahan', 'Dengan nama')">
                بِسْمِ
                <span class="absolute bottom-full left-1/2 -translate-x-1/2 mb-2 w-max max-w-[150px] bg-gray-800 text-white text-xs rounded py-1 px-2 opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none z-50 text-center font-sans leading-tight" dir="ltr">Dengan nama</span>
            </span>
            <span class="group relative cursor-pointer hover:text-tazkia-orange transition-colors inline-block" onclick="showCustomMessage('Terjemahan', 'Allah')">
                ٱللَّهِ
                <span class="absolute bottom-full left-1/2 -translate-x-1/2 mb-2 w-max max-w-[150px] bg-gray-800 text-white text-xs rounded py-1 px-2 opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none z-50 text-center font-sans leading-tight" dir="ltr">Allah</span>
            </span>
            <span class="group relative cursor-pointer hover:text-tazkia-orange transition-colors inline-block" onclick="showCustomMessage('Terjemahan', 'Maha Pengasih')">
                ٱلرَّحْمَٰنِ
                <span class="absolute bottom-full left-1/2 -translate-x-1/2 mb-2 w-max max-w-[150px] bg-gray-800 text-white text-xs rounded py-1 px-2 opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none z-50 text-center font-sans leading-tight" dir="ltr">Maha Pengasih</span>
            </span>
            <span class="group relative cursor-pointer hover:text-tazkia-orange transition-colors inline-block" onclick="showCustomMessage('Terjemahan', 'Maha Penyayang')">
                ٱلرَّحِيمِ
                <span class="absolute bottom-full left-1/2 -translate-x-1/2 mb-2 w-max max-w-[150px] bg-gray-800 text-white text-xs rounded py-1 px-2 opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none z-50 text-center font-sans leading-tight" dir="ltr">Maha Penyayang</span>
            </span>
        </div>
    </div>
@endif

@foreach($verses as $ayat)
<div id="ayat-{{ $surahId }}-{{ $ayat['ayah'] }}" class="ayat-card scroll-mt-[250px] flex flex-col gap-6 py-8 border-b border-gray-200 dark:border-gray-800" data-ayah="{{ $ayat['ayah'] }}" data-surah="{{ $surahId }}">
    <!-- Arabic -->
    <div class="font-arabic text-[26px] sm:text-3xl md:text-[40px] lg:text-[44px] leading-[2.2] md:leading-[2.4] text-right text-gray-900 dark:text-white" dir="rtl">
        @if(isset($ayat['words']) && count($ayat['words']) > 0)
            @foreach($ayat['words'] as $word)
                @if($word['char_type_name'] !== 'end')
                    <span class="group relative cursor-pointer hover:text-tazkia-orange transition-colors inline-block" 
                          data-word-id="{{ $word['id'] }}" 
                          onclick="showCustomMessage('Terjemahan', '{{ addslashes($word['translation']['text'] ?? '') }}')">
                        {{ $word['text_qpc_hafs'] ?? $word['text_uthmani'] ?? $word['text'] ?? '' }}
                        @if(isset($word['translation']['text']))
                        <span class="absolute bottom-full left-1/2 -translate-x-1/2 mb-2 w-max max-w-[150px] bg-gray-800 text-white text-xs rounded py-1 px-2 opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none z-50 text-center font-sans leading-tight" dir="ltr">
                            {{ $word['translation']['text'] }}
                        </span>
                        @endif
                    </span>
                @endif
            @endforeach
        @else
            {{ $ayat['arabic'] }} 
        @endif
        <span class="inline-flex items-center justify-center w-8 h-8 md:w-10 md:h-10 text-sm md:text-base bg-blue-50 dark:bg-gray-800 text-tazkia-navy dark:text-blue-300 rounded-full mx-2 font-arabic font-bold border border-blue-200 dark:border-gray-700 align-middle">{{ strtr($ayat['ayah'], ['0'=>'٠','1'=>'١','2'=>'٢','3'=>'٣','4'=>'٤','5'=>'٥','6'=>'٦','7'=>'٧','8'=>'٨','9'=>'٩']) }}</span>
    </div>
    
    <!-- Translations -->
    <div class="text-left space-y-3" dir="ltr">
        <p class="text-gray-800 dark:text-gray-200 text-base sm:text-lg">{{ $ayat['translations']['indonesian'] }}</p>
        @if(isset($ayat['translations']['sahih_international']) || isset($ayat['translations']['yusuf_ali']))
            <p class="text-gray-500 dark:text-gray-400 text-xs sm:text-sm">{{ $ayat['translations']['sahih_international'] ?? $ayat['translations']['yusuf_ali'] }}</p>
        @endif
    </div>

    <!-- Actions and Modules (Tahsin, Share, dll) below English Translation -->
    <div class="flex flex-wrap items-center justify-start gap-3 pt-3 mt-2 text-xs font-medium text-tazkia-navy dark:text-blue-300 overflow-x-auto pb-2" dir="ltr">
        <!-- Actions -->
        <button onclick="playAudio('{{ $ayat['audio']['ayah_audio'] }}')" class="flex items-center gap-1.5 bg-gray-50 dark:bg-gray-800 text-gray-700 dark:text-gray-300 px-3 py-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 transition" title="Play">
            <i class="fa-solid fa-play"></i> Putar
        </button>
        <button onclick="showCustomMessage('Tersalin', 'Teks ayat disalin ke clipboard')" class="flex items-center gap-1.5 bg-gray-50 dark:bg-gray-800 text-gray-700 dark:text-gray-300 px-3 py-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 transition" title="Copy">
            <i class="fa-regular fa-copy"></i> Salin
        </button>
        <button onclick="openShareModal()" class="flex items-center gap-1.5 bg-gray-50 dark:bg-gray-800 text-gray-700 dark:text-gray-300 px-3 py-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 transition" title="Share">
            <i class="fa-solid fa-share-nodes"></i> Bagikan
        </button>
        @auth
        @php
            $isBookmarked = isset($userBookmarks) && in_array($ayat['ayah'], $userBookmarks);
        @endphp
        <button onclick="toggleBookmark({{ $surahId }}, {{ $ayat['ayah'] }}, this)" class="flex items-center gap-1.5 {{ $isBookmarked ? 'bg-orange-100 text-tazkia-orange dark:bg-orange-900/30 dark:text-orange-400' : 'bg-gray-50 dark:bg-gray-800 text-gray-700 dark:text-gray-300' }} px-3 py-2 rounded-lg hover:bg-orange-50 dark:hover:bg-gray-700 transition" title="Bookmark">
            <i class="{{ $isBookmarked ? 'fa-solid' : 'fa-regular' }} fa-bookmark"></i> <span class="bookmark-text">{{ $isBookmarked ? 'Tersimpan' : 'Simpan' }}</span>
        </button>
        @endauth

        <!-- Modules -->
        <button onclick="toggleInlineTahsin({{ $surahId }}, {{ $ayat['ayah'] }})" class="flex items-center gap-1.5 bg-blue-50 dark:bg-gray-800 px-3 py-2 rounded-lg hover:bg-blue-100 dark:hover:bg-gray-700 transition">
            <i class="fa-solid fa-graduation-cap"></i> Tahsin
        </button>
        <button onclick="openActionModal('Tahfizh', '', 'Modul Tahfizh')" class="flex items-center gap-1.5 bg-blue-50 dark:bg-gray-800 px-3 py-2 rounded-lg hover:bg-blue-100 dark:hover:bg-gray-700 transition">
            <i class="fa-solid fa-book-quran"></i> Tahfizh
        </button>
        <a href="{{ route('quran.setor-hafalan', ['surah' => $surahId, 'ayah' => $ayat['ayah']]) }}" class="flex items-center gap-1.5 bg-emerald-50 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-300 font-medium px-3 py-2 rounded-lg hover:bg-emerald-100 dark:hover:bg-emerald-900/50 transition">
            <i class="fa-solid fa-microphone"></i> Setor Hafalan
        </a>
        <button onclick="toggleInlineTafsir({{ $surahId }}, {{ $ayat['ayah'] }})" class="flex items-center gap-1.5 bg-blue-50 dark:bg-gray-800 px-3 py-2 rounded-lg hover:bg-blue-100 dark:hover:bg-gray-700 transition">
            <i class="fa-solid fa-book-open"></i> Tafsir
        </button>
        <button onclick="toggleInlineTatbhiq({{ $surahId }}, {{ $ayat['ayah'] }})" class="flex items-center gap-1.5 bg-blue-50 dark:bg-gray-800 px-3 py-2 rounded-lg hover:bg-blue-100 dark:hover:bg-gray-700 transition">
            <i class="fa-solid fa-chalkboard-user"></i> Tatbhiq
        </button>
    </div>

    <!-- Inline Collapsible Tahsin Box -->
    <div id="inline-tahsin-{{ $surahId }}-{{ $ayat['ayah'] }}" class="hidden mt-4 p-4 md:p-6 bg-emerald-50/50 dark:bg-gray-800/90 rounded-2xl border border-emerald-100 dark:border-gray-700 space-y-5 transition-all duration-300">
        <!-- Header -->
        <div class="flex items-center justify-between border-b border-emerald-100 dark:border-gray-700 pb-3">
            <div class="flex items-center gap-3">
                <span class="w-9 h-9 rounded-xl bg-tazkia-navy text-white flex items-center justify-center font-bold text-sm shadow-xs">
                    <i class="fa-solid fa-graduation-cap"></i>
                </span>
                <div>
                    <h4 class="font-bold text-sm text-tazkia-navy dark:text-white">Tahsin & Tajwid Ayat {{ $ayat['ayah'] }}</h4>
                    <p class="text-[10px] text-gray-500 dark:text-gray-400">Panduan Hukum Tajwid & Panduan Bacaan</p>
                </div>
            </div>
            <button onclick="toggleInlineTahsin({{ $surahId }}, {{ $ayat['ayah'] }})" class="text-xs text-gray-400 hover:text-gray-600 dark:hover:text-white p-1">
                <i class="fa-solid fa-xmark text-base"></i>
            </button>
        </div>

        <!-- Verse Tajwid Display Box -->
        <div class="p-4 bg-white dark:bg-gray-900 rounded-2xl border border-gray-100 dark:border-gray-800 shadow-xs text-right">
            <div id="tahsin-tajweed-display-{{ $surahId }}-{{ $ayat['ayah'] }}" class="font-arabic text-2xl md:text-3xl leading-loose text-gray-900 dark:text-white" dir="rtl">
                ...
            </div>
        </div>

        <!-- Tajwid Rules Table (Tabel Hukum Tajwid) -->
        <div class="overflow-x-auto bg-white dark:bg-gray-900 rounded-2xl border border-gray-100 dark:border-gray-800 shadow-xs">
            <table class="w-full text-xs text-left">
                <thead class="bg-gray-50 dark:bg-gray-800 text-gray-700 dark:text-gray-300 font-bold border-b border-gray-100 dark:border-gray-700">
                    <tr>
                        <th class="py-2.5 px-4 w-20">Warna</th>
                        <th class="py-2.5 px-4 w-48">Hukum Tajwid</th>
                        <th class="py-2.5 px-4">Keterangan</th>
                    </tr>
                </thead>
                <tbody id="tahsin-table-body-{{ $surahId }}-{{ $ayat['ayah'] }}" class="divide-y divide-gray-100 dark:divide-gray-800 text-gray-700 dark:text-gray-300">
                    <!-- Populated dynamically via JS -->
                </tbody>
            </table>
        </div>

        <!-- Optional YouTube Video Embed (Configurable by Admin - Below Tajwid Table) -->
        <div id="tahsin-video-container-{{ $surahId }}-{{ $ayat['ayah'] }}" class="hidden rounded-2xl overflow-hidden border border-gray-200 dark:border-gray-700 shadow-md aspect-video max-w-xl mx-auto">
            <iframe id="tahsin-iframe-{{ $surahId }}-{{ $ayat['ayah'] }}" src="" class="w-full h-full" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
        </div>

        <!-- Bottom Action Bar -->
        <div class="flex items-center justify-end gap-2 pt-2 border-t border-emerald-100 dark:border-gray-700">
            <a href="/panduan-tajwid" target="_blank" class="px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs shadow-xs transition flex items-center gap-1.5">
                <i class="fa-solid fa-book-open"></i> Panduan Tajwid
            </a>
            <button onclick="toggleInlineTahsin({{ $surahId }}, {{ $ayat['ayah'] }})" class="px-4 py-2 rounded-xl bg-gray-200 dark:bg-gray-700 hover:bg-gray-300 text-gray-700 dark:text-gray-200 font-bold text-xs transition">
                Close
            </button>
        </div>
    </div>

    <!-- Inline Collapsible Tafsir Box -->
    <div id="inline-tafsir-{{ $surahId }}-{{ $ayat['ayah'] }}" class="hidden mt-4 p-4 md:p-6 bg-blue-50/60 dark:bg-gray-800/80 rounded-2xl border border-blue-100 dark:border-gray-700 space-y-4 transition-all duration-300">
        <!-- Tafsir Source Selector Header -->
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-blue-100 dark:border-gray-700 pb-3">
            <div class="flex items-center gap-2">
                <span class="w-8 h-8 rounded-xl bg-tazkia-navy text-white flex items-center justify-center font-bold text-xs shadow-xs">
                    <i class="fa-solid fa-book-open"></i>
                </span>
                <div>
                    <h4 class="font-bold text-xs md:text-sm text-tazkia-navy dark:text-white">Tafsir Ayat {{ $ayat['ayah'] }}</h4>
                    <p class="text-[10px] text-gray-500 dark:text-gray-400" id="tafsir-status-{{ $surahId }}-{{ $ayat['ayah'] }}">Pilih kitab tafsir di bawah ini</p>
                </div>
            </div>

            <div class="flex items-center gap-1 bg-white dark:bg-gray-700 p-1 rounded-xl shadow-xs border border-gray-200 dark:border-gray-600 overflow-x-auto">
                <button onclick="switchInlineTafsir({{ $surahId }}, {{ $ayat['ayah'] }}, 'kemenag', this)" class="inline-tafsir-btn-{{ $surahId }}-{{ $ayat['ayah'] }} px-2.5 py-1.5 rounded-lg text-xs font-bold transition bg-tazkia-navy text-white shadow-xs">
                    Ibnu Katsir / Kemenag
                </button>
                <button onclick="switchInlineTafsir({{ $surahId }}, {{ $ayat['ayah'] }}, 'muyassar', this)" class="inline-tafsir-btn-{{ $surahId }}-{{ $ayat['ayah'] }} px-2.5 py-1.5 rounded-lg text-xs font-bold transition text-gray-600 dark:text-gray-300 hover:text-tazkia-navy dark:hover:text-white">
                    Muyassar
                </button>
                <button onclick="switchInlineTafsir({{ $surahId }}, {{ $ayat['ayah'] }}, 'jalalain', this)" class="inline-tafsir-btn-{{ $surahId }}-{{ $ayat['ayah'] }} px-2.5 py-1.5 rounded-lg text-xs font-bold transition text-gray-600 dark:text-gray-300 hover:text-tazkia-navy dark:hover:text-white">
                    Jalalain
                </button>
            </div>
        </div>

        <!-- Tafsir Content Area -->
        <div class="relative min-h-[100px]">
            <!-- Loading Spinner -->
            <div id="tafsir-spinner-{{ $surahId }}-{{ $ayat['ayah'] }}" class="hidden absolute inset-0 bg-blue-50/90 dark:bg-gray-800/90 backdrop-blur-xs flex items-center justify-center z-10 rounded-xl">
                <div class="flex items-center gap-2 text-xs text-tazkia-navy dark:text-blue-300 font-semibold">
                    <i class="fa-solid fa-spinner fa-spin text-base"></i> Memuat penjelasan tafsir...
                </div>
            </div>

            <div id="tafsir-content-{{ $surahId }}-{{ $ayat['ayah'] }}" class="text-gray-800 dark:text-gray-200 text-xs sm:text-sm leading-relaxed space-y-3">
                ...
            </div>
        </div>
    </div>

    <!-- Inline Collapsible Tatbhiq Box -->
    <div id="inline-tatbhiq-{{ $surahId }}-{{ $ayat['ayah'] }}" class="hidden mt-4 p-4 md:p-6 bg-amber-50/60 dark:bg-gray-800/80 rounded-2xl border border-amber-100 dark:border-gray-700 space-y-4 transition-all duration-300" dir="ltr">
        <!-- Tatbhiq Source Selector Header -->
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-amber-100 dark:border-gray-700 pb-3">
            <div class="flex items-center gap-2">
                <span class="w-8 h-8 rounded-xl bg-amber-600 text-white flex items-center justify-center font-bold text-xs shadow-xs">
                    <i class="fa-solid fa-chalkboard-user"></i>
                </span>
                <div>
                    <h4 class="font-bold text-xs md:text-sm text-tazkia-navy dark:text-white">Tatbhiq & Amalan Ayat {{ $ayat['ayah'] }}</h4>
                    <p class="text-[10px] text-gray-500 dark:text-gray-400" id="tatbhiq-status-{{ $surahId }}-{{ $ayat['ayah'] }}">Pilih sumber amalan di bawah ini</p>
                </div>
            </div>

            <div class="flex items-center gap-1 bg-white dark:bg-gray-700 p-1 rounded-xl shadow-xs border border-gray-200 dark:border-gray-600 overflow-x-auto">
                <button onclick="switchInlineTatbhiq({{ $surahId }}, {{ $ayat['ayah'] }}, 'ibn-kathir', this)" class="inline-tatbhiq-btn-{{ $surahId }}-{{ $ayat['ayah'] }} px-2.5 py-1.5 rounded-lg text-xs font-bold transition bg-amber-600 text-white shadow-xs">
                    Ibnu Katsir
                </button>
                <button onclick="switchInlineTatbhiq({{ $surahId }}, {{ $ayat['ayah'] }}, 'muyassar', this)" class="inline-tatbhiq-btn-{{ $surahId }}-{{ $ayat['ayah'] }} px-2.5 py-1.5 rounded-lg text-xs font-bold transition text-gray-600 dark:text-gray-300 hover:text-amber-600 dark:hover:text-white">
                    Muyassar
                </button>
                <button onclick="switchInlineTatbhiq({{ $surahId }}, {{ $ayat['ayah'] }}, 'jalalain', this)" class="inline-tatbhiq-btn-{{ $surahId }}-{{ $ayat['ayah'] }} px-2.5 py-1.5 rounded-lg text-xs font-bold transition text-gray-600 dark:text-gray-300 hover:text-amber-600 dark:hover:text-white">
                    Jalalain
                </button>
            </div>
        </div>

        <!-- Tatbhiq Content Area -->
        <div class="relative min-h-[100px] bg-white dark:bg-gray-900 p-4 md:p-5 rounded-2xl border border-gray-100 dark:border-gray-800 shadow-xs">
            <!-- Loading Spinner -->
            <div id="tatbhiq-spinner-{{ $surahId }}-{{ $ayat['ayah'] }}" class="hidden absolute inset-0 bg-amber-50/90 dark:bg-gray-800/90 backdrop-blur-xs flex items-center justify-center z-10 rounded-xl">
                <div class="flex items-center gap-2 text-xs text-amber-700 dark:text-amber-300 font-semibold">
                    <i class="fa-solid fa-spinner fa-spin text-base"></i> Memuat penerapan tatbhiq...
                </div>
            </div>

            <div id="tatbhiq-content-{{ $surahId }}-{{ $ayat['ayah'] }}" class="space-y-3 text-xs sm:text-sm text-gray-800 dark:text-gray-200">
                <h5 id="tatbhiq-title-{{ $surahId }}-{{ $ayat['ayah'] }}" class="font-bold text-sm text-gray-900 dark:text-white"></h5>
                <ol id="tatbhiq-points-{{ $surahId }}-{{ $ayat['ayah'] }}" class="list-decimal list-inside space-y-2.5 leading-relaxed pl-1">
                </ol>
            </div>
        </div>
    </div>

</div>
@endforeach
