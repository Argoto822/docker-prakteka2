<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BookingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         $statuses = ['new', 'confirmed', 'cancelled']; 
 
        $rooms = Room::all(); 
        $guests = Guest::all(); 
        $services = Service::all(); 
 
        for ($i = 0; $i < 15; $i++) { 
            $checkIn = Carbon::today()->addDays(rand(-5, 5)); 
            $checkOut = (clone $checkIn)->addDays(rand(1, 5)); 
 
            $booking = Booking::create([ 
                'room_id' => $rooms->random()->id, 
                'guest_id' => $guests->random()->id, 
                'check_in' => $checkIn->toDateString(), 
                'check_out' => $checkOut->toDateString(), 
                'status' => $statuses[array_rand($statuses)], 
                'comment' => rand(0, 1) ? 'Комментарий к бронированию 
(тест).' : null, 
            ]); 
 
            // 0–3 случайные услуги 
            $count = rand(0, 3); 
            if ($count > 0) { 
                $picked = $services->random($count); 
 
                foreach ($picked as $service) { 
                    $booking->services()->attach($service->id, [ 
                        'qty' => rand(1, 3), 
                        'price_at_time' => $service->price, 
                    ]); 
                } 
            } 
        } 
    } 
} 

    

