<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Corndog; // <-- pastikan ini benar

class CorndogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Corndog::create([
            'name' => 'Classic Corndog',
            'description' => 'Korndog keju klasik',
            'price' => 15000,
            'stock' => 50,
        ]);

        Corndog::create([
            'name' => 'Spicy Corndog',
            'description' => 'Korndog pedas mantap',
            'price' => 17000,
            'stock' => 30,
        ]);
    }
}
