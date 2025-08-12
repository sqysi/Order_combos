<?php

namespace Database\Seeders;

use App\Models\Combo;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ComboSeeder extends Seeder
{
    public function run(): void
    {
        Combo::create([
            'name' => 'Combo Gà Bơ Tỏi Cay',
            'price' => 120000,
            'description' => 'Gồm đùi gà bơ tỏi và ức gà sốt cay'
        ]);
    }
}
