<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        // self set
        Product::factory()->create([
            "name" => "Headphones",
            "seller_name" => "Aiman Mustafa",
            "category" => "Ear-Set ",
            "description" => "Beat based ,high-frequency , high-quality brand , not harmful for ears and Health assureity first. Zeero lifestyle ",
            "price" => "210"

        ]);
          // via factory(factory se leny ka tareeqa)
        Product::factory()->count(9)->create();
    }
}
