<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Guru; // Jangan lupa import model Guru
use Illuminate\Support\Facades\Hash; // Tambahkan baris ini

class GuruSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Guru::create([
            'name' => 'septiana',
            'nip' => '1234567890',
            'email' => 'septi@sekolah.com',
            'password' => Hash::make('password')
        ]);
    }
}