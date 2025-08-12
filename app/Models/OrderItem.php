<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    // use HasFactory;
    use HasFactory;

    // Khai báo các cột được phép gán giá trị hàng loạt
    protected $fillable = [
        'order_id',
        'combo_id',
        'product_id',
        'quantity'
    ];

    /**
     * Quan hệ: OrderItem thuộc về một Order
     */
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Quan hệ: OrderItem có thể thuộc về một Combo
     */
    public function combo()
    {
        return $this->belongsTo(Combo::class);
    }

    /**
     * Quan hệ: OrderItem có thể thuộc về một Product (món lẻ)
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
