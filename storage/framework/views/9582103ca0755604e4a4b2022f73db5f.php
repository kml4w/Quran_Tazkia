<div id="share-modal" class="fixed inset-0 bg-black/50 z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white dark:bg-tazkia-darkCard dark:text-white rounded-3xl w-full max-w-md shadow-2xl p-6">
        <div class="flex justify-between items-center mb-6">
            <h3 class="font-bold text-lg text-tazkia-navy dark:text-white">Share Ayat</h3>
            <button onclick="closeShareModal()"
                class="w-8 h-8 rounded-full bg-gray-100 dark:bg-gray-800 flex items-center justify-center hover:bg-gray-200 transition">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        
        <!-- Preview Ayat Text -->
        <div class="bg-gray-50 dark:bg-gray-800 p-4 rounded-xl mb-6 max-h-32 overflow-y-auto text-sm border border-gray-100 dark:border-gray-700">
            <p id="share-preview-text" class="text-gray-600 dark:text-gray-300 font-medium italic"></p>
        </div>

        <div class="grid grid-cols-4 gap-4 text-center">
            <button onclick="shareToPlatform('facebook')" class="flex flex-col items-center gap-2 group">
                <div class="w-12 h-12 rounded-2xl bg-[#1877F2] text-white flex items-center justify-center text-xl shadow group-hover:-translate-y-1 transition">
                    <i class="fa-brands fa-facebook-f"></i>
                </div><span class="text-xs font-medium">Facebook</span>
            </button>
            <button onclick="shareToPlatform('twitter')" class="flex flex-col items-center gap-2 group">
                <div class="w-12 h-12 rounded-2xl bg-[#1DA1F2] text-white flex items-center justify-center text-xl shadow group-hover:-translate-y-1 transition">
                    <i class="fa-brands fa-twitter"></i>
                </div><span class="text-xs font-medium">Twitter</span>
            </button>
            <button onclick="shareToPlatform('whatsapp')" class="flex flex-col items-center gap-2 group">
                <div class="w-12 h-12 rounded-2xl bg-[#25D366] text-white flex items-center justify-center text-xl shadow group-hover:-translate-y-1 transition">
                    <i class="fa-brands fa-whatsapp"></i>
                </div><span class="text-xs font-medium">Whatsapp</span>
            </button>
            <button onclick="shareToPlatform('telegram')" class="flex flex-col items-center gap-2 group">
                <div class="w-12 h-12 rounded-2xl bg-[#229ED9] text-white flex items-center justify-center text-xl shadow group-hover:-translate-y-1 transition">
                    <i class="fa-brands fa-telegram"></i>
                </div><span class="text-xs font-medium">Telegram</span>
            </button>
            
            <button onclick="shareToPlatform('native')" class="flex flex-col items-center gap-2 group col-span-4 mt-2">
                <div class="w-full h-10 rounded-xl bg-gray-100 dark:bg-gray-800 text-tazkia-navy dark:text-white flex items-center justify-center text-sm shadow font-bold group-hover:bg-gray-200 dark:group-hover:bg-gray-700 transition gap-2">
                    <i class="fa-solid fa-share-nodes"></i> Share via Device...
                </div>
            </button>
        </div>
    </div>
</div>

<script>
    let currentShareText = '';

    // Override the existing openShareModal to accept parameters
    function openShareModal(surah, ayat, arabic, translation) {
        currentShareText = `${surah} Ayat ${ayat}\n\n${arabic}\n\n${translation}\n\n- Dibagikan dari Qur'an Tazkia`;
        
        // Update Preview
        document.getElementById('share-preview-text').innerText = `"${translation.substring(0, 100)}${translation.length > 100 ? '...' : ''}"`;
        
        document.getElementById('share-modal').classList.remove('hidden');
    }

    function shareToPlatform(platform) {
        const encodedText = encodeURIComponent(currentShareText);
        let url = '';

        if (platform === 'whatsapp') {
            url = `https://wa.me/?text=${encodedText}`;
        } else if (platform === 'twitter') {
            url = `https://twitter.com/intent/tweet?text=${encodedText}`;
        } else if (platform === 'facebook') {
            // Facebook share dialog doesn't support pre-filling text easily without a URL, 
            // but we can just use the sharer link
            url = `https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(window.location.href)}&quote=${encodedText}`;
        } else if (platform === 'telegram') {
            url = `https://t.me/share/url?url=${encodeURIComponent(window.location.href)}&text=${encodedText}`;
        } else if (platform === 'native') {
            if (navigator.share) {
                navigator.share({
                    title: 'Qur\'an Tazkia',
                    text: currentShareText,
                    url: window.location.href
                }).catch(console.error);
                return;
            } else {
                showCustomMessage('Error', 'Perangkat tidak mendukung Share API');
                return;
            }
        }

        if (url) {
            window.open(url, '_blank');
        }
        closeShareModal();
    }
</script>
<?php /**PATH C:\Users\tazkia1\Herd\aplikasi-tazkia\resources\views/quran/partials/share-modal.blade.php ENDPATH**/ ?>