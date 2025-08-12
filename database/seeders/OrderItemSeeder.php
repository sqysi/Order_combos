<?php

namespace Database\Seeders;

use App\Models\Combo;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class OrderItemSeeder extends Seeder
{
    public function run(): void
    {
        $order = Order::where('order_code', 'ORD001')->first();
        $combo = Combo::where('name', 'Combo Gà Bơ Tỏi Cay')->first();
        $dish3 = Product::where('name', 'Burger gà bơ tỏi')->first();

        OrderItem::create(['order_id' => $order->id, 'combo_id' => $combo->id, 'quantity' => 1]);
        OrderItem::create(['order_id' => $order->id, 'product_id' => $dish3->id, 'quantity' => 2]);
    }
}
