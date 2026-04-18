<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\MenuItem;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $categories = collect([
            [
                'name' => 'Rice Bowls',
                'description' => 'Comforting rice meals loaded with savory protein and sauces.',
                'is_featured' => true,
            ],
            [
                'name' => 'Burgers',
                'description' => 'Stacked burgers with crispy sides and melty cheese.',
                'is_featured' => true,
            ],
            [
                'name' => 'Pasta',
                'description' => 'Rich pasta plates for quick lunch cravings and dinner orders.',
                'is_featured' => true,
            ],
            [
                'name' => 'Drinks',
                'description' => 'Refreshing sips to complete every FoodHub combo.',
                'is_featured' => true,
            ],
        ])->mapWithKeys(function (array $category) {
            $category['slug'] = Str::slug($category['name']);

            return [$category['name'] => Category::create($category)];
        });

        $items = [
            ['category' => 'Rice Bowls', 'name' => 'Chicken Teriyaki Bowl', 'description' => 'Grilled chicken, steamed rice, sesame slaw, and teriyaki glaze.', 'price' => 189, 'image_url' => 'https://images.unsplash.com/photo-1512058564366-18510be2db19?auto=format&fit=crop&w=1200&q=80', 'prep_time' => 18, 'calories' => 620, 'is_featured' => true],
            ['category' => 'Rice Bowls', 'name' => 'Korean Beef Bowl', 'description' => 'Sweet-spicy beef strips, kimchi, egg, and jasmine rice.', 'price' => 215, 'image_url' => 'https://images.unsplash.com/photo-1544025162-d76694265947?auto=format&fit=crop&w=1200&q=80', 'prep_time' => 20, 'calories' => 690, 'is_featured' => true],
            ['category' => 'Burgers', 'name' => 'Smash Classic Burger', 'description' => 'Double smashed patties, cheddar, pickles, and house sauce.', 'price' => 199, 'image_url' => 'https://images.unsplash.com/photo-1568901346375-23c9450c58cd?auto=format&fit=crop&w=1200&q=80', 'prep_time' => 15, 'calories' => 780, 'is_featured' => true],
            ['category' => 'Burgers', 'name' => 'Crispy Chicken Burger', 'description' => 'Buttermilk-fried chicken, lettuce, and spicy mayo.', 'price' => 185, 'image_url' => 'https://images.unsplash.com/photo-1550547660-d9450f859349?auto=format&fit=crop&w=1200&q=80', 'prep_time' => 16, 'calories' => 730, 'is_featured' => false],
            ['category' => 'Pasta', 'name' => 'Truffle Cream Pasta', 'description' => 'Creamy mushroom pasta finished with parmesan and herbs.', 'price' => 229, 'image_url' => 'https://images.unsplash.com/photo-1621996346565-e3dbc646d9a9?auto=format&fit=crop&w=1200&q=80', 'prep_time' => 22, 'calories' => 810, 'is_featured' => true],
            ['category' => 'Pasta', 'name' => 'Spicy Shrimp Marinara', 'description' => 'Tomato pasta with shrimp, basil, and chili flakes.', 'price' => 249, 'image_url' => 'https://images.unsplash.com/photo-1551183053-bf91a1d81141?auto=format&fit=crop&w=1200&q=80', 'prep_time' => 24, 'calories' => 760, 'is_featured' => false],
            ['category' => 'Drinks', 'name' => 'Iced Matcha Latte', 'description' => 'Creamy ceremonial matcha over ice with fresh milk.', 'price' => 125, 'image_url' => 'https://images.unsplash.com/photo-1515823662972-da6a2e4d3002?auto=format&fit=crop&w=1200&q=80', 'prep_time' => 5, 'calories' => 180, 'is_featured' => true],
            ['category' => 'Drinks', 'name' => 'Citrus Sparkler', 'description' => 'Fresh orange, lime, soda, and mint for a bright finish.', 'price' => 110, 'image_url' => 'https://images.unsplash.com/photo-1544145945-f90425340c7e?auto=format&fit=crop&w=1200&q=80', 'prep_time' => 4, 'calories' => 120, 'is_featured' => false],
        ];

        foreach ($items as $item) {
            MenuItem::create([
                'category_id' => $categories[$item['category']]->id,
                'name' => $item['name'],
                'slug' => Str::slug($item['name']) . '-' . Str::lower(Str::random(4)),
                'description' => $item['description'],
                'price' => $item['price'],
                'image_url' => $item['image_url'],
                'prep_time' => $item['prep_time'],
                'calories' => $item['calories'],
                'is_available' => true,
                'is_featured' => $item['is_featured'],
            ]);
        }

        User::factory()->create([
            'name' => 'FoodHub Admin',
            'email' => 'admin@foodhub.test',
            'phone' => '09171234567',
            'address' => 'FoodHub HQ, Manila',
            'is_admin' => true,
            'password' => 'password',
        ]);

        User::factory()->create([
            'name' => 'FoodHub Customer',
            'email' => 'customer@foodhub.test',
            'phone' => '09170000000',
            'address' => '123 Sample Street, Quezon City',
            'password' => 'password',
        ]);
    }
}
