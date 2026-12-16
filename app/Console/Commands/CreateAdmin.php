<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;

class CreateAdmin extends Command
{
    protected $signature = 'inventaris:buat-admin
        {--username= : Username untuk login admin}
        {--name= : Nama lengkap admin}
        {--email= : Email admin}
        {--password= : Password minimal 10 karakter}';

    protected $description = 'Buat akun administrator awal (aman untuk lingkungan produksi)';

    public function handle(): int
    {
        $username = $this->option('username') ?: $this->ask('Username admin');
        $name = $this->option('name') ?: $this->ask('Nama lengkap admin', $username);
        $email = $this->option('email') ?: $this->ask('Email admin');
        $password = $this->option('password') ?: $this->secret('Password admin (minimal 10 karakter)');

        $data = [
            'username' => $username,
            'name' => $name,
            'email' => $email,
            'password' => $password,
        ];

        $validator = Validator::make($data, [
            'username' => ['required', 'string', 'max:40', 'regex:/^[a-z0-9._-]+$/i'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'string', 'min:10'],
        ], [
            'username.required' => 'Username wajib diisi.',
            'username.regex' => 'Username hanya boleh berisi huruf, angka, titik, garis bawah, dan tanda hubung.',
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 10 karakter.',
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        $username = strtolower(trim($username));
        $email = strtolower(trim($email));

        if (User::withTrashed()->where('username', $username)->exists()) {
            $this->error("Username [{$username}] sudah dipakai.");

            return self::FAILURE;
        }

        if (User::withTrashed()->where('email', $email)->exists()) {
            $this->error("Email [{$email}] sudah dipakai.");

            return self::FAILURE;
        }

        $admin = User::create([
            'name' => trim($name),
            'username' => $username,
            'email' => $email,
            'password' => $password,
            'role' => User::ROLE_ADMIN,
            'is_active' => true,
        ]);

        $this->info("Akun administrator [{$admin->username}] berhasil dibuat.");

        return self::SUCCESS;
    }
}
