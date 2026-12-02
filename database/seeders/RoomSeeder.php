<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoomSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         { 
        $types = ['standard', 'lux', 'suite']; 
 
        for ($i = 1; $i <= 10; $i++) { 
            $type = $types[array_rand($types)]; 
 
            $price = match ($type) { 
                'standard' => rand(3000, 5000), 
                'lux'      => rand(6000, 9000), 
                'suite'    => rand(10000, 15000), 
            }; 
 
            Room::create([ 
                'number' => (string)(100 + $i),  // 101..110 
                'type' => $type, 
                'price_per_night' => $price, 
                'capacity' => rand(1, 4), 
                'is_active' => true, 
            ]); 
        } 
    } 
} 

    }

