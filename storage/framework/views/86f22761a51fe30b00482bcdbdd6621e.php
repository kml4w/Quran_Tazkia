<div id="settings-modal" class="fixed inset-0 bg-black/50 z-50 hidden flex items-center justify-center p-4">
    <div
        class="bg-white dark:bg-tazkia-darkCard dark:text-white rounded-3xl w-full max-w-md shadow-2xl p-6 relative max-h-[90vh] overflow-y-auto">
        <div class="flex justify-between items-center mb-6 sticky top-0 bg-white dark:bg-tazkia-darkCard py-2 z-10">
            <h3 class="font-bold text-lg text-tazkia-navy dark:text-white">PENGATURAN</h3>
            <button onclick="closeSettingsModal()"
                class="w-8 h-8 rounded-full bg-gray-100 dark:bg-gray-800 flex items-center justify-center hover:bg-gray-200 transition">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <div class="space-y-6">
            <!-- Mode Gelap -->
            <div class="flex items-center justify-between border-b border-gray-100 dark:border-gray-800 pb-4">
                <div>
                    <h4 class="font-bold text-sm text-gray-700 dark:text-gray-300">Mode Gelap (Dark Mode)</h4>
                    <p class="text-xs text-gray-500">Tampilan ramah mata di malam hari</p>
                </div>
                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" id="toggle-dark-mode" class="sr-only peer"
                        onchange="toggleDarkModeSetting(this)">
                    <div
                        class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-tazkia-orange">
                    </div>
                </label>
            </div>

            <!-- Ukuran Font Arab -->
            <div class="border-b border-gray-100 dark:border-gray-800 pb-4">
                <div class="flex justify-between items-center mb-2">
                    <h4 class="font-bold text-sm text-gray-700 dark:text-gray-300">Ukuran Font Arab</h4>
                    <span id="font-arab-value" class="text-xs font-semibold text-tazkia-orange">40px</span>
                </div>
                <input type="range" id="slider-font-arab" min="20" max="60" value="40" step="2"
                    class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer accent-tazkia-orange dark:bg-gray-700"
                    oninput="updateFontArab(this.value)">
                <div class="flex justify-between text-xs text-gray-400 mt-2">
                    <span>A-</span>
                    <span>A+</span>
                </div>
            </div>

            <!-- Ukuran Font Terjemah -->
            <div class="border-b border-gray-100 dark:border-gray-800 pb-4">
                <div class="flex justify-between items-center mb-2">
                    <h4 class="font-bold text-sm text-gray-700 dark:text-gray-300">Ukuran Font Terjemah</h4>
                    <span id="font-terjemah-value" class="text-xs font-semibold text-tazkia-orange">16px</span>
                </div>
                <input type="range" id="slider-font-terjemah" min="12" max="24" value="16" step="1"
                    class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer accent-tazkia-orange dark:bg-gray-700"
                    oninput="updateFontTerjemah(this.value)">
                <div class="flex justify-between text-xs text-gray-400 mt-2">
                    <span>A-</span>
                    <span>A+</span>
                </div>
            </div>

            <!-- Tampilan Hover Ayat (Original Settings) -->
            <div>
                <h4 class="font-bold text-sm text-gray-700 dark:text-gray-300 mb-3">Tampilan Hover Ayat</h4>
                <div class="space-y-3 text-sm font-medium">
                    <label class="flex items-center gap-3 cursor-pointer"><input type="radio" name="hover-view" checked
                            class="accent-tazkia-orange"> Terjemahan (Indonesia)</label>
                    <label class="flex items-center gap-3 cursor-pointer"><input type="radio" name="hover-view"
                            class="accent-tazkia-orange"> Terjemahan (English)</label>
                    <label class="flex items-center gap-3 cursor-pointer"><input type="radio" name="hover-view"
                            class="accent-tazkia-orange"> Transliterasi</label>
                </div>
            </div>

            <div class="pt-2">
                <button onclick="resetSettings()"
                    class="w-full py-2 text-sm text-gray-500 hover:text-red-500 transition font-medium">
                    Reset Pengaturan
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    function updateFontArab(val) {
        document.getElementById('font-arab-value').innerText = val + 'px';
        document.documentElement.style.setProperty('--font-arab-size', val + 'px');
        localStorage.setItem('tazkia_font_arab', val);
    }

    function updateFontTerjemah(val) {
        document.getElementById('font-terjemah-value').innerText = val + 'px';
        document.documentElement.style.setProperty('--font-terjemah-size', val + 'px');
        localStorage.setItem('tazkia_font_terjemah', val);
    }

    function toggleDarkModeSetting(el) {
        if (el.checked) {
            document.documentElement.classList.add('dark');
            localStorage.setItem('theme', 'dark');
        } else {
            document.documentElement.classList.remove('dark');
            localStorage.setItem('theme', 'light');
        }
    }

    function resetSettings() {
        document.getElementById('slider-font-arab').value = 40;
        updateFontArab(40);

        document.getElementById('slider-font-terjemah').value = 16;
        updateFontTerjemah(16);
    }

    // Initialize Settings Modal Data on Load
    document.addEventListener('DOMContentLoaded', () => {
        // Font Arab
        const savedArab = localStorage.getItem('tazkia_font_arab') || 40;
        document.getElementById('slider-font-arab').value = savedArab;
        updateFontArab(savedArab);

        // Font Terjemah
        const savedTerjemah = localStorage.getItem('tazkia_font_terjemah') || 16;
        document.getElementById('slider-font-terjemah').value = savedTerjemah;
        updateFontTerjemah(savedTerjemah);

        // Dark Mode
        if (localStorage.getItem('theme') === 'dark') {
            document.getElementById('toggle-dark-mode').checked = true;
        }
    });
</script><?php /**PATH C:\Users\tazkia1\Herd\aplikasi-tazkia\resources\views/quran/partials/settings-modal.blade.php ENDPATH**/ ?>