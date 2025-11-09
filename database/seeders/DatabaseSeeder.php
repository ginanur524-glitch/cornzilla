<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // User default admin
        User::create([
            'name' => 'Admin CornZilla',
            'email' => 'admin@cornzilla.test',
            'password' => bcrypt('password123'),
        ]);
    }
}
