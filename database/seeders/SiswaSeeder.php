<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Siswa;

class SiswaSeeder extends Seeder
{
    public function run(): void
    {
        Siswa::create([
            'nisn' => '12345678',
            'nama_lengkap' => 'ahmad fauzi',
            'password' => Hash::make('siswa123'),
            'role' => 'user'
        ]);
    }
}
