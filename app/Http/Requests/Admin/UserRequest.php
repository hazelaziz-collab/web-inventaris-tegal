<?php

namespace App\Http\Requests\Admin;

use App\Models\User;
use App\Rules\ValidUsername;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'username' => mb_strtolower(trim((string) $this->input('username'))),
        ]);

        if ($this->has('nip')) {
            $this->merge([
                'nip' => preg_replace('/\D/', '', (string) $this->input('nip')) ?: null,
            ]);
        }
    }

    public function rules(): array
    {
        /** @var User|null $user */
        $user = $this->route('user');

        return [
            'name' => ['required', 'string', 'max:120'],
            'username' => [
                'nullable', 'string', 'max:40', new ValidUsername,
                Rule::unique('users', 'username')->ignore($user?->id),
            ],
            'nip' => ['nullable', 'digits:18', Rule::unique('users', 'nip')->ignore($user?->id)],
            'status_pegawai' => ['nullable', Rule::in(array_keys(User::STATUS_PEGAWAI))],
            'golongan' => ['nullable', Rule::in(array_keys(User::GOLONGAN))],
            'role' => ['required', Rule::in([User::ROLE_ADMIN, User::ROLE_USER])],
            'jabatan' => ['nullable', 'string', 'max:120'],
            'unit_kerja' => ['nullable', 'string', 'max:120'],
            'telepon' => ['nullable', 'string', 'max:40'],
            'jenis_kelamin' => ['nullable', Rule::in(array_keys(User::JENIS_KELAMIN))],
            'tempat_lahir' => ['nullable', 'string', 'max:80'],
            'tanggal_lahir' => ['nullable', 'date', 'before:today'],
            'alamat' => ['nullable', 'string', 'max:255'],
            'tmt' => ['nullable', 'date'],
            'password' => [
                $user ? 'nullable' : 'required',
                'string',
                Password::min(10)->letters()->numbers(),
                'confirmed',
            ],
            'is_active' => ['nullable', 'boolean'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'nama lengkap',
            'username' => 'username ARTEGA',
            'nip' => 'NIP',
            'status_pegawai' => 'status pegawai',
            'golongan' => 'golongan',
            'role' => 'role',
            'jabatan' => 'jabatan',
            'unit_kerja' => 'unit kerja',
            'telepon' => 'nomor telepon',
            'jenis_kelamin' => 'jenis kelamin',
            'tempat_lahir' => 'tempat lahir',
            'tanggal_lahir' => 'tanggal lahir',
            'alamat' => 'alamat',
            'tmt' => 'TMT',
            'password' => 'password',
        ];
    }
}
