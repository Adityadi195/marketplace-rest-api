<?php

namespace Database\Seeders;

use App\Models\Order;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $orders = [
            [
                'buyer_id'   => 4,
                'product_id' => 1,
                'price'      => 150000,
                'status'     => 'completed',
            ],
            [
                'buyer_id'   => 4,
                'product_id' => 4,
                'price'      => 120000,
                'status'     => 'completed',
            ],
            [
                'buyer_id'   => 5,
                'product_id' => 7,
                'price'      => 200000,
                'status'     => 'completed',
            ],
            [
                'buyer_id'   => 5,
                'product_id' => 8,
                'price'      => 175000,
                'status'     => 'pending',
            ],
            [
                'buyer_id'   => 6,
                'product_id' => 6,
                'price'      => 350000,
                'status'     => 'completed',
            ],
            [
                'buyer_id'   => 6,
                'product_id' => 2,
                'price'      => 75000,
                'status'     => 'cancelled',
            ],
            [
                'buyer_id'   => 7,
                'product_id' => 7,
                'price'      => 200000,
                'status'     => 'completed',
            ],
            [
                'buyer_id'   => 7,
                'product_id' => 10,
                'price'      => 250000,
                'status'     => 'pending',
            ],
        ];

        foreach ($orders as $order) {
            Order::create($order);
        }
    }
}
