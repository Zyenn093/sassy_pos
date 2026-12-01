<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seed admin POS data
        $this->call([
            AdminDataSeeder::class,
        ]);

        // Also generate some random products using factory
        \App\Models\Product::factory(20)->create();
    }
}
