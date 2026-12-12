<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Akun admin (pengelola warung)
        User::create([
            'name'     => 'Admin Warung',
            'email'    => 'admin@sembako.test',
            'password' => 'password',
            'role'     => 'admin',
        ]);

        // Akun pengunjung (pembeli)
        User::create([
            'name'     => 'Budi Pembeli',
            'email'    => 'user@sembako.test',
            'password' => 'password',
            'role'     => 'user',
        ]);
    }
}
