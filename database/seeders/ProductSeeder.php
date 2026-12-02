<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB; // <-- уже есть

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('products')->insert([
            'name' => 'Test 1',
            'description' => 'Test description 1',
            'price' => 123,
            'old_price' => null,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('products')->insert([
            'name' => 'Test 2',
            'description' => 'Test description 2',
            'price' => 456,
            'old_price' => 500,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}