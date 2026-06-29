<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;
class ProductSeeder extends Seeder
{
    public function run()
    {
        $categories = [

            // --- KATEGORI 1: ROTI ---
            'roti' => [
                ['name' => 'Roti Bandung', 'unit' => 'Pcs', 'conversion' => 1],
                ['name' => 'Roti Kering Original Sisa', 'unit' => 'Bks', 'conversion' => 1],
                ['name' => 'Roti Burger', 'unit' => 'Pcs', 'conversion' => 1],
                ['name' => 'Roti Manis Coklat', 'unit' => 'Pcs', 'conversion' => 1],
                ['name' => 'Roti Manis Keju', 'unit' => 'Pcs', 'conversion' => 1],
                ['name' => 'Roti Donat', 'unit' => 'Pcs', 'conversion' => 1],
            ],

            // --- KATEGORI 2: SELAI & TOPPING ---
            'selai_dan_topping' => [
                ['name' => 'Mentega', 'unit' => 'gram', 'conversion' => 500],
                ['name' => 'Selai Coklat', 'unit' => 'gram', 'conversion' => 1000],
                ['name' => 'Keju', 'unit' => 'gram', 'conversion' => 2000],
                ['name' => 'Selai Choco Crunchy', 'unit' => 'gram', 'conversion' => 1000],
                ['name' => 'Selai Tiramisu', 'unit' => 'gram', 'conversion' => 1000],
                ['name' => 'Selai Greentea', 'unit' => 'gram', 'conversion' => 1000],
                ['name' => 'Selai Lotus Biscoff', 'unit' => 'gram', 'conversion' => 400],
                ['name' => 'Selai Nutella', 'unit' => 'gram', 'conversion' => 350],
                ['name' => 'Abon', 'unit' => 'gram', 'conversion' => 1000],
                ['name' => 'Messes', 'unit' => 'gram', 'conversion' => 1000],
            ],

            // --- KATEGORI 3: MINUMAN ---
            'minuman' => [
                ['name' => 'Beans (biji kopi)', 'unit' => 'ml', 'conversion' => 1000],
                ['name' => 'MaxCreamer', 'unit' => 'ml', 'conversion' => 500],
                ['name' => 'Aren Arwes', 'unit' => 'ml', 'conversion' => 1600],
                ['name' => 'Susu Kental Manis', 'unit' => 'ml', 'conversion' => 490],
                ['name' => 'Susu UHT', 'unit' => 'ml', 'conversion' => 1000],
                ['name' => 'Susu FN', 'unit' => 'ml', 'conversion' => 380],
                ['name' => 'Gula Cair', 'unit' => 'ml', 'conversion' => 1000],
                ['name' => 'Sprite', 'unit' => 'ml', 'conversion' => 390],
                ['name' => 'Syrup Strawberry', 'unit' => 'ml', 'conversion' => 750],
                ['name' => 'Syrup Lychee', 'unit' => 'ml', 'conversion' => 750],
                ['name' => 'Syrup Markisa', 'unit' => 'ml', 'conversion' => 750],
                ['name' => 'Syrup Pandan', 'unit' => 'ml', 'conversion' => 750],
                ['name' => 'Syrup Vanilla', 'unit' => 'ml', 'conversion' => 750],
                ['name' => 'Peach Syrup', 'unit' => 'ml', 'conversion' => 750],
                ['name' => 'Honey Syrup', 'unit' => 'ml', 'conversion' => 750],
            ],

            // --- KATEGORI 4: SNACK & KUE ---
            'snack_dan_kue' => [
                ['name' => 'Cookies Chocolate', 'unit' => 'Pcs', 'conversion' => 1],
                ['name' => 'Soft Cookies Original', 'unit' => 'Pcs', 'conversion' => 1],
                ['name' => 'Soft Cookies Blue Oreo', 'unit' => 'Pcs', 'conversion' => 1],
                ['name' => 'Soft Cookies White Almond', 'unit' => 'Pcs', 'conversion' => 1],
                ['name' => 'Soft Cookies Double Choco', 'unit' => 'Pcs', 'conversion' => 1],
                ['name' => 'Muffin Chocolate', 'unit' => 'Pcs', 'conversion' => 1],
            ],
        ];

        foreach ($categories as $categoryName => $items) {

            $formattedName = ucwords(str_replace('_', ' ', $categoryName));
        
            $category = Category::where('name', $formattedName)->first();
        
            foreach ($items as $item) {
        
                Product::updateOrCreate(
                    ['name' => $item['name']],
                    [
                        'category_id' => $category->id,
                        'unit' => $item['unit'],
                        'conversion_value' => $item['conversion'],
                        'min_stock' => 0,
                        'current_stock' => 0
                    ]
                );
        
            }
        }
    }
}