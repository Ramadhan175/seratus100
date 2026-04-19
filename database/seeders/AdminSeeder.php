<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Admin;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        Admin::create([
            'username' => 'admin',
            'nama' => 'Admin Sekolah',
            'password' => Hash::make('admin123'),
            'role' => 'admin'
        ]);
    }
}
