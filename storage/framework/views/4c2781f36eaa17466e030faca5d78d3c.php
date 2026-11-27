<?php if (isset($component)) { $__componentOriginal5863877a5171c196453bfa0bd807e410 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5863877a5171c196453bfa0bd807e410 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.app','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.app'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <div class="flex flex-col md:grid md:grid-cols-3 md:gap-x-6 w-full">
        <!-- GUEST ONLY -->
        <?php if(auth()->guard()->guest()): ?>
        <div id="home-guest-container" class="block md:order-1 md:col-span-3 w-full">
            <div
                class="bg-gradient-to-r from-tazkia-navy to-tazkia-navyLight -mt-6 -mx-4 sm:-mx-6 lg:-mx-8 rounded-none rounded-b-[2rem] px-8 sm:px-12 lg:px-16 py-6 md:py-8 text-white flex flex-col shadow-md mb-5 relative overflow-hidden">

                <!-- Bayangan Mesjid Background -->
                <i
                    class="fa-solid fa-mosque absolute -bottom-6 -right-6 text-[180px] md:text-[240px] text-white opacity-10 pointer-events-none"></i>

                <div class="relative z-10 text-left">
                    <div class="flex flex-row items-start justify-between mb-4 gap-2 md:gap-4">
                        <div class="flex-1">
                            <h2 class="text-lg md:text-2xl font-bold mb-1"><span
                                    class="text-tazkia-orange">Assalamu'alaikum,</span> Kak Fulan</h2>
                            <p class="text-[8px] md:text-xs text-blue-200 uppercase tracking-widest font-bold mb-3 md:mb-4">
                                <?php echo $formattedDate; ?></p>
                            <p class="text-blue-100 text-[11px] md:text-sm mb-4 max-w-lg text-justify md:text-left leading-relaxed">Masuk untuk melacak riwayat
                                hafalan (Tahfidz), menyimpan nilai kuis harian, dan berkompetisi dengan
                                mahasiswa lainnya!
                            </p>
                        </div>

                        <!-- Jadwal Sholat -->
                        <div class="text-right shrink-0 mt-1 md:mt-0">
                            <p class="text-[8px] md:text-[10px] text-blue-200 font-bold uppercase tracking-widest mb-0.5" id="home-guest-jadwal-nama">
                                Menuju Adzan (<?php echo e($city); ?>)</p>
                            <p class="font-bold text-tazkia-orange text-xs md:text-base tracking-tight" id="home-guest-jadwal-waktu">--:--:--
                            </p>
                        </div>
                    </div>

                    <!-- Ayat Hari Ini Text & Search Bar -->
                    <div class="flex flex-col md:flex-row items-start justify-between gap-6 w-full mt-6">
                        <a href="<?php echo e(route('quran.show', $ayatHariIni['surah'])); ?>?mode=ayat#ayat-<?php echo e($ayatHariIni['surah']); ?>-<?php echo e($ayatHariIni['ayah']); ?>" class="w-full md:w-1/2 lg:max-w-lg text-left block group hover:opacity-90 transition cursor-pointer">
                            <div class="flex items-center gap-2 mb-3">
                                <span class="text-tazkia-orange font-bold text-[10px] uppercase tracking-wider group-hover:text-white transition"><i
                                        class="fa-solid fa-quote-left mr-1"></i> AYAT HARI INI</span>
                                <span class="text-[10px] font-semibold text-blue-100/70 group-hover:text-white transition">&bull; <?php echo e($ayatHariIni['surah_name']); ?>

                                    (<?php echo e($ayatHariIni['surah']); ?>:<?php echo e($ayatHariIni['ayah']); ?>)</span>
                            </div>
                            <div class="text-left">
                                <p class="font-arabic text-xl md:text-2xl text-white mb-1" dir="rtl"><?php echo e($ayatHariIni['arabic']); ?></p>
                                <p class="text-blue-100 italic text-xs md:text-sm group-hover:text-white transition">"<?php echo e($ayatHariIni['translation']); ?>"</p>
                            </div>
                        </a>

                        <div class="hidden md:block w-full md:w-1/2 lg:w-[400px] text-left">
                            <h2 class="text-base md:text-lg font-bold text-white leading-none tracking-tight mb-3">
                                Discovery <span class="italic font-semibold text-tazkia-orange">Al-Quran</span>
                            </h2>
                            <div
                                class="relative flex items-center w-full shadow-sm rounded-full bg-white/10 backdrop-blur-sm border border-white/20 focus-within:border-tazkia-orange focus-within:bg-white/20 transition-all overflow-hidden">
                                <input type="text" id="searchInput"
                                    class="w-full py-3 pl-5 pr-12 outline-none text-white placeholder-blue-200/60 text-sm bg-transparent"
                                    placeholder="Cari nama surah..." onkeyup="searchQuran(event)">
                                <button id="mic-btn" onclick="toggleRecording()"
                                    class="absolute right-2 w-8 h-8 rounded-full hover:bg-white/20 text-white transition-all flex items-center justify-center"
                                    title="Cari dengan Suara">
                                    <i id="mic-icon" class="fa-solid fa-microphone text-sm"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Discovery Al-Quran Mobile Only (Di luar card) -->
            <div class="block md:hidden w-full mb-6">
                <h2 class="text-lg font-bold text-tazkia-navy dark:text-white leading-none tracking-tight mb-2">
                    Discovery <span class="italic font-semibold text-tazkia-orange">Al-Quran</span>
                </h2>
                <div
                    class="relative flex items-center w-full shadow-sm rounded-full bg-white dark:bg-tazkia-darkCard border border-gray-200 dark:border-gray-700 focus-within:border-tazkia-orange transition-all overflow-hidden">
                    <input type="text" id="searchInputGuestMobile"
                        class="w-full py-3 pl-5 pr-12 outline-none text-gray-700 dark:text-white placeholder-gray-400 text-sm bg-transparent"
                        placeholder="Cari nama surah..." onkeyup="searchQuran(event)">
                    <button onclick="toggleRecording()"
                        class="absolute right-2 w-8 h-8 rounded-full hover:bg-orange-50 text-gray-400 hover:text-tazkia-orange transition-all flex items-center justify-center"
                        title="Cari dengan Suara">
                        <i class="fa-solid fa-microphone text-sm"></i>
                    </button>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- AUTH ONLY -->
        <?php if(auth()->guard()->check()): ?>
        <div id="home-auth-container" class="block md:order-2 md:col-span-3 w-full">
            <!-- Greeting Card -->
            <section
                class="bg-gradient-to-r from-tazkia-navy to-tazkia-navyLight -mt-6 -mx-4 sm:-mx-6 lg:-mx-8 rounded-none rounded-b-[2rem] px-8 sm:px-12 lg:px-16 py-6 md:py-8 text-white flex flex-col shadow-md mb-5 relative overflow-hidden">

                <!-- Bayangan Mesjid Background -->
                <i
                    class="fa-solid fa-mosque absolute -bottom-6 -right-6 text-[180px] md:text-[240px] text-white opacity-10 pointer-events-none"></i>

                <div class="relative z-10 text-left">
                    <div class="flex items-start justify-between mb-2">
                        <div>
                            <!-- Top: Quiz Streak (Fire) -->
                            <div class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-white/20 text-white border border-white/10 backdrop-blur-sm text-xs font-bold mb-4 cursor-pointer hover:bg-white/30 transition shadow-sm"
                                onclick="switchMainView('view-leaderboard')" title="Lihat Papan Peringkat!">
                                <i class="fa-solid fa-fire text-tazkia-orange"></i> <?php echo e(Auth::user()->xp); ?> XP
                            </div>

                            <h2 class="text-xl md:text-2xl font-bold mb-1"><span
                                    class="text-tazkia-orange">Assalamu'alaikum,</span> Kak <span
                                    id="auth-username-display"><?php echo e(Auth::user()->name); ?></span></h2>
                            <p class="text-[10px] md:text-xs text-blue-200 uppercase tracking-widest font-bold mb-0">
                                <?php echo $formattedDate; ?></p>
                        </div>

                        <!-- Jadwal Sholat -->
                        <div class="text-right cursor-pointer hover:opacity-80 transition group shrink-0 mt-2"
                            onclick="document.getElementById('location-modal').classList.remove('hidden')" title="Ubah Lokasi">
                            <p class="text-[10px] text-blue-200 font-bold uppercase tracking-widest mb-0.5 group-hover:text-white transition"
                                id="home-auth-jadwal-nama">Menuju Adzan <i class="fa-solid fa-pen-to-square ml-1 text-tazkia-orange"></i> (<?php echo e($city); ?>)</p>
                            <p class="font-bold text-tazkia-orange text-sm md:text-base tracking-tight flex items-center justify-end gap-1"
                                id="home-auth-jadwal-waktu">--:--:--
                            </p>
                        </div>
                    </div>

                    <div class="mt-4">
                        <!-- Ayat Hari Ini Text & Search Bar -->
                        <div class="flex flex-col md:flex-row items-start justify-between gap-6 w-full">
                            <a href="<?php echo e(route('quran.show', $ayatHariIni['surah'])); ?>?mode=ayat#ayat-<?php echo e($ayatHariIni['surah']); ?>-<?php echo e($ayatHariIni['ayah']); ?>" class="w-full md:w-1/2 lg:max-w-lg text-left block group hover:opacity-90 transition cursor-pointer">
                                <div class="flex items-center gap-2 mb-3">
                                    <span class="text-tazkia-orange font-bold text-[10px] uppercase tracking-wider group-hover:text-white transition"><i
                                            class="fa-solid fa-quote-left mr-1"></i> AYAT HARI INI</span>
                                    <span class="text-[10px] font-semibold text-blue-100/70 group-hover:text-white transition">&bull; <?php echo e($ayatHariIni['surah_name']); ?>

                                        (<?php echo e($ayatHariIni['surah']); ?>:<?php echo e($ayatHariIni['ayah']); ?>)</span>
                                </div>
                                <div class="text-left">
                                    <p class="font-arabic text-xl md:text-2xl text-white mb-1" dir="rtl"><?php echo e($ayatHariIni['arabic']); ?></p>
                                    <p class="text-blue-100 italic text-xs md:text-sm group-hover:text-white transition">"<?php echo e($ayatHariIni['translation']); ?>"</p>
                                </div>
                            </a>

                            <div class="hidden md:block w-full md:w-1/2 lg:w-[400px] text-left">
                                <h2 class="text-base md:text-lg font-bold text-white leading-none tracking-tight mb-3">
                                    Discovery <span class="italic font-semibold text-tazkia-orange">Al-Quran</span>
                                </h2>
                                <div
                                    class="relative flex items-center w-full shadow-sm rounded-full bg-white/10 backdrop-blur-sm border border-white/20 focus-within:border-tazkia-orange focus-within:bg-white/20 transition-all overflow-hidden">
                                    <input type="text" id="searchInputAuth"
                                        class="w-full py-3 pl-5 pr-12 outline-none text-white placeholder-blue-200/60 text-sm bg-transparent"
                                        placeholder="Cari nama surah..." onkeyup="searchQuran(event)">
                                    <button id="mic-btn-auth" onclick="toggleRecording()"
                                        class="absolute right-2 w-8 h-8 rounded-full hover:bg-white/20 text-white transition-all flex items-center justify-center"
                                        title="Cari dengan Suara">
                                        <i id="mic-icon-auth" class="fa-solid fa-microphone text-sm"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Discovery Al-Quran Mobile Only (Di luar card) -->
            <div class="block md:hidden w-full mb-6">
                <h2 class="text-lg font-bold text-tazkia-navy dark:text-white leading-none tracking-tight mb-2">
                    Discovery <span class="italic font-semibold text-tazkia-orange">Al-Quran</span>
                </h2>
                <div
                    class="relative flex items-center w-full shadow-sm rounded-full bg-white dark:bg-tazkia-darkCard border border-gray-200 dark:border-gray-700 focus-within:border-tazkia-orange transition-all overflow-hidden">
                    <input type="text" id="searchInputAuthMobile"
                        class="w-full py-3 pl-5 pr-12 outline-none text-gray-700 dark:text-white placeholder-gray-400 text-sm bg-transparent"
                        placeholder="Cari nama surah..." onkeyup="searchQuran(event)">
                    <button onclick="toggleRecording()"
                        class="absolute right-2 w-8 h-8 rounded-full hover:bg-orange-50 text-gray-400 hover:text-tazkia-orange transition-all flex items-center justify-center"
                        title="Cari dengan Suara">
                        <i class="fa-solid fa-microphone text-sm"></i>
                    </button>
                </div>
            </div>
        </div>


        <!-- Standalone Search Bar Removed -->

        <!-- Integrated Gamification & Quick Actions Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-1 gap-3 mb-5 md:order-5 md:col-span-1 w-full md:mt-2">
            <!-- Tahfidz (Auth Only) -->
            <div
                class="auth-only-card bg-white dark:bg-tazkia-darkCard rounded-2xl p-5 border border-gray-100 dark:border-gray-700 shadow-sm hover:shadow-md transition">
                <div class="flex justify-between items-start mb-3">
                    <div class="flex items-center gap-3">
                        <div
                            class="w-10 h-10 bg-green-50 dark:bg-gray-800 text-green-600 rounded-xl flex items-center justify-center text-lg">
                            <i class="fa-solid fa-book-quran"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-tazkia-navy dark:text-white text-sm">Riwayat Tahfidz</h4>
                            <p class="text-[10px] text-gray-500 uppercase tracking-wider">Target: Juz 30</p>
                        </div>
                    </div>
                    <span
                        class="text-xs font-bold text-tazkia-orange bg-orange-50 dark:bg-gray-800 px-2 py-1 rounded-lg">65%</span>
                </div>
                <div class="w-full bg-gray-100 dark:bg-gray-700 h-2 rounded-full overflow-hidden mb-2">
                    <div class="bg-tazkia-orange h-full rounded-full" style="width: 65%;"></div>
                </div>
                <p class="text-xs text-gray-500 dark:text-gray-400">Terakhir disetor: <span
                        class="font-semibold text-gray-700 dark:text-gray-300">An-Naba' (Ayat 1-20)</span></p>
            </div>

            <!-- Card Terakhir Dibaca (Auth Only) -->
            <?php
                $tracker = Auth::user()->tracker;
                $lastSurahName = 'Al-Baqarah';
                $lastSurahId = 2;
                $lastVerse = 183;
                $lastJuz = 2;
                
                if ($tracker) {
                    $lastSurahId = $tracker->surah_id;
                    $lastVerse = $tracker->verse_number;
                    $surahs = \Illuminate\Support\Facades\Cache::get('quran_surahs', []);
                    $surahData = collect($surahs)->firstWhere('number', $lastSurahId);
                    if ($surahData) {
                        $lastSurahName = $surahData['name_english'] ?? $surahData['name'];
                    }
                }
            ?>
            <div id="auth-card-terakhir-dibaca" onclick="window.location.href='<?php echo e(route('quran.show', $lastSurahId)); ?>?mode=ayat#ayat-<?php echo e($lastSurahId); ?>-<?php echo e($lastVerse); ?>'"
                class="auth-only-card bg-white dark:bg-tazkia-darkCard rounded-2xl p-4 border border-gray-100 dark:border-gray-700 shadow-sm flex items-center justify-between cursor-pointer hover:shadow-md hover:border-tazkia-orange transition group">
                <div class="flex items-center gap-4">
                    <div
                        class="w-12 h-12 bg-orange-50 dark:bg-gray-800 text-tazkia-orange rounded-xl flex items-center justify-center text-xl shrink-0 group-hover:scale-110 transition-transform">
                        <i class="fa-solid fa-book-open-reader"></i>
                    </div>
                    <div>
                        <h4 class="text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-0.5">Terakhir
                            Dibaca
                        </h4>
                        <p class="font-bold text-tazkia-navy dark:text-white text-sm"><?php echo e($lastSurahName); ?></p>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Ayat <?php echo e($lastVerse); ?> <?php if(!$tracker): ?> &bull; Juz <?php echo e($lastJuz); ?> <?php endif; ?></p>
                    </div>
                </div>
                <i class="fa-solid fa-chevron-right text-gray-300 group-hover:text-tazkia-orange transition-colors"></i>
            </div>
        </div>
        <?php endif; ?>





        <!-- Dengarkan Murottal (Qori Profiles Row - Go Ngaji Style) -->
        <div class="mb-5 md:order-7 md:col-span-3 w-full">
            <div class="flex justify-between items-center mb-4">
                <h3 class="font-bold text-lg text-tazkia-navy dark:text-white">Dengarkan Murottal</h3>
                <a href="<?php echo e(route('quran.show', 1)); ?>?autoplay=true" class="text-xs font-semibold text-tazkia-orange cursor-pointer hover:underline">Lihat Semua</a>
            </div>
            <div class="flex gap-4 overflow-x-auto no-scrollbar pb-2">
                <?php
                    $homeQoris = [
                        ['name' => 'Mishari Rashid', 'short' => 'Mishari', 'path' => 'Alafasy_128kbps', 'bg' => '#132c5a', 'border' => '#f37021'],
                        ['name' => 'Abdul Basit (Mujawwad)', 'short' => 'Basit', 'path' => 'Abdul_Basit_Mujawwad_128kbps', 'bg' => '#1e3a8a', 'border' => '#93c5fd'],
                        ['name' => 'Abdul Basit (Murattal)', 'short' => 'Basit M.', 'path' => 'Abdul_Basit_Murattal_192kbps', 'bg' => '#1e40af', 'border' => '#60a5fa'],
                        ['name' => 'Abdullah Ali Jabir', 'short' => 'Ali Jabir', 'path' => 'Ali_Jaber_64kbps', 'bg' => '#312e81', 'border' => '#a5b4fc'],
                        ['name' => 'Abdurrahman As-Sudais', 'short' => 'Sudais', 'path' => 'Abdurrahmaan_As-Sudais_192kbps', 'bg' => '#f37021', 'border' => '#fdba74'],
                        ['name' => 'Abu Bakr Al-Shatri', 'short' => 'Shatri', 'path' => 'Abu_Bakr_Ash-Shaatree_128kbps', 'bg' => '#1e293b', 'border' => '#94a3b8'],
                        ['name' => 'Ahmed Al-Ajmy', 'short' => 'Al-Ajmy', 'path' => 'Ahmed_ibn_Ali_al-Ajamy_128kbps', 'bg' => '#065f46', 'border' => '#6ee7b7'],
                        ['name' => 'Hani Ar-Rifai', 'short' => 'Ar-Rifai', 'path' => 'Hani_Rifai_192kbps', 'bg' => '#155e75', 'border' => '#67e8f9'],
                        ['name' => 'Khalifah Al-Tunaiji', 'short' => 'Al-Tunaiji', 'path' => 'Khalefa_al_Tunaiji_64kbps', 'bg' => '#115e59', 'border' => '#5eead4'],
                        ['name' => 'Maher Al-Muaiqly', 'short' => 'Al-Muaiqly', 'path' => 'MaherAlMuaiqly128kbps', 'bg' => '#075985', 'border' => '#7dd3fc'],
                        ['name' => 'Mahmoud Al-Husary', 'short' => 'Al-Husary', 'path' => 'Husary_128kbps', 'bg' => '#78350f', 'border' => '#fcd34d'],
                        ['name' => 'Mohamed Al-Minshawi', 'short' => 'Al-Minshawi', 'path' => 'Minshawy_Murattal_128kbps', 'bg' => '#881337', 'border' => '#fda4af'],
                        ['name' => 'Sa\'ad Al-Ghamdi', 'short' => 'Ghamdi', 'path' => 'Ghamadi_40kbps', 'bg' => '#334155', 'border' => '#cbd5e1'],
                        ['name' => 'Sa\'ud Ash-Shuraym', 'short' => 'Ash-Shuraym', 'path' => 'Saood_ash-Shuraym_128kbps', 'bg' => '#4c1d95', 'border' => '#c4b5fd'],
                        ['name' => 'Yasser Ad-Dussary', 'short' => 'Ad-Dussary', 'path' => 'Yasser_Ad-Dussary_128kbps', 'bg' => '#581c87', 'border' => '#d8b4fe'],
                    ];
                ?>
                <?php $__currentLoopData = $homeQoris; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $q): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <a href="<?php echo e(route('quran.show', 1)); ?>?qori=<?php echo e(urlencode($q['path'])); ?>&autoplay=true"
                        onclick="localStorage.setItem('tazkia_qori', JSON.stringify({ name: '<?php echo e(addslashes($q['name'])); ?>', path: '<?php echo e($q['path']); ?>' }))"
                        class="flex flex-col items-center shrink-0 cursor-pointer group text-decoration-none">
                        <div
                            style="background-color: <?php echo e($q['bg']); ?>; border-color: <?php echo e($q['border']); ?>; color: #ffffff;"
                            class="w-16 h-16 rounded-full border-2 p-0.5 shadow-sm group-hover:scale-105 transition-transform flex items-center justify-center font-bold text-xs text-center px-1">
                            <?php echo e($q['short']); ?>

                        </div>
                        <span
                            class="text-[11px] font-medium text-gray-700 dark:text-gray-300 mt-2 text-center w-20 leading-tight line-clamp-2 min-h-[2.25rem] flex items-center justify-center" title="<?php echo e($q['name']); ?>"><?php echo e($q['name']); ?></span>
                    </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>

        <!-- Jelajahi Menu Grid (Go Ngaji Style) -->
        <?php if(auth()->guard()->guest()): ?>
        <div class="mb-5 md:order-4 md:col-span-3 w-full">
            <h3 class="font-bold text-lg text-tazkia-navy dark:text-white mb-4 text-center md:text-left md:ml-4 lg:ml-8">Jelajahi</h3>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 max-w-4xl mx-auto">
        <?php else: ?>
        <div class="mb-5 md:order-4 md:col-span-2 w-full">
            <h3 class="font-bold text-lg text-tazkia-navy dark:text-white mb-4">Jelajahi</h3>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
        <?php endif; ?>
                <button onclick="window.location.href='<?php echo e(route('quran.index')); ?>'"
                    class="flex flex-col items-center justify-center p-4 bg-orange-50 dark:bg-tazkia-darkCard/80 rounded-2xl border-2 border-tazkia-orange transition shadow-md group relative overflow-hidden w-full">
                    <div
                        class="absolute top-0 right-0 bg-tazkia-orange text-white text-[9px] font-bold px-2 py-0.5 rounded-bl-lg">
                        Aktif
                    </div>
                    <div
                        class="w-12 h-12 rounded-2xl bg-tazkia-orange text-white flex items-center justify-center text-lg mb-2 group-hover:scale-110 transition-transform shadow-inner">
                        <i class="fa-solid fa-book-open"></i>
                    </div>
                    <span class="font-bold text-tazkia-orange text-xs">Al-Qur'an</span>
                </button>
                <button onclick="switchMainView('view-donasi')"
                    class="flex flex-col items-center justify-center p-4 bg-white dark:bg-tazkia-darkCard rounded-2xl border border-gray-100 dark:border-gray-700 hover:border-tazkia-orange transition shadow-sm group">
                    <div
                        class="w-12 h-12 rounded-2xl bg-green-50 dark:bg-gray-800 text-green-600 flex items-center justify-center text-lg mb-2 group-hover:scale-110 transition-transform">
                        <i class="fa-solid fa-hand-holding-dollar"></i>
                    </div>
                    <span class="font-semibold text-gray-800 dark:text-gray-200 text-xs">Donasi Zakat</span>
                </button>
                <button onclick="showCustomMessage('Tahshih', 'Membuka fitur Tahshih')"
                    class="flex flex-col items-center justify-center p-4 bg-white dark:bg-tazkia-darkCard rounded-2xl border border-gray-100 dark:border-gray-700 hover:border-tazkia-orange transition shadow-sm group">
                    <div
                        class="w-12 h-12 rounded-2xl bg-orange-50 dark:bg-gray-800 text-tazkia-orange flex items-center justify-center text-lg mb-2 group-hover:scale-110 transition-transform">
                        <i class="fa-solid fa-chalkboard-user"></i>
                    </div>
                    <span class="font-semibold text-gray-800 dark:text-gray-200 text-xs">Tahshih</span>
                </button>
                <button onclick="window.location.href='<?php echo e(route('tajwid.index')); ?>'"
                    class="flex flex-col items-center justify-center p-4 bg-white dark:bg-tazkia-darkCard rounded-2xl border border-gray-100 dark:border-gray-700 hover:border-tazkia-orange transition shadow-sm group">
                    <div
                        class="w-12 h-12 rounded-2xl bg-purple-50 dark:bg-gray-800 text-purple-600 flex items-center justify-center text-lg mb-2 group-hover:scale-110 transition-transform">
                        <i class="fa-solid fa-graduation-cap"></i>
                    </div>
                    <span class="font-semibold text-gray-800 dark:text-gray-200 text-xs">Panduan Tajwid</span>
                </button>
                <button onclick="switchMainView('view-jadwal')"
                    class="flex flex-col items-center justify-center p-4 bg-white dark:bg-tazkia-darkCard rounded-2xl border border-gray-100 dark:border-gray-700 hover:border-tazkia-orange transition shadow-sm group">
                    <div
                        class="w-12 h-12 rounded-2xl bg-blue-50 dark:bg-gray-800 text-tazkia-navy dark:text-blue-400 flex items-center justify-center text-lg mb-2 group-hover:scale-110 transition-transform">
                        <i class="fa-solid fa-clock"></i>
                    </div>
                    <span class="font-semibold text-gray-800 dark:text-gray-200 text-xs">Jadwal Sholat</span>
                </button>
                <button onclick="window.location.href='<?php echo e(route('kuis.index')); ?>'"
                    class="flex flex-col items-center justify-center p-4 bg-white dark:bg-tazkia-darkCard rounded-2xl border border-gray-100 dark:border-gray-700 hover:border-tazkia-orange transition shadow-sm group">
                    <div
                        class="w-12 h-12 rounded-2xl bg-orange-50 dark:bg-gray-800 text-tazkia-orange flex items-center justify-center text-lg mb-2 group-hover:scale-110 transition-transform">
                        <i class="fa-solid fa-brain"></i>
                    </div>
                    <span class="font-semibold text-gray-800 dark:text-gray-200 text-xs">Kuis Harian</span>
                </button>
                <a href="<?php echo e(route('hadist.index')); ?>"
                    class="flex flex-col items-center justify-center p-4 bg-white dark:bg-tazkia-darkCard rounded-2xl border border-gray-100 dark:border-gray-700 hover:border-tazkia-orange transition shadow-sm group">
                    <div
                        class="w-12 h-12 rounded-2xl bg-teal-50 dark:bg-gray-800 text-teal-600 flex items-center justify-center text-lg mb-2 group-hover:scale-110 transition-transform">
                        <i class="fa-solid fa-book-journal-whills"></i>
                    </div>
                    <span class="font-semibold text-gray-800 dark:text-gray-200 text-xs">Hadist</span>
                </a>
                <button onclick="showCustomMessage('Mufradat', 'Membuka Kosa Kata (Mufradat)')"
                    class="flex flex-col items-center justify-center p-4 bg-white dark:bg-tazkia-darkCard rounded-2xl border border-gray-100 dark:border-gray-700 hover:border-tazkia-orange transition shadow-sm group">
                    <div
                        class="w-12 h-12 rounded-2xl bg-pink-50 dark:bg-gray-800 text-pink-600 flex items-center justify-center text-lg mb-2 group-hover:scale-110 transition-transform">
                        <i class="fa-solid fa-language"></i>
                    </div>
                    <span class="font-semibold text-gray-800 dark:text-gray-200 text-xs">Mufradat</span>
                </button>
            </div>
        </div>

        <!-- Banner Info Donasi / Wakaf Proyek Al-Quran -->
        <div
            class="bg-gradient-to-r from-tazkia-navy to-tazkia-navyLight rounded-[2rem] p-6 md:p-8 text-white relative overflow-hidden mb-8 shadow-md flex flex-col md:flex-row justify-between items-center md:order-8 md:col-span-3 w-full">
            <div
                class="absolute right-0 top-0 w-64 h-64 bg-white opacity-5 rounded-full -translate-y-1/2 translate-x-1/4 pointer-events-none">
            </div>
            <div class="relative z-10 mb-6 md:mb-0 max-w-lg">
                <span
                    class="bg-tazkia-orange text-white text-[10px] font-bold px-3 py-1 rounded-full uppercase tracking-wider">WAKAF
                    & DONASI QUR'AN</span>
                <h2 class="text-2xl md:text-3xl font-bold mt-2 mb-2">Dukung Operasional Proyek Al-Qur'an</h2>
                <p class="text-xs md:text-sm text-blue-100 mb-6 leading-relaxed">Mari berpartisipasi dalam
                    pembiayaan
                    pengembangan aplikasi, pencetakan mushaf, dan pembinaan santri penghafal Al-Qur'an Tazkia
                    agar
                    terus
                    berjalan optimal.</p>
                <button onclick="switchMainView('view-donasi')"
                    class="bg-tazkia-orange hover:bg-tazkia-orangeLight text-white font-bold py-3 px-6 rounded-xl text-sm transition shadow">
                    Salurkan Donasi &rarr;
                </button>
            </div>
            <div class="relative z-10 w-48 md:w-56 shrink-0">
                <div class="bg-white/10 backdrop-blur-md p-4 rounded-2xl border border-white/20 text-center shadow-lg">
                    <span class="text-xs text-blue-200">Target Wakaf Quran</span>
                    <h4 class="font-bold text-xl my-1">Rp 750 Jt<span class="text-xs font-normal"> / 1 M</span>
                    </h4>
                    <div class="mt-2 text-[10px] bg-white/20 py-1 rounded-lg">75% Tercapai</div>
                </div>
            </div>
        </div>

        <!-- Artikel Islami Section (Go Ngaji Style) -->
        <div class="mb-6 md:order-9 md:col-span-3 w-full">
            <div class="flex justify-between items-center mb-4">
                <h3 class="font-bold text-lg text-tazkia-navy dark:text-white">Artikel & Wawasan Islami</h3>
                <span class="text-xs font-semibold text-tazkia-orange cursor-pointer hover:underline">Semua</span>
            </div>
            <div class="space-y-4">
                <div class="bg-white dark:bg-tazkia-darkCard p-4 rounded-2xl border border-gray-100 dark:border-gray-700 shadow-sm flex items-center gap-4 cursor-pointer hover:shadow-md transition"
                    onclick="showCustomMessage('Artikel', 'Membaca artikel Keutamaan Menghafal Al-Qur`an')">
                    <img src="https://placehold.co/100x100/132c5a/ffffff?text=Artikel"
                        class="w-16 h-16 rounded-xl object-cover shrink-0">
                    <div class="flex-1">
                        <span class="text-[10px] font-bold text-tazkia-orange uppercase tracking-wider">Tahfidz</span>
                        <h4 class="font-bold text-sm text-gray-900 dark:text-white line-clamp-1">Keutamaan
                            Menghafal
                            Al-Qur'an Bagi Mahasiswa</h4>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1"><i
                                class="fa-regular fa-clock mr-1"></i> 3 menit baca &bull; Oleh Ust. Tazkia</p>
                    </div>
                </div>
                <div class="bg-white dark:bg-tazkia-darkCard p-4 rounded-2xl border border-gray-100 dark:border-gray-700 shadow-sm flex items-center gap-4 cursor-pointer hover:shadow-md transition"
                    onclick="showCustomMessage('Artikel', 'Membaca artikel Etika Bisnis Syariah')">
                    <img src="https://placehold.co/100x100/f37021/ffffff?text=Ekonomi"
                        class="w-16 h-16 rounded-xl object-cover shrink-0">
                    <div class="flex-1">
                        <span class="text-[10px] font-bold text-tazkia-orange uppercase tracking-wider">Ekonomi
                            Syariah</span>
                        <h4 class="font-bold text-sm text-gray-900 dark:text-white line-clamp-1">Penerapan Nilai
                            Muamalat dalam Bisnis Modern</h4>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-1"><i
                                class="fa-regular fa-clock mr-1"></i> 5 menit baca &bull; Oleh Dr. Tazkia</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>

    <!-- Javascript functions for Welcome Page -->
    <script>
        function showCustomMessage(title, message) {
            alert(message);
        }
        
        function searchQuran(event) {
            if (event.key === 'Enter') {
                const query = event.target.value;
                if (query.trim() !== '') {
                    window.location.href = "<?php echo e(route('quran.index')); ?>?search=" + encodeURIComponent(query.trim());
                }
            }
        }
    </script>    <!-- Location Modal -->
    <div id="location-modal" class="fixed inset-0 bg-black/50 z-50 hidden flex items-start justify-center pt-20 md:pt-28 p-4 backdrop-blur-xs">
        <div class="bg-white dark:bg-tazkia-darkCard rounded-2xl max-w-md w-full shadow-2xl overflow-hidden relative border border-gray-100 dark:border-gray-700">
            <div class="p-6">
                <h3 class="font-bold text-lg text-tazkia-navy dark:text-white mb-4">Ubah Lokasi (Kota)</h3>
                <form action="<?php echo e(route('settings.city')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <div class="relative mb-6">
                        <select name="city" required
                            class="w-full px-4 py-3 border border-gray-200 dark:border-gray-700 rounded-xl bg-white dark:bg-gray-800 text-gray-900 dark:text-white outline-none focus:border-tazkia-orange transition cursor-pointer appearance-none text-sm font-medium pr-10">
                            <?php
                                $cities = ['Jakarta', 'Surabaya', 'Bandung', 'Medan', 'Semarang', 'Makassar', 'Palembang', 'Tangerang', 'Depok', 'Bekasi', 'Batam', 'Bogor', 'Padang', 'Pekanbaru', 'Malang', 'Samarinda', 'Tasikmalaya', 'Pontianak', 'Banjarmasin', 'Denpasar', 'Serang', 'Jambi', 'Balikpapan', 'Surakarta', 'Cimahi', 'Manado', 'Kupang', 'Jayapura', 'Mataram', 'Yogyakarta', 'Banda Aceh', 'Ambon', 'Bengkulu', 'Gorontalo', 'Palu', 'Kendari', 'Tarakan', 'Ternate', 'Pangkalpinang', 'Tanjung Pinang'];
                                sort($cities);
                            ?>
                            <?php $__currentLoopData = $cities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($c); ?>" <?php echo e($city == $c ? 'selected' : ''); ?>><?php echo e($c); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                        <!-- Ikon dropdown kustom -->
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-4 text-gray-400">
                            <i class="fa-solid fa-chevron-down text-xs"></i>
                        </div>
                    </div>
                    <div class="flex justify-end gap-2">
                        <button type="button" onclick="document.getElementById('location-modal').classList.add('hidden')"
                            class="px-4 py-2 rounded-xl text-sm font-semibold text-gray-600 dark:text-gray-300 bg-gray-100 dark:bg-gray-800 hover:bg-gray-200 dark:hover:bg-gray-700 transition">Batal</button>
                        <button type="submit" class="px-4 py-2 rounded-xl text-sm font-semibold text-white bg-tazkia-orange hover:bg-orange-600 transition shadow-sm">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Prayer Timings JS -->
    <script>
        const prayerTimings = <?php echo json_encode($prayerTimings ?? [], 15, 512) ?>;

        function updatePrayerCountdown() {
            if (!prayerTimings) return;

            const now = new Date();
            const prayers = [
                { name: 'Subuh', time: prayerTimings.Fajr },
                { name: 'Dzuhur', time: prayerTimings.Dhuhr },
                { name: 'Ashar', time: prayerTimings.Asr },
                { name: 'Maghrib', time: prayerTimings.Maghrib },
                { name: 'Isya', time: prayerTimings.Isha }
            ];

            let nextPrayer = null;
            let nextPrayerDate = null;

            for (let prayer of prayers) {
                if (!prayer.time) continue;
                const [hours, minutes] = prayer.time.split(':');
                const prayerDate = new Date(now.getFullYear(), now.getMonth(), now.getDate(), parseInt(hours), parseInt(minutes), 0);
                
                if (prayerDate > now) {
                    nextPrayer = prayer;
                    nextPrayerDate = prayerDate;
                    break;
                }
            }

            // If all prayers today have passed, next is Subuh tomorrow
            if (!nextPrayer && prayers[0].time) {
                nextPrayer = prayers[0];
                const [hours, minutes] = prayers[0].time.split(':');
                nextPrayerDate = new Date(now.getFullYear(), now.getMonth(), now.getDate() + 1, parseInt(hours), parseInt(minutes), 0);
            }

            if (nextPrayer && nextPrayerDate) {
                const diff = nextPrayerDate - now;
                const h = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                const m = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
                const s = Math.floor((diff % (1000 * 60)) / 1000);

                const timeStr = String(h).padStart(2, '0') + ':' + String(m).padStart(2, '0') + ':' + String(s).padStart(2, '0');
                
                const guestWaktu = document.getElementById('home-guest-jadwal-waktu');
                const authWaktu = document.getElementById('home-auth-jadwal-waktu');
                const guestNama = document.getElementById('home-guest-jadwal-nama');
                const authNama = document.getElementById('home-auth-jadwal-nama');

                if (guestWaktu) guestWaktu.innerText = timeStr;
                if (authWaktu) authWaktu.innerHTML = timeStr;
                
                if (guestNama) guestNama.innerText = 'Menuju Adzan ' + nextPrayer.name + ' (<?php echo e($city); ?>)';
                if (authNama) authNama.innerHTML = 'Menuju Adzan ' + nextPrayer.name + ' <i class="fa-solid fa-pen-to-square ml-1 text-tazkia-orange"></i> (<?php echo e($city); ?>)';
            }
        }

        setInterval(updatePrayerCountdown, 1000);
        updatePrayerCountdown();
    </script>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal5863877a5171c196453bfa0bd807e410)): ?>
<?php $attributes = $__attributesOriginal5863877a5171c196453bfa0bd807e410; ?>
<?php unset($__attributesOriginal5863877a5171c196453bfa0bd807e410); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal5863877a5171c196453bfa0bd807e410)): ?>
<?php $component = $__componentOriginal5863877a5171c196453bfa0bd807e410; ?>
<?php unset($__componentOriginal5863877a5171c196453bfa0bd807e410); ?>
<?php endif; ?><?php /**PATH C:\Users\tazkia1\Herd\aplikasi-tazkia\resources\views/welcome.blade.php ENDPATH**/ ?>