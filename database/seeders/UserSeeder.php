<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $password = config('portal.seed_password');

        if (! is_string($password) || trim($password) === '') {
            throw new RuntimeException('SEED_PASSWORD belum diatur di .env. Isi variabel tersebut lalu jalankan ulang seeder.');
        }

        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin Portal FK',
                'password' => $password,
                'role' => User::ROLE_ADMIN,
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'editor@example.com'],
            [
                'name' => 'Editor Portal FK',
                'password' => $password,
                'role' => User::ROLE_EDITOR,
                'email_verified_at' => now(),
            ]
        );
    }
}
