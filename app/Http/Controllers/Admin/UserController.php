<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $keyword = trim((string) $request->query('q', ''));

        $users = User::with('roles')
            ->withCount('favorites')
            ->when($keyword !== '', function ($query) use ($keyword) {
                $query->where(function ($w) use ($keyword) {
                    $w->where('name', 'like', '%' . $keyword . '%')
                      ->orWhere('email', 'like', '%' . $keyword . '%');
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.users.index', compact('users', 'keyword'));
    }

    /** Mengubah role pengguna (admin atau user). */
    public function updateRole(Request $request, User $user)
    {
        $data = $request->validate(
            ['role' => ['required', 'in:admin,user']],
            ['role.required' => 'Role wajib dipilih.', 'role.in' => 'Role tidak valid.']
        );

        // Admin tidak boleh mengubah role akunnya sendiri (mencegah terkunci dari dashboard).
        if ($user->is($request->user())) {
            return back()->with('error', 'Anda tidak dapat mengubah role akun Anda sendiri.');
        }

        // Pengaman: harus selalu ada minimal satu admin.
        if ($user->hasRole('admin') && $data['role'] !== 'admin' && User::role('admin')->count() <= 1) {
            return back()->with('error', 'Minimal harus ada satu admin.');
        }

        $user->syncRoles($data['role']);

        return back()->with('success', "Role {$user->name} diubah menjadi {$data['role']}.");
    }
}
