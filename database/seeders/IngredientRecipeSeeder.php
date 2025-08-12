<?php

namespace Database\Seeders;

use App\Models\Ingredient;
use App\Models\IngredientRecipe;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class IngredientRecipeSeeder extends Seeder
{
    public function run(): void
    {
        $garlicButter = Ingredient::where('name', 'Bơ tỏi')->first();
        $spicySauce = Ingredient::where('name', 'Sốt cay')->first();

        $butter = Ingredient::where('name', 'Bơ lạt')->first();
        $garlic = Ingredient::where('name', 'Tỏi')->first();
        $honey = Ingredient::where('name', 'Mật ong')->first();

        IngredientRecipe::create(['ingredient_id' => $garlicButter->id, 'raw_ingredient_id' => $butter->id, 'quantity' => 100]);
        IngredientRecipe::create(['ingredient_id' => $garlicButter->id, 'raw_ingredient_id' => $garlic->id, 'quantity' => 50]);
        IngredientRecipe::create(['ingredient_id' => $garlicButter->id, 'raw_ingredient_id' => $honey->id, 'quantity' => 30]);

        IngredientRecipe::create(['ingredient_id' => $spicySauce->id, 'raw_ingredient_id' => $garlic->id, 'quantity' => 20]);
        IngredientRecipe::create(['ingredient_id' => $spicySauce->id, 'raw_ingredient_id' => $honey->id, 'quantity' => 50]);
    }
}
