<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // Password sementara dibuat secara acak
        $password = Str::random(16);

        User::updateOrCreate(
            ['email' => 'admin@tokodewasangkar.test'],
            [
                'name' => 'Administrator',
                'password' => Hash::make($password),
                'role' => 'admin',
            ]
        );

        $this->command->info('Akun Administrator berhasil dibuat.');
        $this->command->info('Email: admin@tokodewasangkar.test');
        $this->command->info('Password sementara: ' . $password);
    }
}
