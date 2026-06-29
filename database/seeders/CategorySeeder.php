<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;
class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Roti',
            'Selai dan Topping',
            'Minuman',
            'Snack dan Kue'
        ];

        foreach ($categories as $item) {

            Category::updateOrCreate([
                'name' => $item
            ]);

        }
    }
}
