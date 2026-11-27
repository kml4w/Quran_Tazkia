<?php if($pageData): ?>
<div class="mushaf-page-card bg-[#FDFBF7] dark:bg-tazkia-darkCard border border-[#D4C3A3] outline outline-2 outline-offset-2 outline-[#D4C3A3] dark:border-gray-700 dark:outline-gray-700 rounded-lg p-3 sm:p-6 md:p-12 mb-12 shadow-sm relative mx-1 w-full overflow-x-auto" data-page="<?php echo e($pageData['page']); ?>">
    
    <!-- Page Header (Surah Name, Page, & Juz) -->
    <div class="flex justify-between items-center text-[#C1AA7F] font-bold mb-4 md:mb-8 text-sm md:text-base px-2 relative font-arabic" dir="rtl">
        <!-- Surah Name (Right in RTL) -->
        <div class="group cursor-pointer" onclick="toggleQuranSettingsSidebar()" title="Buka Navigasi">
            <span class="px-2 py-1 rounded transition-colors flex items-center gap-1 group-hover:bg-[#C1AA7F]/10 dark:group-hover:bg-gray-800">
                سورة <?php echo e(implode(' / ', $pageData['surah_names_arabic'])); ?>

                <i class="fa-solid fa-chevron-down text-[10px] opacity-0 group-hover:opacity-100 transition-opacity"></i>
            </span>
        </div>

        <!-- Page Number (Center) -->
        <div class="absolute left-1/2 -translate-x-1/2 group cursor-pointer" onclick="toggleQuranSettingsSidebar()" title="Buka Navigasi">
            <span class="px-3 py-1 rounded transition-colors text-lg md:text-xl flex items-center gap-1 group-hover:bg-[#C1AA7F]/10 dark:group-hover:bg-gray-800" dir="ltr">
                <i class="fa-solid fa-chevron-down text-[10px] opacity-0 group-hover:opacity-100 transition-opacity"></i>
                <?php echo e(strtr($pageData['page'], ['0'=>'٠','1'=>'١','2'=>'٢','3'=>'٣','4'=>'٤','5'=>'٥','6'=>'٦','7'=>'٧','8'=>'٨','9'=>'٩'])); ?>

            </span>
        </div>

        <!-- Juz (Left in RTL) -->
        <div class="group cursor-pointer" onclick="toggleQuranSettingsSidebar()" title="Buka Navigasi">
            <span class="px-2 py-1 rounded transition-colors flex items-center gap-1 group-hover:bg-[#C1AA7F]/10 dark:group-hover:bg-gray-800">
                <i class="fa-solid fa-chevron-down text-[10px] opacity-0 group-hover:opacity-100 transition-opacity"></i>
                الجزء <?php echo e(strtr($pageData['juz'], ['0'=>'٠','1'=>'١','2'=>'٢','3'=>'٣','4'=>'٤','5'=>'٥','6'=>'٦','7'=>'٧','8'=>'٨','9'=>'٩'])); ?>

            </span>
        </div>
    </div>

    <!-- Page Content (Arabic Lines) -->
    <div class="font-mushaf text-[20px] sm:text-[26px] md:text-[34px] lg:text-[40px] text-gray-900 dark:text-gray-100 flex flex-col gap-4 md:gap-5" dir="rtl" style="min-width: min-content;">
        <?php
            $previousLine = 0;
        ?>
        <?php $__currentLoopData = $pageData['lines']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lineNum => $words): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            
            <?php if( ($previousLine > 0 && $lineNum - $previousLine > 1) || ($previousLine == 0 && $lineNum > 1 && $pageData['page'] != 1) ): ?>
                <!-- Gap detected: Surah Header & Bismillah -->
                <div class="flex flex-col items-center justify-center my-2 md:my-4 opacity-90 w-full">
                    <?php if($pageData['page'] != 187): ?> 
                    <div class="mb-2 text-xl sm:text-2xl md:text-3xl font-mushaf text-center text-tazkia-navy dark:text-gray-100 w-full tracking-wider">
                        بِسۡمِ ٱللَّهِ ٱلرَّحۡمَـٰنِ ٱلرَّحِيمِ
                    </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <div class="flex <?php echo e($pageData['page'] <= 2 ? 'justify-center gap-x-1.5 md:gap-x-2.5' : 'justify-between'); ?> items-center w-full leading-[1.8] md:leading-[2]">
                <?php $__currentLoopData = $words; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $word): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php if($word['type'] === 'end'): ?>
                        <span class="inline-flex items-center justify-center w-[30px] h-[30px] sm:w-[36px] sm:h-[36px] md:w-[44px] md:h-[44px] rounded-full border-[2px] md:border-[3px] border-[#D4C3A3] dark:border-[#8C6D46] text-[#8C6D46] dark:text-[#D4C3A3] text-[14px] sm:text-[16px] md:text-[20px] mx-1 align-middle font-sans font-bold relative group cursor-pointer hover:bg-[#D4C3A3]/20 transition-colors" 
                              data-word-id="<?php echo e($word['id']); ?>" 
                              onclick="showCustomMessage('Ayat', '<?php echo e(addslashes($word['translation'])); ?>')"
                              title="<?php echo e($word['translation']); ?>">
                            <span class="translate-y-[1px] md:translate-y-[2px]"><?php echo e($word['text']); ?></span>
                        </span>
                    <?php else: ?>
                        <span class="group relative cursor-pointer hover:text-tazkia-orange transition-colors inline-block" 
                              data-word-id="<?php echo e($word['id']); ?>" 
                              onclick="showCustomMessage('Terjemahan', '<?php echo e(addslashes($word['translation'])); ?>')"
                              title="<?php echo e($word['translation']); ?>">
                            <?php echo e($word['text']); ?>

                            <!-- Tooltip on hover -->
                            <?php if($word['translation']): ?>
                            <span class="absolute bottom-full left-1/2 -translate-x-1/2 mb-2 w-max max-w-[150px] bg-gray-800 text-white text-xs rounded py-1 px-2 opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none z-50 text-center font-sans">
                                <?php echo e($word['translation']); ?>

                            </span>
                            <?php endif; ?>
                        </span>
                    <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>

            <?php $previousLine = $lineNum; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    <!-- Page Footer (Page Number) -->
    <div class="mt-8 flex justify-center text-[#C1AA7F] dark:text-gray-500 font-bold text-base md:text-lg">
        <?php echo e($pageData['page']); ?>

    </div>
</div>
<?php endif; ?>
<?php /**PATH C:\Users\tazkia1\Herd\aplikasi-tazkia\resources\views/quran/_mushaf_page.blade.php ENDPATH**/ ?>