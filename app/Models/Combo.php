<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Combo extends Model
{
    // use HasFactory;
    protected $fillable = ['name', 'price', 'description'];

    public function products()
    {
        return $this->belongsToMany(Product::class, 'combo_items')->withPivot('quantity');
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
}
