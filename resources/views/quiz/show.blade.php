@extends('layouts.app')

@section('title', $quiz->title . ' - Qur\'an Tazkia')

@section('content')
<div class="max-w-3xl mx-auto px-4 py-6 md:py-8">

    <!-- Quiz Player Container -->
    <div class="bg-white dark:bg-tazkia-darkCard rounded-3xl border border-gray-100 dark:border-gray-700 shadow-xl overflow-hidden">

        <!-- Top Header Bar -->
        <div class="bg-tazkia-navy text-white p-5 md:p-6 flex flex-wrap items-center justify-between gap-4">
            <div>
                <span class="text-xs uppercase font-extrabold tracking-wider text-amber-300 bg-white/10 px-3 py-1 rounded-full">
                    Level {{ $quiz->level_required }} &bull; {{ $quiz->category }}
                </span>
                <h2 class="text-lg md:text-2xl font-bold mt-2 text-white leading-snug">{{ $quiz->title }}</h2>
            </div>

            <!-- Hearts & Timer -->
            <div class="flex items-center gap-3 md:gap-4">
                <div class="flex items-center gap-1 bg-white/10 px-3 py-1.5 rounded-2xl" title="Sisa Hati / Nyawa">
                    <span id="hearts-display"></span>
                </div>
                <div class="flex items-center gap-2 bg-white/10 px-3 py-1.5 rounded-2xl">
                    <i class="fa-regular fa-clock text-amber-300"></i>
                    <span id="timer-display" class="font-mono text-sm md:text-base font-bold">05:00</span>
                </div>
            </div>
        </div>

        <!-- Progress Bar -->
        <div class="w-full bg-gray-100 dark:bg-gray-700 h-2.5">
            <div id="progress-bar" class="bg-gradient-to-r from-amber-400 to-tazkia-orange h-full transition-all duration-300 rounded-r-full" style="width: 10%"></div>
        </div>

        <!-- Main Form -->
        <form action="{{ route('kuis.submit', $quiz->id) }}" method="POST" id="quiz-form">
            @csrf

            <!-- Questions Container -->
            <div id="questions-container" class="p-6 md:p-10 space-y-6">
                <!-- Rendered by JS -->
            </div>

            <!-- Bottom Navigation -->
            <div class="p-4 sm:p-6 bg-gray-50 dark:bg-gray-800/60 border-t border-gray-100 dark:border-gray-700 flex items-center justify-between gap-3">
                <button type="button" id="btn-prev"
                        onclick="quizPrev()"
                        class="px-4 sm:px-5 py-2.5 rounded-xl border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-200 font-semibold hover:bg-gray-100 dark:hover:bg-gray-700 text-xs sm:text-sm transition flex items-center gap-1.5 hidden">
                    <i class="fa-solid fa-arrow-left"></i> Sebelum
                </button>
                <div class="w-1"></div>

                <div class="ml-auto flex items-center gap-3">
                    <button type="button" id="btn-check"
                            onclick="quizCheck()"
                            disabled
                            class="bg-tazkia-navy hover:bg-blue-900 disabled:opacity-40 disabled:cursor-not-allowed text-white font-bold px-5 sm:px-6 py-2.5 rounded-xl text-xs sm:text-sm transition flex items-center gap-2 shadow-xs">
                        <span>Cek Jawaban</span>
                    </button>

                    <button type="button" id="btn-next"
                            onclick="quizNext()"
                            class="bg-tazkia-orange hover:bg-tazkia-orangeLight text-white font-bold px-5 sm:px-6 py-2.5 rounded-xl text-xs sm:text-sm transition flex items-center gap-2 shadow-xs hidden">
                        <span>Selanjutnya</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </button>

                    <button type="submit" id="btn-submit"
                            class="bg-tazkia-orange hover:bg-tazkia-orangeLight text-white font-bold px-6 sm:px-7 py-2.5 rounded-xl text-xs sm:text-sm transition flex items-center gap-2 shadow-md hidden">
                        <i class="fa-solid fa-paper-plane"></i>
                        <span>Kirim Jawaban</span>
                    </button>
                </div>
            </div>
        </form>

    </div>
</div>

<script>
(function () {
    var questions = {!! json_encode($quiz->questions->values(), JSON_UNESCAPED_UNICODE) !!};
    var durationSeconds = {{ $quiz->duration_minutes }} * 60;
    var totalPoints = {{ $quiz->points }};

    var currentIndex = 0;
    var answers = {};
    var checked = {};
    var hearts = 5;
    var timeLeft = durationSeconds;

    function containsArabic(str) {
        return str ? /[\u0600-\u06FF]/.test(str) : false;
    }

    function formatTime(secs) {
        var m = Math.floor(secs / 60), s = secs % 60;
        return (m < 10 ? '0' : '') + m + ':' + (s < 10 ? '0' : '') + s;
    }

    function escHtml(str) {
        return String(str ?? '')
            .replace(/&/g,'&amp;').replace(/</g,'&lt;')
            .replace(/>/g,'&gt;').replace(/"/g,'&quot;').replace(/'/g,'&#039;');
    }

    function renderHearts() {
        var h = '';
        for (var i = 1; i <= 5; i++) {
            h += i <= hearts
                ? '<i class="fa-solid fa-heart text-sm md:text-base text-red-500"></i>'
                : '<i class="fa-solid fa-heart text-sm md:text-base text-gray-400 opacity-40"></i>';
        }
        document.getElementById('hearts-display').innerHTML = h;
    }

    function optStyle(qId, opt, correctAnswer) {
        var sel = answers[qId];
        var isSel = (sel !== undefined && String(sel) === String(opt));
        var isChk = !!checked[qId];
        if (!isChk) {
            return isSel
                ? 'bg-blue-50 border-blue-400 ring-2 ring-blue-200 text-blue-900 dark:bg-blue-900/30 dark:border-blue-500 dark:text-blue-100'
                : 'bg-white dark:bg-gray-800 border-gray-200 dark:border-gray-700 text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-700';
        }
        var isCorr = String(opt).trim() === String(correctAnswer).trim();
        if (isCorr) return 'bg-emerald-100 border-emerald-500 text-emerald-900 dark:bg-emerald-900/40 dark:border-emerald-500 dark:text-emerald-100 ring-2 ring-emerald-200';
        if (isSel) return 'bg-rose-100 border-rose-500 text-rose-900 dark:bg-rose-900/40 dark:border-rose-500 dark:text-rose-100 ring-2 ring-rose-200';
        return 'bg-gray-50 border-gray-200 text-gray-400 dark:bg-gray-800 dark:border-gray-700 dark:text-gray-500 opacity-60';
    }

    function renderQuestion() {
        var q = questions[currentIndex];
        var qId = q.id;
        var isChk = !!checked[qId];
        var sel = answers[qId];

        var opts = Array.isArray(q.options) ? q.options
                 : (typeof q.options === 'string' ? JSON.parse(q.options) : []);

        var container = document.getElementById('questions-container');
        container.innerHTML = '';

        var wrapper = document.createElement('div');
        wrapper.className = 'space-y-6';

        // ── Header ──────────────────────────────────────────────────────────
        var header = document.createElement('div');
        header.className = 'flex items-center justify-between text-xs font-semibold text-gray-500 dark:text-gray-400 border-b border-gray-100 dark:border-gray-800 pb-3';
        var leftSpan = document.createElement('span');
        leftSpan.className = 'flex items-center gap-1.5';
        leftSpan.innerHTML = '<i class="fa-solid fa-circle-question text-tazkia-orange"></i>';
        leftSpan.appendChild(document.createTextNode(' Pertanyaan '));
        var s1 = document.createElement('strong'); s1.className = 'text-gray-900 dark:text-white mx-0.5'; s1.textContent = currentIndex + 1; leftSpan.appendChild(s1);
        leftSpan.appendChild(document.createTextNode(' dari '));
        var s2 = document.createElement('strong'); s2.className = 'text-gray-900 dark:text-white mx-0.5'; s2.textContent = questions.length; leftSpan.appendChild(s2);
        var rightSpan = document.createElement('span');
        rightSpan.className = 'bg-amber-100 text-amber-800 dark:bg-gray-800 dark:text-amber-300 px-3 py-1 rounded-full font-extrabold';
        rightSpan.textContent = '+' + totalPoints + ' XP';
        header.appendChild(leftSpan);
        header.appendChild(rightSpan);
        wrapper.appendChild(header);

        // ── Question text ────────────────────────────────────────────────────
        var arabicQ = containsArabic(q.question_text);
        var qDiv = document.createElement('div');
        var qH3 = document.createElement('h3');
        qH3.className = 'text-lg md:text-2xl font-bold text-tazkia-navy dark:text-white leading-relaxed'
            + (arabicQ ? ' font-arabic text-2xl md:text-3xl text-right' : '');
        qH3.textContent = q.question_text;
        qDiv.appendChild(qH3);
        wrapper.appendChild(qDiv);

        // ── Options grid ─────────────────────────────────────────────────────
        var optsGrid = document.createElement('div');
        optsGrid.className = 'grid grid-cols-1 md:grid-cols-2 gap-3 md:gap-4 mt-6';

        for (var i = 0; i < opts.length; i++) {
            (function (optValue, optIndex) {
                var isSel = (sel !== undefined && String(sel) === String(optValue));
                var isCorr = String(optValue).trim() === String(q.correct_answer).trim();
                var arabicOpt = containsArabic(optValue);

                var badgeCls = isChk
                    ? (isCorr ? 'bg-emerald-200 text-emerald-800' : (isSel ? 'bg-rose-200 text-rose-800' : 'bg-gray-100 dark:bg-gray-700 text-gray-500'))
                    : (isSel ? 'bg-blue-500 text-white' : 'bg-gray-100 dark:bg-gray-700 text-gray-500 dark:text-gray-300');

                var btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'p-4 sm:p-5 rounded-2xl text-left font-bold text-sm sm:text-base transition-all duration-200 shadow-sm flex items-center justify-between border-2 ' + optStyle(qId, optValue, q.correct_answer);

                if (isChk) {
                    btn.disabled = true;
                } else {
                    btn.addEventListener('click', function () {
                        quizSelectOpt(qId, optValue);
                    });
                }

                // Badge letter
                var innerDiv = document.createElement('div');
                innerDiv.className = 'flex items-center gap-3';

                var badge = document.createElement('span');
                badge.className = 'w-8 h-8 rounded-xl flex items-center justify-center text-xs font-black shrink-0 ' + badgeCls;
                badge.textContent = String.fromCharCode(65 + optIndex);

                var optText = document.createElement('span');
                optText.className = 'leading-snug' + (arabicOpt ? ' font-arabic text-xl text-right' : '');
                optText.textContent = optValue;

                innerDiv.appendChild(badge);
                innerDiv.appendChild(optText);
                btn.appendChild(innerDiv);

                // Hidden radio for form submission
                var radio = document.createElement('input');
                radio.type = 'radio';
                radio.name = 'answers[' + qId + ']';
                radio.value = optValue;
                radio.className = 'sr-only';
                if (isSel) { radio.checked = true; }
                btn.appendChild(radio);

                // Check result icon
                if (isChk && isSel) {
                    var icon = document.createElement('i');
                    icon.className = 'fa-solid ' + (isCorr ? 'fa-circle-check text-emerald-600' : 'fa-circle-xmark text-rose-600') + ' text-xl ml-2 shrink-0';
                    btn.appendChild(icon);
                }

                optsGrid.appendChild(btn);
            })(opts[i], i);
        }
        wrapper.appendChild(optsGrid);

        // ── Feedback banner ──────────────────────────────────────────────────
        if (isChk && sel !== undefined) {
            var corrAns = String(sel).trim() === String(q.correct_answer).trim();
            var banner = document.createElement('div');
            banner.className = 'mt-6 p-4 rounded-2xl border-2 flex items-start gap-3 '
                + (corrAns
                    ? 'bg-emerald-50 border-emerald-200 text-emerald-900 dark:bg-emerald-950/50 dark:border-emerald-800 dark:text-emerald-200'
                    : 'bg-rose-50 border-rose-200 text-rose-900 dark:bg-rose-950/50 dark:border-rose-800 dark:text-rose-200');

            var bannerIcon = document.createElement('i');
            bannerIcon.className = 'fa-solid ' + (corrAns ? 'fa-circle-check text-emerald-600' : 'fa-circle-xmark text-rose-600') + ' text-xl mt-0.5 shrink-0';
            banner.appendChild(bannerIcon);

            var bannerBody = document.createElement('div');
            var bannerTitle = document.createElement('h4');
            bannerTitle.className = 'font-bold text-sm';
            bannerTitle.textContent = corrAns
                ? 'Jawaban Benar! 🎉 (+' + totalPoints + ' XP)'
                : 'Jawaban Belum Tepat 💔 (-1 Hati)';
            bannerBody.appendChild(bannerTitle);

            if (!corrAns) {
                var bannerSub = document.createElement('p');
                bannerSub.className = 'text-xs mt-1';
                bannerSub.textContent = 'Jawaban yang benar: ' + q.correct_answer;
                bannerBody.appendChild(bannerSub);
            }
            banner.appendChild(bannerBody);
            wrapper.appendChild(banner);
        }

        container.appendChild(wrapper);

        // ── Progress bar ─────────────────────────────────────────────────────
        document.getElementById('progress-bar').style.width = ((currentIndex + 1) / questions.length * 100) + '%';

        // ── Navigation buttons ───────────────────────────────────────────────
        var hasAns  = answers[qId] !== undefined;
        var chk2    = !!checked[qId];
        var isLast  = currentIndex === questions.length - 1;

        document.getElementById('btn-prev').classList.toggle('hidden', currentIndex === 0);
        document.getElementById('btn-check').classList.toggle('hidden', chk2);
        document.getElementById('btn-check').disabled = !hasAns;
        document.getElementById('btn-next').classList.toggle('hidden', !(chk2 && !isLast));
        document.getElementById('btn-submit').classList.toggle('hidden', !(chk2 && isLast));
    }

    window.quizSelectOpt = function (qId, opt) {
        if (checked[qId]) return;
        answers[qId] = opt;
        renderQuestion();
    };

    window.quizCheck = function () {
        var q = questions[currentIndex];
        if (!answers[q.id] || checked[q.id]) return;
        checked[q.id] = true;
        if (String(answers[q.id]).trim() !== String(q.correct_answer).trim()) {
            if (hearts > 0) { hearts--; }
            renderHearts();
        }
        renderQuestion();
    };

    window.quizNext = function () {
        if (currentIndex < questions.length - 1) { currentIndex++; renderQuestion(); }
    };

    window.quizPrev = function () {
        if (currentIndex > 0) { currentIndex--; renderQuestion(); }
    };

    function startTimer() {
        setInterval(function () {
            if (timeLeft > 0) {
                timeLeft--;
                document.getElementById('timer-display').textContent = formatTime(timeLeft);
            } else {
                document.getElementById('quiz-form').submit();
            }
        }, 1000);
    }

    function init() {
        if (!questions || !questions.length) {
            document.getElementById('questions-container').innerHTML = '<p class="text-center text-gray-500 py-10">Tidak ada pertanyaan tersedia.</p>';
            return;
        }
        document.getElementById('timer-display').textContent = formatTime(timeLeft);
        renderHearts();
        renderQuestion();
        startTimer();
    }

    document.readyState === 'loading'
        ? document.addEventListener('DOMContentLoaded', init)
        : init();
})();
</script>
@endsection
