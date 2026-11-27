<!DOCTYPE html>
<html lang="id" class="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Al-Qur'an Tazkia - Web App</title>
    <!-- Favicon Logo -->
    <link rel="icon" type="image/png" href="Logo_-_Univ_Tazkia-1.png">

    <!-- Fonts -->
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Amiri+Quran&display=swap"
        rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        tazkia: {
                            navy: '#132c5a',
                            navyLight: '#1e4082',
                            orange: '#f37021',
                            orangeLight: '#f68e4f',
                            bg: '#f8fafc',
                            darkBg: '#0f172a',
                            darkCard: '#1e293b'
                        }
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        arabic: ['"Amiri Quran"', 'serif'],
                    }
                }
            }
        }
    </script>

    <style>
        body {
            font-family: 'Inter', sans-serif;
            -webkit-tap-highlight-color: transparent;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            transition: background-color 0.3s, color 0.3s;
        }

        body.light {
            background-color: #f8fafc;
            color: #1e293b;
        }

        body.dark {
            background-color: #0f172a;
            color: #f1f5f9;
        }

        .dark-card {
            background-color: #1e293b !important;
            border-color: #334155 !important;
            color: #f1f5f9 !important;
        }

        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }

        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        @keyframes pulse-ring {
            0% {
                transform: scale(0.8);
                opacity: 0.8;
            }

            100% {
                transform: scale(1.5);
                opacity: 0;
            }
        }

        .recording-active {
            background-color: #f37021 !important;
            color: white !important;
            animation: pulse-mic 1.5s infinite;
            position: relative;
        }

        @keyframes pulse-mic {
            0% {
                transform: scale(1);
            }

            50% {
                transform: scale(0.95);
            }

            100% {
                transform: scale(1);
            }
        }

        .recording-active::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            right: 0;
            bottom: 0;
            border-radius: 50%;
            border: 2px solid #f37021;
            animation: pulse-ring 1.5s cubic-bezier(0.215, 0.61, 0.355, 1) infinite;
        }

        .view-section {
            animation: fadeIn 0.3s ease-out forwards;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .quran-verse {
            transition: background-color 0.2s;
        }

        body.light .quran-verse:hover {
            background-color: #f1f5f9;
        }

        body.dark .quran-verse:hover {
            background-color: #1e293b;
        }
    </style>
</head>

<body class="light">

    <header id="main-header" class="bg-white dark:bg-tazkia-darkCard shadow-sm sticky top-0 z-40 transition-colors">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Left Actions & Brand -->
                <div class="flex items-center gap-4">
                    <button onclick="toggleSidebar()"
                        class="w-10 h-10 rounded-xl bg-gray-100 dark:bg-white/10 border border-gray-200 dark:border-white/20 flex items-center justify-center text-tazkia-navy dark:text-white hover:bg-gray-200 dark:hover:bg-white/20 transition"
                        title="Menu Navigasi">
                        <i class="fa-solid fa-bars text-lg"></i>
                    </button>
                    <!-- Logo & Brand -->
                    <div class="flex items-center gap-3 cursor-pointer" onclick="switchMainView('view-home')">
                        <img src="<?php echo e(asset('logo.png')); ?>"
                            onerror="this.onerror=null; this.src='https://placehold.co/120x40/ffffff/132c5a?text=Logo+Tazkia'"
                            alt="Universitas Tazkia Logo" class="h-8 md:h-10 w-auto object-contain">
                        <div class="pl-3 border-l-2 border-gray-300 dark:border-white/30">
                            <h1 class="font-bold text-lg leading-tight tracking-wide"><span
                                    class="text-tazkia-navy dark:text-white">QUR'AN</span> <span
                                    class="text-tazkia-orange">TAZKIA</span></h1>
                        </div>
                    </div>
                </div>

                <!-- Right Actions: Dark Mode -->
                <div class="flex items-center gap-2 md:gap-3">
                    <button onclick="toggleDarkMode()" id="darkModeBtn"
                        class="text-tazkia-navy dark:text-yellow-400 hover:text-tazkia-navyLight dark:hover:text-white/80 transition p-2 rounded-full hover:bg-gray-100 dark:hover:bg-white/20"
                        title="Ganti Mode Gelap / Terang">
                        <i id="darkModeIcon" class="fa-solid fa-moon text-xl"></i>
                    </button>

                    <!-- Header Auth -->
                    <?php if(auth()->guard()->check()): ?>
                        <?php if(Auth::user()->role === 'admin' || Auth::user()->is_admin == 'true'): ?>
                            <a href="<?php echo e(route('admin.dashboard')); ?>"
                               class="flex items-center gap-1.5 bg-tazkia-orange text-white px-3 md:px-4 py-1.5 md:py-2 rounded-xl text-xs md:text-sm font-bold hover:bg-tazkia-orangeLight transition shadow-xs">
                                <i class="fa-solid fa-gauge-high"></i> Console Admin
                            </a>
                        <?php endif; ?>
                        <form method="POST" action="<?php echo e(route('logout')); ?>" class="inline">
                            <?php echo csrf_field(); ?>
                            <button type="submit"
                                class="flex items-center gap-2 bg-red-50 text-red-600 px-3 md:px-4 py-1.5 md:py-2 rounded-xl text-xs md:text-sm font-bold hover:bg-red-100 transition shadow-sm">
                                <i class="fa-solid fa-right-from-bracket"></i> Logout
                            </button>
                        </form>
                    <?php else: ?>
                        <a href="<?php echo e(route('login')); ?>"
                            class="flex items-center gap-2 bg-tazkia-navy text-white px-3 md:px-4 py-1.5 md:py-2 rounded-xl text-xs md:text-sm font-bold hover:bg-tazkia-navyLight transition shadow-sm">
                            <i class="fa-solid fa-right-to-bracket"></i> Login
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </header>

    <div id="sidebar-overlay" class="fixed inset-0 bg-black/50 z-50 hidden transition-opacity"
        onclick="toggleSidebar()"></div>
    <aside id="sidebar-menu"
        class="fixed top-0 left-0 h-full w-80 bg-white dark:bg-tazkia-darkCard dark:text-white shadow-2xl z-50 transform -translate-x-full transition-transform duration-300 ease-in-out flex flex-col">
        <div
            class="p-6 border-b border-gray-100 dark:border-gray-700 flex justify-between items-center bg-tazkia-navy text-white">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 bg-white rounded flex items-center justify-center p-1 shrink-0">
                    <img src="Logo_-_Univ_Tazkia-1.png" alt="Tazkia Logo" class="w-full h-full object-contain">
                </div>
                <div>
                    <h3 class="font-bold text-base leading-tight">Qur'an Tazkia</h3>
                    <p class="text-xs text-blue-200">Program 5T</p>
                </div>
            </div>
            <button onclick="toggleSidebar()"
                class="w-8 h-8 rounded-full bg-white/10 flex items-center justify-center hover:bg-white/20 transition">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <div class="flex-1 overflow-y-auto p-4 space-y-2 font-medium">
            <button onclick="switchMainView('view-home'); toggleSidebar();"
                class="w-full text-left px-4 py-3 rounded-xl hover:bg-blue-50 dark:hover:bg-gray-700 text-gray-700 dark:text-gray-200 hover:text-tazkia-navy dark:hover:text-white flex items-center gap-3 transition">
                <i class="fa-solid fa-house w-5 text-tazkia-orange"></i> Beranda
            </button>
            <button onclick="switchMainView('view-quran-directory'); toggleSidebar();"
                class="w-full text-left px-4 py-3 rounded-xl hover:bg-blue-50 dark:hover:bg-gray-700 text-gray-700 dark:text-gray-200 hover:text-tazkia-navy dark:hover:text-white flex items-center gap-3 transition">
                <i class="fa-solid fa-book-open w-5 text-tazkia-orange"></i> Al-Qur'an
            </button>
            <button onclick="switchMainView('view-quiz'); toggleSidebar();"
                class="w-full text-left px-4 py-3 rounded-xl hover:bg-blue-50 dark:hover:bg-gray-700 text-gray-700 dark:text-gray-200 hover:text-tazkia-navy dark:hover:text-white flex items-center gap-3 transition">
                <i class="fa-solid fa-clipboard-question w-5 text-tazkia-orange"></i> Kuis Harian
            </button>
            <button onclick="switchMainView('view-donasi'); toggleSidebar();"
                class="w-full text-left px-4 py-3 rounded-xl hover:bg-blue-50 dark:hover:bg-gray-700 text-gray-700 dark:text-gray-200 hover:text-tazkia-navy dark:hover:text-white flex items-center gap-3 transition">
                <i class="fa-solid fa-hand-holding-dollar w-5 text-tazkia-orange"></i> Donasi & Wakaf
            </button>
            <button onclick="switchMainView('view-tajwid'); toggleSidebar();"
                class="w-full text-left px-4 py-3 rounded-xl hover:bg-blue-50 dark:hover:bg-gray-700 text-gray-700 dark:text-gray-200 hover:text-tazkia-navy dark:hover:text-white flex items-center gap-3 transition">
                <i class="fa-solid fa-graduation-cap w-5 text-tazkia-orange"></i> Panduan Tajwid
            </button>
            <button onclick="switchMainView('view-ekonomi'); toggleSidebar();"
                class="w-full text-left px-4 py-3 rounded-xl hover:bg-blue-50 dark:hover:bg-gray-700 text-gray-700 dark:text-gray-200 hover:text-tazkia-navy dark:hover:text-white flex items-center gap-3 transition">
                <i class="fa-solid fa-scale-balanced w-5 text-tazkia-orange"></i> Ayat Hadist Ekonomi
            </button>
            <a href="<?php echo e(route('hadist.index')); ?>"
                class="w-full text-left px-4 py-3 rounded-xl hover:bg-blue-50 dark:hover:bg-gray-700 text-gray-700 dark:text-gray-200 hover:text-tazkia-navy dark:hover:text-white flex items-center gap-3 transition">
                <i class="fa-solid fa-book-bookmark w-5 text-tazkia-orange"></i> Hadist Pilihan
            </a>
            <button onclick="switchMainView('view-about'); toggleSidebar();"
                class="w-full text-left px-4 py-3 rounded-xl hover:bg-blue-50 dark:hover:bg-gray-700 text-gray-700 dark:text-gray-200 hover:text-tazkia-navy dark:hover:text-white flex items-center gap-3 transition">
                <i class="fa-solid fa-circle-info w-5 text-tazkia-orange"></i> About (Tentang Kami)
            </button>

            <!-- Dynamic Auth Section -->
            <div id="sidebar-auth-section" class="mt-4 pt-4 border-t border-gray-100 dark:border-gray-700">
                <?php if(auth()->guard()->check()): ?>
                    <div class="px-4 mb-2 flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-tazkia-navy text-white flex items-center justify-center font-bold">
                            <?php echo e(substr(Auth::user()->name, 0, 1)); ?>

                        </div>
                        <div class="flex-1 overflow-hidden">
                            <p class="font-bold text-gray-800 dark:text-white truncate"><?php echo e(Auth::user()->name); ?></p>
                            <p class="text-xs text-gray-500 truncate"><?php echo e(Auth::user()->email); ?></p>
                        </div>
                    </div>
                    <?php if(Auth::user()->role === 'admin' || Auth::user()->is_admin == 'true'): ?>
                        <a href="/admin" class="w-full text-left px-4 py-3 rounded-xl hover:bg-orange-50 dark:hover:bg-orange-950/30 text-tazkia-orange font-bold flex items-center gap-3 transition">
                            <i class="fa-solid fa-shield-halved w-5"></i> Console Admin
                        </a>
                    <?php endif; ?>

                    <form method="POST" action="<?php echo e(route('logout')); ?>" class="w-full">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="w-full text-left px-4 py-3 rounded-xl hover:bg-gray-100 dark:hover:bg-gray-800 text-gray-700 dark:text-gray-300 flex items-center gap-3 transition">
                            <i class="fa-solid fa-right-from-bracket w-5 text-gray-400"></i> Logout
                        </button>
                    </form>
                <?php else: ?>
                    <a href="<?php echo e(route('login')); ?>" class="w-full bg-tazkia-navy hover:bg-tazkia-navyLight text-white font-bold py-3 rounded-xl flex items-center justify-center gap-2 transition mb-2">
                        <i class="fa-solid fa-right-to-bracket"></i> Login / Register
                    </a>
                <?php endif; ?>
            </div>
        </div>
        <div class="p-4 border-t border-gray-100 dark:border-gray-700 text-center text-xs text-gray-400">
            Quran Tazkia v2.8 &bull; 2026
        </div>
    </aside>

    <main class="flex-1 max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 py-6 pb-24 md:pb-10">
        <?php echo $__env->yieldContent('content'); ?>
    </main>

    <?php echo $__env->make('quran.partials.settings-modal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php echo $__env->make('quran.partials.share-modal', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    <div id="action-modal" class="fixed inset-0 bg-black/50 z-50 hidden flex items-center justify-center p-4">
        <div
            class="bg-white dark:bg-tazkia-darkCard dark:text-white rounded-3xl w-full max-w-lg shadow-2xl p-6 max-h-[90vh] overflow-y-auto">
            <div class="flex justify-between items-center mb-4">
                <h3 id="action-modal-title" class="font-bold text-lg text-tazkia-navy dark:text-white">Modul
                    Pembelajaran</h3>
                <button onclick="closeActionModal()"
                    class="w-8 h-8 rounded-full bg-gray-100 dark:bg-gray-800 flex items-center justify-center"><i
                        class="fa-solid fa-xmark"></i></button>
            </div>
            <div class="space-y-4">
                <div id="action-modal-desc" class="text-sm text-gray-600 dark:text-gray-300 leading-relaxed">
                    Deskripsi modul pembelajaran 5T Tazkia.
                </div>
                <div id="action-modal-video-container" class="hidden relative w-full pb-[56.25%] rounded-2xl overflow-hidden bg-black shadow">
                    <iframe id="action-modal-video" class="absolute inset-0 w-full h-full" src=""
                        title="YouTube video player" frameborder="0"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                        allowfullscreen></iframe>
                </div>
            </div>
            <div class="mt-6 pt-4 border-t border-gray-100 dark:border-gray-700 flex justify-end gap-3">
                <a href="<?php echo e(route('tajwid.index')); ?>"
                    class="bg-blue-600 text-white font-semibold py-2 px-5 rounded-xl text-sm transition flex items-center">Panduan Tajwid</a>
                <button onclick="closeActionModal()"
                    class="bg-gray-200 dark:bg-gray-700 text-gray-800 dark:text-white font-semibold py-2 px-5 rounded-xl text-sm transition">Close</button>
            </div>
        </div>
    </div>

    <nav id="main-nav"
        class="md:hidden fixed bottom-0 w-full bg-white dark:bg-tazkia-darkCard border-t border-gray-100 dark:border-gray-700 pb-safe pt-2 px-6 flex justify-between items-center rounded-t-3xl shadow z-40">
        <button onclick="switchMainView('view-home')"
            class="flex flex-col items-center p-2 text-tazkia-orange transition w-1/5"><i
                class="fa-solid fa-house text-xl mb-1"></i><span class="text-[10px]">Home</span></button>
        <a href="<?php echo e(route('hadist.index')); ?>"
            class="flex flex-col items-center p-2 text-gray-400 dark:text-gray-500 transition w-1/5"><i
                class="fa-solid fa-book-bookmark text-xl mb-1"></i><span class="text-[10px]">Hadist</span></a>
        <button onclick="switchMainView('view-quran-directory')"
            class="flex flex-col items-center p-2 text-gray-400 dark:text-gray-500 transition w-1/5"><i
                class="fa-solid fa-book-open text-xl mb-1"></i><span class="text-[10px]">Quran</span></button>
        <button onclick="switchMainView('view-quiz')"
            class="flex flex-col items-center p-2 text-gray-400 dark:text-gray-500 transition w-1/5"><i
                class="fa-solid fa-brain text-xl mb-1"></i><span class="text-[10px]">Quiz</span></button>
        <button onclick="switchMainView('view-donasi')"
            class="flex flex-col items-center p-2 text-gray-400 dark:text-gray-500 transition w-1/5"><i
                class="fa-solid fa-hand-holding-dollar text-xl mb-1"></i><span
                class="text-[10px]">Donate</span></button>
    </nav>

    <script>
        const allSurahs = [
            { id: 1, name: "Al-Fatihah", translation: "The Opener", arabic: "الفاتحة", ayat: 7, type: "Makkiyah" },
            { id: 2, name: "Al-Baqarah", translation: "The Cow", arabic: "البقرة", ayat: 286, type: "Madaniyah" },
            { id: 3, name: "Ali 'Imran", translation: "Family of Imran", arabic: "آل عمران", ayat: 200, type: "Madaniyah" },
            { id: 4, name: "An-Nisa'", translation: "The Women", arabic: "النساء", ayat: 176, type: "Madaniyah" },
            { id: 5, name: "Al-Ma'idah", translation: "The Table Spread", arabic: "المائدة", ayat: 120, type: "Madaniyah" },
            { id: 6, name: "Al-An'am", translation: "The Cattle", arabic: "الأنعام", ayat: 165, type: "Makkiyah" },
            { id: 7, name: "Al-A'raf", translation: "The Heights", arabic: "الأعراف", ayat: 206, type: "Makkiyah" },
            { id: 8, name: "Al-Anfal", translation: "The Spoils of War", arabic: "الأنفال", ayat: 75, type: "Madaniyah" },
            { id: 9, name: "At-Tawbah", translation: "The Repentance", arabic: "التوبة", ayat: 129, type: "Madaniyah" },
            { id: 10, name: "Yunus", translation: "Jonah", arabic: "يونس", ayat: 109, type: "Makkiyah" },
            { id: 11, name: "Hud", translation: "Hud", arabic: "هود", ayat: 123, type: "Makkiyah" },
            { id: 12, name: "Yusuf", translation: "Joseph", arabic: "يوسف", ayat: 111, type: "Makkiyah" },
            { id: 13, name: "Ar-Ra'd", translation: "The Thunder", arabic: "الرعد", ayat: 43, type: "Madaniyah" },
            { id: 14, name: "Ibrahim", translation: "Abraham", arabic: "إبراهيم", ayat: 52, type: "Makkiyah" },
            { id: 15, name: "Al-Hijr", translation: "The Rocky Tract", arabic: "الحجر", ayat: 99, type: "Makkiyah" },
            { id: 16, name: "An-Nahl", translation: "The Bee", arabic: "النحل", ayat: 128, type: "Makkiyah" },
            { id: 17, name: "Al-Isra'", translation: "The Night Journey", arabic: "الإسراء", ayat: 111, type: "Makkiyah" },
            { id: 18, name: "Al-Kahf", translation: "The Cave", arabic: "الكهف", ayat: 110, type: "Makkiyah" },
            { id: 19, name: "Maryam", translation: "Mary", arabic: "مريم", ayat: 98, type: "Makkiyah" },
            { id: 20, name: "Ta-Ha", translation: "Ta-Ha", arabic: "طه", ayat: 135, type: "Makkiyah" },
            { id: 21, name: "Al-Anbiya", translation: "The Prophets", arabic: "الأنبياء", ayat: 112, type: "Makkiyah" },
            { id: 22, name: "Al-Hajj", translation: "The Pilgrimage", arabic: "الحج", ayat: 78, type: "Madaniyah" },
            { id: 23, name: "Al-Mu'minun", translation: "The Believers", arabic: "المؤمنون", ayat: 118, type: "Makkiyah" },
            { id: 24, name: "An-Nur", translation: "The Light", arabic: "النور", ayat: 64, type: "Madaniyah" },
            { id: 25, name: "Al-Furqan", translation: "The Criterion", arabic: "الفرقان", ayat: 77, type: "Makkiyah" },
            { id: 26, name: "As-Su'ara", translation: "The Poets", arabic: "الشعراء", ayat: 227, type: "Makkiyah" },
            { id: 27, name: "An-Naml", translation: "The Ant", arabic: "النمل", ayat: 93, type: "Makkiyah" },
            { id: 28, name: "Al-Qasas", translation: "The Stories", arabic: "القصص", ayat: 88, type: "Makkiyah" },
            { id: 29, name: "Al-'Ankabut", translation: "The Spider", arabic: "العنكبوت", ayat: 69, type: "Makkiyah" },
            { id: 30, name: "Ar-Rum", translation: "The Romans", arabic: "الروم", ayat: 60, type: "Makkiyah" },
            { id: 31, name: "Luqman", translation: "Luqman", arabic: "لقمان", ayat: 34, type: "Makkiyah" },
            { id: 32, name: "As-Sajdah", translation: "The Prostration", arabic: "السجدة", ayat: 30, type: "Makkiyah" },
            { id: 33, name: "Al-Ahzab", translation: "The Combined Forces", arabic: "الأحزاب", ayat: 73, type: "Madaniyah" },
            { id: 34, name: "Saba", translation: "Sheba", arabic: "سبأ", ayat: 54, type: "Makkiyah" },
            { id: 35, name: "Fatir", translation: "The Originator", arabic: "فاطر", ayat: 45, type: "Makkiyah" },
            { id: 36, name: "Ya-Sin", translation: "Ya-Sin", arabic: "يس", ayat: 83, type: "Makkiyah" },
            { id: 37, name: "As-Saffat", translation: "Those Ranged in Ranks", arabic: "الصافات", ayat: 182, type: "Makkiyah" },
            { id: 38, name: "Sad", translation: "The Letter Sad", arabic: "ص", ayat: 88, type: "Makkiyah" },
            { id: 39, name: "Az-Zumar", translation: "The Troops", arabic: "الزمر", ayat: 75, type: "Makkiyah" },
            { id: 40, name: "Ghafir", translation: "The Forgiver", arabic: "غافر", ayat: 85, type: "Makkiyah" },
            { id: 41, name: "Fussilat", translation: "Explained in Detail", arabic: "فصلت", ayat: 54, type: "Makkiyah" },
            { id: 42, name: "Ash-Shura", translation: "The Consultation", arabic: "الشورى", ayat: 53, type: "Makkiyah" },
            { id: 43, name: "Az-Zukhruf", translation: "The Gold Adornments", arabic: "الزخرف", ayat: 89, type: "Makkiyah" },
            { id: 44, name: "Ad-Dukhan", translation: "The Smoke", arabic: "الدخان", ayat: 59, type: "Makkiyah" },
            { id: 45, name: "Al-Jathiyah", translation: "The Crouching", arabic: "الجاثية", ayat: 37, type: "Makkiyah" },
            { id: 46, name: "Al-Ahqaf", translation: "The Curved Sand-hills", arabic: "الأحقاف", ayat: 35, type: "Makkiyah" },
            { id: 47, name: "Muhammad", translation: "Muhammad", arabic: "محمد", ayat: 38, type: "Madaniyah" },
            { id: 48, name: "Al-Fath", translation: "The Victory", arabic: "الفتح", ayat: 29, type: "Madaniyah" },
            { id: 49, name: "Al-Hujurat", translation: "The Dwellings", arabic: "الحجرات", ayat: 18, type: "Madaniyah" },
            { id: 50, name: "Qaf", translation: "The Letter Qaf", arabic: "ق", ayat: 45, type: "Makkiyah" },
            { id: 51, name: "Adh-Dhariyat", translation: "The Scatterers", arabic: "الذاريات", ayat: 60, type: "Makkiyah" },
            { id: 52, name: "At-Tur", translation: "The Mount", arabic: "الطور", ayat: 49, type: "Makkiyah" },
            { id: 53, name: "An-Najm", translation: "The Star", arabic: "النجم", ayat: 62, type: "Makkiyah" },
            { id: 54, name: "Al-Qamar", translation: "The Moon", arabic: "القمر", ayat: 55, type: "Makkiyah" },
            { id: 55, name: "Ar-Rahman", translation: "The Most Gracious", arabic: "الرحمن", ayat: 78, type: "Madaniyah" },
            { id: 56, name: "Al-Waqi'ah", translation: "The Inevitable", arabic: "الواقعة", ayat: 96, type: "Makkiyah" },
            { id: 57, name: "Al-Hadid", translation: "The Iron", arabic: "الحديد", ayat: 29, type: "Madaniyah" },
            { id: 58, name: "Al-Mujadila", translation: "The Pleading Woman", arabic: "المجادلة", ayat: 22, type: "Madaniyah" },
            { id: 59, name: "Al-Hashr", translation: "The Gathering", arabic: "الحشر", ayat: 24, type: "Madaniyah" },
            { id: 60, name: "Al-Mumtahanah", translation: "The Examined One", arabic: "الممتحنة", ayat: 13, type: "Madaniyah" },
            { id: 61, name: "As-Saff", translation: "The Row", arabic: "الصف", ayat: 14, type: "Madaniyah" },
            { id: 62, name: "Al-Jumu'ah", translation: "Friday", arabic: "الجمعة", ayat: 11, type: "Madaniyah" },
            { id: 63, name: "Al-Munafiqun", translation: "The Hypocrites", arabic: "المنافقون", ayat: 11, type: "Madaniyah" },
            { id: 64, name: "At-Taghabun", translation: "Mutual Loss and Gain", arabic: "التغابن", ayat: 18, type: "Madaniyah" },
            { id: 65, name: "At-Talaq", translation: "The Divorce", arabic: "الطلاق", ayat: 12, type: "Madaniyah" },
            { id: 66, name: "At-Tahrim", translation: "The Prohibition", arabic: "التحريم", ayat: 12, type: "Madaniyah" },
            { id: 67, name: "Al-Mulk", translation: "Dominion", arabic: "الملك", ayat: 30, type: "Makkiyah" },
            { id: 68, name: "Al-Qalam", translation: "The Pen", arabic: "القلم", ayat: 52, type: "Makkiyah" },
            { id: 69, name: "Al-Haqqah", translation: "The Inevitable Truth", arabic: "الحاقة", ayat: 52, type: "Makkiyah" },
            { id: 70, name: "Al-Ma'arij", translation: "The Ways of Ascent", arabic: "المعارج", ayat: 44, type: "Makkiyah" },
            { id: 71, name: "Nuh", translation: "Noah", arabic: "نوح", ayat: 28, type: "Makkiyah" },
            { id: 72, name: "Al-Jinn", translation: "The Jinn", arabic: "الجن", ayat: 28, type: "Makkiyah" },
            { id: 73, name: "Al-Muzzammil", translation: "The Enshrouded One", arabic: "المزمل", ayat: 20, type: "Makkiyah" },
            { id: 74, name: "Al-Muddaththir", translation: "The Cloaked One", arabic: "المدثر", ayat: 56, type: "Makkiyah" },
            { id: 75, name: "Al-Qiyamah", translation: "The Resurrection", arabic: "القيامة", ayat: 40, type: "Makkiyah" },
            { id: 76, name: "Al-Insan", translation: "Man", arabic: "الإنسان", ayat: 31, type: "Madaniyah" },
            { id: 77, name: "Al-Mursalat", translation: "Those Sent Forth", arabic: "المرسلات", ayat: 50, type: "Makkiyah" },
            { id: 78, name: "An-Naba'", translation: "The Great News", arabic: "النبأ", ayat: 40, type: "Makkiyah" },
            { id: 79, name: "An-Nazi'at", translation: "Those Who Pull Out", arabic: "النازعات", ayat: 46, type: "Makkiyah" },
            { id: 80, name: "Abasa", translation: "He Frowned", arabic: "عبس", ayat: 42, type: "Makkiyah" },
            { id: 81, name: "At-Takwir", translation: "The Overthrowing", arabic: "التكوير", ayat: 29, type: "Makkiyah" },
            { id: 82, name: "Al-Infitar", translation: "The Cleaving", arabic: "الانفطار", ayat: 19, type: "Makkiyah" },
            { id: 83, name: "Al-Mutaffifin", translation: "Defrauding", arabic: "المطففين", ayat: 36, type: "Makkiyah" },
            { id: 84, name: "Al-Inshiqaq", translation: "The Splitting Asunder", arabic: "الانشقاق", ayat: 25, type: "Makkiyah" },
            { id: 85, name: "Al-Buruj", translation: "The Big Stars", arabic: "البروج", ayat: 22, type: "Makkiyah" },
            { id: 86, name: "At-Tariq", translation: "The Nightcomer", arabic: "الطارق", ayat: 17, type: "Makkiyah" },
            { id: 87, name: "Al-A'la", translation: "The Most High", arabic: "الأعلى", ayat: 19, type: "Makkiyah" },
            { id: 88, name: "Al-Ghashiyah", translation: "The Overwhelming", arabic: "الغاشية", ayat: 26, type: "Makkiyah" },
            { id: 89, name: "Al-Fajr", translation: "The Dawn", arabic: "الفجر", ayat: 30, type: "Makkiyah" },
            { id: 90, name: "Al-Balad", translation: "The City", arabic: "البلد", ayat: 20, type: "Makkiyah" },
            { id: 91, name: "Ash-Shams", translation: "The Sun", arabic: "الشمس", ayat: 15, type: "Makkiyah" },
            { id: 92, name: "Al-Lail", translation: "The Night", arabic: "الليل", ayat: 21, type: "Makkiyah" },
            { id: 93, name: "Ad-Duha", translation: "The Morning Hours", arabic: "الضحى", ayat: 11, type: "Makkiyah" },
            { id: 94, name: "Ash-Sharh", translation: "The Relief", arabic: "الشرح", ayat: 8, type: "Makkiyah" },
            { id: 95, name: "At-Tin", translation: "The Fig", arabic: "التين", ayat: 8, type: "Makkiyah" },
            { id: 96, name: "Al-'Alaq", translation: "The Clot", arabic: "العلق", ayat: 19, type: "Makkiyah" },
            { id: 97, name: "Al-Qadr", translation: "The Power", arabic: "القدر", ayat: 5, type: "Makkiyah" },
            { id: 98, name: "Al-Bayyinah", translation: "The Clear Evidence", arabic: "البينة", ayat: 8, type: "Madaniyah" },
            { id: 99, name: "Az-Zalzalah", translation: "The Earthquake", arabic: "الزلزال", ayat: 8, type: "Madaniyah" },
            { id: 100, name: "Al-'Adiyat", translation: "The Racers", arabic: "العاديات", ayat: 11, type: "Makkiyah" },
            { id: 101, name: "Al-Qari'ah", translation: "The Striking Hour", arabic: "القارعة", ayat: 11, type: "Makkiyah" },
            { id: 102, name: "At-Takathur", translation: "Piling Up", arabic: "التكاثر", ayat: 8, type: "Makkiyah" },
            { id: 103, name: "Al-'Asr", translation: "The Time", arabic: "العصر", ayat: 3, type: "Makkiyah" },
            { id: 104, name: "Al-Humazah", translation: "The Slanderer", arabic: "الهمزة", ayat: 9, type: "Makkiyah" },
            { id: 105, name: "Al-Fil", translation: "The Elephant", arabic: "الفيل", ayat: 5, type: "Makkiyah" },
            { id: 106, name: "Quraysh", translation: "Quraysh", arabic: "قريش", ayat: 4, type: "Makkiyah" },
            { id: 107, name: "Al-Ma'un", translation: "Small Kindnesses", arabic: "الماعون", ayat: 7, type: "Makkiyah" },
            { id: 108, name: "Al-Kawthar", translation: "Abundance", arabic: "الكوثر", ayat: 3, type: "Makkiyah" },
            { id: 109, name: "Al-Kafirun", translation: "The Disbelievers", arabic: "الكافرون", ayat: 6, type: "Makkiyah" },
            { id: 110, name: "An-Nasr", translation: "The Help", arabic: "النصر", ayat: 3, type: "Madaniyah" },
            { id: 111, name: "Al-Masad", translation: "The Palm Fiber", arabic: "المسد", ayat: 5, type: "Makkiyah" },
            { id: 112, name: "Al-Ikhlas", translation: "Sincerity", arabic: "الإخلاص", ayat: 4, type: "Makkiyah" },
            { id: 113, name: "Al-Falaq", translation: "The Daybreak", arabic: "الفلق", ayat: 5, type: "Makkiyah" },
            { id: 114, name: "An-Nas", translation: "Mankind", arabic: "الناس", ayat: 6, type: "Makkiyah" }
        ];

        let currentSurahIndex = 0;
        let currentReaderPage = 1;
        let currentMembacaLang = 'arab';

        function toggleDarkMode() {
            const body = document.body;
            const icon = document.getElementById('darkModeIcon');
            if (body.classList.contains('light')) {
                body.classList.remove('light');
                body.classList.add('dark', 'bg-tazkia-darkBg');
                icon.className = 'fa-solid fa-sun text-xl text-yellow-400';
                showCustomMessage('Mode Gelap', 'Tampilan beralih ke Mode Gelap');
            } else {
                body.classList.remove('dark', 'bg-tazkia-darkBg');
                body.classList.add('light');
                icon.className = 'fa-solid fa-moon text-xl text-gray-500';
                showCustomMessage('Mode Terang', 'Tampilan beralih ke Mode Terang');
            }
        }

        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar-menu');
            const overlay = document.getElementById('sidebar-overlay');
            if (sidebar.classList.contains('-translate-x-full')) {
                sidebar.classList.remove('-translate-x-full');
                overlay.classList.remove('hidden');
            } else {
                sidebar.classList.add('-translate-x-full');
                overlay.classList.add('hidden');
            }
        }


        function initDirectory() {
            renderSurahList();
            renderJuzList();
            renderHalamanList();
            renderIndexList();
        }

        function renderSurahList() {
            const container = document.getElementById('list-surah');
            if (!container) return;
            container.innerHTML = "";
            allSurahs.forEach(surah => {
                const card = document.createElement('div');
                card.className = "group bg-white dark:bg-tazkia-darkCard rounded-2xl flex items-center justify-between p-4 cursor-pointer shadow-sm border border-gray-100 dark:border-gray-700 hover:shadow-md transition-all";
                card.onclick = () => openQuranReader(surah.id);
                card.innerHTML = `
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0 bg-tazkia-navy dark:bg-gray-800 group-hover:bg-tazkia-orange transition-colors">
                            <span class="font-bold text-white text-xs">${surah.id}</span>
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-800 dark:text-white text-base group-hover:text-tazkia-navy transition-colors">${surah.name}</h4>
                            <div class="flex items-center gap-2 mt-0.5">
                                <span class="text-[10px] uppercase font-bold tracking-wider px-2 py-0.5 bg-blue-50 dark:bg-gray-800 text-tazkia-navy dark:text-blue-300 rounded">${surah.type}</span>
                                <span class="text-xs text-gray-400 font-medium">• ${surah.ayat} Ayat</span>
                            </div>
                        </div>
                    </div>
                    <div class="font-arabic text-xl text-gray-700 dark:text-gray-200">${surah.arabic}</div>
                `;
                container.appendChild(card);
            });
        }

        function renderJuzList() {
            const container = document.getElementById('list-juz');
            if (!container) return;
            container.innerHTML = "";
            for (let j = 1; j <= 30; j++) {
                const card = document.createElement('div');
                card.className = "group bg-white dark:bg-tazkia-darkCard rounded-2xl flex items-center justify-between p-4 cursor-pointer shadow-sm border border-gray-100 dark:border-gray-700 hover:shadow-md hover:border-tazkia-orange active:ring-2 active:ring-tazkia-orange active:border-tazkia-orange transition-all";
                card.onclick = () => showCustomMessage('Juz', `Membuka Juz ${j}`);
                card.innerHTML = `
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0 bg-tazkia-navy dark:bg-gray-800 group-hover:bg-tazkia-orange transition-colors">
                            <span class="font-bold text-white text-xs">${j}</span>
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-800 dark:text-white text-base group-hover:text-tazkia-navy transition-colors">Juz ${j}</h4>
                            <p class="text-xs text-gray-400 font-medium italic">Part ${j}</p>
                        </div>
                    </div>
                    <div class="font-arabic text-xl text-gray-700 dark:text-gray-200">الجزء ${j}</div>
                `;
                container.appendChild(card);
            }
        }

        function renderIndexList() {
            const container = document.getElementById('list-index');
            if (!container) return;
            const topics = [
                { id: 1, title: "Bangsa Terdahulu", desc: "Daftar Ayat Al-Quran yang menjelaskan tentang Bangsa Terdahulu" },
                { id: 2, title: "Ibadah", desc: "Daftar Ayat Al-Quran yang menjelaskan tentang Ibadah" },
                { id: 3, title: "Muamalat", desc: "Daftar Ayat Al-Quran yang menjelaskan tentang Muamalat" },
                { id: 4, title: "Sejarah", desc: "Daftar Ayat Al-Quran yang menjelaskan tentang Sejarah" }
            ];
            container.innerHTML = "";
            topics.forEach(t => {
                const card = document.createElement('div');
                card.className = "group bg-white dark:bg-tazkia-darkCard rounded-2xl flex items-center justify-between p-4 cursor-pointer shadow-sm border border-gray-100 dark:border-gray-700 hover:shadow-md hover:border-tazkia-orange active:ring-2 active:ring-tazkia-orange active:border-tazkia-orange transition-all";
                card.onclick = () => showCustomMessage('Index Ayat', `Membuka topik ${t.title}`);
                card.innerHTML = `
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0 bg-tazkia-navy dark:bg-gray-800 group-hover:bg-tazkia-orange transition-colors">
                            <span class="font-bold text-white text-xs">${t.id}</span>
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-800 dark:text-white text-base group-hover:text-tazkia-navy transition-colors">${t.title}</h4>
                            <p class="text-xs text-gray-400 font-medium">${t.desc}</p>
                        </div>
                    </div>
                `;
                container.appendChild(card);
            });
        }

        function renderHalamanList() {
            const container = document.getElementById('list-halaman');
            if (!container) return;
            container.innerHTML = "";
            for (let j = 1; j <= 604; j++) {
                const card = document.createElement('div');
                card.className = "group bg-white dark:bg-tazkia-darkCard rounded-2xl flex items-center justify-center gap-2 p-3 cursor-pointer shadow-sm border border-gray-100 dark:border-gray-700 hover:shadow-md hover:border-tazkia-orange active:ring-2 active:ring-tazkia-orange active:border-tazkia-orange transition-all text-center";
                card.onclick = () => {
                    // Prototype mapping: Page N opens Surah N (up to 114)
                    let surahIdx = j - 1;
                    if (surahIdx >= allSurahs.length) surahIdx = allSurahs.length - 1;

                    currentSurahIndex = surahIdx;
                    currentReaderPage = j;
                    renderReaderPage();
                    switchMainView('view-quran-page');
                };
                card.innerHTML = `
                    <i class="fa-regular fa-bookmark text-tazkia-orange"></i>
                    <h4 class="font-bold text-gray-800 dark:text-white text-sm group-hover:text-tazkia-navy transition-colors">Hal ${j}</h4>
                `;
                container.appendChild(card);
            }
        }

        function switchIndexTab(tab, btn) {
            document.querySelectorAll('.index-tab').forEach(b => {
                b.className = "index-tab bg-white dark:bg-tazkia-darkCard text-gray-600 dark:text-gray-300 font-semibold py-2 px-6 rounded-xl text-sm hover:bg-gray-50 border border-gray-200 dark:border-gray-700 transition shadow-sm";
            });
            btn.className = "index-tab bg-tazkia-navy text-white font-semibold py-2 px-6 rounded-xl text-sm transition shadow-sm";

            document.getElementById('list-surah').classList.add('hidden');
            document.getElementById('list-juz').classList.add('hidden');
            document.getElementById('list-halaman').classList.add('hidden');
            document.getElementById('list-index').classList.add('hidden');

            if (tab === 'surah') document.getElementById('list-surah').classList.remove('hidden');
            if (tab === 'juz') document.getElementById('list-juz').classList.remove('hidden');
            if (tab === 'halaman') document.getElementById('list-halaman').classList.remove('hidden');
            if (tab === 'index') document.getElementById('list-index').classList.remove('hidden');
        }

        function filterDirectory(e) {
            const query = e.target.value.toLowerCase();
        }

        function openQuranReader(surahId) {
            currentSurahIndex = allSurahs.findIndex(s => s.id === parseInt(surahId));
            if (currentSurahIndex === -1) currentSurahIndex = 0;
            renderReaderPage();
            switchMainView('view-quran-page');
        }

        function renderReaderPage() {
            const surah = allSurahs[currentSurahIndex];
            document.getElementById('reader-surah-label').innerText = surah.name;
            const surahLabelShort = document.getElementById('reader-surah-label-short');
            if (surahLabelShort) surahLabelShort.innerText = surah.id;

            document.getElementById('reader-surah-arabic').innerText = surah.arabic;
            document.getElementById('reader-surah-name').innerText = surah.name;
            document.getElementById('reader-surah-desc').innerText = `${surah.type} • ${surah.ayat} Ayat`;

            document.getElementById('reader-ayat-label').innerText = `Ayat 1`;
            const ayatLabelShort = document.getElementById('reader-ayat-label-short');
            if (ayatLabelShort) ayatLabelShort.innerText = `1`;

            const halLabel = document.getElementById('reader-halaman-label');
            if (halLabel) halLabel.innerText = `Halaman ${currentReaderPage}`;
            const halLabelShort = document.getElementById('reader-halaman-label-short');
            if (halLabelShort) halLabelShort.innerText = `${currentReaderPage}`;

            // Prototype mock Juz / Hizb based on page
            let mockJuz = Math.ceil(currentReaderPage / 20);
            if (mockJuz > 30) mockJuz = 30;
            let mockHizb = Math.ceil(currentReaderPage / 10);
            if (mockHizb > 60) mockHizb = 60;
            const juzLabel = document.getElementById('reader-juz-hizb-label');
            if (juzLabel) juzLabel.innerText = `Juz ${mockJuz} / Hizb ${mockHizb}`;

            const container = document.getElementById('reader-verses-container');
            container.innerHTML = "";
            const mushafContainer = document.getElementById('reader-mushaf-container');
            if (mushafContainer) mushafContainer.innerHTML = "";

            let mushafHTML = "";

            if (currentMembacaLang === 'arab') {
                for (let i = 1; i <= Math.min(surah.ayat, 5); i++) {
                    const arabicWords = ["بِسْمِ", "اللَّهِ", "الرَّحْمَٰنِ", "الرَّحِيمِ"];
                    const indonesianTranslations = ["Dengan nama", "Allah", "Yang Maha Pengasih", "Maha Penyayang"];

                    let verseHTML = "";
                    for (let w = 0; w < arabicWords.length; w++) {
                        verseHTML += `
                        <span class="relative group cursor-pointer hover:text-tazkia-orange transition-colors duration-300 inline-block">
                            ${arabicWords[w]}
                            
                            <!-- Interactive Tooltip (visible on hover) -->
                            <div class="absolute bottom-full left-1/2 -translate-x-1/2 mb-1 flex items-center gap-1 opacity-0 group-hover:opacity-100 transition-opacity duration-300 delay-1000 pointer-events-none group-hover:pointer-events-auto z-20 pb-2" dir="ltr">
                                <!-- "..." Button container (relative for dropdown) -->
                                <div class="relative">
                                    <button class="bg-[#1C9696] hover:bg-teal-700 text-white rounded w-8 h-8 flex items-center justify-center shadow-md transition" onclick="toggleWordDropdown(event, this)">
                                        <i class="fa-solid fa-ellipsis"></i>
                                    </button>
                                    
                                    <!-- Dropdown Menu -->
                                    <div class="word-dropdown-menu hidden absolute top-full left-0 mt-2 bg-white dark:bg-tazkia-darkCard rounded-xl shadow-xl border border-gray-100 dark:border-gray-700 w-48 py-2 text-sm text-gray-700 dark:text-gray-300 font-sans tracking-normal text-left z-30 cursor-default">
                                        <button class="w-full text-left px-4 py-2 hover:bg-gray-50 dark:hover:bg-gray-800 flex items-center gap-3 transition text-gray-600 dark:text-gray-300">
                                            <i class="fa-solid fa-book-open text-gray-400 w-4 text-center"></i> <span>Lagi</span> <i class="fa-solid fa-chevron-right ml-auto text-[10px]"></i>
                                        </button>
                                        <button class="w-full text-left px-4 py-2 hover:bg-gray-50 dark:hover:bg-gray-800 flex items-center gap-3 transition text-gray-600 dark:text-gray-300">
                                            <i class="fa-solid fa-play text-gray-400 w-4 text-center"></i> <span>Bermain dari Kata</span>
                                        </button>
                                        <button class="w-full text-left px-4 py-2 hover:bg-gray-50 dark:hover:bg-gray-800 flex items-center gap-3 transition text-gray-600 dark:text-gray-300">
                                            <i class="fa-regular fa-bookmark text-gray-400 w-4 text-center"></i> <span>Simpan ayat</span>
                                        </button>
                                        <button class="w-full text-left px-4 py-2 hover:bg-gray-50 dark:hover:bg-gray-800 flex items-center gap-3 transition text-gray-600 dark:text-gray-300">
                                            <i class="fa-regular fa-pen-to-square text-gray-400 w-4 text-center"></i> <span>Catatlah</span>
                                        </button>
                                        <button class="w-full text-left px-4 py-2 hover:bg-gray-50 dark:hover:bg-gray-800 flex items-center gap-3 transition text-gray-600 dark:text-gray-300">
                                            <i class="fa-solid fa-repeat text-gray-400 w-4 text-center"></i> <span>Ulangi Ayat</span>
                                        </button>
                                    </div>
                                </div>
                                
                                <!-- Translation Button -->
                                <button class="bg-[#1C9696] hover:bg-teal-700 text-white rounded px-3 h-8 flex items-center gap-1 whitespace-nowrap shadow-md text-sm font-sans tracking-normal transition">
                                    ${indonesianTranslations[w]} <i class="fa-solid fa-chevron-right text-[10px]"></i>
                                </button>
                            </div>
                        </span> `;
                    }

                    const verseNumber = `<span class="inline-flex items-center justify-center w-8 h-8 text-sm bg-blue-50 dark:bg-gray-800 text-tazkia-navy dark:text-blue-300 rounded-full mx-2 font-sans font-bold border border-blue-200 dark:border-gray-700 align-middle">${i}</span>`;

                    mushafHTML += `<span class="leading-[3] md:leading-[4] inline-block mb-2">${verseHTML} ${verseNumber}</span> `;
                }
                if (mushafContainer) {
                    mushafContainer.className = "text-right font-arabic text-3xl md:text-4xl text-gray-900 dark:text-white mb-10";
                    mushafContainer.setAttribute('dir', 'rtl');
                }
            } else {
                for (let i = 1; i <= Math.min(surah.ayat, 5); i++) {
                    const verseText = i === 1 ? "Dengan nama Allah Yang Maha Pengasih, Maha Penyayang." : "Segala puji bagi Allah, Tuhan seluruh alam.";
                    const verseNumber = `<span class="font-bold text-tazkia-navy dark:text-blue-300">[${i}]</span>`;
                    mushafHTML += `<span class="inline-block mb-3">${verseText} ${verseNumber}</span><br>`;
                }
                if (mushafContainer) {
                    mushafContainer.className = "text-left leading-relaxed text-gray-800 dark:text-gray-200 text-lg mb-10 font-sans";
                    mushafContainer.setAttribute('dir', 'ltr');
                }
            }
            if (mushafContainer) mushafContainer.innerHTML = mushafHTML;

            // Re-apply mode to maintain hidden states
            setQuranMode(currentQuranMode);

            // Update button styles
            const btnArab = document.getElementById('btn-lang-arab');
            const btnTerjemah = document.getElementById('btn-lang-terjemah');
            if (btnArab && btnTerjemah) {
                if (currentMembacaLang === 'arab') {
                    btnArab.className = "bg-gray-800 dark:bg-gray-700 text-white rounded-full px-5 py-1.5 text-sm font-semibold hover:bg-gray-700 transition shadow-sm";
                    btnTerjemah.className = "bg-white dark:bg-tazkia-darkCard border border-gray-200 dark:border-gray-700 text-gray-700 dark:text-gray-300 rounded-full px-5 py-1.5 text-sm font-semibold hover:bg-gray-50 dark:hover:bg-gray-800 transition shadow-sm";
                } else {
                    btnTerjemah.className = "bg-gray-800 dark:bg-gray-700 text-white rounded-full px-5 py-1.5 text-sm font-semibold hover:bg-gray-700 transition shadow-sm";
                    btnArab.className = "bg-white dark:bg-tazkia-darkCard border border-gray-200 dark:border-gray-700 text-gray-700 dark:text-gray-300 rounded-full px-5 py-1.5 text-sm font-semibold hover:bg-gray-50 dark:hover:bg-gray-800 transition shadow-sm";
                }
            }

            for (let i = 1; i <= Math.min(surah.ayat, 5); i++) {
                const arabicWords = ["بِسْمِ", "اللَّهِ", "الرَّحْمَٰنِ", "الرَّحِيمِ"];
                const indonesianTranslations = ["Dengan nama", "Allah", "Yang Maha Pengasih", "Maha Penyayang"];

                let verseHTML = "";
                for (let w = 0; w < arabicWords.length; w++) {
                    verseHTML += `
                    <span class="relative group cursor-pointer hover:text-tazkia-orange transition-colors duration-300 inline-block">
                        ${arabicWords[w]}
                        
                        <!-- Interactive Tooltip (visible on hover) -->
                        <div class="absolute bottom-full left-1/2 -translate-x-1/2 mb-1 flex items-center gap-1 opacity-0 group-hover:opacity-100 transition-opacity duration-300 delay-1000 pointer-events-none group-hover:pointer-events-auto z-20 pb-2" dir="ltr">
                            <!-- "..." Button container (relative for dropdown) -->
                            <div class="relative">
                                <button class="bg-[#1C9696] hover:bg-teal-700 text-white rounded w-8 h-8 flex items-center justify-center shadow-md transition" onclick="toggleWordDropdown(event, this)">
                                    <i class="fa-solid fa-ellipsis"></i>
                                </button>
                                
                                <!-- Dropdown Menu -->
                                <div class="word-dropdown-menu hidden absolute top-full left-0 mt-2 bg-white dark:bg-tazkia-darkCard rounded-xl shadow-xl border border-gray-100 dark:border-gray-700 w-48 py-2 text-sm text-gray-700 dark:text-gray-300 font-sans tracking-normal text-left z-30 cursor-default">
                                    <button class="w-full text-left px-4 py-2 hover:bg-gray-50 dark:hover:bg-gray-800 flex items-center gap-3 transition text-gray-600 dark:text-gray-300">
                                        <i class="fa-solid fa-book-open text-gray-400 w-4 text-center"></i> <span>Lagi</span> <i class="fa-solid fa-chevron-right ml-auto text-[10px]"></i>
                                    </button>
                                    <button class="w-full text-left px-4 py-2 hover:bg-gray-50 dark:hover:bg-gray-800 flex items-center gap-3 transition text-gray-600 dark:text-gray-300">
                                        <i class="fa-solid fa-play text-gray-400 w-4 text-center"></i> <span>Bermain dari Kata</span>
                                    </button>
                                    <button class="w-full text-left px-4 py-2 hover:bg-gray-50 dark:hover:bg-gray-800 flex items-center gap-3 transition text-gray-600 dark:text-gray-300">
                                        <i class="fa-regular fa-bookmark text-gray-400 w-4 text-center"></i> <span>Simpan ayat</span>
                                    </button>
                                    <button class="w-full text-left px-4 py-2 hover:bg-gray-50 dark:hover:bg-gray-800 flex items-center gap-3 transition text-gray-600 dark:text-gray-300">
                                        <i class="fa-regular fa-pen-to-square text-gray-400 w-4 text-center"></i> <span>Catatlah</span>
                                    </button>
                                    <button class="w-full text-left px-4 py-2 hover:bg-gray-50 dark:hover:bg-gray-800 flex items-center gap-3 transition text-gray-600 dark:text-gray-300">
                                        <i class="fa-solid fa-repeat text-gray-400 w-4 text-center"></i> <span>Ulangi Ayat</span>
                                    </button>
                                </div>
                            </div>
                            
                            <!-- Translation Button -->
                            <button class="bg-[#1C9696] hover:bg-teal-700 text-white rounded px-3 h-8 flex items-center gap-1 whitespace-nowrap shadow-md text-sm font-sans tracking-normal transition">
                                ${indonesianTranslations[w]} <i class="fa-solid fa-chevron-right text-[10px]"></i>
                            </button>
                        </div>
                    </span> `;
                }

                const verseNumber = `<span class="inline-flex items-center justify-center w-8 h-8 text-sm bg-blue-50 dark:bg-gray-800 text-tazkia-navy dark:text-blue-300 rounded-full mx-2 font-sans font-bold border border-blue-200 dark:border-gray-700 align-middle">${i}</span>`;

                const verseDiv = document.createElement('div');
                verseDiv.className = "quran-verse p-6 rounded-2xl border-b border-gray-100 dark:border-gray-700";
                verseDiv.innerHTML = `
                    <div class="font-arabic text-3xl md:text-4xl leading-[2.8] text-right text-gray-900 dark:text-white mb-6">
                        ${verseHTML} ${verseNumber}
                    </div>
                    <div class="text-left space-y-3 mb-6" dir="ltr">
                        <p class="text-gray-800 dark:text-gray-200 text-base font-medium">In the name of Allah, ${i === 1 ? 'the Entirely Merciful, the Especially Merciful.' : 'Most Gracious, Most Merciful.'}</p>
                        <p class="text-gray-600 dark:text-gray-400 text-sm">Saheeh International</p>
                    </div>
                    
                    <div class="flex items-center justify-end gap-6 pt-4 border-t border-gray-100 dark:border-gray-700 text-xs font-medium text-gray-600 dark:text-gray-300 overflow-x-auto pb-2" dir="ltr">
                        <button onclick="openShareModal()" class="flex flex-col items-center gap-1 hover:text-tazkia-orange transition shrink-0"><i class="fa-solid fa-share-nodes text-lg"></i><span>Share</span></button>
                        <button onclick="showCustomMessage('Tersalin', 'Teks ayat disalin ke clipboard')" class="flex flex-col items-center gap-1 hover:text-tazkia-orange transition shrink-0"><i class="fa-regular fa-copy text-lg"></i><span>Copy</span></button>
                        <button onclick="showCustomMessage('Audio', 'Memutar Murottal Ayat ${i}')" class="flex flex-col items-center gap-1 hover:text-tazkia-orange transition shrink-0"><i class="fa-regular fa-circle-play text-lg"></i><span>Play</span></button>
                        <button onclick="openActionModal('Tahsin & Tajwid', '', 'Modul Tahsin: Memperbaiki makhraj dan hukum bacaan tajwid pada ayat ini sesuai standar tartil.')" class="flex flex-col items-center gap-1 hover:text-tazkia-orange transition shrink-0"><i class="fa-solid fa-book-open text-lg"></i><span>Tahsin</span></button>
                        <button onclick="openActionModal('Tahfizh', '', 'Modul Tahfizh: Panduan menghafal ayat secara berulang untuk ketetapan hafalan jangka panjang.')" class="flex flex-col items-center gap-1 hover:text-tazkia-orange transition shrink-0"><i class="fa-solid fa-rotate text-lg"></i><span>Tahfizh</span></button>
                        <button onclick="openActionModal('Tafsir', '', 'Modul Tafsir: Penjelasan mendalam mengenai makna dan konteks diturunkannya ayat mulia ini.')" class="flex flex-col items-center gap-1 hover:text-tazkia-orange transition shrink-0"><i class="fa-regular fa-file-lines text-lg"></i><span>Tafsir</span></button>
                        <button onclick="openActionModal('Tatbhiq', '', 'Modul Tatbhiq: Implementasi dan penerapan nilai ayat dalam kehidupan sehari-hari serta ekonomi syariah.')" class="flex flex-col items-center gap-1 hover:text-tazkia-orange transition shrink-0"><i class="fa-solid fa-scale-balanced text-lg"></i><span>Tatbhiq</span></button>
                    </div>
                `;
                container.appendChild(verseDiv);
            }
            if (mushafContainer) mushafContainer.innerHTML = mushafHTML;

            document.getElementById('prev-surah-btn').disabled = currentSurahIndex === 0;
            document.getElementById('next-surah-btn').disabled = currentSurahIndex === allSurahs.length - 1;
        }

        function navigatePage(direction) {
            currentReaderPage += direction;
            if (currentReaderPage < 1) currentReaderPage = 1;
            if (currentReaderPage > 604) currentReaderPage = 604;

            // Prototype map back to Surah
            let surahIdx = currentReaderPage - 1;
            if (surahIdx >= allSurahs.length) surahIdx = allSurahs.length - 1;
            currentSurahIndex = surahIdx;

            renderReaderPage();
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        function closeQuranReader() {
            switchMainView('view-home');
        }

        let currentQuranMode = 'ayat';

        function setQuranMode(mode) {
            currentQuranMode = mode;
            const btnAyat = document.getElementById('btn-mode-ayat');
            const btnMembaca = document.getElementById('btn-mode-membaca');

            const versesContainer = document.getElementById('reader-verses-container');
            const mushafContainer = document.getElementById('reader-mushaf-container');
            const actionButtons = document.getElementById('reader-action-buttons');

            if (mode === 'ayat') {
                if (btnAyat) btnAyat.className = "bg-white dark:bg-tazkia-darkCard text-gray-800 dark:text-gray-100 font-semibold py-2 px-4 rounded-full text-xs md:text-sm flex items-center gap-2 shadow-sm transition";
                if (btnMembaca) btnMembaca.className = "text-gray-500 dark:text-gray-400 font-semibold py-2 px-4 rounded-full text-xs md:text-sm flex items-center gap-2 hover:text-gray-700 dark:hover:text-gray-200 transition";

                if (versesContainer) versesContainer.classList.remove('hidden');
                if (mushafContainer) mushafContainer.classList.add('hidden');
                if (actionButtons) actionButtons.classList.add('hidden');
            } else if (mode === 'membaca') {
                if (btnMembaca) btnMembaca.className = "bg-white dark:bg-tazkia-darkCard text-gray-800 dark:text-gray-100 font-semibold py-2 px-4 rounded-full text-xs md:text-sm flex items-center gap-2 shadow-sm transition";
                if (btnAyat) btnAyat.className = "text-gray-500 dark:text-gray-400 font-semibold py-2 px-4 rounded-full text-xs md:text-sm flex items-center gap-2 hover:text-gray-700 dark:hover:text-gray-200 transition";

                if (versesContainer) versesContainer.classList.add('hidden');
                if (mushafContainer) mushafContainer.classList.remove('hidden');
                if (actionButtons) actionButtons.classList.remove('hidden');
            }
        }

        function setMembacaLang(lang) {
            currentMembacaLang = lang;
            renderReaderPage();
        }

        function toggleWordDropdown(event, button) {
            event.stopPropagation();

            const menu = button.nextElementSibling;
            const isHidden = menu.classList.contains('hidden');

            document.querySelectorAll('.word-dropdown-menu').forEach(el => el.classList.add('hidden'));

            if (isHidden) {
                menu.classList.remove('hidden');
            }
        }

        function updateDropdownIcons() {
            const surahDropdown = document.getElementById('reader-surah-dropdown');
            const ayatDropdown = document.getElementById('reader-ayat-dropdown');
            const halDropdown = document.getElementById('reader-halaman-dropdown');

            const surahOpen = surahDropdown ? !surahDropdown.classList.contains('hidden') : false;
            const ayatOpen = ayatDropdown ? !ayatDropdown.classList.contains('hidden') : false;
            const halOpen = halDropdown ? !halDropdown.classList.contains('hidden') : false;
            
            const i1 = document.getElementById('reader-surah-icon'); if (i1) i1.style.transform = surahOpen ? 'rotate(180deg)' : 'rotate(0deg)';
            const i2 = document.getElementById('reader-ayat-icon'); if (i2) i2.style.transform = ayatOpen ? 'rotate(180deg)' : 'rotate(0deg)';
            const i3 = document.getElementById('reader-halaman-icon'); if (i3) i3.style.transform = halOpen ? 'rotate(180deg)' : 'rotate(0deg)';
        }

        window.addEventListener('click', function (e) {
            if (!e.target.closest('.word-dropdown-menu') && !e.target.closest('button[onclick^="toggleWordDropdown"]')) {
                document.querySelectorAll('.word-dropdown-menu').forEach(el => el.classList.add('hidden'));
            }
            if (!e.target.closest('#reader-surah-btn') && !e.target.closest('#reader-surah-dropdown')) {
                const el = document.getElementById('reader-surah-dropdown');
                if (el) el.classList.add('hidden');
            }
            if (!e.target.closest('#reader-ayat-btn') && !e.target.closest('#reader-ayat-dropdown')) {
                const el = document.getElementById('reader-ayat-dropdown');
                if (el) el.classList.add('hidden');
            }
            if (!e.target.closest('#reader-halaman-btn') && !e.target.closest('#reader-halaman-dropdown')) {
                const el = document.getElementById('reader-halaman-dropdown');
                if (el) el.classList.add('hidden');
            }
            if (typeof updateDropdownIcons === 'function') updateDropdownIcons();
        });

        function toggleReaderSurahDropdown() {
            const dropdown = document.getElementById('reader-surah-dropdown');
            dropdown.classList.toggle('hidden');
            document.getElementById('reader-ayat-dropdown').classList.add('hidden');
            document.getElementById('reader-halaman-dropdown').classList.add('hidden');
            updateDropdownIcons();
            if (!dropdown.classList.contains('hidden')) {
                renderReaderSurahDropdownList();
            }
        }

        function renderReaderSurahDropdownList(filter = '') {
            const container = document.getElementById('reader-surah-list-container');
            container.innerHTML = "";
            const filtered = allSurahs.filter(s => s.name.toLowerCase().includes(filter.toLowerCase()) || s.arabic.includes(filter));
            filtered.forEach(s => {
                const item = document.createElement('div');
                item.className = "text-center p-2 rounded-xl hover:bg-blue-50 dark:hover:bg-gray-700 cursor-pointer text-sm transition";
                item.onclick = () => {
                    openQuranReader(s.id);
                    document.getElementById('reader-surah-dropdown').classList.add('hidden');
                };
                item.innerHTML = `<span class="font-bold text-tazkia-navy dark:text-white">${s.id}. ${s.name}</span>`;
                container.appendChild(item);
            });
        }

        function filterReaderSurahList(e) {
            renderReaderSurahDropdownList(e.target.value);
        }

        function toggleReaderAyatDropdown() {
            const dropdown = document.getElementById('reader-ayat-dropdown');
            dropdown.classList.toggle('hidden');
            document.getElementById('reader-surah-dropdown').classList.add('hidden');
            document.getElementById('reader-halaman-dropdown').classList.add('hidden');
            updateDropdownIcons();
            if (!dropdown.classList.contains('hidden')) {
                renderReaderAyatDropdownList();
            }
        }

        function renderReaderAyatDropdownList() {
            const container = document.getElementById('reader-ayat-list-container');
            container.innerHTML = "";
            const surah = allSurahs[currentSurahIndex];
            if (!surah) return;

            for (let i = 1; i <= surah.ayat; i++) {
                const item = document.createElement('div');
                item.className = "p-2 rounded-xl hover:bg-blue-50 dark:hover:bg-gray-700 cursor-pointer text-sm text-center font-bold text-tazkia-navy dark:text-white transition";
                item.innerText = "Ayat " + i;
                item.onclick = () => {
                    document.getElementById('reader-ayat-label').innerText = `Ayat ${i}`;
                    const ayatLabelShort = document.getElementById('reader-ayat-label-short');
                    if (ayatLabelShort) ayatLabelShort.innerText = `${i}`;
                    document.getElementById('reader-ayat-dropdown').classList.add('hidden');

                    const element = document.getElementById(`verse-${i}`);
                    if (element) {
                        element.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    }
                };
                container.appendChild(item);
            }
        }

        function toggleReaderHalamanDropdown() {
            const dropdown = document.getElementById('reader-halaman-dropdown');
            dropdown.classList.toggle('hidden');
            document.getElementById('reader-surah-dropdown').classList.add('hidden');
            document.getElementById('reader-ayat-dropdown').classList.add('hidden');
            updateDropdownIcons();
            if (!dropdown.classList.contains('hidden')) {
                renderReaderHalamanDropdownList();
            }
        }

        function renderReaderHalamanDropdownList() {
            const container = document.getElementById('reader-halaman-list-container');
            if (container.innerHTML !== "") return; // already rendered

            for (let i = 1; i <= 604; i++) {
                const item = document.createElement('div');
                item.className = "text-center p-2 rounded-lg hover:bg-blue-50 dark:hover:bg-gray-700 cursor-pointer text-sm font-semibold text-gray-700 dark:text-gray-200 transition";
                item.innerText = i;
                item.onclick = () => {
                    let surahIdx = i - 1;
                    if (surahIdx >= allSurahs.length) surahIdx = allSurahs.length - 1;

                    currentSurahIndex = surahIdx;
                    currentReaderPage = i;
                    renderReaderPage();
                    document.getElementById('reader-halaman-dropdown').classList.add('hidden');
                };
                container.appendChild(item);
            }
        }

        function switchAdminTab(tabId) {
            // Hide all tab contents
            document.querySelectorAll('.admin-tab-content').forEach(el => {
                el.classList.add('hidden');
                el.classList.remove('block');
            });
            // Show selected tab content
            const target = document.getElementById(tabId);
            if (target) {
                target.classList.remove('hidden');
                target.classList.add('block');
            }
            // Reset all buttons style
            document.querySelectorAll('.admin-nav-btn').forEach(btn => {
                btn.className = "admin-nav-btn w-full text-left px-4 py-3 rounded-xl text-gray-400 hover:text-white hover:bg-white/5 font-medium text-sm flex items-center gap-3 transition";
            });
            // Highlight selected button
            const activeBtn = document.getElementById('btn-' + tabId);
            if (activeBtn) {
                activeBtn.className = "admin-nav-btn w-full text-left px-4 py-3 rounded-xl bg-tazkia-orange text-white font-bold text-sm flex items-center gap-3 transition";
            }
        }

        function toggleAdminSidebar() {
            const sidebar = document.getElementById('admin-sidebar');
            const texts = document.querySelectorAll('.admin-sidebar-text');
            const isCollapsed = sidebar.classList.contains('w-20');

            if (isCollapsed) {
                sidebar.classList.remove('w-20');
                sidebar.classList.add('w-64');
                texts.forEach(t => t.style.display = '');
            } else {
                sidebar.classList.remove('w-64');
                sidebar.classList.add('w-20');
                texts.forEach(t => t.style.display = 'none');
            }
        }

        function switchMainView(viewId) {
            if (viewId === 'view-home' && !document.getElementById('view-home')) {
                window.location.href = '/';
                return;
            }
            if (viewId === 'view-tajwid' && !document.getElementById('view-tajwid')) {
                window.location.href = '/panduan-tajwid';
                return;
            }
            if (viewId === 'view-quiz' && !document.getElementById('view-quiz')) {
                window.location.href = '/kuis';
                return;
            }
            document.querySelectorAll('.view-section').forEach(v => {
                v.classList.remove('active');
                v.classList.add('hidden');
            });
            const activeView = document.getElementById(viewId);
            if (activeView) {
                activeView.classList.remove('hidden');
                activeView.classList.add('active');
            }

            const mainHeader = document.getElementById('main-header');
            const mainNav = document.getElementById('main-nav');
            if (viewId === 'view-login' || viewId === 'view-register' || viewId === 'view-admin-dashboard') {
                if (mainHeader) mainHeader.style.display = 'none';
                if (mainNav) mainNav.style.display = 'none';
            } else {
                if (mainHeader) mainHeader.style.display = '';
                if (mainNav) {
                    mainNav.style.display = '';
                    const buttons = mainNav.querySelectorAll('button');
                    buttons.forEach(btn => {
                        btn.classList.remove('text-tazkia-orange');
                        btn.classList.add('text-gray-400', 'dark:text-gray-500');
                        if (btn.getAttribute('onclick') && btn.getAttribute('onclick').includes(viewId)) {
                            btn.classList.remove('text-gray-400', 'dark:text-gray-500');
                            btn.classList.add('text-tazkia-orange');
                        }
                    });
                }
            }

            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        function openSettingsModal() { document.getElementById('settings-modal').classList.remove('hidden'); }
        function closeSettingsModal() { document.getElementById('settings-modal').classList.add('hidden'); }
        function openShareModal() { document.getElementById('share-modal').classList.remove('hidden'); }
        function closeShareModal() { document.getElementById('share-modal').classList.add('hidden'); }

        function openActionModal(title, videoUrl, desc) {
            document.getElementById('action-modal-title').innerText = title;
            document.getElementById('action-modal-desc').innerText = desc;
            
            const videoContainer = document.getElementById('action-modal-video-container');
            const videoIframe = document.getElementById('action-modal-video');
            
            if (videoUrl && videoUrl.trim() !== '') {
                if (videoIframe) videoIframe.src = videoUrl;
                if (videoContainer) videoContainer.classList.remove('hidden');
            } else {
                if (videoIframe) videoIframe.src = '';
                if (videoContainer) videoContainer.classList.add('hidden');
            }
            
            document.getElementById('action-modal').classList.remove('hidden');
        }
        function closeActionModal() {
            const videoContainer = document.getElementById('action-modal-video-container');
            const videoIframe = document.getElementById('action-modal-video');
            if (videoIframe) videoIframe.src = "";
            if (videoContainer) videoContainer.classList.add('hidden');
            document.getElementById('action-modal').classList.add('hidden');
        }

        function showCustomMessage(title, message) {
            const notif = document.createElement('div');
            notif.className = 'fixed bottom-24 left-1/2 transform -translate-x-1/2 bg-gray-900 text-white px-6 py-3 rounded-2xl shadow-xl z-[100] text-xs font-medium';
            notif.innerHTML = `<strong>${title}:</strong> ${message}`;
            document.body.appendChild(notif);
            setTimeout(() => notif.remove(), 2500);
        }

        let isRecording = false;
        function toggleRecording() {
            const btn = document.getElementById('mic-btn');
            const icon = document.getElementById('mic-icon');
            const status = document.getElementById('recording-status');
            isRecording = !isRecording;
            if (isRecording) {
                btn.classList.add('recording-active');
                icon.className = 'fa-solid fa-stop text-sm';
                status.style.opacity = '1';
            } else {
                btn.classList.remove('recording-active');
                icon.className = 'fa-solid fa-microphone text-sm';
                status.style.opacity = '0';
                showCustomMessage('Pencarian Suara', 'Mengenali bacaan ayat...');
            }
        }

        function selectDonation(btn, amount) {
            document.querySelectorAll('.donation-btn').forEach(b => {
                b.className = "donation-btn py-3 px-4 rounded-xl border-2 border-gray-200 dark:border-gray-700 font-semibold text-gray-600 dark:text-gray-300 text-sm hover:border-tazkia-orange hover:text-tazkia-orange transition text-center";
                const badge = b.querySelector('span');
                if (badge) badge.remove();
            });
            btn.className = "donation-btn py-3 px-4 rounded-xl border-2 border-tazkia-orange bg-orange-50 dark:bg-gray-800 font-semibold text-tazkia-orange text-sm active-donation text-center relative";
            btn.innerHTML += `<span class="absolute -top-2.5 right-2 bg-tazkia-orange text-white text-[10px] font-bold px-2 py-0.5 rounded-full shadow-sm">Populer</span>`;
            document.getElementById('donation-amount').value = amount.replace('Rp ', '').replace('k', '000');
        }

        function processDonation() {
            const amount = document.getElementById('donation-amount').value;
            showCustomMessage('Donasi', `Memproses donasi sebesar Rp ${amount}`);
        }

        // =====================================
        // AUTHENTICATION LOGIC (SIMULATED)
        // =====================================
        let currentUser = null;

        function promptLoginForLocation() {
            showCustomMessage('Akses Terbatas', 'Silakan login terlebih dahulu untuk mengakses atau mengubah lokasi.');
            setTimeout(() => {
                switchMainView('view-login');
            }, 1500);
        }

        function checkAuth() {
            const savedUser = localStorage.getItem('tazkia_auth_user');
            if (savedUser) {
                currentUser = JSON.parse(savedUser);
                // Switch to Auth View
                let guestContainer = document.getElementById('home-guest-container');
                if (guestContainer) {
                    guestContainer.classList.add('hidden');
                    guestContainer.classList.remove('block');
                }

                let authContainer = document.getElementById('home-auth-container');
                if (authContainer) {
                    authContainer.classList.remove('hidden');
                    authContainer.classList.add('block');
                }

                document.querySelectorAll('.auth-only-card').forEach(el => {
                    el.classList.remove('hidden');
                    if (el.classList.contains('flex-col') || el.id === 'auth-card-terakhir-dibaca') {
                        el.classList.add('flex'); // Because terakhir dibaca uses flex
                    } else {
                        el.classList.add('block');
                    }
                });

                document.querySelectorAll('.guest-only-card').forEach(el => {
                    el.classList.add('hidden');
                    el.classList.remove('block', 'flex');
                });

                const overlay = document.getElementById('jadwal-city-overlay');
                if (overlay) overlay.classList.add('hidden');

                const headerLogin = document.getElementById('header-login-btn');
                if (headerLogin) {
                    headerLogin.className = "hidden";
                }
                const headerLogout = document.getElementById('header-logout-btn');
                if (headerLogout) {
                    headerLogout.className = "flex items-center gap-2 bg-red-50 text-red-600 px-3 md:px-4 py-1.5 md:py-2 rounded-xl text-xs md:text-sm font-bold hover:bg-red-100 transition shadow-sm";
                }

                // Update Name
                let nameDisplay = document.getElementById('auth-username-display');
                if (nameDisplay) nameDisplay.innerText = currentUser.name;

                // Update Sidebar
                const sidebarAuth = document.getElementById('sidebar-auth-section');
                if (sidebarAuth) {
                    let adminBtnHtml = '';
                    if (currentUser.isAdmin) {
                        adminBtnHtml = `
                            <button onclick="switchMainView('view-admin-dashboard'); toggleSidebar();" class="w-full flex items-center justify-center gap-2 py-2.5 px-4 rounded-xl bg-indigo-50 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400 font-bold text-sm hover:bg-indigo-100 dark:hover:bg-indigo-900/50 transition mb-4 border border-indigo-200 dark:border-indigo-800">
                                <i class="fa-solid fa-gauge-high"></i> Admin Dashboard
                            </button>
                        `;
                    }
                    sidebarAuth.innerHTML = `
                        <div class="mt-8 pt-6 border-t border-gray-100 dark:border-gray-700">
                            ${adminBtnHtml}
                            <div class="flex items-center gap-3 mb-4 cursor-pointer hover:bg-gray-50 dark:hover:bg-gray-800 p-2 -mx-2 rounded-xl transition" onclick="switchMainView('view-leaderboard'); toggleSidebar();" title="Lihat Papan Peringkat">
                                <div class="w-10 h-10 rounded-full bg-tazkia-orange text-white flex items-center justify-center font-bold text-lg">${currentUser.name.charAt(0).toUpperCase()}</div>
                                <div>
                                    <p class="font-bold text-sm text-tazkia-navy dark:text-white">${currentUser.name}</p>
                                    <p class="text-[10px] text-gray-500">${currentUser.username}</p>
                                </div>
                            </div>
                            <button onclick="handleLogout()" class="w-full flex items-center justify-center gap-2 py-2 px-4 rounded-xl bg-red-50 text-red-600 font-semibold text-sm hover:bg-red-100 transition">
                                <i class="fa-solid fa-right-from-bracket"></i> Logout
                            </button>
                        </div>
                    `;
                }
            } else {
                currentUser = null;
                // Switch to Guest View
                let guestContainer = document.getElementById('home-guest-container');
                if (guestContainer) {
                    guestContainer.classList.remove('hidden');
                    guestContainer.classList.add('block');
                }

                let authContainer = document.getElementById('home-auth-container');
                if (authContainer) {
                    authContainer.classList.add('hidden');
                    authContainer.classList.remove('block');
                }

                document.querySelectorAll('.auth-only-card').forEach(el => {
                    el.classList.add('hidden');
                    el.classList.remove('block', 'flex');
                });

                document.querySelectorAll('.guest-only-card').forEach(el => {
                    el.classList.remove('hidden');
                    el.classList.add('flex');
                });


                const overlay = document.getElementById('jadwal-city-overlay');
                if (overlay) overlay.classList.remove('hidden');

                const headerLogin = document.getElementById('header-login-btn');
                if (headerLogin) {
                    headerLogin.className = "flex items-center gap-2 bg-tazkia-navy text-white px-3 md:px-4 py-1.5 md:py-2 rounded-xl text-xs md:text-sm font-bold hover:bg-tazkia-navyLight transition shadow-sm";
                }
                const headerLogout = document.getElementById('header-logout-btn');
                if (headerLogout) {
                    headerLogout.className = "hidden";
                }

                // Update Sidebar
                const sidebarAuth = document.getElementById('sidebar-auth-section');
                if (sidebarAuth) {
                    sidebarAuth.innerHTML = `
                        <div class="mt-8 pt-6 border-t border-gray-100 dark:border-gray-700">
                            <button onclick="switchMainView('view-login'); toggleSidebar();" class="w-full flex items-center justify-center gap-2 py-2 px-4 rounded-xl bg-tazkia-navy text-white font-semibold text-sm hover:bg-tazkia-navyLight transition mb-2">
                                Login
                            </button>
                            <button onclick="switchMainView('view-register'); toggleSidebar();" class="w-full flex items-center justify-center gap-2 py-2 px-4 rounded-xl border border-tazkia-orange text-tazkia-orange font-semibold text-sm hover:bg-orange-50 transition">
                                Daftar Akun
                            </button>
                        </div>
                    `;
                }
            }
        }

        function handleRegister(e) {
            e.preventDefault();
            const name = document.getElementById('reg-name').value;
            const username = document.getElementById('reg-username').value;
            const password = document.getElementById('reg-password').value;

            let users = JSON.parse(localStorage.getItem('tazkia_users') || '[]');

            if (users.find(u => u.username === username)) {
                showCustomMessage('Error', 'Username/Email sudah digunakan!');
                return;
            }

            const newUser = { name, username, password };
            users.push(newUser);
            localStorage.setItem('tazkia_users', JSON.stringify(users));

            // Auto login after register
            localStorage.setItem('tazkia_auth_user', JSON.stringify(newUser));

            showCustomMessage('Berhasil', 'Akun berhasil dibuat!');
            checkAuth();
            switchMainView('view-home');
        }

        function handleLogin(e) {
            e.preventDefault();
            const username = document.getElementById('login-username').value;
            const password = document.getElementById('login-password').value;

            if (username === 'admin@gmail.com' && password === '111') {
                const adminUser = { name: 'Administrator', username: 'admin@gmail.com', isAdmin: true };
                localStorage.setItem('tazkia_auth_user', JSON.stringify(adminUser));
                showCustomMessage('Berhasil', 'Login Admin Berhasil!');
                checkAuth();
                switchMainView('view-admin-dashboard');
                return;
            }

            let users = JSON.parse(localStorage.getItem('tazkia_users') || '[]');
            const user = users.find(u => u.username === username && u.password === password);

            if (user) {
                localStorage.setItem('tazkia_auth_user', JSON.stringify(user));
                showCustomMessage('Berhasil', `Selamat datang kembali, ${user.name}!`);
                checkAuth();
                switchMainView('view-home');
            } else {
                showCustomMessage('Gagal', 'Username atau password salah!');
            }
        }

        function handleLogout() {
            localStorage.removeItem('tazkia_auth_user');
            showCustomMessage('Logout', 'Anda telah keluar dari akun.');
            checkAuth();
            switchMainView('view-home');

            // Only close sidebar if it's currently open
            const sidebar = document.getElementById('sidebar-menu');
            if (sidebar && !sidebar.classList.contains('-translate-x-full')) {
                toggleSidebar();
            }
        }

        function fetchJadwalSholat(city = 'Jakarta') {
            const grid = document.getElementById('jadwal-grid');
            const loading = document.getElementById('jadwal-loading');
            const error = document.getElementById('jadwal-error');
            const dateTitle = document.getElementById('jadwal-tanggal');
            const hijriTitle = document.getElementById('jadwal-hijri');

            if (!grid || !loading || !error) return;

            grid.innerHTML = '';
            grid.classList.add('hidden');
            error.classList.add('hidden');
            loading.classList.remove('hidden');

            // Panggil API Jadwal Sholat Aladhan
            fetch(`https://api.aladhan.com/v1/timingsByCity?city=${city}&country=Indonesia&method=11`)
                .then(response => response.json())
                .then(data => {
                    loading.classList.add('hidden');
                    grid.classList.remove('hidden');

                    if (data.code === 200) {
                        const timings = data.data.timings;
                        const date = data.data.date;

                        dateTitle.innerText = date.readable;
                        hijriTitle.innerText = `${date.hijri.day} ${date.hijri.month.en} ${date.hijri.year} H`;

                        const sholatList = [
                            { name: 'Imsak', time: timings.Imsak, icon: 'fa-cloud-moon' },
                            { name: 'Subuh', time: timings.Fajr, icon: 'fa-cloud-sun' },
                            { name: 'Terbit', time: timings.Sunrise, icon: 'fa-sun' },
                            { name: 'Dzuhur', time: timings.Dhuhr, icon: 'fa-sun' },
                            { name: 'Ashar', time: timings.Asr, icon: 'fa-sun' },
                            { name: 'Maghrib', time: timings.Maghrib, icon: 'fa-cloud-sun' },
                            { name: 'Isya', time: timings.Isha, icon: 'fa-moon' }
                        ];

                        sholatList.forEach((item) => {
                            // Highlight khusus untuk Maghrib (opsional) atau semuanya sama
                            const isMaghrib = item.name === 'Maghrib';
                            const bgClass = isMaghrib ? 'bg-gradient-to-br from-tazkia-orange to-orange-400 text-white' : 'bg-gray-50 dark:bg-gray-800 text-tazkia-navy dark:text-white';
                            const textClass = isMaghrib ? 'text-orange-50' : 'text-gray-500 dark:text-gray-400';
                            const iconClass = isMaghrib ? 'text-white' : 'text-tazkia-orange';
                            const colSpan = (item.name === 'Imsak' || item.name === 'Isya') ? 'col-span-1' : 'col-span-1';

                            grid.innerHTML += `
                                <div class="${colSpan} ${bgClass} rounded-2xl p-4 shadow-sm border border-gray-100 dark:border-gray-700 flex flex-col items-center justify-center text-center transition hover:-translate-y-1 hover:shadow-md cursor-default">
                                    <i class="fa-solid ${item.icon} ${iconClass} text-2xl mb-3"></i>
                                    <p class="text-[10px] ${textClass} font-bold uppercase tracking-wider mb-1">${item.name}</p>
                                    <p class="font-bold text-lg md:text-xl">${item.time}</p>
                                </div>
                            `;
                        });

                        // Update Next Prayer on Home Cards
                        const now = new Date();
                        const currentHour = now.getHours().toString().padStart(2, '0');
                        const currentMin = now.getMinutes().toString().padStart(2, '0');
                        const currentTimeStr = `${currentHour}:${currentMin}`;

                        let nextPrayerName = 'Imsak';
                        let nextPrayerTime = sholatList[0].time;
                        let found = false;

                        for (let i = 0; i < sholatList.length; i++) {
                            // Bandingkan "04:30" dengan waktu sekarang
                            if (currentTimeStr < sholatList[i].time) {
                                nextPrayerName = sholatList[i].name;
                                nextPrayerTime = sholatList[i].time;
                                found = true;
                                break;
                            }
                        }

                        // Jika semua waktu hari ini terlewat, ambil Imsak hari esok (untuk tampilan saja pakai data array pertama)
                        if (!found) {
                            nextPrayerName = 'Imsak';
                            nextPrayerTime = sholatList[0].time;
                        }

                        const authNama = document.getElementById('home-auth-jadwal-nama');
                        const authWaktu = document.getElementById('home-auth-jadwal-waktu');

                        const nextStr = `Menuju Waktu ${nextPrayerName}`;
                        const timeStr = `${nextPrayerTime} <i class="fa-solid fa-chevron-right text-[10px] opacity-0 group-hover:opacity-100 transition-opacity"></i>`;

                        if (authNama) authNama.innerText = nextStr;
                        if (authWaktu) authWaktu.innerHTML = timeStr;

                    } else {
                        error.classList.remove('hidden');
                    }
                })
                .catch(err => {
                    loading.classList.add('hidden');
                    error.classList.remove('hidden');
                    console.error(err);
                });
        }

        document.addEventListener('DOMContentLoaded', () => {
            checkAuth(); // Check auth state on load

            // Redirect to Admin Dashboard if logged in as admin
            if (currentUser && currentUser.isAdmin) {
                switchMainView('view-admin-dashboard');
            } else {
                const urlHash = window.location.hash;
                if (urlHash && urlHash.startsWith('#view-')) {
                    switchMainView(urlHash.substring(1));
                } else if (document.getElementById('view-home')) {
                    switchMainView('view-home');
                }
            }

            fetchJadwalSholat(); // Load jadwal sholat for default city
        });
    </script>
    <nav id="main-nav" class="md:hidden fixed bottom-0 left-0 w-full bg-white dark:bg-tazkia-darkCard border-t border-gray-100 dark:border-gray-700 py-1.5 px-4 flex justify-between items-center rounded-t-3xl shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.1)] z-50">
        <a href="<?php echo e(url('/')); ?>" class="flex flex-col items-center p-1 text-tazkia-orange transition w-1/5">
            <i class="fa-solid fa-house text-lg mb-0.5"></i><span class="text-[9px]">Home</span>
        </a>
        <a href="<?php echo e(route('hadist.index')); ?>" class="flex flex-col items-center p-1 <?php echo e(request()->routeIs('hadist.*') ? 'text-tazkia-orange' : 'text-gray-400 dark:text-gray-500'); ?> transition w-1/5">
            <i class="fa-solid fa-book-bookmark text-lg mb-0.5"></i><span class="text-[9px]">Hadist</span>
        </a>
        <a href="<?php echo e(route('quran.index')); ?>" class="flex flex-col items-center p-1 <?php echo e(request()->routeIs('quran.*') ? 'text-tazkia-orange' : 'text-gray-400 dark:text-gray-500'); ?> transition w-1/5">
            <i class="fa-solid fa-book-open text-lg mb-0.5"></i><span class="text-[9px]">Quran</span>
        </a>
        <a href="#" class="flex flex-col items-center p-1 text-gray-400 dark:text-gray-500 transition w-1/5">
            <i class="fa-solid fa-brain text-lg mb-0.5"></i><span class="text-[9px]">Quiz</span>
        </a>
        <a href="#" class="flex flex-col items-center p-1 text-gray-400 dark:text-gray-500 transition w-1/5">
            <i class="fa-solid fa-hand-holding-dollar text-lg mb-0.5"></i><span class="text-[9px]">Donate</span>
        </a>
    </nav>
    
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html><?php /**PATH C:\Users\tazkia1\Herd\aplikasi-tazkia\resources\views/layouts/app.blade.php ENDPATH**/ ?>