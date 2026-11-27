@extends('layouts.app')

@section('content')
<div class="view-section max-w-md mx-auto">
    <div class="bg-white dark:bg-tazkia-darkCard rounded-[2rem] p-8 shadow-md border border-gray-100 dark:border-gray-700 mt-10">
        <div class="text-center mb-8">
            <img src="{{ asset('logo.png') }}" alt="Logo Tazkia" class="h-12 mx-auto mb-4 object-contain">
            <h2 class="text-2xl font-bold text-tazkia-navy dark:text-white mb-2">Selamat Datang Kembali</h2>
            <p class="text-sm text-gray-500 dark:text-gray-400">Silakan login untuk melanjutkan progress Anda.</p>
        </div>

        @if ($errors->any())
            <div class="bg-red-50 text-red-500 p-4 rounded-xl text-sm mb-4 border border-red-100">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Email</label>
                <input type="email" name="email" required value="{{ old('email') }}"
                    class="w-full py-3 px-4 rounded-xl border border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 text-gray-800 dark:text-white outline-none focus:border-tazkia-orange transition"
                    placeholder="Masukkan email">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Password</label>
                <input type="password" name="password" required
                    class="w-full py-3 px-4 rounded-xl border border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 text-gray-800 dark:text-white outline-none focus:border-tazkia-orange transition"
                    placeholder="Masukkan password">
            </div>
            <button type="submit"
                class="w-full bg-tazkia-navy hover:bg-tazkia-navyLight text-white font-bold py-3.5 rounded-xl transition shadow mt-4">Login</button>
        </form>

        <div class="mt-4 flex items-center justify-between">
            <span class="border-b dark:border-gray-700 w-1/5 lg:w-1/4"></span>
            <span class="text-xs text-center text-gray-500 uppercase">ATAU</span>
            <span class="border-b dark:border-gray-700 w-1/5 lg:w-1/4"></span>
        </div>

        <a href="{{ route('google.login') }}" class="w-full mt-4 flex items-center justify-center gap-2 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 text-gray-700 dark:text-gray-200 font-semibold py-3 rounded-xl hover:bg-gray-50 dark:hover:bg-gray-700 transition shadow-sm">
            <img src="https://developers.google.com/identity/images/g-logo.png" alt="Google Logo" class="w-5 h-5">
            Lanjutkan dengan Google
        </a>

        <p class="text-center text-sm text-gray-500 dark:text-gray-400 mt-6">
            Belum punya akun? <a href="{{ route('register') }}"
                class="text-tazkia-orange font-bold hover:underline">Daftar sekarang</a>
        </p>

        <div class="mt-4 pt-4 border-t border-gray-100 dark:border-gray-700 text-center">
            <a href="/"
                class="text-xs text-gray-400 hover:text-gray-600 dark:hover:text-gray-200 transition">Kembali ke
                Beranda (Tanpa Login)</a>
        </div>
    </div>
</div>
@endsection
