<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $staff = User::where('role', 'staff')->first();

        Order::create([
            'order_code' => 'ORD001',
            'total_price' => 150000,
            'user_id' => $staff->id
        ]);
    }
}
