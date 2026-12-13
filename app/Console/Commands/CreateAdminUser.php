<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class CreateAdminUser extends Command
{
    protected $signature = 'eduvia:admin-create';
    protected $description = 'Create the first EDUVIA administrator account';

    public function handle(): int
    {
        $name = trim((string) $this->ask('Nama Admin'));
        $email = strtolower(trim((string) $this->ask('Email Admin')));

        if ($name === '' || ! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->error('Nama dan email yang valid wajib diisi.');
            return self::FAILURE;
        }

        if (User::where('email', $email)->exists()) {
            $this->error('Email sudah digunakan. Pilih email lain.');
            return self::FAILURE;
        }

        $password = (string) $this->secret('Kata sandi (minimal 12 karakter)');
        $confirmation = (string) $this->secret('Ulangi kata sandi');
        if (strlen($password) < 12 || ! hash_equals($password, $confirmation)) {
            $this->error('Kata sandi harus minimal 12 karakter dan kedua isian harus sama.');
            return self::FAILURE;
        }

        User::create(['name' => $name, 'email' => $email, 'password' => Hash::make($password), 'role' => 'admin']);
        $this->info('Akun Admin EDUVIA berhasil dibuat. Kata sandi tidak ditampilkan.');

        return self::SUCCESS;
    }
}