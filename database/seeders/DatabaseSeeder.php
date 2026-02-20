<?php

namespace Database\Seeders;

use App\Models\Page;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // via factory(factory se leny ka tareeqa)

        Page::factory()->count(50)->create();

        // specific seeder with database seeder
        $this->call([
            ProductSeeder::class,
        ]);



    }


}
