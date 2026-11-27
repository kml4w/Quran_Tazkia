@extends('layouts.app')

@section('title', ($book->name ?? 'Buku Hadits') . ' - Tazkia')

@section('content')
<div class="view-section max-w-4xl mx-auto">

    {{-- Header --}}
    <div class="mb-6 flex items-center gap-4">
        <a href="{{ route('hadist.index') }}"
            class="w-10 h-10 rounded-full bg-white dark:bg-tazkia-darkCard shadow flex items-center justify-center text-gray-500 hover:text-tazkia-navy dark:text-gray-400 dark:hover:text-white transition border border-gray-100 dark:border-gray-700">
            <i class="fa-solid fa-arrow-left"></i>
        </a>
        <div class="flex-1 min-w-0">
            <p class="text-xs text-tazkia-orange font-bold uppercase tracking-wider mb-0.5">Buku Hadits</p>
            <h1 class="text-xl md:text-2xl font-bold text-tazkia-navy dark:text-white">{{ $book->name }}</h1>
            @if($book->name_arabic)
                <p class="font-arabic text-lg text-gray-500 dark:text-gray-400">{{ $book->name_arabic }}</p>
            @endif
        </div>
    </div>

    {{-- Stats Card --}}
    <div class="bg-gradient-to-r from-tazkia-navy to-tazkia-navyLight rounded-2xl p-5 mb-6 text-white shadow-md relative overflow-hidden">
        <i class="fa-solid fa-scroll absolute -bottom-4 -right-4 text-[120px] opacity-10 pointer-events-none"></i>
        <div class="relative z-10 flex items-center justify-between">
            <div>
                <p class="text-blue-200 text-xs font-bold uppercase tracking-wider mb-1">Total Hadits</p>
                <p class="text-3xl font-bold">{{ number_format($totalHadits) }}</p>
            </div>
            <div class="text-right">
                <p class="text-blue-200 text-xs font-bold uppercase tracking-wider mb-1">Total Kitab</p>
                <p class="text-3xl font-bold">{{ count($kitabList) }}</p>
            </div>
        </div>
    </div>

    {{-- Daftar Kitab --}}
    <h2 class="font-bold text-lg text-tazkia-navy dark:text-white mb-4">
        <i class="fa-solid fa-list-ul text-tazkia-orange mr-2"></i>Daftar Kitab
    </h2>

    @if(count($kitabList) > 0)
    <div class="space-y-2">
        @foreach($kitabList as $kitab)
        <a href="{{ route('hadist.kitab', [$book->id, $kitab->url_id]) }}"
            class="block bg-white dark:bg-tazkia-darkCard rounded-2xl p-4 border border-gray-100 dark:border-gray-700 shadow-sm hover:border-tazkia-orange hover:shadow-md transition-all group">
            <div class="flex items-center gap-3">
                <div
                    class="w-8 h-8 rounded-full bg-blue-50 dark:bg-gray-800 text-tazkia-navy dark:text-blue-400 font-bold text-xs flex items-center justify-center shrink-0 group-hover:bg-tazkia-orange group-hover:text-white transition-colors">
                    {{ $loop->iteration }}
                </div>
                <div class="flex-1 min-w-0">
                    <p class="font-semibold text-sm text-gray-800 dark:text-white leading-snug group-hover:text-tazkia-navy dark:group-hover:text-tazkia-orange transition-colors">
                        {{ $kitab->name ?? 'Kitab '.$loop->iteration }}
                    </p>
                    @if($kitab->name_arabic)
                        <p class="font-arabic text-sm text-gray-400 dark:text-gray-500 text-right mt-0.5">
                            {{ Str::limit($kitab->name_arabic, 60) }}
                        </p>
                    @endif
                </div>
                <i class="fa-solid fa-chevron-right text-gray-300 dark:text-gray-600 group-hover:text-tazkia-orange group-hover:translate-x-1 transition-all text-xs shrink-0"></i>
            </div>
        </a>
        @endforeach
    </div>
    @else
    <div class="text-center py-16 text-gray-400">
        <i class="fa-solid fa-book text-5xl mb-4"></i>
        <p class="font-medium">Tidak ada kitab dalam buku ini</p>
    </div>
    @endif

    <div class="h-10"></div>
</div>
@endsection
