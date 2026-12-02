<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class GuestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
          $faker = fake('ru_RU'); 
 
        for ($i = 0; $i < 20; $i++) { 
            Guest::create([ 
                'full_name' => $faker->name(), 
                'phone' => $faker->unique()->phoneNumber(), 
                'email' => $faker->unique()->safeEmail(), 
                'birth_date' => $faker->optional()->date('Y-m-d'), 
            ]); 
        } 
    } 
} 


