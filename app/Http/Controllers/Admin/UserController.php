<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $users = User::query()
            ->when($request->filled('q'), function ($query) use ($request) {
                $q = $request->input('q');
                $query->where(fn ($query) => $query->where('name', 'like', "%{$q}%")
                    ->orWhere('email', 'like', "%{$q}%")
                    ->orWhere('jabatan', 'like', "%{$q}%"));
            })
            ->when($request->filled('role'), fn ($query) => $query->where('role', $request->input('role')))
            ->orderByRaw("CASE WHEN role = 'admin' THEN 0 ELSE 1 END")
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        $ringkasan = [
            'total' => User::count(),
            'admin' => User::where('role', 'admin')->count(),
            'user' => User::where('role', 'user')->count(),
            'nonaktif' => User::where('is_active', false)->count(),
        ];

        return view('admin.users.index', compact('users', 'ringkasan'));
    }

    public function create(): View
    {
        return view('admin.users.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'role' => ['required', 'in:admin,user'],
            'jabatan' => ['nullable', 'string', 'max:120'],
            'telepon' => ['nullable', 'string', 'max:40'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'is_active' => ['nullable', 'boolean'],
        ], [], [
            'name' => 'nama lengkap',
            'role' => 'role',
            'jabatan' => 'jabatan',
            'telepon' => 'nomor telepon',
        ]);

        $data['is_active'] = $request->boolean('is_active');

        $user = User::create($data);

        return redirect()
            ->route('admin.pengguna.index')
            ->with('success', 'Akun "'.$user->name.'" berhasil dibuat sebagai '.$user->roleLabel().'.');
    }

    public function edit(User $user): View
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($user->id)],
            'role' => ['required', 'in:admin,user'],
            'jabatan' => ['nullable', 'string', 'max:120'],
            'telepon' => ['nullable', 'string', 'max:40'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'is_active' => ['nullable', 'boolean'],
        ], [], [
            'name' => 'nama lengkap',
            'role' => 'role',
            'jabatan' => 'jabatan',
            'telepon' => 'nomor telepon',
        ]);

        $data['is_active'] = $request->boolean('is_active');

        // Administrator tidak bisa menurunkan role atau menonaktifkan akunnya sendiri.
        if ($user->id === $request->user()->id) {
            $data['role'] = 'admin';
            $data['is_active'] = true;
        }

        if (empty($data['password'])) {
            unset($data['password']);
        }

        $user->update($data);

        return redirect()
            ->route('admin.pengguna.index')
            ->with('success', 'Akun "'.$user->name.'" berhasil diperbarui.');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return back()->with('error', 'Anda tidak dapat menghapus akun yang sedang digunakan.');
        }

        if ($user->isAdmin() && User::where('role', 'admin')->count() <= 1) {
            return back()->with('error', 'Minimal harus ada satu administrator yang aktif.');
        }

        $nama = $user->name;
        $user->delete();

        return back()->with('success', 'Akun "'.$nama.'" berhasil dihapus.');
    }
}
