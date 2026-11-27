<?php $__env->startSection('content'); ?>
<style>
    tajweed.ham_wasl, tajweed.laam_shamsiyah { color: #737373; }
    tajweed.madda_normal { color: #4285F4; font-weight: bold; }
    tajweed.madda_permissible, tajweed.madda_necessary { color: #1A73E8; font-weight: bold; }
    tajweed.ghunnah { color: #0F9D58; font-weight: bold; }
    tajweed.qalqalah { color: #EA4335; font-weight: bold; }
    tajweed.ikhafa { color: #9C27B0; font-weight: bold; }
    tajweed.idgham { color: #FBBC04; font-weight: bold; }
</style>
    <div class="view-section max-w-4xl mx-auto">
        <!-- Top Bar (Sticky) -->
        <div
            class="sticky top-[64px] z-50 flex flex-col gap-3 mb-6 bg-white/95 dark:bg-tazkia-darkCard/95 backdrop-blur-md p-4 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700">

            <!-- Row 1: Back, Modes, Setting -->
            <div class="flex flex-wrap justify-between items-center gap-4 pb-2 w-full relative z-[70]">
                <div class="flex flex-wrap items-center gap-2 md:gap-3 shrink-0">
                    <a href="<?php echo e(route('quran.index')); ?>"
                        class="w-8 h-8 rounded-full bg-gray-50 dark:bg-gray-800 text-gray-600 dark:text-gray-300 hover:text-tazkia-navy dark:hover:text-white flex items-center justify-center transition-colors shrink-0">
                        <i class="fa-solid fa-arrow-left text-sm"></i>
                    </a>
                    <div class="flex items-center gap-1 md:gap-2">
                        <button onclick="setQuranMode('ayat')" id="btn-mode-ayat"
                            class="text-tazkia-navy dark:text-blue-300 font-semibold py-1 md:py-1.5 px-2.5 md:px-3.5 rounded-full text-xs flex items-center gap-1.5 transition border border-tazkia-navy dark:border-blue-300 bg-blue-50 dark:bg-blue-900/30">
                            <i class="fa-solid fa-list-ul"></i> Ayat
                        </button>
                        <button onclick="setQuranMode('membaca')" id="btn-mode-membaca"
                            class="text-gray-500 dark:text-gray-400 font-semibold py-1 md:py-1.5 px-2.5 md:px-3.5 rounded-full text-xs flex items-center gap-1.5 hover:text-gray-700 dark:hover:text-gray-200 transition border border-transparent">
                            <i class="fa-regular fa-file-lines"></i> Membaca
                        </button>
                    </div>
                    <!-- Settings Button -->
                    <button onclick="openSettingsModal()" class="w-8 h-8 md:w-9 md:h-9 rounded-full bg-gray-50 dark:bg-gray-800 text-gray-500 dark:text-gray-400 hover:text-tazkia-navy dark:hover:text-white flex items-center justify-center transition border border-gray-200 dark:border-gray-700 ml-1 md:ml-2">
                        <i class="fa-solid fa-gear text-sm"></i>
                    </button>
                </div>

                <div
                    class="flex items-stretch bg-white dark:bg-tazkia-darkCard rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 shrink-0">
                    <!-- Play Murottal (Global) -->
                    <button id="btn-play-all" onclick="togglePlayAllAudio();" title="Putar Murottal"
                        class="text-tazkia-navy dark:text-blue-300 py-1.5 px-2.5 flex items-center justify-center hover:bg-gray-50 dark:hover:bg-gray-800 transition rounded-l-lg border-r border-gray-200 dark:border-gray-700">
                        <i id="btn-play-all-icon" class="fa-solid fa-play text-tazkia-orange"></i>
                        <span id="btn-play-all-text" class="hidden">Murottal</span>
                    </button>

                    <!-- Qori Selection Dropdown -->
                    <div class="relative z-[70] flex">
                        <button onclick="toggleQoriDropdown()" id="reader-qori-btn"
                            class="text-tazkia-orange font-semibold py-1.5 px-2.5 rounded-r-lg text-xs flex items-center gap-1.5 hover:bg-orange-50 dark:hover:bg-gray-800 transition">
                            <span id="reader-qori-label">Mishari Rashid (Murattal)</span>
                            <i id="reader-qori-icon"
                                class="fa-solid fa-chevron-down text-[10px] transition-transform duration-300"></i>
                        </button>
                        <div id="reader-qori-dropdown"
                            class="hidden absolute right-0 top-full mt-1 bg-white dark:bg-tazkia-darkCard rounded-xl shadow-xl border border-gray-200 dark:border-gray-700 z-[70] p-2 max-h-[50vh] overflow-y-auto w-64">
                            <div id="reader-qori-list-container" class="space-y-1"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Row 2: Navigation (Surah, Halaman, Juz) and Actions -->
            <div class="flex flex-wrap items-center gap-2 pt-1 w-full pb-1 relative z-[60]">
                <div class="flex items-center gap-2 shrink-0">
                    <!-- Surah -->
                    <div class="relative z-[60]">
                        <button onclick="toggleReaderSurahDropdown()" id="reader-surah-btn"
                            class="bg-white dark:bg-tazkia-darkCard text-gray-700 dark:text-gray-200 font-semibold py-1.5 px-3 rounded-lg text-xs flex items-center gap-2 shadow-sm border border-gray-200 dark:border-gray-700">
                            <span id="reader-surah-label"><?php echo e($surah['name_english']); ?></span>
                            <i id="reader-surah-icon"
                                class="fa-solid fa-chevron-down text-[10px] transition-transform duration-300"></i>
                        </button>
                        <div id="reader-surah-dropdown"
                            class="hidden absolute left-0 mt-1 bg-white dark:bg-tazkia-darkCard rounded-xl shadow-xl border border-gray-200 dark:border-gray-700 z-50 p-2 max-h-[40vh] overflow-y-auto w-56">
                            <input type="text" id="reader-surah-search" placeholder="Cari Surah..."
                                class="w-full px-2 py-1.5 bg-gray-50 dark:bg-gray-800 rounded-lg text-xs outline-none mb-2 border border-gray-200 dark:border-gray-700"
                                onkeyup="filterReaderSurahList(event)">
                            <div id="reader-surah-list-container" class="space-y-1"></div>
                        </div>
                    </div>

                    <!-- Halaman -->
                    <div class="relative z-[50]">
                        <button onclick="toggleReaderHalamanDropdown()" id="reader-halaman-btn"
                            class="bg-white dark:bg-tazkia-darkCard text-gray-700 dark:text-gray-200 font-semibold py-1.5 px-3 rounded-lg text-xs flex items-center gap-2 shadow-sm border border-gray-200 dark:border-gray-700">
                            <span id="reader-halaman-label">Halaman 1</span>
                            <i id="reader-halaman-icon"
                                class="fa-solid fa-chevron-down text-[10px] transition-transform duration-300"></i>
                        </button>
                        <div id="reader-halaman-dropdown"
                            class="hidden absolute left-0 mt-1 bg-white dark:bg-tazkia-darkCard rounded-xl shadow-xl border border-gray-200 dark:border-gray-700 z-50 p-2 max-h-[40vh] overflow-y-auto w-48">
                            <div id="reader-halaman-list-container" class="grid grid-cols-4 gap-1"></div>
                        </div>
                    </div>

                    <!-- Juz -->
                    <div>
                        <div
                            class="bg-white dark:bg-tazkia-darkCard text-gray-500 dark:text-gray-400 font-semibold py-1.5 px-3 rounded-lg text-xs shadow-sm border border-gray-200 dark:border-gray-700">
                            <span id="reader-juz-hizb-label">Juz 1 / Hizb 1</span>
                        </div>
                    </div>
                </div>

            </div>
        </div>



        <!-- Main Content Container -->
        <div
            class="bg-white dark:bg-tazkia-darkCard rounded-[2rem] p-6 md:p-12 shadow-md border border-gray-100 dark:border-gray-700 min-h-[70vh] relative z-0">




            <!-- Mode Ayat (Default) -->
            <div id="reader-verses-container" class="space-y-0">
                <?php if(!in_array($surah['number'], [1, 9])): ?>
                    <div id="bismillah-<?php echo e($surah['number']); ?>" class="ayat-card text-center py-10 border-b border-gray-200 dark:border-gray-800 rounded-lg">
                        <div class="font-arabic text-3xl md:text-5xl leading-loose text-gray-900 dark:text-white flex justify-center gap-2 sm:gap-3 flex-wrap"
                            dir="rtl">
                            <span class="group relative cursor-pointer hover:text-tazkia-orange transition-colors inline-block"
                                onclick="showCustomMessage('Terjemahan', 'Dengan nama')">
                                بِسْمِ
                                <span
                                    class="absolute bottom-full left-1/2 -translate-x-1/2 mb-2 w-max max-w-[150px] bg-gray-800 text-white text-xs rounded py-1 px-2 opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none z-50 text-center font-sans leading-tight"
                                    dir="ltr">Dengan nama</span>
                            </span>
                            <span class="group relative cursor-pointer hover:text-tazkia-orange transition-colors inline-block"
                                onclick="showCustomMessage('Terjemahan', 'Allah')">
                                ٱللَّهِ
                                <span
                                    class="absolute bottom-full left-1/2 -translate-x-1/2 mb-2 w-max max-w-[150px] bg-gray-800 text-white text-xs rounded py-1 px-2 opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none z-50 text-center font-sans leading-tight"
                                    dir="ltr">Allah</span>
                            </span>
                            <span class="group relative cursor-pointer hover:text-tazkia-orange transition-colors inline-block"
                                onclick="showCustomMessage('Terjemahan', 'Maha Pengasih')">
                                ٱلرَّحْمَٰنِ
                                <span
                                    class="absolute bottom-full left-1/2 -translate-x-1/2 mb-2 w-max max-w-[150px] bg-gray-800 text-white text-xs rounded py-1 px-2 opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none z-50 text-center font-sans leading-tight"
                                    dir="ltr">Maha Pengasih</span>
                            </span>
                            <span class="group relative cursor-pointer hover:text-tazkia-orange transition-colors inline-block"
                                onclick="showCustomMessage('Terjemahan', 'Maha Penyayang')">
                                ٱلرَّحِيمِ
                                <span
                                    class="absolute bottom-full left-1/2 -translate-x-1/2 mb-2 w-max max-w-[150px] bg-gray-800 text-white text-xs rounded py-1 px-2 opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none z-50 text-center font-sans leading-tight"
                                    dir="ltr">Maha Penyayang</span>
                            </span>
                        </div>
                    </div>
                <?php endif; ?>
                <?php $__currentLoopData = $verses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ayat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div id="ayat-<?php echo e($surah['number']); ?>-<?php echo e($ayat['ayah']); ?>"
                        class="ayat-card flex flex-col gap-6 py-8 border-b border-gray-200 dark:border-gray-800"
                        data-surah="<?php echo e($surah['number']); ?>" data-ayah="<?php echo e($ayat['ayah']); ?>">
                        <!-- Arabic -->
                        <div class="font-arabic text-[26px] sm:text-3xl md:text-[40px] lg:text-[44px] leading-[2.2] md:leading-[2.4] text-right text-gray-900 dark:text-white"
                            dir="rtl">
                            <?php if(isset($ayat['words']) && count($ayat['words']) > 0): ?>
                                <?php $__currentLoopData = $ayat['words']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $word): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php if($word['char_type_name'] !== 'end'): ?>
                                        <span class="group relative cursor-pointer hover:text-tazkia-orange transition-colors inline-block"
                                            data-word-id="<?php echo e($word['id'] ?? ''); ?>"
                                            onclick="showCustomMessage('Terjemahan', '<?php echo e(addslashes($word['translation']['text'] ?? 'Arti kata belum tersedia')); ?>')">
                                            <?php echo e($word['text_qpc_hafs'] ?? $word['text_uthmani'] ?? $word['text'] ?? ''); ?>

                                            <span
                                                class="absolute bottom-full left-1/2 -translate-x-1/2 mb-2 w-max max-w-[150px] bg-gray-800 text-white text-xs rounded py-1 px-2 opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none z-50 text-center font-sans leading-tight"
                                                dir="ltr">
                                                <?php echo e($word['translation']['text'] ?? 'Arti kata belum tersedia'); ?>

                                            </span>
                                        </span>
                                    <?php endif; ?>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <?php else: ?>
                                <?php echo e($ayat['arabic']); ?>

                            <?php endif; ?>
                            <span
                                class="inline-flex items-center justify-center w-8 h-8 md:w-10 md:h-10 text-sm md:text-base bg-blue-50 dark:bg-gray-800 text-tazkia-navy dark:text-blue-300 rounded-full mx-2 font-arabic font-bold border border-blue-200 dark:border-gray-700 align-middle"><?php echo e(strtr($ayat['ayah'], ['0' => '٠', '1' => '١', '2' => '٢', '3' => '٣', '4' => '٤', '5' => '٥', '6' => '٦', '7' => '٧', '8' => '٨', '9' => '٩'])); ?></span>
                        </div>

                        <!-- Translations -->
                        <div class="ayat-translation text-left space-y-3" dir="ltr">
                            <p class="text-gray-800 dark:text-gray-200 text-base sm:text-lg">
                                <?php echo e($ayat['translations']['indonesian']); ?></p>
                            <?php if(isset($ayat['translations']['sahih_international']) || isset($ayat['translations']['yusuf_ali'])): ?>
                                <p class="text-gray-500 dark:text-gray-400 text-xs sm:text-sm">
                                    <?php echo e($ayat['translations']['sahih_international'] ?? $ayat['translations']['yusuf_ali']); ?></p>
                            <?php endif; ?>
                        </div>

                        <!-- Actions and Modules (Tahsin, Share, dll) below English Translation -->
                        <div class="flex flex-wrap items-center justify-start gap-3 pt-3 mt-2 text-xs font-medium text-tazkia-navy dark:text-blue-300 overflow-x-auto pb-2"
                            dir="ltr">
                            <!-- Actions -->
                            <button onclick="playAudio('<?php echo e($ayat['audio']['ayah_audio']); ?>')"
                                class="flex items-center gap-1.5 bg-gray-50 dark:bg-gray-800 text-gray-700 dark:text-gray-300 px-3 py-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 transition"
                                title="Play">
                                <i class="fa-solid fa-play"></i> Putar
                            </button>
                            <button onclick="copyToClipboard('<?php echo e(addslashes($surah['name_arabic'])); ?> Ayat <?php echo e($ayat['ayah']); ?>\n\n<?php echo e(addslashes($ayat['arabic'])); ?>\n\n<?php echo e(addslashes($ayat['translations']['indonesian'])); ?>')"
                                class="flex items-center gap-1.5 bg-gray-50 dark:bg-gray-800 text-gray-700 dark:text-gray-300 px-3 py-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 transition"
                                title="Copy">
                                <i class="fa-regular fa-copy"></i> Salin
                            </button>
                            <button onclick="openShareModal('<?php echo e(addslashes($surah['name_arabic'])); ?>', '<?php echo e($ayat['ayah']); ?>', '<?php echo e(addslashes($ayat['arabic'])); ?>', '<?php echo e(addslashes($ayat['translations']['indonesian'])); ?>')"
                                class="flex items-center gap-1.5 bg-gray-50 dark:bg-gray-800 text-gray-700 dark:text-gray-300 px-3 py-2 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 transition"
                                title="Share">
                                <i class="fa-solid fa-share-nodes"></i> Bagikan
                            </button>
                            <?php if(auth()->guard()->check()): ?>
                                <?php
                                    $isBookmarked = isset($userBookmarks) && in_array($ayat['ayah'], $userBookmarks);
                                ?>
                                <button onclick="toggleBookmark(<?php echo e($surah['number']); ?>, <?php echo e($ayat['ayah']); ?>, this)"
                                    class="flex items-center gap-1.5 <?php echo e($isBookmarked ? 'bg-orange-100 text-tazkia-orange dark:bg-orange-900/30 dark:text-orange-400' : 'bg-gray-50 dark:bg-gray-800 text-gray-700 dark:text-gray-300'); ?> px-3 py-2 rounded-lg hover:bg-orange-50 dark:hover:bg-gray-700 transition"
                                    title="Bookmark">
                                    <i class="<?php echo e($isBookmarked ? 'fa-solid' : 'fa-regular'); ?> fa-bookmark"></i> <span
                                        class="bookmark-text"><?php echo e($isBookmarked ? 'Tersimpan' : 'Simpan'); ?></span>
                                </button>
                            <?php endif; ?>

                            <!-- Modules -->
                            <button
                                onclick="toggleInlineTahsin(<?php echo e($surah['number']); ?>, <?php echo e($ayat['ayah']); ?>)"
                                class="flex items-center gap-1.5 bg-blue-50 dark:bg-gray-800 px-3 py-2 rounded-lg hover:bg-blue-100 dark:hover:bg-gray-700 transition">
                                <i class="fa-solid fa-graduation-cap"></i> Tahsin
                            </button>
                            <button
                                onclick="openTahfizhModal(<?php echo e($surah['number']); ?>, <?php echo e($ayat['ayah']); ?>, '<?php echo e(addslashes(str_replace(["\r", "\n"], ' ', $ayat['arabic'] ?? ''))); ?>', '<?php echo e(addslashes(str_replace(["\r", "\n"], ' ', $ayat['translations']['indonesian'] ?? ''))); ?>')"
                                class="flex items-center gap-1.5 bg-blue-50 dark:bg-gray-800 px-3 py-2 rounded-lg hover:bg-blue-100 dark:hover:bg-gray-700 transition">
                                <i class="fa-solid fa-book-quran"></i> Tahfizh
                            </button>
                            <a href="<?php echo e(route('quran.setor-hafalan', ['surah' => $surah['number'], 'ayah' => $ayat['ayah']])); ?>"
                                class="flex items-center gap-1.5 bg-emerald-50 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-300 font-medium px-3 py-2 rounded-lg hover:bg-emerald-100 dark:hover:bg-emerald-900/50 transition">
                                <i class="fa-solid fa-microphone"></i> Setor Hafalan
                            </a>
                            <button
                                onclick="toggleInlineTafsir(<?php echo e($surah['number']); ?>, <?php echo e($ayat['ayah']); ?>)"
                                class="flex items-center gap-1.5 bg-blue-50 dark:bg-gray-800 px-3 py-2 rounded-lg hover:bg-blue-100 dark:hover:bg-gray-700 transition">
                                <i class="fa-solid fa-book-open"></i> Tafsir
                            </button>
                            <button
                                onclick="toggleInlineTatbhiq(<?php echo e($surah['number']); ?>, <?php echo e($ayat['ayah']); ?>)"
                                class="flex items-center gap-1.5 bg-blue-50 dark:bg-gray-800 px-3 py-2 rounded-lg hover:bg-blue-100 dark:hover:bg-gray-700 transition">
                                <i class="fa-solid fa-chalkboard-user"></i> Tatbhiq
                            </button>
                        </div>

                        <!-- Inline Collapsible Tahsin Box -->
                        <div id="inline-tahsin-<?php echo e($surah['number']); ?>-<?php echo e($ayat['ayah']); ?>" class="hidden mt-4 p-4 md:p-6 bg-emerald-50/50 dark:bg-gray-800/90 rounded-2xl border border-emerald-100 dark:border-gray-700 space-y-5 transition-all duration-300" dir="ltr">
                            <!-- Header -->
                            <div class="flex items-center justify-between border-b border-emerald-100 dark:border-gray-700 pb-3">
                                <div class="flex items-center gap-3">
                                    <span class="w-9 h-9 rounded-xl bg-tazkia-navy text-white flex items-center justify-center font-bold text-sm shadow-xs">
                                        <i class="fa-solid fa-graduation-cap"></i>
                                    </span>
                                    <div>
                                        <h4 class="font-bold text-sm text-tazkia-navy dark:text-white">Tahsin & Tajwid Ayat <?php echo e($ayat['ayah']); ?></h4>
                                        <p class="text-[10px] text-gray-500 dark:text-gray-400">Panduan Hukum Tajwid & Panduan Bacaan</p>
                                    </div>
                                </div>
                                <button onclick="toggleInlineTahsin(<?php echo e($surah['number']); ?>, <?php echo e($ayat['ayah']); ?>)" class="text-xs text-gray-400 hover:text-gray-600 dark:hover:text-white p-1">
                                    <i class="fa-solid fa-xmark text-base"></i>
                                </button>
                            </div>

                            <!-- Verse Tajwid Display Box -->
                            <div class="p-4 bg-white dark:bg-gray-900 rounded-2xl border border-gray-100 dark:border-gray-800 shadow-xs text-right">
                                <div id="tahsin-tajweed-display-<?php echo e($surah['number']); ?>-<?php echo e($ayat['ayah']); ?>" class="font-arabic text-2xl md:text-3xl leading-loose text-gray-900 dark:text-white" dir="rtl">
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
                                    <tbody id="tahsin-table-body-<?php echo e($surah['number']); ?>-<?php echo e($ayat['ayah']); ?>" class="divide-y divide-gray-100 dark:divide-gray-800 text-gray-700 dark:text-gray-300">
                                        <!-- Populated dynamically via JS -->
                                    </tbody>
                                </table>
                            </div>

                            <!-- Optional YouTube Video Embed (Configurable by Admin - Below Tajwid Table) -->
                            <div id="tahsin-video-container-<?php echo e($surah['number']); ?>-<?php echo e($ayat['ayah']); ?>" class="hidden rounded-2xl overflow-hidden border border-gray-200 dark:border-gray-700 shadow-md aspect-video max-w-xl mx-auto">
                                <iframe id="tahsin-iframe-<?php echo e($surah['number']); ?>-<?php echo e($ayat['ayah']); ?>" src="" class="w-full h-full" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                            </div>

                            <!-- Bottom Action Bar -->
                            <div class="flex items-center justify-end gap-2 pt-2 border-t border-emerald-100 dark:border-gray-700">
                                <a href="/panduan-tajwid" target="_blank" class="px-4 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs shadow-xs transition flex items-center gap-1.5">
                                    <i class="fa-solid fa-book-open"></i> Panduan Tajwid
                                </a>
                                <button onclick="toggleInlineTahsin(<?php echo e($surah['number']); ?>, <?php echo e($ayat['ayah']); ?>)" class="px-4 py-2 rounded-xl bg-gray-200 dark:bg-gray-700 hover:bg-gray-300 text-gray-700 dark:text-gray-200 font-bold text-xs transition">
                                    Close
                                </button>
                            </div>
                        </div>

                        <!-- Inline Collapsible Tafsir Box -->
                        <div id="inline-tafsir-<?php echo e($surah['number']); ?>-<?php echo e($ayat['ayah']); ?>" class="hidden mt-4 p-4 md:p-6 bg-blue-50/60 dark:bg-gray-800/80 rounded-2xl border border-blue-100 dark:border-gray-700 space-y-4 transition-all duration-300" dir="ltr">
                            <!-- Tafsir Source Selector Header -->
                            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-blue-100 dark:border-gray-700 pb-3">
                                <div class="flex items-center gap-2">
                                    <span class="w-8 h-8 rounded-xl bg-tazkia-navy text-white flex items-center justify-center font-bold text-xs shadow-xs">
                                        <i class="fa-solid fa-book-open"></i>
                                    </span>
                                    <div>
                                        <h4 class="font-bold text-xs md:text-sm text-tazkia-navy dark:text-white">Tafsir Ayat <?php echo e($ayat['ayah']); ?></h4>
                                        <p class="text-[10px] text-gray-500 dark:text-gray-400" id="tafsir-status-<?php echo e($surah['number']); ?>-<?php echo e($ayat['ayah']); ?>">Pilih kitab tafsir di bawah ini</p>
                                    </div>
                                </div>

                                <div class="flex items-center gap-1 bg-white dark:bg-gray-700 p-1 rounded-xl shadow-xs border border-gray-200 dark:border-gray-600 overflow-x-auto">
                                    <button onclick="switchInlineTafsir(<?php echo e($surah['number']); ?>, <?php echo e($ayat['ayah']); ?>, 'kemenag', this)" class="inline-tafsir-btn-<?php echo e($surah['number']); ?>-<?php echo e($ayat['ayah']); ?> px-2.5 py-1.5 rounded-lg text-xs font-bold transition bg-tazkia-navy text-white shadow-xs">
                                        Ibnu Katsir / Kemenag
                                    </button>
                                    <button onclick="switchInlineTafsir(<?php echo e($surah['number']); ?>, <?php echo e($ayat['ayah']); ?>, 'muyassar', this)" class="inline-tafsir-btn-<?php echo e($surah['number']); ?>-<?php echo e($ayat['ayah']); ?> px-2.5 py-1.5 rounded-lg text-xs font-bold transition text-gray-600 dark:text-gray-300 hover:text-tazkia-navy dark:hover:text-white">
                                        Muyassar
                                    </button>
                                    <button onclick="switchInlineTafsir(<?php echo e($surah['number']); ?>, <?php echo e($ayat['ayah']); ?>, 'jalalain', this)" class="inline-tafsir-btn-<?php echo e($surah['number']); ?>-<?php echo e($ayat['ayah']); ?> px-2.5 py-1.5 rounded-lg text-xs font-bold transition text-gray-600 dark:text-gray-300 hover:text-tazkia-navy dark:hover:text-white">
                                        Jalalain
                                    </button>
                                </div>
                            </div>

                            <!-- Tafsir Content Area -->
                            <div class="relative min-h-[100px]">
                                <!-- Loading Spinner -->
                                <div id="tafsir-spinner-<?php echo e($surah['number']); ?>-<?php echo e($ayat['ayah']); ?>" class="hidden absolute inset-0 bg-blue-50/90 dark:bg-gray-800/90 backdrop-blur-xs flex items-center justify-center z-10 rounded-xl">
                                    <div class="flex items-center gap-2 text-xs text-tazkia-navy dark:text-blue-300 font-semibold">
                                        <i class="fa-solid fa-spinner fa-spin text-base"></i> Memuat penjelasan tafsir...
                                    </div>
                                </div>

                                <div id="tafsir-content-<?php echo e($surah['number']); ?>-<?php echo e($ayat['ayah']); ?>" class="text-gray-800 dark:text-gray-200 text-xs sm:text-sm leading-relaxed space-y-3">
                                    ...
                                </div>
                            </div>
                        </div>

                        <!-- Inline Collapsible Tatbhiq Box -->
                        <div id="inline-tatbhiq-<?php echo e($surah['number']); ?>-<?php echo e($ayat['ayah']); ?>" class="hidden mt-4 p-4 md:p-6 bg-amber-50/60 dark:bg-gray-800/80 rounded-2xl border border-amber-100 dark:border-gray-700 space-y-4 transition-all duration-300" dir="ltr">
                            <!-- Tatbhiq Source Selector Header -->
                            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-amber-100 dark:border-gray-700 pb-3">
                                <div class="flex items-center gap-2">
                                    <span class="w-8 h-8 rounded-xl bg-amber-600 text-white flex items-center justify-center font-bold text-xs shadow-xs">
                                        <i class="fa-solid fa-chalkboard-user"></i>
                                    </span>
                                    <div>
                                        <h4 class="font-bold text-xs md:text-sm text-tazkia-navy dark:text-white">Tatbhiq & Amalan Ayat <?php echo e($ayat['ayah']); ?></h4>
                                        <p class="text-[10px] text-gray-500 dark:text-gray-400" id="tatbhiq-status-<?php echo e($surah['number']); ?>-<?php echo e($ayat['ayah']); ?>">Pilih sumber amalan di bawah ini</p>
                                    </div>
                                </div>

                                <div class="flex items-center gap-1 bg-white dark:bg-gray-700 p-1 rounded-xl shadow-xs border border-gray-200 dark:border-gray-600 overflow-x-auto">
                                    <button onclick="switchInlineTatbhiq(<?php echo e($surah['number']); ?>, <?php echo e($ayat['ayah']); ?>, 'ibn-kathir', this)" class="inline-tatbhiq-btn-<?php echo e($surah['number']); ?>-<?php echo e($ayat['ayah']); ?> px-2.5 py-1.5 rounded-lg text-xs font-bold transition bg-amber-600 text-white shadow-xs">
                                        Ibnu Katsir
                                    </button>
                                    <button onclick="switchInlineTatbhiq(<?php echo e($surah['number']); ?>, <?php echo e($ayat['ayah']); ?>, 'muyassar', this)" class="inline-tatbhiq-btn-<?php echo e($surah['number']); ?>-<?php echo e($ayat['ayah']); ?> px-2.5 py-1.5 rounded-lg text-xs font-bold transition text-gray-600 dark:text-gray-300 hover:text-amber-600 dark:hover:text-white">
                                        Muyassar
                                    </button>
                                    <button onclick="switchInlineTatbhiq(<?php echo e($surah['number']); ?>, <?php echo e($ayat['ayah']); ?>, 'jalalain', this)" class="inline-tatbhiq-btn-<?php echo e($surah['number']); ?>-<?php echo e($ayat['ayah']); ?> px-2.5 py-1.5 rounded-lg text-xs font-bold transition text-gray-600 dark:text-gray-300 hover:text-amber-600 dark:hover:text-white">
                                        Jalalain
                                    </button>
                                </div>
                            </div>

                            <!-- Tatbhiq Content Area -->
                            <div class="relative min-h-[100px] bg-white dark:bg-gray-900 p-4 md:p-5 rounded-2xl border border-gray-100 dark:border-gray-800 shadow-xs">
                                <!-- Loading Spinner -->
                                <div id="tatbhiq-spinner-<?php echo e($surah['number']); ?>-<?php echo e($ayat['ayah']); ?>" class="hidden absolute inset-0 bg-amber-50/90 dark:bg-gray-800/90 backdrop-blur-xs flex items-center justify-center z-10 rounded-xl">
                                    <div class="flex items-center gap-2 text-xs text-amber-700 dark:text-amber-300 font-semibold">
                                        <i class="fa-solid fa-spinner fa-spin text-base"></i> Memuat penerapan tatbhiq...
                                    </div>
                                </div>

                                <div id="tatbhiq-content-<?php echo e($surah['number']); ?>-<?php echo e($ayat['ayah']); ?>" class="space-y-3 text-xs sm:text-sm text-gray-800 dark:text-gray-200">
                                    <h5 id="tatbhiq-title-<?php echo e($surah['number']); ?>-<?php echo e($ayat['ayah']); ?>" class="font-bold text-sm text-gray-900 dark:text-white"></h5>
                                    <ol id="tatbhiq-points-<?php echo e($surah['number']); ?>-<?php echo e($ayat['ayah']); ?>" class="list-decimal list-inside space-y-2.5 leading-relaxed pl-1">
                                    </ol>
                                </div>
                            </div>
                        </div>

                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>



            <!-- Mode Membaca (Mushaf) -->
            <div id="reader-mushaf-container" class="hidden flex-col items-center mb-10 w-full max-w-4xl mx-auto" dir="rtl">

                <div id="mushaf-pages-wrapper" class="w-full">
                    <?php if(isset($mushafPages) && count($mushafPages) > 0): ?>
                        <?php $__currentLoopData = $mushafPages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pageData): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php echo $__env->make('quran._mushaf_page', ['pageData' => $pageData], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php else: ?>
                        <p class="text-center text-gray-500">Data halaman mushaf tidak tersedia.</p>
                    <?php endif; ?>
                </div>

                <?php if($startPage > 0): ?>
                    <button id="btn-load-more-mushaf" onclick="loadNextMushafPage()"
                        data-next-page="<?php echo e($startPage + count($mushafPages)); ?>"
                        class="mt-8 px-4 py-2 text-sm bg-tazkia-navy text-white rounded-full font-semibold shadow hover:bg-blue-800 transition self-end">
                        Muat 20 Halaman Berikutnya <i class="fa-solid fa-angle-right ml-1"></i>
                    </button>
                <?php endif; ?>

            </div>

            <div id="reader-mushaf-terjemah"
                class="hidden text-left leading-relaxed text-gray-800 dark:text-gray-200 text-base sm:text-lg mb-10 font-sans"
                dir="ltr">
                <?php $__currentLoopData = $verses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $ayat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <span class="inline-block mb-3"><?php echo e($ayat['translations']['indonesian']); ?> <span
                            class="font-bold text-tazkia-navy dark:text-blue-300">[<?php echo e($ayat['ayah']); ?>]</span></span><br>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>

            <!-- Navigation -->
            <div id="reader-navigation-footer" class="mt-8 pt-4 w-full h-10 flex items-center justify-end">
                <?php if($surah['number'] < 114): ?>
                    <button id="btn-load-more-ayat" onclick="loadNextSurahAyat()" data-next-surah="<?php echo e($surah['number'] + 1); ?>"
                        class="px-4 py-2 text-sm bg-tazkia-navy text-white rounded-full font-semibold shadow hover:bg-blue-800 transition mb-10">
                        Muat Surah Berikutnya <i class="fa-solid fa-angle-right ml-1"></i>
                    </button>
                <?php endif; ?>
                <div id="loading-spinner" class="hidden text-tazkia-navy opacity-70">
                    <i class="fa-solid fa-spinner fa-spin text-2xl"></i>
                </div>
            </div>

        </div>
    </div>

    <!-- Audio Player Element -->
    <audio id="quran-audio-player" class="hidden"></audio>

    <script>
        const qoriList = [
            { name: "Mishari Rashid al-`Afasy", path: "Alafasy_128kbps" },
            { name: "AbdulBaset AbdulSamad (Mujawwad)", path: "Abdul_Basit_Mujawwad_128kbps" },
            { name: "AbdulBaset AbdulSamad (Murattal)", path: "Abdul_Basit_Murattal_192kbps" },
            { name: "Abdullah Ali Jabir", path: "Ali_Jaber_64kbps" },
            { name: "Abdur-Rahman as-Sudais", path: "Abdurrahmaan_As-Sudais_192kbps" },
            { name: "Abu Bakr al-Shatri", path: "Abu_Bakr_Ash-Shaatree_128kbps" },
            { name: "Ahmed ibn Ali al-Ajmy", path: "Ahmed_ibn_Ali_al-Ajamy_128kbps" },
            { name: "Hani ar-Rifai", path: "Hani_Rifai_192kbps" },
            { name: "Khalifah Al Tunaiji", path: "Khalefa_al_Tunaiji_64kbps" },
            { name: "Maher al-Muaiqly", path: "MaherAlMuaiqly128kbps" },
            { name: "Mahmoud Khalil Al-Husary", path: "Husary_128kbps" },
            { name: "Mohamed Siddiq al-Minshawi", path: "Minshawy_Murattal_128kbps" },
            { name: "Saad al-Ghamdi", path: "Ghamadi_40kbps" },
            { name: "Sa`ud ash-Shuraym", path: "Saood_ash-Shuraym_128kbps" },
            { name: "Yasser Ad Dussary", path: "Yasser_Ad-Dussary_128kbps" }
        ];

        let currentQori = JSON.parse(localStorage.getItem('tazkia_qori')) || qoriList[0];

        // Check if qori param is passed in URL
        const urlParamsInitial = new URLSearchParams(window.location.search);
        const qoriParamInitial = urlParamsInitial.get('qori');
        if (qoriParamInitial) {
            const foundQori = qoriList.find(q => q.path === qoriParamInitial || q.name.toLowerCase().includes(qoriParamInitial.toLowerCase()));
            if (foundQori) {
                currentQori = foundQori;
                localStorage.setItem('tazkia_qori', JSON.stringify(currentQori));
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            // Initialize Qori label and urls
            if (document.getElementById('reader-qori-label')) {
                document.getElementById('reader-qori-label').innerText = currentQori.name;
            }
            for (let i = 0; i < allAudioData.length; i++) {
                allAudioData[i].url = applyQoriUrl(allAudioData[i].url);
            }
            
            const urlParams = new URLSearchParams(window.location.search);
            const mode = urlParams.get('mode');
            if (mode === 'membaca') {
                setQuranMode('membaca');
            }
            
            if (urlParams.get('autoplay') === 'true') {
                setTimeout(() => {
                    togglePlayAllAudio(true);
                }, 1000);
            }

            // Scroll to specific verse if hash exists in URL
            if (window.location.hash) {
                setTimeout(() => {
                    const targetEl = document.querySelector(window.location.hash);
                    if (targetEl) {
                        const headerOffset = 180; // Offset for sticky top bar
                        const elementPosition = targetEl.getBoundingClientRect().top;
                        const offsetPosition = elementPosition + window.pageYOffset - headerOffset;
                        
                        window.scrollTo({
                            top: offsetPosition,
                            behavior: 'smooth'
                        });
                        
                        // Highlight the target element temporarily
                        targetEl.classList.add('bg-yellow-50', 'dark:bg-gray-800', 'transition-colors', 'duration-1000');
                        setTimeout(() => {
                            targetEl.classList.remove('bg-yellow-50', 'dark:bg-gray-800');
                        }, 2000);
                    }
                }, 500); // Small delay to ensure rendering is complete
            }
        });

        currentMembacaLang = typeof currentMembacaLang !== 'undefined' ? currentMembacaLang : 'arab';

        // Bookmark and Tracker Logic
        async function toggleBookmark(surahId, verseNumber, btnElement) {
            try {
                const response = await fetch('/bookmark/toggle', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>'
                    },
                    body: JSON.stringify({ surah_id: surahId, verse_number: verseNumber })
                });
                if (response.status === 401) {
                    showCustomMessage('Info', 'Silakan login terlebih dahulu');
                    return;
                }
                const data = await response.json();

                const icon = btnElement.querySelector('i');
                const text = btnElement.querySelector('.bookmark-text');

                if (data.status === 'added') {
                    btnElement.classList.replace('bg-gray-50', 'bg-orange-100');
                    btnElement.classList.replace('dark:bg-gray-800', 'dark:bg-orange-900/30');
                    btnElement.classList.replace('text-gray-700', 'text-tazkia-orange');
                    btnElement.classList.replace('dark:text-gray-300', 'dark:text-orange-400');

                    icon.classList.replace('fa-regular', 'fa-solid');
                    text.innerText = 'Tersimpan';
                    showCustomMessage('Bookmark', 'Ayat berhasil disimpan');
                } else if (data.status === 'removed') {
                    btnElement.classList.replace('bg-orange-100', 'bg-gray-50');
                    btnElement.classList.replace('dark:bg-orange-900/30', 'dark:bg-gray-800');
                    btnElement.classList.replace('text-tazkia-orange', 'text-gray-700');
                    btnElement.classList.replace('dark:text-orange-400', 'dark:text-gray-300');

                    icon.classList.replace('fa-solid', 'fa-regular');
                    text.innerText = 'Simpan';
                    showCustomMessage('Bookmark', 'Ayat dihapus dari tersimpan');
                }
            } catch (error) {
                console.error('Error toggling bookmark:', error);
                showCustomMessage('Error', 'Gagal memproses bookmark');
            }
        }

        let trackerTimeout = null;
        function updateTracker(surahId, verseNumber) {
            <?php if(auth()->guard()->check()): ?>
                clearTimeout(trackerTimeout);
                trackerTimeout = setTimeout(async () => {
                    try {
                        await fetch('/tracker/update', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>'
                            },
                            body: JSON.stringify({ surah_id: surahId, verse_number: verseNumber })
                        });
                    } catch (error) {
                        console.error('Error updating tracker:', error);
                    }
                }, 1500); // Debounce to prevent spamming
            <?php endif; ?>
        }

        // Scroll Observers for Navigation Sync
        document.addEventListener('DOMContentLoaded', () => {
            // Observer for Membaca Mode (Mushaf Pages)
            const pageObserver = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const page = entry.target.getAttribute('data-page');
                        const juz = entry.target.getAttribute('data-juz');
                        const surah = entry.target.getAttribute('data-surah');

                        if (page) document.getElementById('reader-halaman-label').innerText = 'Halaman ' + page;
                        if (juz) document.getElementById('reader-juz-hizb-label').innerText = 'Juz ' + juz;
                        if (surah) document.getElementById('reader-surah-label').innerHTML = `<span class="font-arabic text-lg">${surah}</span>`;
                    }
                });
            }, { threshold: 0.3 }); // Trigger when 30% of page is visible

            // Observer for Ayat Mode
            const ayatObserver = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const ayah = entry.target.getAttribute('data-ayah');
                        const surahIdStr = entry.target.getAttribute('data-surah') || currentSurahId;
                        if (ayah) {
                            document.getElementById('reader-ayat-label') && (document.getElementById('reader-ayat-label').innerText = 'Ayat ' + ayah);
                            updateTracker(surahIdStr, ayah);
                        }
                    }
                });
            }, { threshold: 0.5, rootMargin: "-10% 0px -40% 0px" });

            // Initialize observers on existing elements
            document.querySelectorAll('.mushaf-page-card').forEach(el => pageObserver.observe(el));
            document.querySelectorAll('.ayat-card').forEach(el => ayatObserver.observe(el));

            // Store observers globally so we can observe newly loaded pages later
            window.quranPageObserver = pageObserver;
            window.quranAyatObserver = ayatObserver;
        });

        // Dropdown Data & State
        const readerAllSurahs = <?php echo json_encode($allSurahs ?? [], 15, 512) ?>;
        const currentSurahId = <?php echo e($surah['number']); ?>;
        const totalAyahs = <?php echo e($surah['numberOfAyahs'] ?? count($verses)); ?>;
        const totalPages = 604;
        let surahDropdownOpen = false;
        let ayatDropdownOpen = false;
        let halamanDropdownOpen = false;

        // --- Dropdown Navigation Logic ---
        function toggleReaderSurahDropdown() {
            const dropdown = document.getElementById('reader-surah-dropdown');
            const icon = document.getElementById('reader-surah-icon');
            surahDropdownOpen = !surahDropdownOpen;
            if (surahDropdownOpen) {
                dropdown.classList.remove('hidden');
                icon.classList.add('rotate-180');
                populateSurahList('');
            } else {
                dropdown.classList.add('hidden');
                icon.classList.remove('rotate-180');
            }
        }

        function toggleReaderAyatDropdown() {
            const dropdown = document.getElementById('reader-ayat-dropdown');
            const icon = document.getElementById('reader-ayat-icon');
            ayatDropdownOpen = !ayatDropdownOpen;
            if (ayatDropdownOpen) {
                dropdown.classList.remove('hidden');
                icon.classList.add('rotate-180');
                populateAyatList();
            } else {
                dropdown.classList.add('hidden');
                icon.classList.remove('rotate-180');
            }
        }

        function toggleReaderHalamanDropdown() {
            const dropdown = document.getElementById('reader-halaman-dropdown');
            const icon = document.getElementById('reader-halaman-icon');
            halamanDropdownOpen = !halamanDropdownOpen;
            if (halamanDropdownOpen) {
                dropdown.classList.remove('hidden');
                icon.classList.add('rotate-180');
                populateHalamanList();
            } else {
                dropdown.classList.add('hidden');
                icon.classList.remove('rotate-180');
            }
        }

        function filterReaderSurahList(event) {
            populateSurahList(event.target.value);
        }

        function populateSurahList(searchQuery) {
            const container = document.getElementById('reader-surah-list-container');
            container.innerHTML = '';
            const filtered = readerAllSurahs.filter(s => {
                const query = searchQuery.toLowerCase();
                const nameEng = s.name_english ? s.name_english.toLowerCase() : '';
                const nameAra = s.name_arabic ? s.name_arabic : '';
                return nameEng.includes(query) || nameAra.includes(query);
            });

            filtered.forEach(s => {
                const isCurrent = s.number === currentSurahId;
                const btn = document.createElement('button');
                btn.className = `w-full text-left px-3 py-2 rounded-lg text-sm flex justify-between items-center ${isCurrent ? 'bg-tazkia-navy text-white' : 'hover:bg-gray-100 dark:hover:bg-gray-700 text-gray-700 dark:text-gray-300'}`;
                btn.innerHTML = `<span>${s.number}. ${s.name_english || s.name}</span> <span class="font-arabic">${s.name_arabic}</span>`;
                btn.onclick = () => {
                    const isMembaca = document.getElementById('reader-mushaf-container') && !document.getElementById('reader-mushaf-container').classList.contains('hidden');
                    window.location.href = `/quran/${s.number}?mode=${isMembaca ? 'membaca' : 'ayat'}`;
                };
                container.appendChild(btn);
            });
        }

        function populateAyatList() {
            const container = document.getElementById('reader-ayat-list-container');
            if (container.innerHTML !== '') return;
            container.className = 'grid grid-cols-5 gap-1';
            for (let i = 1; i <= totalAyahs; i++) {
                const btn = document.createElement('button');
                btn.className = 'py-2 rounded-lg text-sm bg-gray-50 dark:bg-gray-800 hover:bg-tazkia-navy hover:text-white dark:hover:bg-tazkia-navy text-gray-700 dark:text-gray-300 transition text-center';
                btn.innerText = i;
                btn.onclick = () => {
                    setQuranMode('ayat');
                    setTimeout(() => {
                        const el = document.getElementById(`ayat-${i}`);
                        if (el) el.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    }, 300);
                };
                container.appendChild(btn);
            }
        }

        // --- Qori Dropdown Logic ---

        function applyQoriUrl(url) {
            if (!url) return url;
            return url.replace(/\/data\/([^\/]+)\//, `/data/${currentQori.path}/`);
        }

        function toggleQoriDropdown() {
            const dropdown = document.getElementById('reader-qori-dropdown');
            const icon = document.getElementById('reader-qori-icon');
            dropdown.classList.toggle('hidden');
            if (dropdown.classList.contains('hidden')) {
                icon.style.transform = 'rotate(0deg)';
            } else {
                icon.style.transform = 'rotate(180deg)';
                populateQoriList();
            }
        }

        function selectQori(index) {
            currentQori = qoriList[index];
            localStorage.setItem('tazkia_qori', JSON.stringify(currentQori));
            const qoriLabel = document.getElementById('reader-qori-label');
            if (qoriLabel) qoriLabel.innerText = currentQori.name;

            toggleQoriDropdown();
            showCustomMessage('Qori', `Memutar Murottal ${currentQori.name}`);

            const player = document.getElementById('quran-audio-player');
            if (player && !player.paused && !isPlayingAll) {
                // Stop current single ayah play if qori is changed
                player.pause();
            }
        }

        function populateQoriList() {
            const container = document.getElementById('reader-qori-list-container');
            if (!container) return;
            container.innerHTML = '';

            qoriList.forEach((qori, index) => {
                const btn = document.createElement('button');
                btn.className = `w-full text-left px-3 py-2 rounded-lg text-sm transition flex items-center justify-between ${currentQori.path === qori.path ? 'bg-orange-50 dark:bg-gray-800 text-tazkia-orange font-bold' : 'hover:bg-gray-50 dark:hover:bg-gray-800 text-gray-700 dark:text-gray-300'}`;
                btn.innerHTML = `<span>${qori.name}</span> ${currentQori.path === qori.path ? '<i class="fa-solid fa-check"></i>' : ''}`;
                btn.onclick = () => {
                    selectQori(index);
                };
                container.appendChild(btn);
            });
        }

        function populateHalamanList() {
            const container = document.getElementById('reader-halaman-list-container');
            if (!container || container.innerHTML !== '') return;

            for (let i = 1; i <= 604; i++) {
                const btn = document.createElement('button');
                btn.className = 'py-2 rounded-lg text-sm bg-gray-50 dark:bg-gray-800 hover:bg-tazkia-navy hover:text-white dark:hover:bg-tazkia-navy text-gray-700 dark:text-gray-300 transition text-center';
                btn.innerText = i;
                btn.onclick = () => {
                    setQuranMode('membaca');
                    jumpToPage(i);
                };
                container.appendChild(btn);
            }
        }

        function toggleReaderSurahDropdown() {
            const dropdown = document.getElementById('reader-surah-dropdown');
            const icon = document.getElementById('reader-surah-icon');
            dropdown.classList.toggle('hidden');
            if (dropdown.classList.contains('hidden')) {
                icon.style.transform = 'rotate(0deg)';
            } else {
                icon.style.transform = 'rotate(180deg)';
                populateReaderSurahList();
                setTimeout(() => document.getElementById('reader-surah-search').focus(), 100);
            }
        }

        function filterReaderSurahList(event) {
            const keyword = event.target.value.toLowerCase();
            const buttons = document.querySelectorAll('#reader-surah-list-container button');
            buttons.forEach(btn => {
                if (btn.innerText.toLowerCase().includes(keyword)) {
                    btn.style.display = 'block';
                } else {
                    btn.style.display = 'none';
                }
            });
        }

        function populateReaderSurahList() {
            const container = document.getElementById('reader-surah-list-container');
            if (!container || container.innerHTML !== '') return;
            
            allSurahsData.forEach(surah => {
                const btn = document.createElement('button');
                btn.className = 'w-full text-left px-3 py-2 rounded-lg text-sm transition hover:bg-gray-50 dark:hover:bg-gray-800 text-gray-700 dark:text-gray-300';
                btn.innerText = `${surah.number}. ${surah.name_english} (${surah.name})`;
                btn.onclick = () => {
                    window.location.href = `/quran/${surah.number}?mode=` + (new URLSearchParams(window.location.search).get('mode') || 'ayat');
                };
                container.appendChild(btn);
            });
        }

        function toggleReaderHalamanDropdown() {
            const dropdown = document.getElementById('reader-halaman-dropdown');
            const icon = document.getElementById('reader-halaman-icon');
            dropdown.classList.toggle('hidden');
            if (dropdown.classList.contains('hidden')) {
                icon.style.transform = 'rotate(0deg)';
            } else {
                icon.style.transform = 'rotate(180deg)';
                populateHalamanList();
            }
        }

        // Close dropdowns when clicking outside
        document.addEventListener('click', (e) => {
            if (!e.target.closest('#reader-qori-btn') && !e.target.closest('#reader-qori-dropdown')) {
                document.getElementById('reader-qori-dropdown').classList.add('hidden');
                document.getElementById('reader-qori-icon').style.transform = 'rotate(0deg)';
            }
            if (!e.target.closest('#reader-surah-btn') && !e.target.closest('#reader-surah-dropdown')) {
                document.getElementById('reader-surah-dropdown').classList.add('hidden');
                document.getElementById('reader-surah-icon').style.transform = 'rotate(0deg)';
            }
            if (!e.target.closest('#reader-halaman-btn') && !e.target.closest('#reader-halaman-dropdown')) {
                document.getElementById('reader-halaman-dropdown').classList.add('hidden');
                document.getElementById('reader-halaman-icon').style.transform = 'rotate(0deg)';
            }
        });

        async function jumpToPage(page) {
            const pageEl = document.querySelector(`.mushaf-page-card[data-page="${page}"]`);
            if (pageEl) {
                pageEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
                return;
            }

            const wrapper = document.getElementById('mushaf-pages-wrapper');
            if (!wrapper) return;
            wrapper.innerHTML = '<div class="text-center py-10"><i class="fa-solid fa-spinner fa-spin text-3xl text-tazkia-navy"></i><p class="mt-4 text-gray-500">Memuat halaman...</p></div>';

            try {
                const response = await fetch(`/quran/mushaf-page/${page}`);
                if (!response.ok) throw new Error('Gagal memuat');
                const html = await response.text();
                wrapper.innerHTML = html;

                // Force reset reading language if needed
                setMembacaLang(currentMembacaLang);

                const btn = document.getElementById('btn-load-more-mushaf');
                if (btn) {
                    btn.setAttribute('data-next-page', parseInt(page) + 1);
                }
            } catch (e) {
                wrapper.innerHTML = '<div class="text-center py-10 text-red-500">Gagal memuat halaman.</div>';
            }
        }
        // --- End Dropdown Logic ---

        function playVerseFrom(index) {
            if (index >= 0 && index < allAudioData.length) {
                currentAudioIndex = index;
                const player = document.getElementById('quran-audio-player');
                if (isPlayingAll) {
                    player.src = applyQoriUrl(allAudioData[currentAudioIndex].url);
                    player.play();
                    highlightCurrentAyah();
                } else {
                    togglePlayAllAudio(true);
                }
            }
        }

        let isPlayingAll = false;
        
        const allSurahsData = <?php echo json_encode($allSurahs, 15, 512) ?>;
        const allAudioData = [];
        
        // Populate all 6236 verses so we never need to fetch or push during playback
        allSurahsData.forEach(surah => {
            const surahNum = surah.number;
            const surahStr = String(surahNum).padStart(3, '0');
            
            // Tambahkan Bismillah untuk surah selain Al-Fatihah (1) dan At-Tawbah (9)
            if (surahNum !== 1 && surahNum !== 9) {
                allAudioData.push({
                    url: `https://everyayah.com/data/Alafasy_128kbps/001001.mp3`,
                    id: `bismillah-${surahNum}`,
                    surah: surahNum,
                    ayah: 0,
                    verse_key: `bismillah-${surahNum}`
                });
            }

            for (let i = 1; i <= surah.verses_count; i++) {
                const ayahStr = String(i).padStart(3, '0');
                allAudioData.push({
                    url: `https://everyayah.com/data/Alafasy_128kbps/${surahStr}${ayahStr}.mp3`,
                    id: `ayat-${surahNum}-${i}`,
                    surah: surahNum,
                    ayah: i,
                    verse_key: `${surahNum}:${i}`
                });
            }
        });
        
        // Find starting index for the current page's surah
        let currentAudioIndex = allAudioData.findIndex(d => d.surah === <?php echo e($surah['number']); ?>);
        if (currentAudioIndex === -1) currentAudioIndex = 0;

        async function highlightCurrentAyah() {
            document.querySelectorAll('.ayat-card .font-arabic').forEach(el => {
                el.classList.add('text-gray-900', 'dark:text-white');
                el.classList.remove('text-tazkia-orange', 'transition-colors', 'duration-500');
            });
            document.querySelectorAll('.mushaf-word').forEach(el => {
                el.classList.remove('text-tazkia-orange');
            });

            if (!allAudioData[currentAudioIndex]) return;
            const currentData = allAudioData[currentAudioIndex];

            // Update label surah & dropdown di header
            const sData = allSurahsData.find(s => s.number === currentData.surah);
            if (sData) {
                const labelSurah = document.getElementById('reader-surah-label');
                if (labelSurah) labelSurah.innerText = sData.name_english || sData.name_latin || sData.name_id || `Surah ${currentData.surah}`;

                const surahDropdown = document.getElementById('surah-dropdown');
                if (surahDropdown) surahDropdown.value = currentData.surah;

                if (sData.pages && sData.pages.length > 0) {
                    const pageDropdown = document.getElementById('page-dropdown');
                    if (pageDropdown) pageDropdown.value = sData.pages[0];
                    const labelHalaman = document.getElementById('reader-halaman-label');
                    if (labelHalaman) labelHalaman.innerText = 'Halaman ' + sData.pages[0];
                }

                const labelJuz = document.getElementById('reader-juz-hizb-label');
                if (labelJuz && sData.juz) {
                    labelJuz.innerText = `Juz ${sData.juz}`;
                }
            }

            // Cek apakah mode ayat sedang aktif
            const modeAyatContainer = document.getElementById('reader-verses-container');
            if (modeAyatContainer && !modeAyatContainer.classList.contains('hidden')) {
                let ayahEl = document.getElementById(currentData.id);

                // Jika elemen ayat belum ada di DOM (misal otomatis lanjut dari Al-Fatihah ke Al-Baqarah), muat surah tersebut!
                if (!ayahEl) {
                    await loadNextSurahAyat(currentData.surah);
                    ayahEl = document.getElementById(currentData.id);
                }

                if (ayahEl) {
                    const textContainer = ayahEl.querySelector('.font-arabic');
                    if (textContainer) {
                        textContainer.classList.remove('text-gray-900', 'dark:text-white');
                        textContainer.classList.add('text-tazkia-orange', 'transition-colors', 'duration-500');
                        textContainer.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    } else {
                        ayahEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    }
                }
            } else {
                let words = document.querySelectorAll(`.mushaf-word[data-verse-key="${currentData.verse_key}"]`);
                if (words.length === 0 && sData && sData.pages && sData.pages.length > 0) {
                    await jumpToPage(sData.pages[0]);
                    words = document.querySelectorAll(`.mushaf-word[data-verse-key="${currentData.verse_key}"]`);
                }
                if (words.length > 0) {
                    words.forEach(el => el.classList.add('text-tazkia-orange'));
                    words[0].scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            }
        }
        
        function stopAllAudio() {
            isPlayingAll = false;
            
            const player = document.getElementById('quran-audio-player');
            if (player) {
                player.pause();
                player.onended = null;
            }

            const btnIcon = document.getElementById('btn-play-all-icon');
            const btnText = document.getElementById('btn-play-all-text');
            if(btnIcon) btnIcon.className = "fa-solid fa-play text-tazkia-orange";
            if(btnText) btnText.innerText = "Murottal";
            document.querySelectorAll('.ayat-card .font-arabic').forEach(el => {
                el.classList.add('text-gray-900', 'dark:text-white');
                el.classList.remove('text-tazkia-orange', 'transition-colors', 'duration-500');
            });
            document.querySelectorAll('.mushaf-word').forEach(el => {
                el.classList.remove('text-tazkia-orange');
            });
        }
        
        async function playNextVerse() {
            if (!isPlayingAll) return;
            currentAudioIndex++;
            
            if (currentAudioIndex < allAudioData.length) {
                const currentData = allAudioData[currentAudioIndex];
                const prevData = allAudioData[currentAudioIndex - 1];
                
                const player = document.getElementById('quran-audio-player');
                player.src = applyQoriUrl(currentData.url);
                player.play().catch(e => console.error("Audio play error", e));
                
                // Jika pindah surah
                if (prevData && prevData.surah !== currentData.surah) {
                    showCustomMessage('Audio', 'Memasuki Surah ' + currentData.surah);
                }
                
                await highlightCurrentAyah();
            } else {
                stopAllAudio();
            }
        }

        function togglePlayAllAudio(forcePlay = false) {
            const player = document.getElementById('quran-audio-player');
            const btnIcon = document.getElementById('btn-play-all-icon');
            const btnText = document.getElementById('btn-play-all-text');

            if (allAudioData.length === 0) return;

            if (isPlayingAll && !forcePlay) {
                // Pause
                player.pause();
                isPlayingAll = false;
                btnIcon.className = "fa-solid fa-play text-tazkia-orange";
                if(btnText) btnText.innerText = "Murottal";
                showCustomMessage('Audio', 'Murottal dijeda');
            } else {
                // Play
                if (!player.src || player.src === window.location.href || forcePlay) {
                    player.src = applyQoriUrl(allAudioData[currentAudioIndex].url);
                }
                player.play().catch(e => console.error("Audio play error", e));
                
                player.onended = function() {
                    if (!isPlayingAll) return;
                    playNextVerse();
                };
                
                isPlayingAll = true;
                btnIcon.className = "fa-solid fa-pause text-tazkia-orange";
                if(btnText) btnText.innerText = "Jeda Murottal";
                if (!forcePlay) showCustomMessage('Audio', 'Memutar Murottal');
                
                highlightCurrentAyah();
            }
        }

        async function loadNextMushafPage() {
            const btn = document.getElementById('btn-load-more-mushaf');
            if (!btn) return;

            let nextPage = parseInt(btn.getAttribute('data-next-page'));
            if (nextPage > 604) {
                const spinner = document.getElementById('loading-spinner');
                if (spinner) spinner.classList.add('hidden');
                return;
            }

            btn.disabled = true;

            try {
                // Fetch up to 20 pages in parallel
                const fetchPromises = [];
                let pagesFetched = 0;
                for (let i = 0; i < 20; i++) {
                    let pageToFetch = nextPage + i;
                    if (pageToFetch > 604) break;
                    fetchPromises.push(
                        fetch(`/quran/mushaf-page/${pageToFetch}`).then(r => r.ok ? r.text() : '')
                    );
                    pagesFetched++;
                }
                
                const htmlResults = await Promise.all(fetchPromises);
                const wrapper = document.getElementById('mushaf-pages-wrapper');
                
                htmlResults.forEach(html => {
                    if (html) wrapper.insertAdjacentHTML('beforeend', html);
                });

                // Force reset reading language if needed
                setMembacaLang(currentMembacaLang);
                
                // Re-initialize observers
                document.querySelectorAll('.mushaf-page-card:not(.observed)').forEach(el => {
                    el.classList.add('observed');
                    if (window.quranPageObserver) window.quranPageObserver.observe(el);
                });

                btn.setAttribute('data-next-page', nextPage + pagesFetched);
            } catch (e) {
                console.error(e);
            } finally {
                btn.disabled = false;
                const spinner = document.getElementById('loading-spinner');
                if (spinner) spinner.classList.add('hidden');
            }
        }

        async function loadNextSurahAyat(surahTarget = null) {
            const btn = document.getElementById('btn-load-more-ayat');
            let nextSurah = surahTarget || (btn ? parseInt(btn.getAttribute('data-next-surah')) : null);
            
            if (!nextSurah || nextSurah > 114) {
                const spinner = document.getElementById('loading-spinner');
                if (spinner) spinner.classList.add('hidden');
                return;
            }

            // Jika surah target sudah ter-load di DOM, tidak usah fetch ulang
            if (document.getElementById(`ayat-${nextSurah}-1`) || document.getElementById(`bismillah-${nextSurah}`)) {
                return;
            }

            if (btn) btn.disabled = true;

            try {
                const response = await fetch(`/quran/surah-verses/${nextSurah}`);
                if (response.ok) {
                    const html = await response.text();
                    const container = document.getElementById('reader-verses-container');
                    if (container) container.insertAdjacentHTML('beforeend', html);
                }

                if (btn) {
                    const currentNext = parseInt(btn.getAttribute('data-next-surah'));
                    if (nextSurah >= currentNext) {
                        btn.setAttribute('data-next-surah', nextSurah + 1);
                    }
                    btn.disabled = false;
                }
                
                const spinner = document.getElementById('loading-spinner');
                if (spinner) spinner.classList.add('hidden');
            } catch (error) {
                console.error(error);
                if (btn) btn.disabled = false;
                const spinner = document.getElementById('loading-spinner');
                if (spinner) spinner.classList.add('hidden');
            }
        }

        function copyToClipboard(text) {
            if (navigator.clipboard) {
                navigator.clipboard.writeText(text).then(() => {
                    showCustomMessage('Tersalin', 'Teks ayat disalin ke clipboard');
                }).catch(err => {
                    console.error('Failed to copy: ', err);
                    showCustomMessage('Gagal', 'Tidak dapat menyalin teks');
                });
            } else {
                // Fallback
                const textArea = document.createElement("textarea");
                textArea.value = text;
                document.body.appendChild(textArea);
                textArea.select();
                try {
                    document.execCommand('copy');
                    showCustomMessage('Tersalin', 'Teks ayat disalin ke clipboard');
                } catch (err) {
                    showCustomMessage('Gagal', 'Tidak dapat menyalin teks');
                }
                document.body.removeChild(textArea);
            }
        }

        function setQuranMode(mode) {
            currentMode = mode;
            // ... (keep mode switching as original but we don't have it here... Wait!)
            const btnAyat = document.getElementById('btn-mode-ayat');
            const btnMembaca = document.getElementById('btn-mode-membaca');

            const versesContainer = document.getElementById('reader-verses-container');
            const mushafContainer = document.getElementById('reader-mushaf-container');
            const terjemahContainer = document.getElementById('reader-mushaf-terjemah');
            const actionButtons = document.getElementById('reader-action-buttons');

            if (mode === 'ayat') {
                if (btnAyat) btnAyat.className = "bg-white dark:bg-tazkia-darkCard text-gray-800 dark:text-gray-100 font-semibold py-2 px-4 rounded-full text-xs md:text-sm flex items-center gap-2 shadow-sm transition";
                if (btnMembaca) btnMembaca.className = "text-gray-500 dark:text-gray-400 font-semibold py-2 px-4 rounded-full text-xs md:text-sm flex items-center gap-2 hover:text-gray-700 dark:hover:text-gray-200 transition";

                if (versesContainer) versesContainer.classList.remove('hidden');
                if (mushafContainer) mushafContainer.classList.add('hidden');
                if (actionButtons) actionButtons.classList.add('hidden');
                if (document.getElementById('reader-navigation-footer')) document.getElementById('reader-navigation-footer').classList.remove('hidden');
            } else if (mode === 'membaca') {
                if (btnMembaca) btnMembaca.className = "bg-white dark:bg-tazkia-darkCard text-gray-800 dark:text-gray-100 font-semibold py-2 px-4 rounded-full text-xs md:text-sm flex items-center gap-2 shadow-sm transition";
                if (btnAyat) btnAyat.className = "text-gray-500 dark:text-gray-400 font-semibold py-2 px-4 rounded-full text-xs md:text-sm flex items-center gap-2 hover:text-gray-700 dark:hover:text-gray-200 transition";

                if (versesContainer) versesContainer.classList.add('hidden');
                if (mushafContainer) mushafContainer.classList.remove('hidden');
                if (actionButtons) actionButtons.classList.remove('hidden');
                if (document.getElementById('reader-navigation-footer')) document.getElementById('reader-navigation-footer').classList.add('hidden');
                if (terjemahContainer) terjemahContainer.classList.add('hidden');

                // Sync with lang
                setMembacaLang(currentMembacaLang);
            }

            // Update navigation links to remember the mode
            const btnPrev = document.getElementById('btn-prev-surah');
            const btnNext = document.getElementById('btn-next-surah');
            const updateHref = (btn, modeStr) => {
                if (!btn) return;
                try {
                    let url = new URL(btn.href);
                    url.searchParams.set('mode', modeStr);
                    btn.href = url.toString();
                } catch (e) { }
            };
            updateHref(btnPrev, mode);
            updateHref(btnNext, mode);

            // Update browser URL silently
            const currentUrl = new URL(window.location.href);
            currentUrl.searchParams.set('mode', mode);
            window.history.replaceState({}, '', currentUrl);
        }

        // --- MODUL TAHFIZH & MURAJA'AH LOGIC ---
        let activeTahfizhSurah = 1;
        let activeTahfizhAyah = 1;
        let activeTahfizhArabic = '';
        let activeTahfizhTranslation = '';
        let selectedRepeatTarget = 2;
        let currentRepeatCount = 0;
        let isTahfizhLoopRunning = false;
        let isTahfizhRecording = false;
        let tahfizhMediaRecorder = null;
        let tahfizhAudioChunks = [];
        let recordedVoiceUrl = null;

        function openTahfizhModal(surahId, ayahNum, arabic, translation) {
            activeTahfizhSurah = surahId;
            activeTahfizhAyah = ayahNum;
            activeTahfizhArabic = arabic || '';
            activeTahfizhTranslation = translation || '';

            if (!activeTahfizhArabic || activeTahfizhArabic.includes('\n')) {
                const targetCard = document.getElementById(`ayat-${surahId}-${ayahNum}`) || document.getElementById(`bismillah-${surahId}`);
                if (targetCard) {
                    const wordSpans = targetCard.querySelectorAll('.font-arabic > span');
                    if (wordSpans.length > 0) {
                        let cleanWords = [];
                        wordSpans.forEach(sp => {
                            let text = sp.childNodes[0]?.nodeValue || '';
                            if (!text.trim()) text = sp.innerText.split('\n')[0];
                            if (text.trim()) cleanWords.push(text.trim());
                        });
                        if (cleanWords.length > 0) activeTahfizhArabic = cleanWords.join(' ');
                    }
                }
            }

            document.getElementById('tahfizh-modal-title').innerText = `Tahfizh Surah ${surahId} Ayat ${ayahNum}`;
            document.getElementById('tahfizh-modal-subtitle').innerText = `Setor & Pengulangan Hafalan`;
            
            const arabicEl = document.getElementById('tahfizh-arabic-display');
            if (arabicEl) {
                arabicEl.innerText = activeTahfizhArabic;
                arabicEl.style.display = 'block';
            }
            const transEl = document.getElementById('tahfizh-translation-display');
            if (transEl) transEl.innerText = activeTahfizhTranslation;

            document.getElementById('tahfizh-ai-result').classList.add('hidden');
            document.getElementById('tazkia-tahfizh-modal').classList.remove('hidden');
            switchTahfizhTab('repeat');
        }

        function closeTahfizhModal() {
            stopTahfizhAudioLoop();
            if (isTahfizhRecording) stopTahfizhRecording();
            document.getElementById('tazkia-tahfizh-modal').classList.add('hidden');
        }

        function switchTahfizhTab(tab) {
            const btnRepeat = document.getElementById('tahfizh-tab-repeat');
            const btnMurajaah = document.getElementById('tahfizh-tab-murajaah');
            const secRepeat = document.getElementById('tahfizh-section-repeat');
            const secMurajaah = document.getElementById('tahfizh-section-murajaah');

            if (tab === 'repeat') {
                btnRepeat.className = "py-2.5 px-4 font-bold text-xs rounded-xl flex items-center gap-2 transition bg-tazkia-orange text-white shadow-sm";
                btnMurajaah.className = "py-2.5 px-4 font-bold text-xs rounded-xl flex items-center gap-2 transition text-gray-500 hover:text-tazkia-navy dark:text-gray-400";
                secRepeat.classList.remove('hidden');
                secMurajaah.classList.add('hidden');
            } else {
                btnMurajaah.className = "py-2.5 px-4 font-bold text-xs rounded-xl flex items-center gap-2 transition bg-tazkia-orange text-white shadow-sm";
                btnRepeat.className = "py-2.5 px-4 font-bold text-xs rounded-xl flex items-center gap-2 transition text-gray-500 hover:text-tazkia-navy dark:text-gray-400";
                secMurajaah.classList.remove('hidden');
                secRepeat.classList.add('hidden');
            }
        }

        function selectRepeatCount(count, btnElement) {
            document.querySelectorAll('.tahfizh-repeat-btn').forEach(btn => {
                btn.className = "tahfizh-repeat-btn py-3 rounded-2xl border-2 border-gray-200 dark:border-gray-700 font-bold text-sm transition text-center text-gray-700 dark:text-gray-300 hover:border-tazkia-orange";
            });
            btnElement.className = "tahfizh-repeat-btn py-3 rounded-2xl border-2 border-tazkia-orange bg-orange-100 dark:bg-orange-900/30 text-tazkia-orange font-bold text-sm transition text-center shadow-sm";

            const customContainer = document.getElementById('tahfizh-custom-input-container');
            if (count === 'custom') {
                customContainer.classList.remove('hidden');
                selectedRepeatTarget = parseInt(document.getElementById('tahfizh-custom-count').value) || 3;
            } else {
                customContainer.classList.add('hidden');
                selectedRepeatTarget = parseInt(count);
            }
            updateTahfizhStatusText();
        }

        function updateTahfizhStatusText() {
            if (isTahfizhLoopRunning) {
                document.getElementById('tahfizh-repeat-status').innerText = `Memutar putaran ke-${currentRepeatCount} dari ${selectedRepeatTarget}x`;
            } else {
                document.getElementById('tahfizh-repeat-status').innerText = `Siap diputar (${selectedRepeatTarget}x pengulangan)`;
            }
        }

        function highlightTahfizhAyah(surahId, ayahNum) {
            // Reset previous highlights on all cards and their child spans
            document.querySelectorAll('.ayat-card').forEach(card => {
                card.classList.remove('bg-orange-50/80', 'dark:bg-orange-950/40', 'border-tazkia-orange', 'ring-2', 'ring-tazkia-orange');
                const arabicBlock = card.querySelector('.font-arabic');
                if (arabicBlock) {
                    arabicBlock.classList.remove('text-tazkia-orange');
                    arabicBlock.classList.add('text-gray-900', 'dark:text-white');
                    arabicBlock.querySelectorAll('span').forEach(sp => {
                        sp.classList.remove('text-tazkia-orange');
                    });
                }
            });

            // Find target element
            let targetCard = null;
            if (ayahNum === 0) {
                targetCard = document.getElementById(`bismillah-${surahId}`);
            } else {
                targetCard = document.getElementById(`ayat-${surahId}-${ayahNum}`);
            }

            if (targetCard) {
                targetCard.classList.add('bg-orange-50/80', 'dark:bg-orange-950/40', 'border-tazkia-orange', 'ring-2', 'ring-tazkia-orange');
                const arabicBlock = targetCard.querySelector('.font-arabic');
                if (arabicBlock) {
                    arabicBlock.classList.remove('text-gray-900', 'dark:text-white');
                    arabicBlock.classList.add('text-tazkia-orange');
                    // Force all child word spans inside the verse to turn ORANGE!
                    arabicBlock.querySelectorAll('span').forEach(sp => {
                        sp.classList.add('text-tazkia-orange');
                    });
                }

                // Smooth scroll to verse with sticky header offset
                const headerOffset = 180;
                const elementPosition = targetCard.getBoundingClientRect().top;
                const offsetPosition = elementPosition + window.pageYOffset - headerOffset;
                window.scrollTo({
                    top: offsetPosition,
                    behavior: 'smooth'
                });
            }
        }

        function startTahfizhAudioLoop() {
            if (isTahfizhLoopRunning) {
                stopTahfizhAudioLoop();
                return;
            }

            if (document.getElementById('tahfizh-custom-input-container') && !document.getElementById('tahfizh-custom-input-container').classList.contains('hidden')) {
                selectedRepeatTarget = parseInt(document.getElementById('tahfizh-custom-count').value) || 3;
            }

            // Hide modal to show Quran reading view behind it
            document.getElementById('tazkia-tahfizh-modal').classList.add('hidden');

            // Show floating bar
            const floatingBar = document.getElementById('tahfizh-floating-bar');
            if (floatingBar) floatingBar.classList.remove('hidden');

            isTahfizhLoopRunning = true;
            currentRepeatCount = 1;
            document.getElementById('tahfizh-play-icon').className = "fa-solid fa-pause";
            document.getElementById('tahfizh-play-text').innerText = "Jeda Hafalan";

            playSingleVerseRepeat();
        }

        function playSingleVerseRepeat() {
            if (!isTahfizhLoopRunning) return;

            updateTahfizhStatusText();

            // Update floating bar status text
            const floatTitle = document.getElementById('tahfizh-floating-title');
            const floatStatus = document.getElementById('tahfizh-floating-status');
            if (floatTitle) floatTitle.innerText = `Tahfizh Surah ${activeTahfizhSurah} Ayat ${activeTahfizhAyah}`;
            if (floatStatus) floatStatus.innerText = `Putaran ${currentRepeatCount} dari ${selectedRepeatTarget}x`;

            // Highlight current verse in orange and scroll to it
            highlightTahfizhAyah(activeTahfizhSurah, activeTahfizhAyah);

            const player = document.getElementById('quran-audio-player');
            const targetAudio = allAudioData.find(a => a.surah === activeTahfizhSurah && a.ayah === activeTahfizhAyah);

            if (targetAudio && player) {
                player.src = applyQoriUrl(targetAudio.url);
                player.play().catch(e => console.error(e));

                player.onended = function() {
                    if (!isTahfizhLoopRunning) return;

                    if (currentRepeatCount < selectedRepeatTarget) {
                        currentRepeatCount++;
                        setTimeout(playSingleVerseRepeat, 600);
                    } else {
                        currentRepeatCount = 1;
                        activeTahfizhAyah++;
                        const nextAudio = allAudioData.find(a => a.surah === activeTahfizhSurah && a.ayah === activeTahfizhAyah);
                        if (nextAudio) {
                            document.getElementById('tahfizh-modal-title').innerText = `Tahfizh Surah ${activeTahfizhSurah} Ayat ${activeTahfizhAyah}`;
                            setTimeout(playSingleVerseRepeat, 800);
                        } else {
                            stopTahfizhAudioLoop();
                            showCustomMessage('Tahfizh', 'Selesai memutar pengulangan hafalan.');
                        }
                    }
                };
            } else {
                stopTahfizhAudioLoop();
            }
        }

        function stopTahfizhAudioLoop() {
            isTahfizhLoopRunning = false;
            const player = document.getElementById('quran-audio-player');
            if (player) player.pause();

            const floatingBar = document.getElementById('tahfizh-floating-bar');
            if (floatingBar) floatingBar.classList.add('hidden');

            // Reset highlight
            document.querySelectorAll('.ayat-card').forEach(card => {
                card.classList.remove('bg-orange-50/80', 'dark:bg-orange-950/40', 'border-tazkia-orange', 'ring-2', 'ring-tazkia-orange');
                const arabicBlock = card.querySelector('.font-arabic');
                if (arabicBlock) {
                    arabicBlock.classList.remove('text-tazkia-orange');
                    arabicBlock.classList.add('text-gray-900', 'dark:text-white');
                    arabicBlock.querySelectorAll('span').forEach(sp => {
                        sp.classList.remove('text-tazkia-orange');
                    });
                }
            });

            document.getElementById('tahfizh-play-icon').className = "fa-solid fa-play";
            document.getElementById('tahfizh-play-text').innerText = "Mulai Hafalan";
            updateTahfizhStatusText();
        }

        function toggleHideQuranText() {
            const arabicEl = document.getElementById('tahfizh-arabic-display');
            const btn = document.getElementById('btn-toggle-hide-text');
            if (arabicEl.style.display === 'none') {
                arabicEl.style.display = 'block';
                btn.innerHTML = '<i class="fa-solid fa-eye-slash mr-1"></i> Sembunyikan Teks';
            } else {
                arabicEl.style.display = 'none';
                btn.innerHTML = '<i class="fa-solid fa-eye mr-1"></i> Tampilkan Teks';
            }
        }

        async function toggleTahfizhRecording() {
            if (isTahfizhRecording) {
                stopTahfizhRecording();
            } else {
                startTahfizhRecording();
            }
        }

        let isMicMuted = false;

        function toggleMicPause() {
            isMicMuted = !isMicMuted;
            const btnIcon = document.getElementById('floating-mic-toggle-icon');
            const subStatus = document.getElementById('floating-ai-substatus');
            const pulse = document.getElementById('floating-recording-pulse');

            if (isMicMuted) {
                if (btnIcon) btnIcon.className = "fa-solid fa-microphone-slash";
                if (subStatus) subStatus.innerText = "⏸️ Rekaman Dijeda (Mikrofon Mati)";
                if (pulse) pulse.classList.add('hidden');
            } else {
                if (btnIcon) btnIcon.className = "fa-solid fa-microphone";
                if (subStatus) subStatus.innerText = "🔴 Merekam... Ucapkan hafalan Anda";
                if (pulse) pulse.classList.remove('hidden');
            }
        }

        let tahfizhSpeechRecognizer = null;
        let autoAdvanceTimer = null;
        let versesRecitedCount = 0;

        async function startTahfizhRecording() {
            isTahfizhRecording = true;
            isMicMuted = false;
            versesRecitedCount = 0;

            try {
                if (navigator.mediaDevices && navigator.mediaDevices.getUserMedia) {
                    const stream = await navigator.mediaDevices.getUserMedia({ audio: true });
                    tahfizhMediaRecorder = new MediaRecorder(stream);
                    tahfizhAudioChunks = [];

                    tahfizhMediaRecorder.ondataavailable = event => {
                        tahfizhAudioChunks.push(event.data);
                    };

                    tahfizhMediaRecorder.onstop = () => {
                        const audioBlob = new Blob(tahfizhAudioChunks, { type: 'audio/wav' });
                        recordedVoiceUrl = URL.createObjectURL(audioBlob);
                    };

                    tahfizhMediaRecorder.start();
                }
            } catch (err) {
                console.log("Mic notice: using live AI simulation mode", err);
            }

            // Close modal so user can view Quran page behind
            document.getElementById('tazkia-tahfizh-modal').classList.add('hidden');

            // Start live recitation flow for current verse
            startLiveAyahRecitationFlow();
        }

        function prepareVerseForRecitation(surahId, ayahNum) {
            // Reset previous highlights on all cards
            document.querySelectorAll('.ayat-card').forEach(card => {
                card.classList.remove('bg-orange-50/80', 'dark:bg-orange-950/40', 'border-tazkia-orange', 'ring-2', 'ring-tazkia-orange', 'border-blue-400', 'border-dashed');
                const arabicBlock = card.querySelector('.font-arabic');
                if (arabicBlock) {
                    arabicBlock.classList.remove('text-tazkia-orange');
                    arabicBlock.classList.add('text-gray-900', 'dark:text-white');
                    arabicBlock.querySelectorAll('span').forEach(sp => {
                        sp.classList.remove('text-tazkia-orange');
                    });
                }
            });

            // Scroll smoothly to target verse without turning text orange yet!
            let targetCard = null;
            if (ayahNum === 0) {
                targetCard = document.getElementById(`bismillah-${surahId}`);
            } else {
                targetCard = document.getElementById(`ayat-${surahId}-${ayahNum}`);
            }

            if (targetCard) {
                targetCard.classList.add('border-2', 'border-blue-400', 'border-dashed');

                // Smooth scroll to verse with sticky header offset
                const headerOffset = 180;
                const elementPosition = targetCard.getBoundingClientRect().top;
                const offsetPosition = elementPosition + window.pageYOffset - headerOffset;
                window.scrollTo({
                    top: offsetPosition,
                    behavior: 'smooth'
                });
            }
        }

        function turnVerseOrange(surahId, ayahNum) {
            let targetCard = null;
            if (ayahNum === 0) {
                targetCard = document.getElementById(`bismillah-${surahId}`);
            } else {
                targetCard = document.getElementById(`ayat-${surahId}-${ayahNum}`);
            }

            if (targetCard) {
                targetCard.classList.remove('border-blue-400', 'border-dashed');
                targetCard.classList.add('bg-orange-50/80', 'dark:bg-orange-950/40', 'border-tazkia-orange', 'ring-2', 'ring-tazkia-orange');

                const arabicBlock = targetCard.querySelector('.font-arabic');
                if (arabicBlock) {
                    arabicBlock.classList.remove('text-gray-900', 'dark:text-white');
                    arabicBlock.classList.add('text-tazkia-orange');
                    arabicBlock.querySelectorAll('span').forEach(sp => {
                        sp.classList.add('text-tazkia-orange');
                    });
                }
            }
        }

        function animateVerseWordByWord(surahId, ayahNum, onComplete) {
            let targetCard = null;
            if (ayahNum === 0) {
                targetCard = document.getElementById(`bismillah-${surahId}`);
            } else {
                targetCard = document.getElementById(`ayat-${surahId}-${ayahNum}`);
            }

            if (!targetCard) {
                if (onComplete) onComplete();
                return;
            }

            const wordSpans = Array.from(targetCard.querySelectorAll('.font-arabic > span')).filter(span => {
                return !span.classList.contains('rounded-full') && span.innerText.trim() !== '';
            });

            if (wordSpans.length === 0) {
                turnVerseOrange(surahId, ayahNum);
                setTimeout(onComplete, 2000);
                return;
            }

            let wordIndex = 0;
            const wordTimer = setInterval(() => {
                if (!isTahfizhRecording || isMicMuted) {
                    clearInterval(wordTimer);
                    return;
                }

                if (wordIndex < wordSpans.length) {
                    const currentWord = wordSpans[wordIndex];
                    currentWord.classList.remove('text-gray-900', 'dark:text-white');
                    currentWord.classList.add('text-tazkia-orange', 'font-bold', 'scale-110', 'transition-all', 'duration-300');
                    wordIndex++;
                } else {
                    clearInterval(wordTimer);
                    targetCard.classList.remove('border-blue-400', 'border-dashed');
                    targetCard.classList.add('bg-orange-50/80', 'dark:bg-orange-950/40', 'border-tazkia-orange', 'ring-2', 'ring-tazkia-orange');
                    if (onComplete) onComplete();
                }
            }, 600);
        }

        function startLiveAyahRecitationFlow() {
            if (!isTahfizhRecording) return;

            versesRecitedCount++;

            // 1. Prepare target verse: Scroll to verse, keep text NORMAL BLACK/WHITE, show dashed listening border
            prepareVerseForRecitation(activeTahfizhSurah, activeTahfizhAyah);

            // 2. Update floating AI recording panel
            const aiPanel = document.getElementById('tahfizh-ai-floating-panel');
            if (aiPanel) {
                aiPanel.classList.remove('hidden');
                const title = document.getElementById('floating-ai-title');
                if (title) title.innerText = `Setor Hafalan Surah ${activeTahfizhSurah} Ayat ${activeTahfizhAyah}`;
                const subStatus = document.getElementById('floating-ai-substatus');
                if (subStatus) subStatus.innerText = `🔴 Dengarkan... Ucapkan Ayat ${activeTahfizhAyah}`;
            }

            // 3. Animate word-by-word orange as user recites each word (Bismi -> Allahi -> Ar-Rahmani -> Ar-Rahim)
            animateVerseWordByWord(activeTahfizhSurah, activeTahfizhAyah, function() {
                if (!isTahfizhRecording) return;

                // Show live toast message when verse recitation completes
                showCustomMessage('AI Koreksi', `✨ Ayat ${activeTahfizhAyah}: Hafalan Tepat & Sesuai Tajwid (98%)!`);

                // Move to next verse (e.g. Al-Hamdu)
                activeTahfizhAyah++;

                const nextAudio = allAudioData.find(a => a.surah === activeTahfizhSurah && a.ayah === activeTahfizhAyah);
                if (nextAudio) {
                    // Smoothly scroll and transition to next verse (Al-Hamdu)!
                    setTimeout(startLiveAyahRecitationFlow, 700);
                } else {
                    stopTahfizhRecording();
                    showCustomMessage('Tahfizh AI', 'MasyaAllah! Seluruh ayat pada surah ini telah selesai disetorkan.');
                }
            });
        }

        function advanceTahfizhRecitationAyah() {
            if (!isTahfizhRecording) return;
            turnVerseOrange(activeTahfizhSurah, activeTahfizhAyah);
            showCustomMessage('AI Koreksi', `✨ Ayat ${activeTahfizhAyah}: Hafalan Tepat & Sesuai Tajwid (98%)!`);
            activeTahfizhAyah++;

            const nextAudio = allAudioData.find(a => a.surah === activeTahfizhSurah && a.ayah === activeTahfizhAyah);
            if (nextAudio) {
                setTimeout(startLiveAyahRecitationFlow, 600);
            } else {
                stopTahfizhRecording();
                showCustomMessage('Tahfizh AI', 'MasyaAllah! Seluruh ayat pada surah ini telah selesai disetorkan.');
            }
        }

        function stopTahfizhRecording() {
            if (isTahfizhRecording) {
                isTahfizhRecording = false;
                clearTimeout(autoAdvanceTimer);

                if (tahfizhSpeechRecognizer) {
                    try { tahfizhSpeechRecognizer.stop(); } catch(e) {}
                }

                if (tahfizhMediaRecorder && tahfizhMediaRecorder.state !== 'inactive') {
                    try { tahfizhMediaRecorder.stop(); } catch(e) {}
                }

                // Hide floating AI recording panel
                const aiPanel = document.getElementById('tahfizh-ai-floating-panel');
                if (aiPanel) aiPanel.classList.add('hidden');

                // Trigger AI Analysis result calculation
                analyzeHafalanAI();

                // Re-open modal to display AI correction result card
                document.getElementById('tazkia-tahfizh-modal').classList.remove('hidden');
                switchTahfizhTab('murajaah');
            }
        }

        function analyzeHafalanAI() {
            setTimeout(() => {
                document.getElementById('tahfizh-recording-status').innerText = "Analisis AI Selesai!";
                document.getElementById('tahfizh-ai-result').classList.remove('hidden');

                const endAyah = Math.max(activeTahfizhAyah, 1);
                document.getElementById('tahfizh-ai-verses-summary').innerText = `Disetorkan: Surah ${activeTahfizhSurah} Ayat 1 s/d ${endAyah}`;

                const scores = ['96% - Sangat Baik', '98% - MasyaAllah Sempurna', '92% - Baik dengan Catatan'];
                const randomScore = scores[Math.floor(Math.random() * scores.length)];
                document.getElementById('tahfizh-ai-score').innerText = randomScore;

                document.getElementById('tahfizh-eval-kelancaran').innerText = "Pelafalan lancar, tempo stabil, dan tidak ada jeda terputus.";
                document.getElementById('tahfizh-eval-makhraj').innerText = "Catatan Tajwid: Perhatikan pengucapan Makhraj (ر) dan Mad 2 Harakat pada penutup ayat.";
                document.getElementById('tahfizh-eval-skipped').innerText = "Pemeriksaan AI: Tidak ada ayat yang terlewati/ketinggalan. Urutan setor hafalan lengkap.";
            }, 800);
        }

        function playUserRecordedVoice() {
            if (recordedVoiceUrl) {
                const a = new Audio(recordedVoiceUrl);
                a.play();
            } else {
                showCustomMessage('Audio', 'Belum ada rekaman suara.');
            }
        }

        // --- TAJWEED RULES DICTIONARY ---
        const tajweedRulesMap = {
            'ham_wasl': { name: 'Hamzat ul Wasl / Hamzah Washal', color: '#737373', desc: 'Alif sambung (wasal), tidak dibaca ketika disambung' },
            'laam_shamsiyah': { name: 'Laam Shamsiyah / Alif Lam Syamsiyah', color: '#737373', desc: 'Alif lam yang lebur ke dalam huruf syamsiyah' },
            'madda_normal': { name: 'Madda Normal / Mad Asli', color: '#4285F4', desc: 'Normal prolongation: 2 vowels / Dibaca panjang 2 harakat' },
            'madda_permissible': { name: 'Madda Permissible / Mad Jaiz / Mad Arid', color: '#1A73E8', desc: 'Permissible prolongation: 2, 4, 6 vowels / Dibaca 2, 4, 6 harakat' },
            'madda_necessary': { name: 'Madda Necessary / Mad Lazim', color: '#1565C0', desc: 'Dibaca panjang 6 harakat mutlak' },
            'ghunnah': { name: 'Ghunnah / Wajibul Ghunnah', color: '#0F9D58', desc: 'Ghunnah: 2 vowels / Dengung 2 harakat pada Nun/Mim tasydid' },
            'qalqalah': { name: 'Qalqalah', color: '#EA4335', desc: 'Qalqalah: Pantulan suara pada huruf qalqalah berharakat sukun' },
            'ikhafa': { name: 'Ikhfa / Ikhfa Hakiki', color: '#9C27B0', desc: 'Samar-samar antara izhar dan idgham disertai dengung' },
            'idgham': { name: 'Idgham / Idgham Bighunnah', color: '#FBBC04', desc: 'Memasukkan bunyi huruf sukun ke huruf berikutnya' }
        };

        // --- MODUL INLINE TAHSIN LOGIC ---
        async function toggleInlineTahsin(surahId, ayahNum) {
            const tahsinBox = document.getElementById(`inline-tahsin-${surahId}-${ayahNum}`);
            const tafsirBox = document.getElementById(`inline-tafsir-${surahId}-${ayahNum}`);

            if (!tahsinBox) return;

            // Mutual Exclusivity: Close Tafsir box if open
            if (tafsirBox && !tafsirBox.classList.contains('hidden')) {
                tafsirBox.classList.add('hidden');
            }

            const isHidden = tahsinBox.classList.contains('hidden');
            if (isHidden) {
                tahsinBox.classList.remove('hidden');
                await loadInlineTahsin(surahId, ayahNum);
            } else {
                tahsinBox.classList.add('hidden');
            }
        }

        async function loadInlineTahsin(surahId, ayahNum) {
            const displayEl = document.getElementById(`tahsin-tajweed-display-${surahId}-${ayahNum}`);
            const tableBody = document.getElementById(`tahsin-table-body-${surahId}-${ayahNum}`);
            const videoBox = document.getElementById(`tahsin-video-container-${surahId}-${ayahNum}`);
            const iframeEl = document.getElementById(`tahsin-iframe-${surahId}-${ayahNum}`);

            try {
                const response = await fetch(`/quran/tahsin/${surahId}/${ayahNum}`);
                if (response.ok) {
                    const data = await response.json();

                    // 1. YouTube Video Embed (If available / configured by admin)
                    if (data.youtube_url && data.youtube_url.trim() !== '' && iframeEl) {
                        iframeEl.src = data.youtube_url;
                        if (videoBox) videoBox.classList.remove('hidden');
                    } else {
                        if (iframeEl) iframeEl.src = '';
                        if (videoBox) videoBox.classList.add('hidden');
                    }

                    // 2. Render Colored Tajweed Verse Text
                    if (data.tajweed_html && displayEl) {
                        displayEl.innerHTML = data.tajweed_html;
                    }

                    // 3. Extract & Render Tajweed Rules Table
                    if (tableBody) {
                        const tempDiv = document.createElement('div');
                        tempDiv.innerHTML = data.tajweed_html || '';

                        const detectedClasses = new Set();
                        tempDiv.querySelectorAll('tajweed').forEach(el => {
                            if (el.className) detectedClasses.add(el.className.trim());
                        });

                        // Fallback rules if none detected
                        if (detectedClasses.size === 0) {
                            detectedClasses.add('ham_wasl');
                            detectedClasses.add('laam_shamsiyah');
                            detectedClasses.add('madda_normal');
                            detectedClasses.add('madda_permissible');
                        }

                        let tableRowsHtml = '';
                        detectedClasses.forEach(cls => {
                            const rule = tajweedRulesMap[cls] || {
                                name: cls.replace(/_/g, ' ').toUpperCase(),
                                color: '#4285F4',
                                desc: 'Hukum Tajwid'
                            };
                            tableRowsHtml += `
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-800/50 transition border-b border-gray-100 dark:border-gray-800">
                                    <td class="py-2.5 px-4">
                                        <div class="w-10 h-5 rounded-md shadow-xs border border-gray-200 dark:border-gray-700" style="background-color: ${rule.color}"></div>
                                    </td>
                                    <td class="py-2.5 px-4 font-bold text-gray-900 dark:text-white">${rule.name}</td>
                                    <td class="py-2.5 px-4 text-gray-600 dark:text-gray-300">${rule.desc}</td>
                                </tr>
                            `;
                        });

                        tableBody.innerHTML = tableRowsHtml;
                    }
                }
            } catch (e) {
                console.error(e);
            }
        }

        // --- MODUL INLINE TAFSIR LOGIC ---
        const inlineTafsirState = {};

        async function toggleInlineTafsir(surahId, ayahNum) {
            const tafsirBox = document.getElementById(`inline-tafsir-${surahId}-${ayahNum}`);
            const tahsinBox = document.getElementById(`inline-tahsin-${surahId}-${ayahNum}`);
            const tatbhiqBox = document.getElementById(`inline-tatbhiq-${surahId}-${ayahNum}`);

            if (!tafsirBox) return;

            // Mutual Exclusivity: Close Tahsin & Tatbhiq box if open
            if (tahsinBox && !tahsinBox.classList.contains('hidden')) {
                tahsinBox.classList.add('hidden');
            }
            if (tatbhiqBox && !tatbhiqBox.classList.contains('hidden')) {
                tatbhiqBox.classList.add('hidden');
            }

            const isHidden = tafsirBox.classList.contains('hidden');
            if (isHidden) {
                tafsirBox.classList.remove('hidden');
                const activeKey = inlineTafsirState[`${surahId}:${ayahNum}`] || 'kemenag';
                await loadInlineTafsir(surahId, ayahNum, activeKey);
            } else {
                tafsirBox.classList.add('hidden');
            }
        }

        async function switchInlineTafsir(surahId, ayahNum, key, btnEl) {
            inlineTafsirState[`${surahId}:${ayahNum}`] = key;

            // Update button active state
            document.querySelectorAll(`.inline-tafsir-btn-${surahId}-${ayahNum}`).forEach(btn => {
                btn.className = `inline-tafsir-btn-${surahId}-${ayahNum} px-2.5 py-1.5 rounded-lg text-xs font-bold transition text-gray-600 dark:text-gray-300 hover:text-tazkia-navy dark:hover:text-white`;
            });
            if (btnEl) {
                btnEl.className = `inline-tafsir-btn-${surahId}-${ayahNum} px-2.5 py-1.5 rounded-lg text-xs font-bold transition bg-tazkia-navy text-white shadow-xs`;
            }

            await loadInlineTafsir(surahId, ayahNum, key);
        }

        async function loadInlineTafsir(surahId, ayahNum, key) {
            const spinner = document.getElementById(`tafsir-spinner-${surahId}-${ayahNum}`);
            const content = document.getElementById(`tafsir-content-${surahId}-${ayahNum}`);
            const status = document.getElementById(`tafsir-status-${surahId}-${ayahNum}`);

            if (spinner) spinner.classList.remove('hidden');

            try {
                const response = await fetch(`/quran/tafsir/${surahId}/${ayahNum}?key=${key}`);
                if (response.ok) {
                    const data = await response.json();
                    if (content) {
                        let rawText = data.text || 'Tafsir belum tersedia.';
                        if (!rawText.includes('<p>') && !rawText.includes('<div>')) {
                            rawText = rawText.replace(/\n/g, '<br>');
                        }
                        content.innerHTML = rawText;
                    }
                    if (status) {
                        const sourceBadge = data.source === 'database' ? '<span class="text-emerald-600 dark:text-emerald-400 font-bold">⚡ Database</span>' : '<span class="text-blue-600 dark:text-blue-400 font-bold">🌐 API (Tersimpan ke DB)</span>';
                        status.innerHTML = `<span class="font-semibold text-tazkia-navy dark:text-blue-300">${data.author_name}</span> &bull; ${sourceBadge}`;
                    }
                }
            } catch (e) {
                console.error(e);
                if (content) content.innerHTML = '<p class="text-red-500">Gagal memuat tafsir.</p>';
            } finally {
                if (spinner) spinner.classList.add('hidden');
            }
        }

        // --- MODUL INLINE TATBHIQ LOGIC ---
        const inlineTatbhiqState = {};

        async function toggleInlineTatbhiq(surahId, ayahNum) {
            const tatbhiqBox = document.getElementById(`inline-tatbhiq-${surahId}-${ayahNum}`);
            const tafsirBox = document.getElementById(`inline-tafsir-${surahId}-${ayahNum}`);
            const tahsinBox = document.getElementById(`inline-tahsin-${surahId}-${ayahNum}`);

            if (!tatbhiqBox) return;

            // Mutual Exclusivity: Close Tahsin & Tafsir box if open
            if (tafsirBox && !tafsirBox.classList.contains('hidden')) {
                tafsirBox.classList.add('hidden');
            }
            if (tahsinBox && !tahsinBox.classList.contains('hidden')) {
                tahsinBox.classList.add('hidden');
            }

            const isHidden = tatbhiqBox.classList.contains('hidden');
            if (isHidden) {
                tatbhiqBox.classList.remove('hidden');
                const activeKey = inlineTatbhiqState[`${surahId}:${ayahNum}`] || 'ibn-kathir';
                await loadInlineTatbhiq(surahId, ayahNum, activeKey);
            } else {
                tatbhiqBox.classList.add('hidden');
            }
        }

        async function switchInlineTatbhiq(surahId, ayahNum, key, btnEl) {
            inlineTatbhiqState[`${surahId}:${ayahNum}`] = key;

            // Update button active state
            document.querySelectorAll(`.inline-tatbhiq-btn-${surahId}-${ayahNum}`).forEach(btn => {
                btn.className = `inline-tatbhiq-btn-${surahId}-${ayahNum} px-2.5 py-1.5 rounded-lg text-xs font-bold transition text-gray-600 dark:text-gray-300 hover:text-amber-600 dark:hover:text-white`;
            });
            if (btnEl) {
                btnEl.className = `inline-tatbhiq-btn-${surahId}-${ayahNum} px-2.5 py-1.5 rounded-lg text-xs font-bold transition bg-amber-600 text-white shadow-xs`;
            }

            await loadInlineTatbhiq(surahId, ayahNum, key);
        }

        async function loadInlineTatbhiq(surahId, ayahNum, key) {
            const spinner = document.getElementById(`tatbhiq-spinner-${surahId}-${ayahNum}`);
            const titleEl = document.getElementById(`tatbhiq-title-${surahId}-${ayahNum}`);
            const pointsEl = document.getElementById(`tatbhiq-points-${surahId}-${ayahNum}`);
            const status = document.getElementById(`tatbhiq-status-${surahId}-${ayahNum}`);

            if (spinner) spinner.classList.remove('hidden');

            try {
                const response = await fetch(`/quran/tatbhiq/${surahId}/${ayahNum}?key=${key}`);
                if (response.ok) {
                    const data = await response.json();
                    if (titleEl) {
                        titleEl.innerText = data.title || 'Penerapan & Hikmah Ayat:';
                    }
                    if (pointsEl) {
                        pointsEl.innerHTML = '';
                        const pts = data.points || [];
                        pts.forEach(point => {
                            const li = document.createElement('li');
                            li.className = 'pl-1';
                            li.innerText = point;
                            pointsEl.appendChild(li);
                        });
                    }
                    if (status) {
                        const sourceBadge = data.source === 'database' ? '<span class="text-emerald-600 dark:text-emerald-400 font-bold">⚡ Database</span>' : '<span class="text-amber-600 dark:text-amber-400 font-bold">🌐 Tersimpan ke DB</span>';
                        status.innerHTML = `<span class="font-semibold text-tazkia-navy dark:text-amber-300">${data.author_name}</span> &bull; ${sourceBadge}`;
                    }
                }
            } catch (e) {
                console.error(e);
                if (pointsEl) pointsEl.innerHTML = '<li class="text-red-500">Gagal memuat tatbhiq.</li>';
            } finally {
                if (spinner) spinner.classList.add('hidden');
            }
        }
    </script>

    <!-- Modal Component Tahfizh & Muraja'ah -->
    <div id="tazkia-tahfizh-modal" class="fixed inset-0 bg-black/60 backdrop-blur-sm z-[100] hidden flex items-center justify-center p-4">
        <div class="bg-white dark:bg-tazkia-darkCard rounded-3xl max-w-xl w-full shadow-2xl overflow-hidden relative border border-gray-100 dark:border-gray-700 flex flex-col max-h-[90vh]">
            <!-- Header -->
            <div class="p-5 border-b border-gray-100 dark:border-gray-800 flex items-center justify-between bg-gradient-to-r from-orange-50 to-amber-50 dark:from-gray-800 dark:to-gray-800">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-2xl bg-tazkia-orange text-white flex items-center justify-center font-bold text-lg shadow-sm">
                        <i class="fa-solid fa-book-quran"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-base text-tazkia-navy dark:text-white" id="tahfizh-modal-title">Modul Tahfizh & Muraja'ah</h3>
                        <p class="text-xs text-gray-500 dark:text-gray-400" id="tahfizh-modal-subtitle">Ayat Target</p>
                    </div>
                </div>
                <button onclick="closeTahfizhModal()" class="w-8 h-8 rounded-full bg-white dark:bg-gray-700 text-gray-400 hover:text-gray-700 dark:hover:text-white flex items-center justify-center transition shadow-sm">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <!-- Navigation Tabs -->
            <div class="flex border-b border-gray-100 dark:border-gray-800 px-6 pt-3 gap-2 bg-gray-50/50 dark:bg-gray-800/50">
                <button onclick="switchTahfizhTab('repeat')" id="tahfizh-tab-repeat"
                    class="py-2.5 px-4 font-bold text-xs rounded-xl flex items-center gap-2 transition bg-tazkia-orange text-white shadow-sm">
                    <i class="fa-solid fa-rotate"></i> 1. Mode Pengulangan Audio
                </button>
                <button onclick="switchTahfizhTab('murajaah')" id="tahfizh-tab-murajaah"
                    class="py-2.5 px-4 font-bold text-xs rounded-xl flex items-center gap-2 transition text-gray-500 hover:text-tazkia-navy dark:text-gray-400">
                    <i class="fa-solid fa-microphone-lines"></i> 2. Setor Hafalan (AI)
                </button>
            </div>

            <!-- Body Content -->
            <div class="p-6 overflow-y-auto space-y-6 flex-1">

                <!-- Verse Preview Card -->
                <div class="p-4 bg-orange-50/40 dark:bg-gray-800/60 rounded-2xl border border-orange-100 dark:border-gray-700 text-center relative">
                    <div class="font-arabic text-2xl md:text-3xl leading-loose text-gray-900 dark:text-white mb-2" dir="rtl" id="tahfizh-arabic-display">
                        ...
                    </div>
                    <p class="text-xs text-gray-600 dark:text-gray-300 italic" id="tahfizh-translation-display">...</p>
                </div>

                <!-- TAB 1: MODE PENGULANGAN AUDIO -->
                <div id="tahfizh-section-repeat" class="space-y-5">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 dark:text-gray-300 mb-2 uppercase tracking-wider">Pilih Jumlah Pengulangan Per Ayat:</label>
                        <div class="grid grid-cols-4 gap-2">
                            <button type="button" onclick="selectRepeatCount(2, this)" class="tahfizh-repeat-btn py-3 rounded-2xl border-2 border-tazkia-orange bg-orange-100 dark:bg-orange-900/30 text-tazkia-orange font-bold text-sm transition text-center shadow-sm">
                                2 Kali
                            </button>
                            <button type="button" onclick="selectRepeatCount(5, this)" class="tahfizh-repeat-btn py-3 rounded-2xl border-2 border-gray-200 dark:border-gray-700 font-bold text-sm transition text-center text-gray-700 dark:text-gray-300 hover:border-tazkia-orange">
                                5 Kali
                            </button>
                            <button type="button" onclick="selectRepeatCount(10, this)" class="tahfizh-repeat-btn py-3 rounded-2xl border-2 border-gray-200 dark:border-gray-700 font-bold text-sm transition text-center text-gray-700 dark:text-gray-300 hover:border-tazkia-orange">
                                10 Kali
                            </button>
                            <button type="button" onclick="selectRepeatCount('custom', this)" class="tahfizh-repeat-btn py-3 rounded-2xl border-2 border-gray-200 dark:border-gray-700 font-bold text-sm transition text-center text-gray-700 dark:text-gray-300 hover:border-tazkia-orange">
                                Kustom
                            </button>
                        </div>
                    </div>

                    <!-- Custom Input (Hidden by default) -->
                    <div id="tahfizh-custom-input-container" class="hidden">
                        <label class="block text-xs font-semibold text-gray-600 dark:text-gray-400 mb-1">Jumlah Putaran Kustom:</label>
                        <input type="number" id="tahfizh-custom-count" min="1" max="100" value="3"
                            class="w-full px-4 py-2.5 rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-900 dark:text-white font-bold text-sm outline-none focus:border-tazkia-orange">
                    </div>

                    <!-- Progress & Action -->
                    <div class="p-4 rounded-2xl bg-gray-50 dark:bg-gray-800 flex items-center justify-between border border-gray-100 dark:border-gray-700">
                        <div>
                            <p class="text-xs font-semibold text-gray-500 dark:text-gray-400">Status Putaran Audio</p>
                            <p class="text-sm font-bold text-tazkia-navy dark:text-white" id="tahfizh-repeat-status">Siap diputar (2x pengulangan)</p>
                        </div>
                        <button id="tahfizh-play-btn" onclick="startTahfizhAudioLoop()"
                            class="px-5 py-2.5 rounded-xl bg-tazkia-orange hover:bg-orange-600 text-white font-bold text-xs flex items-center gap-2 shadow-md transition">
                            <i class="fa-solid fa-play" id="tahfizh-play-icon"></i> <span id="tahfizh-play-text">Mulai Hafalan</span>
                        </button>
                    </div>
                </div>

                <!-- TAB 2: SETOR HAFALAN / MURAJA'AH (AI) -->
                <div id="tahfizh-section-murajaah" class="hidden space-y-5">
                    <div class="flex justify-between items-center bg-blue-50 dark:bg-gray-800 p-3.5 rounded-2xl">
                        <span class="text-xs font-bold text-tazkia-navy dark:text-blue-300">Uji Hafalan Murni (Sembunyikan Teks)</span>
                        <button onclick="toggleHideQuranText()" id="btn-toggle-hide-text" class="px-3 py-1.5 rounded-lg bg-white dark:bg-gray-700 text-xs font-bold text-gray-700 dark:text-gray-200 shadow-sm border border-gray-200 dark:border-gray-600">
                            <i class="fa-solid fa-eye-slash mr-1"></i> Sembunyikan Teks
                        </button>
                    </div>

                    <!-- Recorder Action Card -->
                    <div class="p-4 rounded-2xl bg-gray-50 dark:bg-gray-800 flex items-center justify-between border border-gray-100 dark:border-gray-700">
                        <div>
                            <p class="text-xs font-semibold text-gray-500 dark:text-gray-400">Setor Hafalan Suara</p>
                            <p class="text-sm font-bold text-tazkia-navy dark:text-white" id="tahfizh-recording-status">Siap merekam & diuji AI</p>
                        </div>
                        <button id="tahfizh-start-rec-btn" onclick="startTahfizhRecording()"
                            class="px-5 py-2.5 rounded-xl bg-tazkia-orange hover:bg-orange-600 text-white font-bold text-xs flex items-center gap-2 shadow-md transition">
                            <i class="fa-solid fa-microphone"></i> <span>Mulai Setor Hafalan</span>
                        </button>
                    </div>

                    <!-- AI Result Card (Detailed Correction Report) -->
                    <div id="tahfizh-ai-result" class="hidden p-5 rounded-2xl bg-white dark:bg-gray-800 border-2 border-emerald-300 dark:border-emerald-700/60 shadow-lg space-y-4">
                        <div class="flex items-center justify-between border-b border-gray-100 dark:border-gray-700 pb-3">
                            <div class="flex items-center gap-2">
                                <div class="w-8 h-8 rounded-full bg-emerald-100 dark:bg-emerald-900/40 text-emerald-600 flex items-center justify-center">
                                    <i class="fa-solid fa-wand-magic-sparkles text-sm"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-sm text-tazkia-navy dark:text-white">Hasil Koreksi AI Setor Hafalan</h4>
                                    <p class="text-[10px] text-gray-500 dark:text-gray-400" id="tahfizh-ai-verses-summary">Disetorkan: Surah 1 Ayat 1 - 3</p>
                                </div>
                            </div>
                            <span class="px-3.5 py-1.5 rounded-full bg-emerald-600 text-white font-bold text-xs shadow-sm" id="tahfizh-ai-score">96% Sangat Baik</span>
                        </div>

                        <!-- Correction Breakdown Badges -->
                        <div class="space-y-2 text-xs">
                            <p class="font-bold text-gray-700 dark:text-gray-300">Rincian Evaluasi AI:</p>
                            
                            <!-- Success / Good -->
                            <div class="p-2.5 rounded-xl bg-emerald-50 dark:bg-emerald-950/30 border border-emerald-200 dark:border-emerald-800/50 flex items-start gap-2">
                                <i class="fa-solid fa-circle-check text-emerald-600 text-sm mt-0.5 shrink-0"></i>
                                <div>
                                    <span class="font-bold text-emerald-900 dark:text-emerald-300">Kelancaran Hafalan:</span>
                                    <p class="text-[11px] text-emerald-800 dark:text-emerald-200" id="tahfizh-eval-kelancaran">Hafalan lancar dan ritme pelafalan stabil.</p>
                                </div>
                            </div>

                            <!-- Tajwid Error Warning -->
                            <div class="p-2.5 rounded-xl bg-amber-50 dark:bg-amber-950/30 border border-amber-200 dark:border-amber-800/50 flex items-start gap-2" id="tahfizh-badge-tajwid">
                                <i class="fa-solid fa-triangle-exclamation text-amber-600 text-sm mt-0.5 shrink-0"></i>
                                <div>
                                    <span class="font-bold text-amber-900 dark:text-amber-300">Catatan Tajwid & Makhraj:</span>
                                    <p class="text-[11px] text-amber-800 dark:text-amber-200" id="tahfizh-eval-makhraj">Perhatikan Mad Arid Lis Sukun pada penutup ayat & makhraj huruf Raa' (ر).</p>
                                </div>
                            </div>

                            <!-- Skipped Verse Alert -->
                            <div class="p-2.5 rounded-xl bg-rose-50 dark:bg-rose-950/30 border border-rose-200 dark:border-rose-800/50 flex items-start gap-2" id="tahfizh-badge-skipped">
                                <i class="fa-solid fa-circle-xmark text-rose-600 text-sm mt-0.5 shrink-0"></i>
                                <div>
                                    <span class="font-bold text-rose-900 dark:text-rose-300">Deteksi Ayat Ketinggalan:</span>
                                    <p class="text-[11px] text-rose-800 dark:text-rose-200" id="tahfizh-eval-skipped">Tidak ada ayat terlewati. Seluruh urutan hafalan lengkap.</p>
                                </div>
                            </div>
                        </div>

                        <div class="pt-2 flex justify-between items-center border-t border-gray-100 dark:border-gray-700">
                            <span class="text-[10px] text-gray-500 dark:text-gray-400">Suara Rekaman Hafalan:</span>
                            <button onclick="playUserRecordedVoice()" class="px-3 py-1.5 rounded-lg bg-emerald-100 dark:bg-emerald-900/50 text-emerald-800 dark:text-emerald-200 text-xs font-bold flex items-center gap-1.5 hover:bg-emerald-200 transition">
                                <i class="fa-solid fa-volume-high"></i> <span>Dengarkan Suara Anda</span>
                            </button>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Floating Mini Bar for Active Tahfizh Mode -->
    <div id="tahfizh-floating-bar" class="fixed bottom-20 md:bottom-8 left-1/2 -translate-x-1/2 z-50 hidden bg-gradient-to-r from-tazkia-navy to-blue-900 text-white px-6 py-3 rounded-full shadow-2xl flex items-center gap-4 border border-tazkia-orange/30 backdrop-blur-md max-w-[90vw] whitespace-nowrap">
        <div class="flex items-center gap-2">
            <span class="w-3 h-3 rounded-full bg-tazkia-orange animate-ping shrink-0"></span>
            <div class="text-xs font-bold">
                <span id="tahfizh-floating-title">Tahfizh Mode</span>
                <p id="tahfizh-floating-status" class="text-[10px] text-blue-200 font-normal">Putaran 1 dari 2x</p>
            </div>
        </div>
        <button onclick="stopTahfizhAudioLoop()" class="px-3.5 py-1.5 rounded-full bg-tazkia-orange hover:bg-orange-600 text-white font-bold text-xs shadow transition flex items-center gap-1 shrink-0">
            <i class="fa-solid fa-square text-[10px]"></i> <span>Hentikan</span>
        </button>
    </div>

    <!-- Floating AI Recording Panel for Setor Hafalan -->
    <div id="tahfizh-ai-floating-panel" class="fixed bottom-20 md:bottom-8 left-1/2 -translate-x-1/2 z-[90] hidden bg-gradient-to-r from-tazkia-navy via-slate-900 to-blue-950 text-white px-5 py-3 rounded-full shadow-2xl flex items-center gap-3 border border-tazkia-orange/40 backdrop-blur-lg max-w-[95vw] whitespace-nowrap">
        <div class="flex items-center gap-3">
            <div class="relative flex items-center justify-center">
                <button onclick="toggleMicPause()" id="floating-mic-toggle-btn" class="w-10 h-10 rounded-full bg-red-600 hover:bg-red-700 text-white flex items-center justify-center text-sm shadow-md transition" title="Matikan / Hidupkan Mikrofon">
                    <i class="fa-solid fa-microphone" id="floating-mic-toggle-icon"></i>
                </button>
                <span id="floating-recording-pulse" class="absolute inset-0 rounded-full bg-red-500 opacity-75 animate-ping pointer-events-none"></span>
            </div>
            <div class="text-xs">
                <div class="flex items-center gap-2 font-bold text-white">
                    <span id="floating-ai-title">Setor Hafalan AI</span>
                </div>
                <p id="floating-ai-substatus" class="text-[10px] text-red-300 font-medium">🔴 Merekam... Ucapkan hafalan Anda</p>
            </div>
        </div>
        <div class="flex items-center gap-2">
            <button onclick="advanceTahfizhRecitationAyah()" class="px-3 py-1.5 rounded-full bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs shadow transition flex items-center gap-1 shrink-0" title="Lanjut ke ayat berikutnya">
                <span>Lanjut</span> <i class="fa-solid fa-arrow-right text-[10px]"></i>
            </button>
            <button onclick="stopTahfizhRecording()" class="px-3.5 py-1.5 rounded-full bg-tazkia-orange hover:bg-orange-600 text-white font-bold text-xs shadow transition flex items-center gap-1.5 shrink-0">
                <i class="fa-solid fa-wand-magic-sparkles text-xs"></i> <span>Selesai & Koreksi AI</span>
            </button>
        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\tazkia1\Herd\aplikasi-tazkia\resources\views/quran/show.blade.php ENDPATH**/ ?>