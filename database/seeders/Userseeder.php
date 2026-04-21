<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User; // panggil model User
use Illuminate\Support\Facades\Hash; // untuk hash password

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        // Masukkan data ke tabel users
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('admin')
        ]);
    }
}
