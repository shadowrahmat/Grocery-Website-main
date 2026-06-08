<?php

namespace Database\Seeders;

use App\Models\Coupon;
use Illuminate\Database\Seeder;

class CouponSeeder extends Seeder
{
    public function run(): void
    {
        $coupons = [
            [
                'code' => 'WELCOME10',
                'type' => 'percent',
                'discount' => 10,
                'min_order_amount' => 200,
                'max_discount' => 100,
                'usage_limit' => 1000,
                'used_count' => 0,
                'starts_at' => now(),
                'expires_at' => now()->addYear(),
                'is_active' => true,
            ],
            [
                'code' => 'FLAT50',
                'type' => 'fixed',
                'discount' => 50,
                'min_order_amount' => 300,
                'max_discount' => 50,
                'usage_limit' => 500,
                'used_count' => 0,
                'starts_at' => now(),
                'expires_at' => now()->addMonths(6),
                'is_active' => true,
            ],
            [
                'code' => 'FRESH20',
                'type' => 'percent',
                'discount' => 20,
                'min_order_amount' => 500,
                'max_discount' => 200,
                'usage_limit' => 200,
                'used_count' => 0,
                'starts_at' => now(),
                'expires_at' => now()->addMonths(3),
                'is_active' => true,
            ],
            [
                'code' => 'BULK15',
                'type' => 'percent',
                'discount' => 15,
                'min_order_amount' => 1000,
                'max_discount' => 300,
                'usage_limit' => 100,
                'used_count' => 0,
                'starts_at' => now(),
                'expires_at' => now()->addYear(),
                'is_active' => true,
            ],
        ];

        foreach ($coupons as $coupon) {
            Coupon::create($coupon);
        }
    }
}
