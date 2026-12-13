<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $name = trim((string) config('eduvia.admin.name'));
        $email = strtolower(trim((string) config('eduvia.admin.email')));
        $password = (string) config('eduvia.admin.password');

        if ($name === '' || ! filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
            throw new RuntimeException('Isi EDUVIA_ADMIN_NAME, EDUVIA_ADMIN_EMAIL, dan EDUVIA_ADMIN_PASSWORD pada .env sebelum menjalankan seeder Admin.');
        }

        if (mb_strlen($password) < 12) {
            throw new RuntimeException('EDUVIA_ADMIN_PASSWORD harus memiliki minimal 12 karakter.');
        }

        $existingUser = User::where('email', $email)->first();

        if ($existingUser) {
            if ($existingUser->role !== 'admin') {
                throw new RuntimeException('Email Admin yang dikonfigurasi sudah dipakai oleh akun non-Admin. Seeder tidak akan mengubah peran akun tersebut.');
            }

            if ($existingUser->name !== $name) {
                $existingUser->update(['name' => $name]);
            }

            $this->command?->info('Akun Admin EDUVIA sudah ada; kata sandi yang tersimpan tidak diubah.');
            return;
        }

        User::create([
            'name' => $name,
            'email' => $email,
            'password' => $password,
            'role' => 'admin',
        ]);

        $this->command?->info('Akun Admin EDUVIA berhasil dibuat. Kata sandi tidak ditampilkan.');
    }
}