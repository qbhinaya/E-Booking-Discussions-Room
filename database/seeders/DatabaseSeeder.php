<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@telkomuniversity.ac.id'],
            [
                'name' => 'Administrator',
                'password' => 'password',
                'role' => Role::Admin,
            ]
        );

        User::updateOrCreate(
            ['email' => 'pengelola@telkomuniversity.ac.id'],
            [
                'name' => 'Bapak Pengelola',
                'password' => 'password',
                'role' => Role::Pengelola,
            ]
        );

        User::updateOrCreate(
            ['email' => 'faisa@student.telkomuniversity.ac.id'],
            [
                'name' => 'Faisa Abhinaya',
                'password' => 'password',
                'role' => Role::Mahasiswa,
            ]
        );

        User::updateOrCreate(
            ['email' => 'ilham.f@student.telkomuniversity.ac.id'],
            [
                'name' => 'Ilham Fawwaz Hairasikh',
                'password' => 'password',
                'role' => Role::Mahasiswa,
            ]
        );
    }
}
