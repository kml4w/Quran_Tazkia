        <footer
            class="mt-10 pt-8 pb-8 border-t border-gray-200 dark:border-gray-800 bg-gray-50 dark:bg-gray-900 -mx-4 sm:-mx-6 lg:-mx-8 px-4 sm:px-6 lg:px-8">
            <div class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Brand Info -->
                <div>
                    <h2 class="text-xl font-bold text-tazkia-navy dark:text-white mb-2">QURAN TAZKIA</h2>
                    <p class="text-xs text-gray-700 dark:text-gray-300 mb-4 leading-relaxed font-medium">
                        PROGRAM QURAN 5T (TAHSIN, TAHFIDZ, TARJAMAH, TAFSIR, TATHBIQ)
                    </p>
                    <div class="flex gap-2">
                        <a href="#"
                            class="w-7 h-7 bg-tazkia-navy text-white rounded-md flex items-center justify-center hover:opacity-80 transition text-xs"><i
                                class="fa-brands fa-facebook-f"></i></a>
                        <a href="#"
                            class="w-7 h-7 bg-tazkia-navy text-white rounded-md flex items-center justify-center hover:opacity-80 transition text-xs"><i
                                class="fa-brands fa-linkedin-in"></i></a>
                        <a href="#"
                            class="w-7 h-7 bg-tazkia-navy text-white rounded-md flex items-center justify-center hover:opacity-80 transition text-xs"><i
                                class="fa-brands fa-youtube"></i></a>
                        <a href="#"
                            class="w-7 h-7 bg-tazkia-navy text-white rounded-md flex items-center justify-center hover:opacity-80 transition text-xs"><i
                                class="fa-brands fa-instagram"></i></a>
                    </div>
                </div>

                <!-- Contact Us -->
                <div>
                    <h3 class="text-lg font-bold text-tazkia-navy dark:text-white mb-3">Contact Us</h3>
                    <ul class="space-y-3">
                        <li class="flex items-start gap-2">
                            <i class="fa-solid fa-location-dot text-tazkia-navy mt-0.5 text-lg"></i>
                            <span class="text-sm text-gray-700 dark:text-gray-300 font-medium leading-snug">Jl. Ir. H.
                                Djuanda No. 78 Sentul City,<br>Bogor 16810 Indonesia</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <i class="fa-solid fa-envelope text-tazkia-navy text-lg"></i>
                            <span class="text-sm text-gray-700 dark:text-gray-300 font-medium">quran@tazkia.ac.id</span>
                        </li>
                    </ul>
                </div>

                <!-- Quick Link -->
                <div>
                    <h3 class="text-lg font-bold text-tazkia-navy dark:text-white mb-3">Quick Link</h3>
                    <ul
                        class="space-y-2 text-sm text-gray-700 dark:text-gray-300 font-medium flex flex-col items-start">
                        <li><button onclick="switchMainView('view-about')"
                                class="hover:text-tazkia-orange transition text-left">About Us</button></li>
                        <li><button onclick="switchMainView('view-donasi')"
                                class="hover:text-tazkia-orange transition text-left">Info Donasi</button></li>
                        <li><button onclick="switchMainView('view-tajwid')"
                                class="hover:text-tazkia-orange transition text-left">Panduan Tajwid</button></li>
                        <li><button onclick="switchMainView('view-ekonomi')"
                                class="hover:text-tazkia-orange transition text-left">Ayat Hadits Ekonomi</button></li>
                        <li><a href="<?php echo e(route('hadist.index')); ?>"
                                class="hover:text-tazkia-orange transition text-left">Hadits</a></li>
                    </ul>
                </div>
            </div>
        </footer>
<?php /**PATH C:\Users\tazkia1\Herd\aplikasi-tazkia\resources\views/components/footer.blade.php ENDPATH**/ ?>