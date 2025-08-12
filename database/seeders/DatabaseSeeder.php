<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            IngredientSeeder::class,
            IngredientRecipeSeeder::class,
            ProductSeeder::class,
            ProductIngredientSeeder::class,
            ComboSeeder::class,
            ComboItemSeeder::class,
            OrderSeeder::class,
            OrderItemSeeder::class
        ]);
    }
}
