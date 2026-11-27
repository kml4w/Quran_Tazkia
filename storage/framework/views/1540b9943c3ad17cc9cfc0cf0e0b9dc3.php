

<?php $__env->startSection('content'); ?>
<div class="max-w-4xl mx-auto px-3 sm:px-4 md:px-6 py-4 md:py-6 space-y-4 md:space-y-6">

    <!-- ===== STICKY TOP NAV BAR ===== -->
    <div class="sticky top-[64px] z-40 flex flex-col gap-2 bg-white/95 dark:bg-tazkia-darkCard/95 backdrop-blur-md p-3 sm:p-4 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700">
        <!-- Row 1: Back + Title + Mic Status -->
        <div class="flex items-center justify-between gap-3">
            <div class="flex items-center gap-2.5">
                <a href="<?php echo e(route('quran.show', $surahId)); ?>" class="w-9 h-9 rounded-xl bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300 hover:bg-tazkia-navy hover:text-white transition-all flex items-center justify-center shrink-0" title="Kembali ke Surah">
                    <i class="fa-solid fa-arrow-left text-sm"></i>
                </a>
                <div>
                    <h1 class="font-bold text-sm sm:text-base text-tazkia-navy dark:text-white flex items-center gap-1.5">
                        <i class="fa-solid fa-microphone text-emerald-600 dark:text-emerald-400 text-sm"></i> Setor Hafalan Interaktif
                    </h1>
                    <p class="text-[11px] text-gray-500 dark:text-gray-400"><?php echo e($surah['name_latin'] ?? ('Surah '.$surahId)); ?> (<?php echo e($surah['name_arabic'] ?? ''); ?>) &bull; Mode Membaca</p>
                </div>
            </div>
            <span id="badge-mic-status" class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-300">
                <span id="mic-status-dot" class="w-2 h-2 rounded-full bg-gray-400"></span>
                <span id="mic-status-text" class="hidden sm:inline">Mikrofon Inaktif</span>
            </span>
        </div>
        <!-- Row 2: Surah & Halaman Navigator -->
        <div class="flex items-center gap-2 flex-wrap">
            <!-- Surah Dropdown -->
            <div class="relative z-[60]">
                <button onclick="toggleSetoranSurahDropdown()" id="setor-surah-btn" class="bg-white dark:bg-tazkia-darkCard text-gray-700 dark:text-gray-200 font-semibold py-1.5 px-3 rounded-lg text-xs flex items-center gap-2 shadow-sm border border-gray-200 dark:border-gray-700 min-w-[120px]">
                    <i class="fa-solid fa-book-quran text-emerald-500 text-[10px]"></i>
                    <span id="setor-surah-label"><?php echo e($surah['name_latin'] ?? 'Surah '.$surahId); ?></span>
                    <i id="setor-surah-icon" class="fa-solid fa-chevron-down text-[10px] transition-transform duration-300 ml-auto"></i>
                </button>
                <div id="setor-surah-dropdown" class="hidden absolute left-0 mt-1 bg-white dark:bg-tazkia-darkCard rounded-xl shadow-xl border border-gray-200 dark:border-gray-700 z-50 p-2 max-h-[50vh] overflow-y-auto w-64">
                    <input type="text" id="setor-surah-search" placeholder="Cari Surah..." class="w-full px-2 py-1.5 bg-gray-50 dark:bg-gray-800 rounded-lg text-xs outline-none mb-2 border border-gray-200 dark:border-gray-700" oninput="filterSetoranSurahList(this.value)">
                    <div id="setor-surah-list" class="space-y-1"><div class="text-center text-xs text-gray-400 py-4">Memuat...</div></div>
                </div>
            </div>
            <!-- Halaman Dropdown -->
            <div class="relative z-[50]">
                <button onclick="toggleSetoranHalamanDropdown()" id="setor-halaman-btn" class="bg-white dark:bg-tazkia-darkCard text-gray-700 dark:text-gray-200 font-semibold py-1.5 px-3 rounded-lg text-xs flex items-center gap-2 shadow-sm border border-gray-200 dark:border-gray-700">
                    <i class="fa-solid fa-file-lines text-blue-400 text-[10px]"></i>
                    <span id="setor-halaman-label">Hal. <?php echo e($pageData['page'] ?? 1); ?></span>
                    <i id="setor-halaman-icon" class="fa-solid fa-chevron-down text-[10px] transition-transform duration-300"></i>
                </button>
                <div id="setor-halaman-dropdown" class="hidden absolute left-0 mt-1 bg-white dark:bg-tazkia-darkCard rounded-xl shadow-xl border border-gray-200 dark:border-gray-700 z-50 p-3 max-h-[40vh] overflow-y-auto w-52">
                    <p class="text-[10px] text-gray-500 mb-2 font-semibold">Navigasi Halaman Mushaf</p>
                    <div id="setor-halaman-list" class="grid grid-cols-4 gap-1">
                        <?php if(isset($allPagesMapping) && count($allPagesMapping) > 0): ?>
                            <?php for($p = 1; $p <= 604; $p++): ?>
                                <?php if(isset($allPagesMapping[$p])): ?>
                                    <?php
                                        $targetSurah = $allPagesMapping[$p]['surah'];
                                        $targetAyah = $allPagesMapping[$p]['ayah'];
                                        $isActive = ($pageData['page'] ?? 1) == $p;
                                    ?>
                                    <a href="<?php echo e(route('quran.setor-hafalan', [$targetSurah, $targetAyah])); ?>" 
                                       class="text-center py-1 px-1 rounded-lg text-xs font-semibold <?php echo e($isActive ? 'bg-tazkia-navy text-white' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-800'); ?> transition" 
                                       title="Mulai dari Surah <?php echo e($targetSurah); ?> Ayat <?php echo e($targetAyah); ?>">
                                        <?php echo e($p); ?>

                                    </a>
                                <?php endif; ?>
                            <?php endfor; ?>
                        <?php else: ?>
                            <a href="#" class="text-center py-1 px-1 rounded-lg text-xs font-semibold bg-tazkia-navy text-white transition"><?php echo e($pageData['page'] ?? 1); ?></a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <!-- Ayat Badge -->
            <div class="ml-auto">
                <div id="active-verse-badge" class="px-2.5 py-1 rounded-xl bg-blue-50 dark:bg-gray-800 border border-blue-100 dark:border-gray-700 text-[11px] font-semibold text-tazkia-navy dark:text-blue-300 flex items-center gap-1">
                    <i class="fa-solid fa-bullseye text-tazkia-orange"></i>
                    Ayat <span id="current-focus-ayat"><?php echo e($startAyah); ?></span> / <?php echo e(count($allVerses)); ?>

                </div>
            </div>
        </div>
    </div>

    <!-- HTTP Warning -->
    <div id="http-mic-warning" class="hidden p-4 rounded-2xl bg-amber-50 dark:bg-amber-950/50 border border-amber-200 dark:border-amber-800 text-amber-900 dark:text-amber-200 text-xs space-y-2">
        <div class="flex items-start gap-3">
            <i class="fa-solid fa-triangle-exclamation text-amber-500 text-xl mt-0.5 shrink-0"></i>
            <div><h4 class="font-bold text-sm">Akses Mikrofon Diblokir Browser</h4><p>Jalankan <code class="bg-amber-100 dark:bg-amber-900/60 px-1 rounded font-mono">herd secure</code> lalu buka <strong>https://aplikasi-tazkia.test</strong></p></div>
        </div>
    </div>

    <!-- ===== MAIN CONTROL CARD ===== -->
    <div class="bg-white dark:bg-tazkia-darkCard rounded-2xl sm:rounded-3xl p-4 sm:p-6 shadow-sm border border-gray-100 dark:border-gray-700">
        <div class="flex items-start gap-3 sm:gap-4 w-full">
            <button id="btn-toggle-mic" onclick="toggleSetoranRecording()" class="shrink-0 w-16 h-16 sm:w-20 sm:h-20 rounded-2xl bg-gradient-to-tr from-emerald-600 to-teal-500 hover:from-emerald-500 hover:to-teal-400 text-white shadow-md shadow-emerald-500/20 flex flex-col items-center justify-center gap-1 transition-all duration-300 transform active:scale-95 group">
                <i id="mic-btn-icon" class="fa-solid fa-microphone text-xl sm:text-2xl group-hover:scale-110 transition-transform"></i>
                <span id="mic-btn-label" class="text-[10px] sm:text-xs font-bold">Mulai Setor</span>
            </button>
            <div class="space-y-1.5 flex-1 min-w-0">
                <h3 id="setor-instruction-title" class="font-bold text-xs sm:text-sm md:text-base text-tazkia-navy dark:text-white">Setoran Suara Real-Time (Mode Membaca)</h3>
                <p id="setor-instruction-desc" class="text-[11px] sm:text-xs text-gray-500 dark:text-gray-400 leading-relaxed">Klik <strong>Mulai Setor</strong>. Layar scroll ke ayat pilihan. Lafalkan bacaan, kata terbuka otomatis!</p>
                <div class="flex flex-wrap items-center gap-2 pt-1">
                    <button onclick="simulateVoiceRecitation()" id="btn-simulate-voice" class="px-2.5 py-1 rounded-xl bg-emerald-100 dark:bg-emerald-900/50 text-emerald-800 dark:text-emerald-300 text-[11px] font-semibold hover:bg-emerald-200 transition flex items-center gap-1">
                        <i class="fa-solid fa-wand-magic-sparkles text-emerald-600"></i> Simulasi
                    </button>
                    <button onclick="manualRevealAllToggle()" id="btn-manual-reveal" class="px-2.5 py-1 rounded-xl bg-gray-100 dark:bg-gray-800 text-[11px] font-medium text-gray-600 dark:text-gray-300 hover:bg-gray-200 transition flex items-center gap-1">
                        <i class="fa-solid fa-eye" id="manual-reveal-icon"></i>
                        <span id="manual-reveal-text">Intip</span>
                    </button>
                    <div id="stop-btn-wrapper" class="hidden">
                        <button onclick="stopSetoran()" class="px-3 py-1 rounded-xl bg-red-100 dark:bg-red-900/50 text-red-800 dark:text-red-300 text-[11px] font-semibold hover:bg-red-200 transition flex items-center gap-1.5">
                            <i class="fa-solid fa-stop text-red-600"></i> Stop &amp; Lihat Hasil
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <!-- Live Transcript Panel -->
        <div id="live-speech-preview" class="hidden mt-4 p-3 bg-emerald-50 dark:bg-gray-800 rounded-xl border border-emerald-200 dark:border-gray-700">
            <div class="flex items-center gap-2 mb-2">
                <span class="w-2 h-2 rounded-full bg-red-500 animate-ping shrink-0"></span>
                <span class="text-[10px] font-bold text-red-600 dark:text-red-400 uppercase tracking-wide">Mendengarkan</span>
                <span id="live-timer" class="ml-auto text-[10px] font-mono text-gray-500 dark:text-gray-400">00:00</span>
            </div>
            <div id="live-transcript-final" class="font-arabic text-right text-emerald-800 dark:text-emerald-300 font-bold text-sm mb-1 min-h-[1.5rem]" dir="rtl"></div>
            <div id="live-transcript-interim" class="font-arabic text-right text-gray-500 dark:text-gray-400 text-xs italic min-h-[1rem]" dir="rtl"></div>
        </div>
    </div>

    <!-- ===== TAJWID LEGEND ===== -->
    <div class="bg-white dark:bg-tazkia-darkCard rounded-2xl p-3 sm:p-4 shadow-sm border border-gray-100 dark:border-gray-700 flex flex-wrap items-center justify-between gap-2 text-[11px] sm:text-xs">
        <span class="font-bold text-gray-700 dark:text-gray-300 flex items-center gap-1"><i class="fa-solid fa-palette text-emerald-600"></i> Evaluasi Kata:</span>
        <div class="flex flex-wrap items-center gap-2 sm:gap-4">
            <span class="flex items-center gap-1 text-green-700 dark:text-green-400 font-bold"><span class="w-2.5 h-2.5 rounded-full bg-green-500 inline-block"></span> Hijau (Sempurna)</span>
            <span class="flex items-center gap-1 text-red-700 dark:text-red-400 font-bold"><span class="w-2.5 h-2.5 rounded-full bg-red-500 inline-block"></span> Merah (Kurang Tepat)</span>
            <span class="flex items-center gap-1 text-amber-700 dark:text-amber-400 font-bold"><span class="w-2.5 h-2.5 rounded-full bg-amber-500 inline-block"></span> Kuning (Mad)</span>
            <span class="flex items-center gap-1 text-blue-700 dark:text-blue-400 font-bold"><span class="w-2.5 h-2.5 rounded-full bg-blue-500 inline-block"></span> Biru (Ghunnah)</span>
        </div>
    </div>

    <!-- ===== MUSHAF DISPLAY ===== -->
    <div id="mushaf-reading-box" class="w-full flex justify-center mt-4 sm:mt-6 transition-all duration-300">
        <!-- Include Mushaf Page Component for Setoran (uses dedicated setoran page component) -->
        <?php echo $__env->make('quran._setoran_page', ['pageData' => $pageData], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    </div>

    <!-- ===== SUMMARY CARD ===== -->
    <div id="setoran-summary-card" class="hidden bg-white dark:bg-tazkia-darkCard rounded-3xl p-6 md:p-8 shadow-sm border border-gray-100 dark:border-gray-700 space-y-6">
        <div class="flex items-center justify-between border-b border-gray-100 dark:border-gray-700 pb-4">
            <h3 class="font-bold text-base md:text-lg text-tazkia-navy dark:text-white flex items-center gap-2"><i class="fa-solid fa-award text-amber-500"></i> Ringkasan Setoran Hafalan</h3>
            <span id="summary-score-badge" class="px-4 py-1.5 rounded-full bg-emerald-100 dark:bg-emerald-900/50 text-emerald-800 dark:text-emerald-300 font-bold text-sm">Kelancaran: --%</span>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-center">
            <div class="p-4 rounded-2xl bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-100 dark:border-emerald-900"><div id="stat-total-verses" class="text-2xl font-bold text-emerald-700 dark:text-emerald-400">0</div><div class="text-xs text-gray-500 mt-1">Ayat Tersetor</div></div>
            <div class="p-4 rounded-2xl bg-blue-50 dark:bg-blue-950/40 border border-blue-100 dark:border-blue-900"><div id="stat-total-words" class="text-2xl font-bold text-blue-700 dark:text-blue-400">0</div><div class="text-xs text-gray-500 mt-1">Kata Terbuka</div></div>
            <div class="p-4 rounded-2xl bg-green-50 dark:bg-green-950/40 border border-green-100 dark:border-green-900"><div id="stat-correct-words" class="text-2xl font-bold text-green-700 dark:text-green-400">0</div><div class="text-xs text-gray-500 mt-1">Kata Benar</div></div>
            <div class="p-4 rounded-2xl bg-amber-50 dark:bg-amber-950/40 border border-amber-100 dark:border-amber-900"><div id="stat-duration" class="text-2xl font-bold text-amber-700 dark:text-amber-400">00:00</div><div class="text-xs text-gray-500 mt-1">Durasi Setoran</div></div>
        </div>
        <div class="space-y-2">
            <h4 class="font-bold text-sm text-gray-700 dark:text-gray-300 flex items-center gap-2"><i class="fa-solid fa-scroll text-amber-500"></i> Transkrip Hafalan:</h4>
            <div id="summary-transcript" class="p-4 bg-gray-50 dark:bg-gray-800/60 rounded-xl font-arabic text-right text-base text-gray-800 dark:text-gray-200 leading-loose min-h-[3rem] border border-gray-100 dark:border-gray-700" dir="rtl">&#x2014;</div>
        </div>
        <div id="tajwid-feedback-msg" class="p-3 rounded-xl bg-blue-50 dark:bg-blue-950/40 border border-blue-100 dark:border-blue-900 text-xs text-blue-800 dark:text-blue-300 hidden">
            <i class="fa-solid fa-info-circle mr-1"></i><span id="tajwid-feedback-text"></span>
        </div>
        <div class="flex items-center justify-end gap-3 pt-2">
            <button onclick="resetSetoranState()" class="px-5 py-2.5 rounded-xl bg-tazkia-navy text-white font-semibold text-xs hover:bg-opacity-90 transition"><i class="fa-solid fa-rotate-right mr-1"></i> Ulangi Setoran</button>
        </div>
    </div>
</div>

<script>
    const surahId = <?php echo e($surahId); ?>;
    const startAyah = <?php echo e($startAyah); ?>;
    const allVersesData = <?php echo json_encode($allVerses, 15, 512) ?>;
    const surahListUrl = '<?php echo e(route("quran.setor-hafalan.surahs")); ?>';
    const setoranBase = '<?php echo e(url("/quran/setor-hafalan")); ?>';
    const fuzzyMatchUrl = '<?php echo e(route("quran.setor-hafalan.fuzzy-match")); ?>';
    const csrfToken = '<?php echo e(csrf_token()); ?>';
    // ─── State ──────────────────────────────────────────────────────────────────
    let isMicActive = false, recognition = null, currentAyahIndex = 0;
    let revealedWordsCount = 0, correctWordsCount = 0, isManualPeek = false;
    let timerInterval = null, secondsElapsed = 0, micStream = null;
    let finalTranscript = '', surahListCache = null;
    let soundEndTimer = null, restartDebounce = null;
    // Words already opened via interim (to avoid double-processing)
    const interimRevealedWords = new Set();

    // ─── Arabic Text Normalization ───────────────────────────────────────────────
    /**
     * Full normalization for comparison:
     * - Strip all diacritics (harakat, shadda, sukun, etc.)
     * - Normalize Alif variants (أ إ آ ء أ) → ا
     * - Normalize Ya variants (ى) → ي
     * - Normalize Ta Marbutah (ة) → ه
     * - Normalize Waw with hamza (ؤ) → و
     * - Collapse repeated mad letters (جووووع → جوع, يييي → ي)
     * - Strip tatweel (kashida ـ)
     */
    function normalizeArabic(s) {
        if (!s) return '';
        return s
            // Remove diacritics U+064B–U+065F + U+0670 (superscript alif)
            .replace(/[\u064B-\u065F\u0670]/g, '')
            // Remove tatweel (kashida)
            .replace(/\u0640/g, '')
            // Alif variants → plain alif
            .replace(/[\u0623\u0625\u0622\u0621\u0624\u0626]/g, '\u0627')
            // Alef Wasla → alif
            .replace(/\u0671/g, '\u0627')
            // Ta Marbutah → Ha
            .replace(/\u0629/g, '\u0647')
            // Alef Maqsura → Ya
            .replace(/\u0649/g, '\u064A')
            // Waw with Hamza → Waw
            .replace(/\u0624/g, '\u0648')
            // Collapse 3+ identical chars down to 2 (handles mad repetitions from STT)
            .replace(/(.)\1{2,}/g, '$1$1')
            .trim();
    }

    // ─── Similarity Algorithms ───────────────────────────────────────────────────
    /**
     * Levenshtein distance → similarity score [0..1]
     */
    function levenshteinSimilarity(a, b) {
        if (!a || !b) return 0;
        if (a === b) return 1;
        const la = a.length, lb = b.length;
        if (la === 0) return 0;
        if (lb === 0) return 0;
        // Build matrix
        const dp = Array.from({ length: la + 1 }, (_, i) =>
            Array.from({ length: lb + 1 }, (_, j) => (i === 0 ? j : j === 0 ? i : 0))
        );
        for (let i = 1; i <= la; i++) {
            for (let j = 1; j <= lb; j++) {
                dp[i][j] = a[i - 1] === b[j - 1]
                    ? dp[i - 1][j - 1]
                    : 1 + Math.min(dp[i - 1][j], dp[i][j - 1], dp[i - 1][j - 1]);
            }
        }
        const dist = dp[la][lb];
        return 1 - dist / Math.max(la, lb);
    }

    /**
     * Dice's Coefficient using character bigrams — good for short Arabic words
     */
    function diceSimilarity(a, b) {
        if (!a || !b) return 0;
        if (a === b) return 1;
        if (a.length < 2 || b.length < 2) return a[0] === b[0] ? 0.5 : 0;
        const bigramSet = (str) => {
            const set = new Map();
            for (let i = 0; i < str.length - 1; i++) {
                const bg = str[i] + str[i + 1];
                set.set(bg, (set.get(bg) || 0) + 1);
            }
            return set;
        };
        const bgA = bigramSet(a), bgB = bigramSet(b);
        let intersection = 0;
        for (const [bg, cnt] of bgA) {
            if (bgB.has(bg)) intersection += Math.min(cnt, bgB.get(bg));
        }
        return (2 * intersection) / (a.length - 1 + b.length - 1);
    }

    /**
     * Combined fuzzy score: max of Levenshtein & Dice
     * If one string contains the other → high score bonus
     */
    function fuzzyScore(a, b) {
        if (!a || !b) return 0;
        const na = normalizeArabic(a), nb = normalizeArabic(b);
        if (na === nb) return 1;
        // Containment bonus
        if (na.includes(nb) || nb.includes(na)) return 0.88;
        const lev = levenshteinSimilarity(na, nb);
        const dice = diceSimilarity(na, nb);
        return Math.max(lev, dice);
    }

    // ─── SpeechGrammarList ───────────────────────────────────────────────────────
    /**
     * Build a JSGF grammar from words of the current and next ayah.
     * This hints the STT engine to prioritize these specific Arabic words.
     */
    function buildGrammarForCurrentAyah() {
        const SGL = window.SpeechGrammarList || window.webkitSpeechGrammarList;
        if (!SGL || !recognition) return;

        const words = [];
        // Current ayah
        const cur = allVersesData[currentAyahIndex];
        if (cur && cur.arabic) {
            normalizeArabic(cur.arabic).split(/\s+/).filter(w => w).forEach(w => words.push(w));
        }
        // Next ayah for context
        const nxt = allVersesData[currentAyahIndex + 1];
        if (nxt && nxt.arabic) {
            normalizeArabic(nxt.arabic).split(/\s+/).filter(w => w).forEach(w => words.push(w));
        }

        if (!words.length) return;

        const grammar = '#JSGF V1.0 encoding UTF-8; grammar quran; public <quran> = ' +
            words.map(w => w.replace(/[;=|*+?{}[\]()^$\\]/g, '')).join(' | ') + ' ;';
        try {
            const list = new SGL();
            list.addFromString(grammar, 1.0);
            recognition.grammars = list;
        } catch (e) {
            // SpeechGrammarList may be unsupported in some builds — fail silently
        }
    }

    // ─── Speech Engine ───────────────────────────────────────────────────────────
    function initSpeechEngine() {
        const SR = window.SpeechRecognition || window.webkitSpeechRecognition;
        if (!SR) return;

        recognition = new SR();
        recognition.lang = 'ar-SA';
        recognition.continuous = true;
        recognition.interimResults = true;
        recognition.maxAlternatives = 3; // Get top 3 hypotheses for better matching

        recognition.onsoundstart = () => {
            // Cancel any pending "sound ended" timeout
            if (soundEndTimer) { clearTimeout(soundEndTimer); soundEndTimer = null; }
        };

        recognition.onsoundend = () => {
            // Don't stop immediately — user may be taking a breath (wakaf)
            // Wait 2.5s before deciding sound truly ended
            soundEndTimer = setTimeout(() => {
                if (isMicActive && finalTranscript) {
                    // Push final processing of any accumulated transcript
                    processFinalEvaluation(finalTranscript);
                }
            }, 2500);
        };

        recognition.onresult = (e) => {
            let interim = '';
            for (let i = e.resultIndex; i < e.results.length; i++) {
                if (e.results[i].isFinal) {
                    // Collect all alternatives for better matching
                    const alts = [];
                    for (let k = 0; k < e.results[i].length; k++) {
                        alts.push(e.results[i][k].transcript);
                    }
                    finalTranscript += alts[0] + ' ';
                    // Process final with all alternatives
                    processFinalEvaluation(alts.join(' '));
                } else {
                    // Best interim hypothesis
                    interim = e.results[i][0].transcript;
                }
            }
            updateTranscriptPanel(finalTranscript, interim);
            // Interim: fast reveal (lower threshold, don't color yet)
            if (interim) processInterimMatch(interim);
        };

        recognition.onerror = (e) => {
            if (e.error === 'not-allowed') alert('Izin mikrofon ditolak. Pastikan Anda menggunakan HTTPS.');
            // network/no-speech errors — silently ignore, onend will restart
        };

        recognition.onend = () => {
            if (isMicActive) {
                // Debounce restart to avoid rapid restart loop
                if (restartDebounce) clearTimeout(restartDebounce);
                restartDebounce = setTimeout(() => {
                    try {
                        buildGrammarForCurrentAyah(); // Refresh grammar for current ayah
                        recognition.start();
                    } catch (e) { /* already started */ }
                }, 300);
            }
        };
    }

    // ─── Interim Matching (Fast / Blur Reveal) ───────────────────────────────────
    /**
     * Quick client-side match for interim results.
     * Lower threshold (0.55) — just opens the blur, no color assigned yet.
     */
    function processInterimMatch(spokenText) {
        if (!isMicActive || currentAyahIndex >= allVersesData.length) return;
        const cs = normalizeArabic(spokenText);
        if (!cs) return;
        const sw = cs.split(/\s+/).filter(w => w.length > 0);
        const curAyah = allVersesData[currentAyahIndex].ayah;

        document.querySelectorAll('.mushaf-word[data-ayah="' + curAyah + '"]').forEach(el => {
            if (el.classList.contains('word-revealed')) return;
            const wordId = el.getAttribute('data-word-id') || el.dataset.wordId || el.id;
            if (interimRevealedWords.has(el)) return;
            const cw = normalizeArabic(el.getAttribute('data-clean-word') || el.getAttribute('data-word-text') || '');
            if (!cw || cw.length < 2) return;

            // Quick check: direct include or best fuzzy against each spoken word
            let best = cs.includes(cw) ? 0.88 : 0;
            if (!best) sw.forEach(s => { const sc = fuzzyScore(cw, s); if (sc > best) best = sc; });

            if (best >= 0.55) {
                // Reveal blur immediately — color will be set by final processing
                revealWordToken(el, null, 'Mendengarkan...');
                interimRevealedWords.add(el);
                revealedWordsCount++;
            }
        });
    }

    // ─── Final Evaluation (Accurate / Color) ────────────────────────────────────
    /**
     * Accurate server-backed evaluation on final transcript.
     * Uses higher threshold + tajwid color classification.
     * Also checks for verse advancement.
     */
    function processFinalEvaluation(spokenText) {
        if (!isMicActive || currentAyahIndex >= allVersesData.length) return;
        const cs = normalizeArabic(spokenText);
        if (!cs) return;
        const sw = cs.split(/\s+/).filter(w => w.length > 0);

        // Check if user has moved to next verse
        if (currentAyahIndex < allVersesData.length - 1) {
            const nAyah = allVersesData[currentAyahIndex + 1].ayah;
            let nMatch = false;
            document.querySelectorAll('.mushaf-word[data-ayah="' + nAyah + '"]').forEach(el => {
                const cw = normalizeArabic(el.getAttribute('data-clean-word') || '');
                if (cw && cw.length > 2) {
                    const sc = cs.includes(cw) ? 0.88 : Math.max(...sw.map(s => fuzzyScore(cw, s)), 0);
                    if (sc >= 0.70) nMatch = true;
                }
            });
            if (nMatch) { advanceToNextVerse(); return processFinalEvaluation(spokenText); }
        }

        const curAyah = allVersesData[currentAyahIndex].ayah;
        document.querySelectorAll('.mushaf-word[data-ayah="' + curAyah + '"]').forEach((el, wi) => {
            const cw = normalizeArabic(el.getAttribute('data-clean-word') || el.getAttribute('data-word-text') || '');
            if (!cw) return;
            const ow = el.getAttribute('data-word-text') || '';

            let best = cs.includes(cw) ? 0.95 : 0;
            if (!best) sw.forEach(s => { const sc = fuzzyScore(cw, s); if (sc > best) best = sc; });

            // Final threshold: 0.75 for "correct" classification
            if (best >= 0.75) {
                let cc, note;
                // Tajwid color classification
                const hasGhunnah = /[\u0646\u0645]\u0651/.test(ow) || ow.includes('\u0627\u0644\u0644\u064E\u0651\u0647');
                const hasMad = /[\u0627\u0648\u064A]{2}/.test(ow) || /\u0670/.test(ow);
                if (hasGhunnah) {
                    cc = 'text-blue-600 dark:text-blue-400 font-bold'; note = 'Ghunnah (Biru)';
                } else if (hasMad) {
                    cc = 'text-amber-600 dark:text-amber-400 font-bold'; note = 'Mad (Kuning)';
                } else {
                    cc = 'text-green-600 dark:text-green-400 font-bold'; note = 'Sempurna (Hijau)';
                }
                correctWordsCount++;
                // If already interim-revealed (no color yet), just apply color
                if (el.classList.contains('word-revealed')) {
                    applyWordColor(el, cc, note);
                } else {
                    revealWordToken(el, cc, note);
                    revealedWordsCount++;
                    interimRevealedWords.add(el);
                }
            } else if (best >= 0.55 && best < 0.75) {
                // Partially heard — yellow warning
                const cc = 'text-amber-600 dark:text-amber-400 font-bold';
                if (el.classList.contains('word-revealed')) {
                    applyWordColor(el, cc, 'Kurang Tepat (Kuning)');
                } else {
                    revealWordToken(el, cc, 'Kurang Tepat (Kuning)');
                    revealedWordsCount++;
                    interimRevealedWords.add(el);
                }
            } else if (best >= 0.40) {
                // Low confidence — red
                const cc = 'text-red-600 dark:text-red-400 font-bold bg-red-50 dark:bg-red-950/60 px-1 rounded';
                if (el.classList.contains('word-revealed')) {
                    applyWordColor(el, cc, 'Kurang Tepat (Merah)');
                } else {
                    revealWordToken(el, cc, 'Kurang Tepat (Merah)');
                    revealedWordsCount++;
                    interimRevealedWords.add(el);
                }
            }
        });

        // If all words in current verse revealed → auto-advance
        if (document.querySelectorAll('.mushaf-word[data-ayah="' + curAyah + '"]:not(.word-revealed)').length === 0) {
            advanceToNextVerse();
        }
    }

    // ─── Word Token Helpers ──────────────────────────────────────────────────────
    function applyWordColor(el, cc, note) {
        // Remove any previously applied color classes
        el.classList.remove(
            'text-green-600', 'dark:text-green-400',
            'text-amber-600', 'dark:text-amber-400',
            'text-red-600', 'dark:text-red-400',
            'text-blue-600', 'dark:text-blue-400',
            'bg-red-50', 'dark:bg-red-950/60', 'px-1', 'rounded'
        );
        if (cc) cc.split(' ').forEach(c => { if (c) el.classList.add(c); });
        if (note) el.setAttribute('title', note);
    }

    function revealWordToken(el, cc, note) {
        el.classList.add('word-revealed');
        el.classList.remove('blur-[6px]', 'opacity-0', 'select-none', 'text-transparent', 'bg-gray-200', 'dark:bg-gray-700', 'rounded-md');
        applyWordColor(el, cc, note);
        el.classList.add('scale-105', 'transition-all', 'duration-300');
        setTimeout(() => el.classList.remove('scale-105'), 1000);
    }

    // ─── Verse Navigation ────────────────────────────────────────────────────────
    function advanceToNextVerse() {
        if (currentAyahIndex < allVersesData.length - 1) {
            currentAyahIndex++;
            interimRevealedWords.clear(); // Reset interim set for new verse
            updateFocusAyahBadge();
            buildGrammarForCurrentAyah(); // Update grammar to new ayah context
            const nNum = allVersesData[currentAyahIndex].ayah;
            document.querySelectorAll('.verse-block').forEach(vb =>
                vb.classList.remove('bg-amber-50/60', 'dark:bg-amber-950/40', 'ring-2', 'ring-amber-400/80'));
            const nb = document.getElementById('verse-block-' + nNum);
            if (nb) {
                nb.classList.add('bg-amber-50/60', 'dark:bg-amber-950/40', 'ring-2', 'ring-amber-400/80');
                nb.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        } else {
            stopSetoran();
        }
    }

    // ─── Init / Helpers ──────────────────────────────────────────────────────────
    function initActiveIndex() {
        const i = allVersesData.findIndex(v => v.ayah == startAyah);
        currentAyahIndex = i >= 0 ? i : 0;
        updateFocusAyahBadge();
    }

    function scrollToTargetAyah() {
        const el = document.getElementById('verse-block-' + startAyah);
        if (!el) return;
        setTimeout(() => {
            el.scrollIntoView({ behavior: 'smooth', block: 'center' });
            el.classList.add('ring-2', 'ring-tazkia-orange', 'bg-amber-50/60', 'dark:bg-amber-950/20');
            setTimeout(() => el.classList.remove('ring-2', 'ring-tazkia-orange', 'bg-amber-50/60', 'dark:bg-amber-950/20'), 3000);
        }, 700);
    }

    async function toggleSetoranRecording() {
        if (!isMicActive) await startSetoran(); else stopSetoran();
    }

    async function startSetoran() {
        try {
            if (navigator.mediaDevices && navigator.mediaDevices.getUserMedia)
                micStream = await navigator.mediaDevices.getUserMedia({ audio: true });
            isMicActive = true;
            finalTranscript = '';
            revealedWordsCount = 0;
            correctWordsCount = 0;
            interimRevealedWords.clear();
            updateUIState(true);
            document.querySelectorAll('.mushaf-word').forEach(el => {
                if (!el.classList.contains('word-revealed') && el.hasAttribute('data-ayah'))
                    el.classList.add('blur-[6px]', 'opacity-0', 'select-none', 'text-transparent', 'bg-gray-200', 'dark:bg-gray-700', 'rounded-md');
            });
            const curNum = allVersesData[currentAyahIndex] && allVersesData[currentAyahIndex].ayah;
            if (curNum) {
                const cb = document.getElementById('verse-block-' + curNum);
                if (cb) {
                    cb.classList.add('bg-amber-50/60', 'dark:bg-amber-950/40', 'ring-2', 'ring-amber-400/80');
                    cb.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            }
            if (recognition) {
                buildGrammarForCurrentAyah();
                try { recognition.start(); } catch (e) { }
            } else {
                alert('Browser tidak mendukung Web Speech API. Gunakan Google Chrome.');
            }
            startTimer();
        } catch (err) {
            console.error('Mic/Start error:', err);
            alert('Gagal akses mikrofon: ' + err.message);
            isMicActive = false;
            updateUIState(false);
        }
    }

    function stopSetoran() {
        isMicActive = false;
        updateUIState(false);
        stopTimer();
        if (soundEndTimer) { clearTimeout(soundEndTimer); soundEndTimer = null; }
        if (restartDebounce) { clearTimeout(restartDebounce); restartDebounce = null; }
        if (micStream) { micStream.getTracks().forEach(t => t.stop()); micStream = null; }
        if (recognition) { try { recognition.stop(); } catch (e) { } }
        document.querySelectorAll('.mushaf-word').forEach(el =>
            el.classList.remove('blur-[6px]', 'opacity-0', 'select-none', 'text-transparent', 'bg-gray-200', 'dark:bg-gray-700', 'rounded-md'));
        showSetoranSummary();
    }

    function simulateVoiceRecitation() {
        if (!isMicActive) {
            isMicActive = true;
            finalTranscript = '';
            revealedWordsCount = 0;
            correctWordsCount = 0;
            interimRevealedWords.clear();
            updateUIState(true);
            document.querySelectorAll('.mushaf-word').forEach(el => {
                if (!el.classList.contains('word-revealed') && el.hasAttribute('data-ayah'))
                    el.classList.add('blur-[6px]', 'opacity-0', 'select-none', 'text-transparent', 'bg-gray-200', 'dark:bg-gray-700', 'rounded-md');
            });
            const curNum = allVersesData[currentAyahIndex] && allVersesData[currentAyahIndex].ayah;
            if (curNum) {
                const cb = document.getElementById('verse-block-' + curNum);
                if (cb) {
                    cb.classList.add('bg-amber-50/60', 'dark:bg-amber-950/40', 'ring-2', 'ring-amber-400/80');
                    cb.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            }
            startTimer();
        }
        const v = allVersesData[currentAyahIndex];
        if (!v) return;
        finalTranscript += v.arabic + ' ';
        updateTranscriptPanel(finalTranscript, '');
        processFinalEvaluation(finalTranscript);
    }

    function manualRevealAllToggle() {
        isManualPeek = !isManualPeek;
        document.querySelectorAll('.mushaf-word').forEach(el => {
            if (!el.hasAttribute('data-ayah')) return;
            if (isManualPeek)
                el.classList.remove('blur-[6px]', 'opacity-0', 'select-none', 'text-transparent', 'bg-gray-200', 'dark:bg-gray-700', 'rounded-md');
            else if (isMicActive && !el.classList.contains('word-revealed'))
                el.classList.add('blur-[6px]', 'opacity-0', 'select-none', 'text-transparent', 'bg-gray-200', 'dark:bg-gray-700', 'rounded-md');
        });
        document.getElementById('manual-reveal-icon').className = isManualPeek ? 'fa-solid fa-eye-slash' : 'fa-solid fa-eye';
        document.getElementById('manual-reveal-text').innerText = isManualPeek ? 'Sembunyikan' : 'Intip';
    }

    function updateUIState(active) {
        const btn = document.getElementById('btn-toggle-mic'),
            icon = document.getElementById('mic-btn-icon'),
            label = document.getElementById('mic-btn-label'),
            dot = document.getElementById('mic-status-dot'),
            st = document.getElementById('mic-status-text'),
            sw = document.getElementById('stop-btn-wrapper'),
            lsp = document.getElementById('live-speech-preview');
        if (active) {
            btn.className = 'shrink-0 w-16 h-16 sm:w-20 sm:h-20 rounded-2xl bg-gradient-to-tr from-red-600 to-rose-500 text-white shadow-md shadow-red-500/30 flex flex-col items-center justify-center gap-1 transition-all duration-300 transform scale-105 animate-pulse';
            icon.className = 'fa-solid fa-square text-lg sm:text-xl';
            label.innerText = 'Hentikan';
            document.getElementById('setor-instruction-title').innerText = 'Setoran Berlangsung (Mikrofon Aktif)';
            document.getElementById('setor-instruction-desc').innerText = 'Lafalkan bacaan Anda. Teks terbuka otomatis. Tekan Stop saat selesai.';
            dot.className = 'w-2 h-2 rounded-full bg-emerald-500 animate-ping';
            if (st) st.innerText = 'Mendengarkan (ar-SA)...';
            lsp.classList.remove('hidden');
            if (sw) sw.classList.remove('hidden');
        } else {
            btn.className = 'shrink-0 w-16 h-16 sm:w-20 sm:h-20 rounded-2xl bg-gradient-to-tr from-emerald-600 to-teal-500 hover:from-emerald-500 hover:to-teal-400 text-white shadow-md shadow-emerald-500/20 flex flex-col items-center justify-center gap-1 transition-all duration-300 transform active:scale-95 group';
            icon.className = 'fa-solid fa-microphone text-xl sm:text-2xl group-hover:scale-110 transition-transform';
            label.innerText = 'Mulai Setor';
            document.getElementById('setor-instruction-title').innerText = 'Setoran Suara Real-Time (Mode Membaca)';
            document.getElementById('setor-instruction-desc').innerText = 'Klik Mulai Setor. Layar scroll ke ayat pilihan. Lafalkan bacaan, kata terbuka otomatis!';
            dot.className = 'w-2 h-2 rounded-full bg-gray-400';
            if (st) st.innerText = 'Mikrofon Inaktif';
            lsp.classList.add('hidden');
            if (sw) sw.classList.add('hidden');
        }
    }

    function updateFocusAyahBadge() {
        if (allVersesData[currentAyahIndex])
            document.getElementById('current-focus-ayat').innerText = allVersesData[currentAyahIndex].ayah;
    }

    function updateTranscriptPanel(fin, interim) {
        document.getElementById('live-transcript-final').innerText = fin || '';
        document.getElementById('live-transcript-interim').innerText = interim ? interim + '...' : '';
    }

    function showSetoranSummary() {
        const card = document.getElementById('setoran-summary-card');
        card.classList.remove('hidden');
        const score = revealedWordsCount > 0 ? Math.round((correctWordsCount / revealedWordsCount) * 100) : 0;
        const m = String(Math.floor(secondsElapsed / 60)).padStart(2, '0'),
            s = String(secondsElapsed % 60).padStart(2, '0');
        document.getElementById('stat-total-verses').innerText = (currentAyahIndex + 1) + ' Ayat';
        document.getElementById('stat-total-words').innerText = revealedWordsCount + ' Kata';
        document.getElementById('stat-correct-words').innerText = correctWordsCount + ' Kata';
        document.getElementById('stat-duration').innerText = m + ':' + s;
        document.getElementById('summary-score-badge').innerText = 'Kelancaran: ' + score + '%';
        document.getElementById('summary-transcript').innerText = finalTranscript.trim() || '\u2014';
        const fb = score >= 85
            ? 'Masya Allah! Hafalan dan tajwid Anda sangat baik.'
            : score >= 60
                ? 'Alhamdulillah, cukup baik. Perhatikan kata bergaris merah.'
                : 'Tetap semangat! Silakan ulangi hafalan.';
        document.getElementById('tajwid-feedback-text').innerText = fb;
        document.getElementById('tajwid-feedback-msg').classList.remove('hidden');
        card.scrollIntoView({ behavior: 'smooth' });
    }

    function resetSetoranState() {
        document.getElementById('setoran-summary-card').classList.add('hidden');
        document.getElementById('tajwid-feedback-msg').classList.add('hidden');
        finalTranscript = '';
        revealedWordsCount = 0;
        correctWordsCount = 0;
        interimRevealedWords.clear();
        document.querySelectorAll('.mushaf-word').forEach(el =>
            el.classList.remove('word-revealed', 'text-green-600', 'dark:text-green-400', 'text-red-600',
                'dark:text-red-400', 'text-amber-600', 'dark:text-amber-400', 'text-blue-600',
                'dark:text-blue-400', 'font-bold', 'blur-[6px]', 'opacity-0', 'text-transparent',
                'bg-gray-200', 'dark:bg-gray-700', 'rounded-md', 'select-none', 'bg-red-50',
                'dark:bg-red-950/60', 'px-1'));
        document.querySelectorAll('.verse-block').forEach(vb =>
            vb.classList.remove('bg-amber-50/60', 'dark:bg-amber-950/40', 'ring-2', 'ring-amber-400/80'));
        initActiveIndex();
        scrollToTargetAyah();
    }

    function startTimer() {
        secondsElapsed = 0;
        timerInterval = setInterval(() => {
            secondsElapsed++;
            const m = String(Math.floor(secondsElapsed / 60)).padStart(2, '0'),
                s = String(secondsElapsed % 60).padStart(2, '0');
            const el = document.getElementById('live-timer');
            if (el) el.innerText = m + ':' + s;
        }, 1000);
    }

    function stopTimer() {
        if (timerInterval) { clearInterval(timerInterval); timerInterval = null; }
    }

    // ─── Dropdown Handlers (unchanged) ──────────────────────────────────────────
    function toggleSetoranSurahDropdown() {
        const dd = document.getElementById('setor-surah-dropdown'),
            icon = document.getElementById('setor-surah-icon'),
            open = !dd.classList.contains('hidden');
        dd.classList.toggle('hidden', open);
        icon.style.transform = open ? '' : 'rotate(180deg)';
        if (!open && !surahListCache)
            fetch(surahListUrl).then(r => r.json()).then(d => {
                surahListCache = d.surahs || [];
                renderSetoranSurahList(surahListCache);
            }).catch(() => {
                document.getElementById('setor-surah-list').innerHTML = '<p class=\"text-xs text-red-500 text-center py-2\">Gagal memuat.</p>';
            });
        else if (!open && surahListCache)
            renderSetoranSurahList(surahListCache);
    }

    function renderSetoranSurahList(surahs) {
        const c = document.getElementById('setor-surah-list');
        if (!surahs || !surahs.length) { c.innerHTML = '<p class=\"text-xs text-gray-400 text-center py-2\">Tidak ada data.</p>'; return; }
        c.innerHTML = surahs.map(s => '<a href="' + setoranBase + '/' + s.id + '/1" class="flex items-center gap-2 px-2 py-1.5 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-800 transition ' + (s.id == surahId ? 'bg-emerald-50 dark:bg-emerald-950/40 text-emerald-700 font-bold' : 'text-gray-700 dark:text-gray-300') + '"><span class=\"w-6 h-6 rounded-md bg-gray-100 dark:bg-gray-700 text-[10px] font-bold flex items-center justify-center shrink-0\">' + s.id + '</span><span class=\"text-xs flex-1 truncate\">' + (s.name_latin || s.name_english || 'Surah ' + s.id) + '</span><span class=\"text-[11px] font-arabic\">' + (s.name_arabic || '') + '</span></a>').join('');
    }

    function filterSetoranSurahList(q) {
        if (!surahListCache) return;
        const f = q.trim()
            ? surahListCache.filter(s => (s.name_latin || s.name_english || '').toLowerCase().includes(q.toLowerCase()) || String(s.id).includes(q) || (s.name_arabic || '').includes(q))
            : surahListCache;
        renderSetoranSurahList(f);
    }

    function toggleSetoranHalamanDropdown() {
        const dd = document.getElementById('setor-halaman-dropdown'),
            icon = document.getElementById('setor-halaman-icon'),
            open = !dd.classList.contains('hidden');
        dd.classList.toggle('hidden', open);
        icon.style.transform = open ? '' : 'rotate(180deg)';
    }

    document.addEventListener('click', e => {
        ['setor-surah', 'setor-halaman'].forEach(p => {
            const btn = document.getElementById(p + '-btn'),
                dd = document.getElementById(p + '-dropdown'),
                ic = document.getElementById(p + '-icon');
            if (dd && !dd.classList.contains('hidden') && btn && !btn.contains(e.target) && !dd.contains(e.target)) {
                dd.classList.add('hidden');
                if (ic) ic.style.transform = '';
            }
        });
    });

    document.addEventListener('DOMContentLoaded', () => {
        initActiveIndex();
        initSpeechEngine();
        scrollToTargetAyah();
        const secure = window.isSecureContext || location.protocol === 'https:' || location.hostname === 'localhost' || location.hostname === '127.0.0.1';
        if (!secure || !navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
            const w = document.getElementById('http-mic-warning');
            if (w) w.classList.remove('hidden');
        }
    });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\tazkia1\Herd\aplikasi-tazkia\resources\views/quran/setor_hafalan.blade.php ENDPATH**/ ?>