<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;

class ReviewSeeder extends Seeder
{
    public function run(): void
    {
        $customer = User::where('role', 'customer')->first();
        if (!$customer) {
            return;
        }

        $products = Product::inRandomOrder()->take(8)->get();

        $reviews = [
            ['rating' => 5, 'title' => 'Excellent quality!', 'body' => 'Really fresh and well-packaged. Will definitely order again.'],
            ['rating' => 5, 'title' => 'Super fresh', 'body' => 'The quality exceeded my expectations. Delivery was fast too.'],
            ['rating' => 4, 'title' => 'Good value', 'body' => 'Good quality for the price. Arrived in perfect condition.'],
            ['rating' => 5, 'title' => 'Highly recommended', 'body' => 'Amazing product! My family loved it.'],
            ['rating' => 4, 'title' => 'Fresh and tasty', 'body' => 'Great freshness and taste. Packaging was secure.'],
            ['rating' => 5, 'title' => 'Perfect for daily use', 'body' => 'Exactly what I needed. Great quality and fast delivery.'],
            ['rating' => 4, 'title' => 'Good product', 'body' => 'Satisfied with the purchase. Will order again.'],
            ['rating' => 5, 'title' => 'Outstanding!', 'body' => 'Top-notch quality. Best grocery store I\'ve used online.'],
        ];

        foreach ($products as $index => $product) {
            if (isset($reviews[$index])) {
                Review::create([
                    'product_id' => $product->id,
                    'user_id' => $customer->id,
                    'rating' => $reviews[$index]['rating'],
                    'title' => $reviews[$index]['title'],
                    'body' => $reviews[$index]['body'],
                    'is_approved' => true,
                ]);
            }
        }
    }
}
