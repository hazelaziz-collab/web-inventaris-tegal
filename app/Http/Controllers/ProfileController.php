<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\User;
use App\Services\ImageOptimizer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProfileController extends Controller
{
    private const TAB_PERSONAL = ['identitas', 'kepegawaian', 'keamanan'];

    public function edit(Request $request): View
    {
        $user = $request->user();

        $data = [
            'user' => $user,
            'statusPegawai' => User::STATUS_PEGAWAI,
            'golonganOptions' => User::GOLONGAN,
            'jenisKelamin' => User::JENIS_KELAMIN,
        ];

        $activeTab = $request->input('tab', 'identitas');

        if ($user->isAdmin() && ($request->filled('q') || $request->filled('role') || $request->has('page'))) {
            $activeTab = 'pengguna';
        }

        if (! in_array($activeTab, self::TAB_PERSONAL, true) && ! ($user->isAdmin() && $activeTab === 'pengguna')) {
            $activeTab = 'identitas';
        }

        $data['activeTab'] = $activeTab;

        // Tab Manajemen Pengguna hanya tersedia untuk administrator.
        if ($user->isAdmin()) {
            $data['users'] = User::query()
                ->filter($request->only(['q', 'role']))
                ->orderByRaw("CASE WHEN role = 'admin' THEN 0 ELSE 1 END")
                ->orderBy('name')
                ->paginate(8)
                ->withQueryString()
                ->fragment('pengguna');

            $data['ringkasan'] = User::ringkasan();
        }

        return view('profile.edit', $data);
    }

    public function update(ProfileUpdateRequest $request, ImageOptimizer $images): RedirectResponse
    {
        $user = $request->user();
        $data = $request->validated();

        $data['username'] = ($data['username'] ?? null) ?: ($user->username ?: User::generateUsername($data['name']));

        if (empty($data['password'])) {
            unset($data['password'], $data['current_password']);
        }

        // Kolom ini tidak dikirim dari form; nilainya dihitung ulang dari golongan.
        unset($data['pangkat']);

        if (str_ends_with((string) $user->email, '@artega.local')) {
            $data['email'] = $data['username'].'@artega.local';
        }

        if ($request->hasFile('foto')) {
            if ($user->foto) {
                Storage::disk('public')->delete($user->foto);
            }

            $data['foto'] = $images->optimize($request->file('foto'))?->store('avatars', 'public');
        }

        if ($request->boolean('hapus_foto') && $user->foto) {
            Storage::disk('public')->delete($user->foto);
            $data['foto'] = null;
        }

        $user->update($data);

        $tab = $request->input('tab');
        $tab = in_array($tab, self::TAB_PERSONAL, true) ? $tab : 'identitas';

        return redirect()
            ->route('profile.edit')
            ->withFragment($tab)
            ->with('success', 'Profil ARTEGA berhasil diperbarui.');
    }
}
