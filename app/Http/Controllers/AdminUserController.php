<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class AdminUserController extends Controller
{
    private function ensureAdmin(): void
    {
        abort_unless(
            Auth::check() && Auth::user()->role === 'admin_tu',
            403,
            'Anda tidak memiliki akses ke halaman ini.'
        );
    }

    public function index(Request $request)
    {
        $this->ensureAdmin();

        $query = User::query();

        // Pencarian pengguna
        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('nim', 'like', "%{$search}%");
            });
        }

        // Filter role
        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        $users = $query
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        $totalUsers = User::count();
        $totalMahasiswa = User::where('role', 'mahasiswa')->count();
        $totalOrmawa = User::where('role', 'ormawa')->count();
        $totalAdmin = User::where('role', 'admin_tu')->count();

        // Data topbar admin
        $menunggu = Booking::where('status', 'pending')->count();

        $notifikasiBelumDibaca = Auth::user()
            ->unreadNotifications()
            ->count();

        $notifikasiTerbaru = Auth::user()
            ->notifications()
            ->latest()
            ->take(5)
            ->get();

        $currentUser = Auth::user();

        return view('admin.user', compact(
            'users',
            'totalUsers',
            'totalMahasiswa',
            'totalOrmawa',
            'totalAdmin',
            'menunggu',
            'notifikasiBelumDibaca',
            'notifikasiTerbaru',
            'currentUser'
        ));
    }

    public function update(Request $request, User $user)
    {
        $this->ensureAdmin();

        // Admin tidak boleh mengubah role akun sendiri
        if ($user->id === Auth::id()) {
            return back()->with(
                'error',
                'Anda tidak dapat mengubah data role akun sendiri.'
            );
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],

            'nim' => [
                'nullable',
                'string',
                'max:30',
                Rule::unique('users', 'nim')->ignore($user->id),
            ],

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],

            'role' => [
                'required',
                Rule::in(['mahasiswa', 'ormawa', 'admin_tu']),
            ],
        ], [
            'name.required' => 'Nama pengguna wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.unique' => 'Email sudah digunakan akun lain.',
            'nim.unique' => 'NIM sudah digunakan akun lain.',
            'role.in' => 'Role yang dipilih tidak valid.',
        ]);

        $user->update($validated);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Data pengguna berhasil diperbarui.');
    }
}