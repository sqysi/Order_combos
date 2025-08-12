<?php

namespace Database\Seeders;

use App\Models\Ingredient;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class IngredientSeeder extends Seeder
{
    public function run(): void
    {
        Ingredient::create(['name' => 'Bơ lạt', 'unit' => 'gram', 'type' => 'raw', 'quantity' => 5000]);
        Ingredient::create(['name' => 'Tỏi', 'unit' => 'gram', 'type' => 'raw', 'quantity' => 2000]);
        Ingredient::create(['name' => 'Mật ong', 'unit' => 'gram', 'type' => 'raw', 'quantity' => 3000]);
        Ingredient::create(['name' => 'Đùi gà', 'unit' => 'cái', 'type' => 'raw', 'quantity' => 50]);
        Ingredient::create(['name' => 'Ức gà', 'unit' => 'cái', 'type' => 'raw', 'quantity' => 30]);

        Ingredient::create(['name' => 'Bơ tỏi', 'unit' => 'gram', 'type' => 'processed', 'quantity' => 1000]);
        Ingredient::create(['name' => 'Sốt cay', 'unit' => 'gram', 'type' => 'processed', 'quantity' => 1500]);
    }
}
