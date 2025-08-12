<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ingredient extends Model
{
    // use HasFactory;
    protected $fillable = ['name', 'type', 'unit', 'quantity'];

    public function recipesAsFinal()
    {
        return $this->hasMany(IngredientRecipe::class, 'ingredient_id');
    }

    public function recipesAsRaw()
    {
        return $this->hasMany(IngredientRecipe::class, 'raw_ingredient_id');
    }

    public function productIngredients()
    {
        return $this->hasMany(ProductIngredient::class);
    }
}
