<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $vegCat = Category::where('slug', 'fresh-vegetables')->first();
        $fruitCat = Category::where('slug', 'fresh-fruits')->first();
        $dairyCat = Category::where('slug', 'dairy-eggs')->first();
        $snackCat = Category::where('slug', 'snacks-beverages')->first();
        $meatCat = Category::where('slug', 'meat-fish')->first();
        $houseCat = Category::where('slug', 'household-essentials')->first();

        $products = [
            // Fresh Vegetables
            ['name' => 'Fresh Tomato', 'category_id' => $vegCat->id, 'price' => 60, 'sale_price' => 50, 'unit' => 'kg', 'weight' => '1 kg', 'stock' => 100, 'is_featured' => true, 'is_bestseller' => true, 'is_new' => false, 'short_description' => 'Farm fresh tomatoes, perfect for cooking and salads.', 'description' => 'Our fresh tomatoes are sourced directly from local farms. Rich in vitamins and minerals, these tomatoes are perfect for cooking, salads, and sauces.', 'sku' => 'VEG-TOM-001', 'rating' => 4.8, 'review_count' => 120],
            ['name' => 'Organic Potato', 'category_id' => $vegCat->id, 'price' => 40, 'sale_price' => null, 'unit' => 'kg', 'weight' => '1 kg', 'stock' => 200, 'is_featured' => false, 'is_bestseller' => true, 'is_new' => false, 'short_description' => 'Organic potatoes grown without pesticides.', 'description' => 'Fresh organic potatoes, perfect for all your cooking needs.', 'sku' => 'VEG-POT-001', 'rating' => 4.5, 'review_count' => 89],
            ['name' => 'Green Chili', 'category_id' => $vegCat->id, 'price' => 30, 'sale_price' => 25, 'unit' => '250g', 'weight' => '250g', 'stock' => 80, 'is_featured' => false, 'is_bestseller' => false, 'is_new' => true, 'short_description' => 'Fresh spicy green chilies.', 'description' => 'Fresh green chilies for that perfect kick in your cooking.', 'sku' => 'VEG-CHI-001', 'rating' => 4.3, 'review_count' => 45],
            ['name' => 'Fresh Onion', 'category_id' => $vegCat->id, 'price' => 50, 'sale_price' => null, 'unit' => 'kg', 'weight' => '1 kg', 'stock' => 150, 'is_featured' => true, 'is_bestseller' => true, 'is_new' => false, 'short_description' => 'Fresh red onions, kitchen essential.', 'description' => 'Fresh red onions, a kitchen essential for every household.', 'sku' => 'VEG-ONI-001', 'rating' => 4.7, 'review_count' => 200],
            ['name' => 'Baby Spinach', 'category_id' => $vegCat->id, 'price' => 45, 'sale_price' => 38, 'unit' => '500g', 'weight' => '500g', 'stock' => 60, 'is_featured' => false, 'is_bestseller' => false, 'is_new' => true, 'short_description' => 'Tender baby spinach leaves.', 'description' => 'Fresh baby spinach perfect for salads and smoothies.', 'sku' => 'VEG-SPI-001', 'rating' => 4.6, 'review_count' => 34],

            // Fresh Fruits
            ['name' => 'Fresh Apple', 'category_id' => $fruitCat->id, 'price' => 180, 'sale_price' => 150, 'unit' => 'kg', 'weight' => '1 kg', 'stock' => 50, 'is_featured' => true, 'is_bestseller' => true, 'is_new' => false, 'short_description' => 'Crisp and sweet imported apples.', 'description' => 'Crisp, sweet apples imported from premium orchards.', 'sku' => 'FRT-APL-001', 'rating' => 4.9, 'review_count' => 156],
            ['name' => 'Banana (Dozen)', 'category_id' => $fruitCat->id, 'price' => 60, 'sale_price' => null, 'unit' => 'dozen', 'weight' => '~1.2 kg', 'stock' => 80, 'is_featured' => false, 'is_bestseller' => true, 'is_new' => false, 'short_description' => 'Fresh ripe bananas.', 'description' => 'Fresh ripe bananas, a daily source of energy.', 'sku' => 'FRT-BAN-001', 'rating' => 4.5, 'review_count' => 78],
            ['name' => 'Mango', 'category_id' => $fruitCat->id, 'price' => 200, 'sale_price' => 180, 'unit' => 'kg', 'weight' => '1 kg', 'stock' => 40, 'is_featured' => true, 'is_bestseller' => true, 'is_new' => true, 'short_description' => 'Sweet seasonal mangoes.', 'description' => 'Premium sweet mangoes, the king of fruits.', 'sku' => 'FRT-MAN-001', 'rating' => 5.0, 'review_count' => 230],
            ['name' => 'Watermelon', 'category_id' => $fruitCat->id, 'price' => 80, 'sale_price' => 70, 'unit' => 'pcs', 'weight' => '~3-4 kg', 'stock' => 30, 'is_featured' => false, 'is_bestseller' => false, 'is_new' => true, 'short_description' => 'Fresh sweet watermelon.', 'description' => 'Refreshing sweet watermelon, perfect for summer.', 'sku' => 'FRT-WAT-001', 'rating' => 4.4, 'review_count' => 67],

            // Dairy & Eggs
            ['name' => 'Fresh Milk (1L)', 'category_id' => $dairyCat->id, 'price' => 85, 'sale_price' => null, 'unit' => 'liter', 'weight' => '1 liter', 'stock' => 100, 'is_featured' => true, 'is_bestseller' => true, 'is_new' => false, 'short_description' => 'Fresh whole milk.', 'description' => 'Fresh whole milk from dairy farms.', 'sku' => 'DAI-MLK-001', 'rating' => 4.7, 'review_count' => 89],
            ['name' => 'Greek Yogurt', 'category_id' => $dairyCat->id, 'price' => 120, 'sale_price' => 100, 'unit' => '500g', 'weight' => '500g', 'stock' => 45, 'is_featured' => false, 'is_bestseller' => true, 'is_new' => false, 'short_description' => 'Creamy thick Greek yogurt.', 'description' => 'Rich and creamy Greek yogurt, great for breakfast.', 'sku' => 'DAI-YOG-001', 'rating' => 4.8, 'review_count' => 112],
            ['name' => 'Fresh Butter', 'category_id' => $dairyCat->id, 'price' => 150, 'sale_price' => 130, 'unit' => '200g', 'weight' => '200g', 'stock' => 35, 'is_featured' => false, 'is_bestseller' => false, 'is_new' => false, 'short_description' => 'Premium fresh butter.', 'description' => 'Premium quality butter made from fresh cream.', 'sku' => 'DAI-BUT-001', 'rating' => 4.6, 'review_count' => 56],
            ['name' => 'Eggs (12 Pack)', 'category_id' => $dairyCat->id, 'price' => 140, 'sale_price' => 120, 'unit' => 'pack', 'weight' => '~720g', 'stock' => 70, 'is_featured' => true, 'is_bestseller' => true, 'is_new' => false, 'short_description' => 'Farm fresh eggs, pack of 12.', 'description' => 'Farm fresh eggs from free-range hens.', 'sku' => 'DAI-EGG-001', 'rating' => 4.9, 'review_count' => 180],

            // Snacks & Beverages
            ['name' => 'Orange Juice (1L)', 'category_id' => $snackCat->id, 'price' => 180, 'sale_price' => 160, 'unit' => 'liter', 'weight' => '1 liter', 'stock' => 55, 'is_featured' => true, 'is_bestseller' => true, 'is_new' => false, 'short_description' => '100% pure orange juice.', 'description' => 'Freshly pressed 100% pure orange juice with no additives.', 'sku' => 'SNK-OJC-001', 'rating' => 4.7, 'review_count' => 95],
            ['name' => 'Potato Chips', 'category_id' => $snackCat->id, 'price' => 50, 'sale_price' => 45, 'unit' => '100g', 'weight' => '100g', 'stock' => 120, 'is_featured' => false, 'is_bestseller' => true, 'is_new' => false, 'short_description' => 'Crispy salted potato chips.', 'description' => 'Crispy and light potato chips, perfect snack for any time.', 'sku' => 'SNK-CHP-001', 'rating' => 4.4, 'review_count' => 67],
            ['name' => 'Biscuit Pack', 'category_id' => $snackCat->id, 'price' => 35, 'sale_price' => null, 'unit' => 'pack', 'weight' => '200g', 'stock' => 90, 'is_featured' => false, 'is_bestseller' => false, 'is_new' => false, 'short_description' => 'Assorted cream biscuits.', 'description' => 'Delicious assorted cream biscuits for tea time.', 'sku' => 'SNK-BSC-001', 'rating' => 4.2, 'review_count' => 44],

            // Meat & Fish
            ['name' => 'Chicken Breast', 'category_id' => $meatCat->id, 'price' => 280, 'sale_price' => 250, 'unit' => 'kg', 'weight' => '1 kg', 'stock' => 30, 'is_featured' => true, 'is_bestseller' => true, 'is_new' => false, 'short_description' => 'Fresh boneless chicken breast.', 'description' => 'Fresh boneless skinless chicken breast from premium poultry farms.', 'sku' => 'MET-CHK-001', 'rating' => 4.8, 'review_count' => 145],
            ['name' => 'Beef Meat', 'category_id' => $meatCat->id, 'price' => 600, 'sale_price' => 550, 'unit' => 'kg', 'weight' => '1 kg', 'stock' => 25, 'is_featured' => false, 'is_bestseller' => false, 'is_new' => false, 'short_description' => 'Fresh premium beef meat.', 'description' => 'Fresh premium quality beef from trusted suppliers.', 'sku' => 'MET-BEF-001', 'rating' => 4.6, 'review_count' => 78],
            ['name' => 'Fresh Fish (Rui)', 'category_id' => $meatCat->id, 'price' => 350, 'sale_price' => 320, 'unit' => 'kg', 'weight' => '1 kg', 'stock' => 20, 'is_featured' => false, 'is_bestseller' => true, 'is_new' => false, 'short_description' => 'Fresh Rui fish.', 'description' => 'Fresh Rui fish directly from local fish markets.', 'sku' => 'MET-FSH-001', 'rating' => 4.5, 'review_count' => 112],

            // Household Essentials
            ['name' => 'Rice (5kg)', 'category_id' => $houseCat->id, 'price' => 380, 'sale_price' => 350, 'unit' => '5kg bag', 'weight' => '5 kg', 'stock' => 80, 'is_featured' => true, 'is_bestseller' => true, 'is_new' => false, 'short_description' => 'Premium quality white rice.', 'description' => 'Premium quality white rice, perfect for daily cooking.', 'sku' => 'HOU-RIC-001', 'rating' => 4.7, 'review_count' => 234],
            ['name' => 'Cooking Oil (2L)', 'category_id' => $houseCat->id, 'price' => 280, 'sale_price' => 260, 'unit' => '2 liter', 'weight' => '2 liter', 'stock' => 60, 'is_featured' => false, 'is_bestseller' => true, 'is_new' => false, 'short_description' => 'Premium soybean cooking oil.', 'description' => 'Premium quality soybean cooking oil for healthy cooking.', 'sku' => 'HOU-OIL-001', 'rating' => 4.5, 'review_count' => 167],
            ['name' => 'Detergent Powder (1kg)', 'category_id' => $houseCat->id, 'price' => 150, 'sale_price' => 130, 'unit' => '1 kg', 'weight' => '1 kg', 'stock' => 70, 'is_featured' => false, 'is_bestseller' => false, 'is_new' => false, 'short_description' => 'Powerful detergent powder.', 'description' => 'Powerful cleaning detergent powder for clothes.', 'sku' => 'HOU-DET-001', 'rating' => 4.3, 'review_count' => 89],
            ['name' => 'Brown Bread', 'category_id' => $houseCat->id, 'price' => 65, 'sale_price' => null, 'unit' => 'loaf', 'weight' => '400g', 'stock' => 40, 'is_featured' => true, 'is_bestseller' => true, 'is_new' => true, 'short_description' => 'Freshly baked whole wheat bread.', 'description' => 'Freshly baked whole wheat brown bread, rich in fiber.', 'sku' => 'HOU-BRD-001', 'rating' => 4.6, 'review_count' => 78],
            ['name' => 'Bulk Grocery Box', 'category_id' => $houseCat->id, 'price' => 1500, 'sale_price' => 1299, 'unit' => 'box', 'weight' => '~10 kg', 'stock' => 15, 'is_featured' => true, 'is_bestseller' => false, 'is_new' => true, 'short_description' => 'Complete grocery bundle for a week.', 'description' => 'Complete weekly grocery box with fresh vegetables, fruits, dairy, and essentials.', 'sku' => 'HOU-BOX-001', 'rating' => 4.8, 'review_count' => 42],
        ];

        foreach ($products as $productData) {
            Product::create(array_merge($productData, [
                'slug' => Str::slug($productData['name']) . '-' . strtolower(Str::random(5)),
                'is_active' => true,
                'tags' => [],
            ]));
        }
    }
}
