<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class CreateAdminCommand extends Command
{
    protected $signature = 'byphone:create-admin
        {name? : Nama lengkap administrator}
        {email? : Alamat email administrator}
        {password? : Kata sandi minimal 8 karakter}';

    protected $description = 'Membuat akun administrator baru untuk toko BY Phone melalui terminal';

    public function handle(): int
    {
        $name = (string) ($this->argument('name') ?? $this->ask('Nama lengkap admin'));
        $email = strtolower(trim((string) ($this->argument('email') ?? $this->ask('Alamat email admin'))));
        $password = (string) ($this->argument('password') ?? $this->secret('Kata sandi admin (min. 8 karakter)'));

        $validator = Validator::make(
            [
                'name' => $name,
                'email' => $email,
                'password' => $password,
            ],
            [
                'name' => ['required', 'string', 'min:2', 'max:255'],
                'email' => ['required', 'email:rfc', 'unique:users,email'],
                'password' => ['required', 'string', 'min:8'],
            ],
            [
                'email.unique' => 'Alamat email sudah digunakan oleh akun lain.',
                'email.email' => 'Format email tidak valid.',
                'password.min' => 'Kata sandi minimal harus 8 karakter.',
            ]
        );

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        $admin = User::query()->create([
            'name' => $name,
            'email' => $email,
            'password' => Hash::make($password),
            'role' => User::ROLE_ADMIN,
            'email_verified_at' => now(),
        ]);

        $this->info('Akun administrator BY Phone berhasil dibuat.');
        $this->table(
            ['ID', 'Nama', 'Email', 'Peran'],
            [[$admin->id, $admin->name, $admin->email, $admin->role]]
        );

        return self::SUCCESS;
    }
}
