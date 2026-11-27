@extends('layouts.app')

@section('content')
<div class="view-section max-w-md mx-auto">
    <div class="bg-white dark:bg-tazkia-darkCard rounded-[2rem] p-8 shadow-md border border-gray-100 dark:border-gray-700 mt-10">
        <div class="text-center mb-8">
            <img src="{{ asset('logo.png') }}" alt="Logo Tazkia" class="h-12 mx-auto mb-4 object-contain">
            <h2 class="text-2xl font-bold text-tazkia-navy dark:text-white mb-2">Buat Akun Baru</h2>
            <p class="text-sm text-gray-500 dark:text-gray-400">Bergabunglah untuk menyimpan hafalan & nilai
                kuis Anda.</p>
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

        <form action="{{ route('register') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Nama Lengkap</label>
                <input type="text" name="name" required value="{{ old('name') }}"
                    class="w-full py-3 px-4 rounded-xl border border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 text-gray-800 dark:text-white outline-none focus:border-tazkia-orange transition"
                    placeholder="Masukkan nama Anda">
            </div>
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
            <div>
                <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" required
                    class="w-full py-3 px-4 rounded-xl border border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 text-gray-800 dark:text-white outline-none focus:border-tazkia-orange transition"
                    placeholder="Ulangi password">
            </div>
            <button type="submit"
                class="w-full bg-tazkia-orange hover:bg-tazkia-orangeLight text-white font-bold py-3.5 rounded-xl transition shadow mt-4">Daftar Sekarang</button>
        </form>
        <p class="text-center text-sm text-gray-500 dark:text-gray-400 mt-6">
            Sudah punya akun? <a href="{{ route('login') }}"
                class="text-tazkia-navy dark:text-blue-400 font-bold hover:underline">Login di sini</a>
        </p>
        <div class="mt-4 pt-4 border-t border-gray-100 dark:border-gray-700 text-center">
            <a href="/"
                class="text-xs text-gray-400 hover:text-gray-600 dark:hover:text-gray-200 transition">Kembali ke
                Beranda (Tanpa Login)</a>
        </div>
    </div>
</div>
@endsection
