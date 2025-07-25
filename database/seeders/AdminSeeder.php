<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        Admin::create([
            'nama' => 'Admin Perpus1',
            'username' => 'admin',
            'pass' => bcrypt('admin123'),
            'email' => 'admin@gmail.com',
        ]);
    }
}
