@extends('layouts.app')

@section('title', 'Panduan Tajwid - Qur\'an Tazkia')

@section('content')
<div class="max-w-md md:max-w-2xl mx-auto px-4 py-6">
    <!-- Page Header Title matching Prototype -->
    <div class="text-center mb-8 mt-2">
        <h2 class="text-2xl md:text-3xl font-bold text-tazkia-navy dark:text-white mb-2">Panduan Tajwid</h2>
        <p class="text-sm text-gray-600 dark:text-gray-400">Pelajari aturan membaca Al-Quran dengan tartil.</p>
    </div>

    <!-- Accordion Category Cards -->
    <div class="space-y-3">
        @if(isset($tajwids) && count($tajwids) > 0)
            @foreach($tajwids as $categoryName => $rules)
                @php
                    $isFirstItem = $loop->first;
                @endphp
                <div class="bg-white dark:bg-tazkia-darkCard rounded-xl border border-gray-100 dark:border-gray-700 overflow-hidden shadow-sm">
                    <!-- Accordion Toggle Header -->
                    <button onclick="toggleTajwid(this)"
                        class="w-full px-5 py-4 flex justify-between items-center text-left focus:outline-none transition-colors hover:bg-gray-50 dark:hover:bg-gray-800">
                        <span class="font-bold text-tazkia-navy dark:text-white text-base md:text-lg">{{ $categoryName }}</span>
                        <i class="fa-solid fa-chevron-down text-tazkia-navy dark:text-white transition-transform duration-300 {{ $isFirstItem ? 'rotate-180' : '' }}"></i>
                    </button>

                    <!-- Accordion Body Content -->
                    <div class="tajwid-content {{ $isFirstItem ? 'block' : 'hidden' }} px-5 pb-5 pt-4 bg-slate-50 dark:bg-gray-800/50 border-t border-gray-50 dark:border-gray-700 space-y-6">
                        @foreach($rules as $rule)
                            <div class="{{ !$loop->first ? 'pt-6 border-t border-gray-200/80 dark:border-gray-700/80' : '' }}">
                                <!-- Rule Title Numbered -->
                                <h3 class="font-bold text-tazkia-navy dark:text-white text-base md:text-lg mb-2">
                                    <span>{{ $rule->rule_number }}.</span> {{ $rule->rule_name }}
                                </h3>

                                <!-- Description Paragraph -->
                                <p class="text-sm text-gray-700 dark:text-gray-300 leading-relaxed mb-4">
                                    {{ $rule->description }}
                                </p>

                                <!-- Callout Box for Arabic Huruf & Contoh (Clean Navy Theme, No Orange) -->
                                @if($rule->huruf_arabic)
                                    <div class="bg-[#f0f4fd] dark:bg-gray-700/80 rounded-xl p-4 md:p-5 text-center space-y-2">
                                        @if($rule->huruf_title)
                                            <p class="text-xs md:text-sm font-semibold text-gray-600 dark:text-gray-300 mb-1">
                                                {{ $rule->huruf_title }}
                                            </p>
                                        @endif

                                        <p class="font-arabic text-2xl md:text-3xl text-tazkia-navy dark:text-blue-300 font-bold tracking-wide my-2" dir="rtl">
                                            {{ $rule->huruf_arabic }}
                                        </p>

                                        @if($rule->contoh_arabic)
                                            <div class="pt-2 border-t border-blue-100 dark:border-gray-600/60 mt-2">
                                                @if($rule->contoh_title)
                                                    <p class="text-xs md:text-sm font-semibold text-gray-600 dark:text-gray-300 mb-1">
                                                        {{ $rule->contoh_title }}
                                                    </p>
                                                @endif
                                                <p class="font-arabic text-lg md:text-2xl text-tazkia-navy dark:text-blue-200 font-bold leading-loose" dir="rtl">
                                                    {{ $rule->contoh_arabic }}
                                                </p>
                                            </div>
                                        @endif
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        @endif
    </div>
</div>

<script>
    function toggleTajwid(btn) {
        const content = btn.nextElementSibling;
        const icon = btn.querySelector('.fa-chevron-down');

        if (content.classList.contains('hidden')) {
            content.classList.remove('hidden');
            content.classList.add('block');
            icon.classList.add('rotate-180');
        } else {
            content.classList.add('hidden');
            content.classList.remove('block');
            icon.classList.remove('rotate-180');
        }
    }
</script>
@endsection
