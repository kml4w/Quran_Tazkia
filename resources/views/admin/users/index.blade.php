@extends('admin.layouts.app')

@section('title', 'Kelola Pengguna - Admin Console Tazkia')
@section('admin_title', 'Manajemen Pengguna Platform (BL-046)')

@section('content')
<div class="space-y-6">

    <!-- Header & Action Bar -->
    <div class="bg-white dark:bg-tazkia-darkCard rounded-3xl p-6 shadow-xs border border-slate-100 dark:border-slate-800 flex flex-col lg:flex-row items-start lg:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-bold text-tazkia-navy dark:text-white flex items-center gap-2">
                <i class="fa-solid fa-users-gear text-tazkia-orange"></i>
                Kelola Pengguna Sistem
            </h2>
            <p class="text-xs text-slate-400 dark:text-slate-500 mt-1">
                Kelola peran pengguna (Admin/User), status keaktifan akun, serta pantau progres hafalan dan XP.
            </p>
        </div>

        <!-- Filter Form -->
        <form action="{{ route('admin.users.index') }}" method="GET" class="flex flex-wrap items-center gap-3 w-full lg:w-auto">
            <!-- Filter Role -->
            <select name="role" onchange="this.form.submit()"
                    class="px-3 py-2 rounded-xl text-xs bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-800 dark:text-white focus:outline-none focus:ring-2 focus:ring-tazkia-orange">
                <option value="">Semua Peran</option>
                <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                <option value="user" {{ request('role') == 'user' ? 'selected' : '' }}>Pengguna Biasa</option>
            </select>

            <!-- Filter Status -->
            <select name="status" onchange="this.form.submit()"
                    class="px-3 py-2 rounded-xl text-xs bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-800 dark:text-white focus:outline-none focus:ring-2 focus:ring-tazkia-orange">
                <option value="">Semua Status</option>
                <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>Aktif</option>
                <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>Non-Aktif</option>
            </select>

            <!-- Search Bar -->
            <div class="relative flex-1 sm:w-64">
                <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama / email..."
                       class="w-full pl-9 pr-4 py-2 rounded-xl text-xs bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-800 dark:text-white focus:outline-none focus:ring-2 focus:ring-tazkia-orange">
            </div>
        </form>
    </div>

    <!-- Users Table -->
    <div class="bg-white dark:bg-tazkia-darkCard rounded-3xl shadow-xs border border-slate-100 dark:border-slate-800 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-slate-700 dark:text-slate-200">
                <thead class="bg-slate-50 dark:bg-slate-800/80 text-slate-400 font-bold uppercase border-b border-slate-100 dark:border-slate-800">
                    <tr>
                        <th class="py-4 px-6">Pengguna</th>
                        <th class="py-4 px-6">Level & XP</th>
                        <th class="py-4 px-6 text-center">Pengerjaan Kuis</th>
                        <th class="py-4 px-6 text-center">Peran (Role)</th>
                        <th class="py-4 px-6 text-center">Status Akun</th>
                        <th class="py-4 px-6 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    @forelse($users as $u)
                        <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-800/50 transition">
                            <!-- Pengguna -->
                            <td class="py-4 px-6">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-2xl bg-tazkia-navy text-white font-extrabold flex items-center justify-center text-sm shadow-2xs">
                                        {{ strtoupper(substr($u->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <div class="font-bold text-tazkia-navy dark:text-white text-sm">
                                            {{ $u->name }}
                                        </div>
                                        <div class="text-[11px] text-slate-400">
                                            {{ $u->email }}
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <!-- Level & XP -->
                            <td class="py-4 px-6">
                                <div class="font-bold text-tazkia-orange">
                                    <i class="fa-solid fa-trophy text-amber-500 mr-1"></i> {{ number_format($u->xp ?? 0) }} XP
                                </div>
                                <div class="text-[11px] text-slate-400 mt-0.5">
                                    Level {{ $u->level ?? 1 }}
                                </div>
                            </td>

                            <!-- Pengerjaan Kuis -->
                            <td class="py-4 px-6 text-center font-bold text-slate-700 dark:text-slate-300">
                                <span class="px-2.5 py-1 rounded-full bg-slate-100 dark:bg-slate-800 text-xs">
                                    {{ $u->quiz_attempts_count }} Kuis
                                </span>
                            </td>

                            <!-- Role -->
                            <td class="py-4 px-6 text-center">
                                @if($u->role === 'admin')
                                    <span class="px-3 py-1 rounded-full text-[10px] font-extrabold uppercase bg-purple-100 text-purple-800 dark:bg-purple-950/60 dark:text-purple-300">
                                        <i class="fa-solid fa-shield-halved mr-1"></i> Admin
                                    </span>
                                @else
                                    <span class="px-3 py-1 rounded-full text-[10px] font-extrabold uppercase bg-slate-100 text-slate-700 dark:bg-slate-800 dark:text-slate-300">
                                        User
                                    </span>
                                @endif
                            </td>

                            <!-- Status -->
                            <td class="py-4 px-6 text-center">
                                @if($u->is_active ?? true)
                                    <span class="px-3 py-1 rounded-full text-[10px] font-extrabold uppercase bg-emerald-100 text-emerald-800 dark:bg-emerald-950/60 dark:text-emerald-300">
                                        Aktif
                                    </span>
                                @else
                                    <span class="px-3 py-1 rounded-full text-[10px] font-extrabold uppercase bg-rose-100 text-rose-800 dark:bg-rose-950/60 dark:text-rose-300">
                                        Non-Aktif
                                    </span>
                                @endif
                            </td>

                            <!-- Aksi -->
                            <td class="py-4 px-6 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <!-- Toggle Role -->
                                    <form action="{{ route('admin.users.toggle-role', $u->id) }}" method="POST"
                                          onsubmit="return confirm('Ubah peran pengguna ini?');">
                                        @csrf
                                        <button type="submit"
                                                class="px-2.5 py-1 rounded-xl text-[11px] font-bold bg-purple-50 dark:bg-purple-950/40 text-purple-700 dark:text-purple-300 hover:bg-purple-100 transition"
                                                title="Ubah Peran (Admin/User)">
                                            <i class="fa-solid fa-user-shield mr-1"></i>
                                            {{ $u->role === 'admin' ? 'Jadikan User' : 'Jadikan Admin' }}
                                        </button>
                                    </form>

                                    <!-- Toggle Status -->
                                    <form action="{{ route('admin.users.toggle-status', $u->id) }}" method="POST"
                                          onsubmit="return confirm('Ubah status aktif akun ini?');">
                                        @csrf
                                        <button type="submit"
                                                class="px-2.5 py-1 rounded-xl text-[11px] font-bold {{ $u->is_active ?? true ? 'bg-rose-50 text-rose-700 dark:bg-rose-950/40 dark:text-rose-300 hover:bg-rose-100' : 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/40 dark:text-emerald-300 hover:bg-emerald-100' }} transition"
                                                title="Ubah Status Aktif Akun">
                                            {{ $u->is_active ?? true ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-slate-400">
                                <i class="fa-solid fa-user-slash text-3xl mb-2 block opacity-40"></i>
                                Tidak ditemukan data pengguna.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($users->hasPages())
            <div class="p-4 border-t border-slate-100 dark:border-slate-800">
                {{ $users->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
