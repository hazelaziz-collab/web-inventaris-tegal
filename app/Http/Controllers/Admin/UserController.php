<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UserRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $users = User::query()
            ->filter($request->only(['q', 'role']))
            ->orderByRaw("CASE WHEN role = 'admin' THEN 0 ELSE 1 END")
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        $ringkasan = User::ringkasan();
        $terhapus = User::onlyTrashed()->latest('deleted_at')->take(10)->get();

        return view('admin.users.index', compact('users', 'ringkasan', 'terhapus'));
    }

    public function create(): View
    {
        return view('admin.users.create', $this->options());
    }

    public function store(UserRequest $request): RedirectResponse
    {
        $this->authorize('manage-users');

        $data = $request->validated();

        $data['username'] = ($data['username'] ?? null) ?: User::generateUsername($data['name']);
        $data['email'] = $data['username'].'@artega.local';
        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('avatars', 'public');
        }

        $user = User::create($data);

        return redirect()
            ->route('admin.pengguna.index')
            ->with('success', 'Akun "'.$user->name.'" berhasil dibuat dengan username '.$user->username.'.');
    }

    public function edit(User $user): View
    {
        return view('admin.users.edit', array_merge(['user' => $user], $this->options()));
    }

    public function update(UserRequest $request, User $user): RedirectResponse
    {
        $this->authorize('manage-users');

        $data = $request->validated();

        $data['username'] = ($data['username'] ?? null) ?: ($user->username ?: User::generateUsername($data['name']));
        $data['is_active'] = $request->boolean('is_active');

        // Administrator tidak bisa menurunkan role atau menonaktifkan akunnya sendiri.
        if ($user->id === $request->user()->id) {
            $data['role'] = User::ROLE_ADMIN;
            $data['is_active'] = true;
        }

        if (empty($data['password'])) {
            unset($data['password']);
        }

        if (str_ends_with((string) $user->email, '@artega.local')) {
            $data['email'] = $data['username'].'@artega.local';
        }

        if ($request->hasFile('foto')) {
            if ($user->foto) {
                Storage::disk('public')->delete($user->foto);
            }

            $data['foto'] = $request->file('foto')->store('avatars', 'public');
        }

        if ($request->boolean('hapus_foto') && $user->foto) {
            Storage::disk('public')->delete($user->foto);
            $data['foto'] = null;
        }

        $user->update($data);

        return redirect()
            ->route('admin.pengguna.index')
            ->with('success', 'Akun "'.$user->name.'" berhasil diperbarui.');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        $this->authorize('manage-users');

        if ($user->id === $request->user()->id) {
            return back()->with('error', 'Anda tidak dapat menghapus akun yang sedang digunakan.');
        }

        if ($user->isAdmin() && User::where('role', User::ROLE_ADMIN)->count() <= 1) {
            return back()->with('error', 'Minimal harus ada satu administrator yang aktif.');
        }

        $nama = $user->name;

        // Soft delete: riwayat aktivitas tetap menyimpan identitas pelaku dan
        // akun masih dapat dipulihkan bila suatu saat diperlukan.
        $user->delete();

        return back()->with('success', 'Akun "'.$nama.'" berhasil dinonaktifkan dari daftar pengguna.');
    }

    /**
     * Pulihkan akun yang sebelumnya dihapus (soft delete).
     */
    public function restore(int $id): RedirectResponse
    {
        $this->authorize('manage-users');

        $user = User::onlyTrashed()->findOrFail($id);
        $user->restore();

        return redirect()
            ->route('admin.pengguna.index')
            ->with('success', 'Akun "'.$user->name.'" berhasil dipulihkan.');
    }

    private function options(): array
    {
        return [
            'statusPegawai' => User::STATUS_PEGAWAI,
            'golonganOptions' => User::GOLONGAN,
            'jenisKelamin' => User::JENIS_KELAMIN,
        ];
    }
}
