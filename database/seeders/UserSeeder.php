<?php

namespace Database\Seeders;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         // Admin
        User::create([
            'name' => 'Admin Utama',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'level' => 1
        ]);

        // Guru
        User::create([
            'name' => 'Guru Satu',
            'email' => 'guru@example.com',
            'password' => Hash::make('password'),
            'level' => 2
        ]);

        // Siswa
        User::create([
            'name' => 'Siswa Pertama',
            'email' => 'siswa@example.com',
            'password' => Hash::make('password'),
            'level' => 3
        ]);
    }
}
