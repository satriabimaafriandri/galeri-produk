<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Membuat akun Admin
        User::create([
            'name' => 'Bima Admin',
            'email' => 'admin@galeri.com',
            'password' => Hash::make('password'),
            'role' => 'admin'
        ]);
        
        // Menampilkan pesan di terminal
        $this->command->info('Akun Admin berhasil dibuat!');
    }
}