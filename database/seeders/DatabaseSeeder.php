<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Memanggil ProductSeeder agar data bahan baku terinput otomatis
        $this->call([
            CategorySeeder::class,
            ProductSeeder::class,
        ]);

        // Jika nanti kamu punya UserSeeder untuk login Barista, 
        // kamu tinggal menambahkannya di dalam array call di atas.
    }
}