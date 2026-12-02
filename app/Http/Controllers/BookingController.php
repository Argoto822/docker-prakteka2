<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking; // Добавьте этот импорт!

class BookingController extends Controller
{
    public function index() 
    { 
        $bookings = Booking::with(['room', 'guest']) 
            ->orderByDesc('id') 
            ->paginate(10); 
 
        return view('bookings.index', compact('bookings')); 
    } 
 
    public function show(Booking $booking) 
    {
        // Добавьте фигурную скобку { !!!
        $booking->load(['room', 'guest', 'services']); 
 
        // подсчёт суммы услуг 
        $servicesTotal = $booking->services->sum(function ($s) { 
            return $s->pivot->qty * $s->pivot->price_at_time; 
        }); 
 
        return view('bookings.show', compact('booking', 'servicesTotal'));
    } // Добавьте закрывающую скобку
}