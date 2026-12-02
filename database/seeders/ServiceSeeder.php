<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         $services = [ 
            ['title' => 'Завтрак', 'price' => 800], 
            ['title' => 'Сауна', 'price' => 1500], 
            ['title' => 'Трансфер', 'price' => 2000], 
            ['title' => 'Поздний выезд', 'price' => 1000], 
        ]; 
 
        foreach ($services as $s) { 
            Service::create([ 
                'title' => $s['title'], 
                'price' => $s['price'], 
                'is_active' => true, 
            ]); 
        } 
    } 
} 
    

