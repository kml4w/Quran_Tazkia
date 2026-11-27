<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;

class UserAdminController extends Controller
{
    /**
     * Tampilkan Daftar Pengguna Sistem (BL-046)
     */
    public function index(Request $request)
    {
        $query = User::withCount('quizAttempts');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'ilike', '%'.$search.'%')
                    ->orWhere('email', 'ilike', '%'.$search.'%');
            });
        }

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        if ($request->has('status') && $request->status !== '') {
            $query->where('is_active', $request->status == '1');
        }

        $users = $query->orderByDesc('created_at')->paginate(20);

        return view('admin.users.index', compact('users'));
    }

    /**
     * Ubah status aktif/non-aktif pengguna
     */
    public function toggleStatus(User $user)
    {
        // Hindari menonaktifkan akun sendiri
        if ($user->id === auth()->id()) {
            return redirect()->back()->with('error', 'Anda tidak dapat mengubah status akun Anda sendiri.');
        }

        $user->is_active = ! $user->is_active;
        $user->save();

        ActivityLog::create([
            'user_id' => auth()->id(),
            'tipe_aktivitas' => 'kelola_pengguna',
            'deskripsi' => ($user->is_active ? 'Mengaktifkan' : 'Menonaktifkan').' akun pengguna: '.$user->name,
        ]);

        return redirect()->back()->with('success', 'Status akun '.$user->name.' berhasil diperbarui.');
    }

    /**
     * Ubah peran (Role) Pengguna (Admin <-> User)
     */
    public function toggleRole(User $user)
    {
        if ($user->id === auth()->id()) {
            return redirect()->back()->with('error', 'Anda tidak dapat mengubah peran akun Anda sendiri.');
        }

        $user->role = $user->role === 'admin' ? 'user' : 'admin';
        $user->save();

        ActivityLog::create([
            'user_id' => auth()->id(),
            'tipe_aktivitas' => 'kelola_pengguna',
            'deskripsi' => 'Mengubah peran pengguna '.$user->name.' menjadi '.$user->role,
        ]);

        return redirect()->back()->with('success', 'Peran '.$user->name.' berhasil diubah menjadi '.strtoupper($user->role).'.');
    }
}
